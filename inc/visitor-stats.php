<?php
// First-party visitor statistics. Raw IP addresses are never stored.
const STATS_TYPES = ['view', 'contact', 'download', 'phone', 'mail'];

function stats_now() { return new DateTimeImmutable('now', new DateTimeZone('Asia/Ashgabat')); }

function stats_create_table($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS site_visits (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        created_at DATETIME NOT NULL,
        visitor CHAR(20) NOT NULL,
        country CHAR(2) NOT NULL DEFAULT '',
        type VARCHAR(10) NOT NULL,
        page VARCHAR(30) NOT NULL,
        INDEX (created_at),
        INDEX (visitor, created_at)
    ) DEFAULT CHARSET=utf8mb4");
}

// Binary search in ip-country.dat: sorted 6-byte records (IPv4 range start, country code).
// shortcut: IPv4 only, extend the records if the server ever gets an IPv6 address.
function stats_country($ip, $file = __DIR__ . '/ip-country.dat') {
    $packed = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? inet_pton($ip) : false;
    $handle = $packed !== false && is_file($file) ? fopen($file, 'rb') : false;
    if (!$handle) return '';
    $low = 0; $high = intdiv(filesize($file), 6) - 1; $country = '';
    while ($low <= $high) {
        $middle = intdiv($low + $high, 2);
        fseek($handle, $middle * 6);
        $record = fread($handle, 6);
        if (strcmp(substr($record, 0, 4), $packed) <= 0) { $country = substr($record, 4); $low = $middle + 1; }
        else $high = $middle - 1;
    }
    fclose($handle);
    return preg_match('/\A[A-Z]{2}\z/', $country) && $country !== 'ZZ' ? $country : '';
}

// Statistics must never break a page, so failures are only logged.
function stats_record($pdo, $type, $page) {
    $agent = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (!$pdo || !in_array($type, STATS_TYPES, true) || $agent === ''
        || preg_match('/bot|crawl|spider|slurp|headless|preview|monitor|curl|wget|python/i', $agent)) return;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $visitor = substr(hash_hmac('sha256', $ip . '|' . $agent, 'visitor-stats|' . (defined('DB_PASS') ? DB_PASS : '')), 0, 20);
    $save = function () use ($pdo, $type, $page, $ip, $visitor) {
        $recent = $pdo->prepare('SELECT COUNT(*) FROM site_visits WHERE visitor=? AND created_at>?');
        $recent->execute([$visitor, stats_now()->modify('-1 hour')->format('Y-m-d H:i:s')]);
        if ($recent->fetchColumn() >= 200) return;
        $pdo->prepare('INSERT INTO site_visits (created_at, visitor, country, type, page) VALUES (?,?,?,?,?)')
            ->execute([stats_now()->format('Y-m-d H:i:s'), $visitor, stats_country($ip), $type, $page]);
    };
    try {
        try { $save(); }
        catch (PDOException $e) {
            if ($e->getCode() !== '42S02') throw $e;
            stats_create_table($pdo);
            $save();
        }
    } catch (Throwable $e) { error_log('Visitor statistics failed: ' . $e->getMessage()); }
}

// Visitors, page views and interactions of the last $days days, plus one chart value per day
// (per month for long periods). Empty days stay visible.
function stats_summary($pdo, $days) {
    $start = stats_now()->modify('-' . ($days - 1) . ' days');
    $since = $start->format('Y-m-d 00:00:00');
    $total = $pdo->prepare("SELECT COUNT(DISTINCT visitor) visitors, COALESCE(SUM(type='view'),0) views, COALESCE(SUM(type<>'view'),0) actions FROM site_visits WHERE created_at>=?");
    $total->execute([$since]);
    $length = $days > 30 ? 7 : 10;
    $found = $pdo->prepare("SELECT SUBSTR(created_at,1,$length) bucket, COUNT(DISTINCT visitor) visitors FROM site_visits WHERE created_at>=? GROUP BY bucket");
    $found->execute([$since]);
    $found = array_column($found->fetchAll(), 'visitors', 'bucket');
    $chart = [];
    for ($day = $start; $day <= stats_now(); $day = $day->modify('+1 day')) {
        $bucket = substr($day->format('Y-m-d'), 0, $length);
        $chart[$bucket] = (int)($found[$bucket] ?? 0);
    }
    return ['since' => $since, 'total' => $total->fetch(), 'chart' => $chart];
}

function stats_show_totals($total) {
    echo '<dl class="stats">';
    foreach (['Visitors' => 'visitors', 'Page views' => 'views', 'Interactions' => 'actions'] as $label => $key) {
        echo '<div><dt>', __($label), '</dt><dd>', number_format((int)$total[$key]), '</dd></div>';
    }
    echo '</dl>';
}

function stats_show_chart($chart) {
    $highest = max(1, ...array_values($chart));
    echo '<div class="visit-chart" role="img" aria-label="', __('Visitors'), ', max. ', max($chart), '">';
    foreach ($chart as $bucket => $value) echo '<div title="', $bucket, ': ', $value, '"><i style="height:', round($value / $highest * 100, 1), '%"></i></div>';
    echo '</div><div class="d-flex justify-content-between small text-muted mt-1"><span>', array_key_first($chart), '</span><span>', array_key_last($chart), '</span></div>';
}

<?php
require_once __DIR__ . '/../../inc/visitor-stats.php';
stats_create_table($pdo);

$periods = [1 => 'Today', 7 => '7 days', 30 => '30 days', 365 => '12 months'];
$days = (int)($_GET['days'] ?? 30);
if (!isset($periods[$days])) $days = 30;
$start = stats_now()->modify('-' . ($days - 1) . ' days');
$since = $start->format('Y-m-d 00:00:00');
$rows = function ($sql) use ($pdo, $since) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$since]);
    return $stmt->fetchAll();
};

$total = $rows("SELECT COUNT(DISTINCT visitor) visitors, COALESCE(SUM(type='view'),0) views, COALESCE(SUM(type<>'view'),0) actions FROM site_visits WHERE created_at>=?")[0];
$countries = $rows("SELECT country, COUNT(DISTINCT visitor) visitors, SUM(type='view') views FROM site_visits WHERE created_at>=? GROUP BY country ORDER BY visitors DESC, views DESC LIMIT 20");
$pages = $rows("SELECT page, COUNT(DISTINCT visitor) visitors, COUNT(*) views FROM site_visits WHERE created_at>=? AND type='view' GROUP BY page ORDER BY views DESC");
$actions = array_column($rows("SELECT type, COUNT(*) total FROM site_visits WHERE created_at>=? AND type<>'view' GROUP BY type"), 'total', 'type');

// One bar per day, or per month for the long period; empty days stay visible.
$length = $days > 30 ? 7 : 10;
$found = array_column($rows("SELECT SUBSTR(created_at,1,$length) bucket, COUNT(DISTINCT visitor) visitors FROM site_visits WHERE created_at>=? GROUP BY bucket"), 'visitors', 'bucket');
$chart = [];
for ($day = $start; $day <= stats_now(); $day = $day->modify('+1 day')) {
    $bucket = substr($day->format('Y-m-d'), 0, $length);
    $chart[$bucket] = (int)($found[$bucket] ?? 0);
}
$highest = max(1, ...array_values($chart));
$action_names = ['contact' => 'Contact messages', 'download' => 'Catalogue downloads', 'phone' => 'Phone clicks', 'mail' => 'E-mail clicks'];
?>
<style>
.visit-chart{display:flex;align-items:flex-end;gap:2px;height:180px;border-bottom:1px solid #dee2e6}
.visit-chart div{flex:1;height:100%;display:flex;align-items:flex-end;justify-content:center}
.visit-chart div:hover{background:#f1f3f5}
.visit-chart i{width:100%;max-width:24px;background:#0d6efd;border-radius:4px 4px 0 0}
</style>
<div class="btn-group mb-3" role="group" aria-label="Period">
    <?php foreach ($periods as $value => $label): ?>
        <a class="btn btn-sm <?php echo $value === $days ? 'btn-primary' : 'btn-outline-primary'; ?>" href="index.php?module=visitors&days=<?php echo $value; ?>"><?php echo $label; ?></a>
    <?php endforeach; ?>
</div>
<div class="row g-3 mb-4">
    <?php foreach (['Visitors' => $total['visitors'], 'Page views' => $total['views'], 'Interactions' => $total['actions']] as $label => $value): ?>
        <div class="col-4"><div class="card shadow-sm border-0 text-center h-100"><div class="card-body px-1">
            <div class="fs-2 fw-bold"><?php echo number_format((int)$value); ?></div>
            <div class="small text-muted"><?php echo $label; ?></div>
        </div></div></div>
    <?php endforeach; ?>
</div>
<?php if ($days > 1): ?>
<div class="card shadow-sm border-0 mb-4"><div class="card-body">
    <h2 class="h6">Visitors per <?php echo $length === 7 ? 'month' : 'day'; ?> <span class="text-muted fw-normal">(highest: <?php echo max($chart); ?>)</span></h2>
    <div class="visit-chart" role="img" aria-label="Visitors over time, the numbers are in the table below">
        <?php foreach ($chart as $bucket => $value): ?><div title="<?php echo $bucket . ': ' . $value; ?>"><i style="height:<?php echo round($value / $highest * 100, 1); ?>%"></i></div><?php endforeach; ?>
    </div>
    <div class="d-flex justify-content-between small text-muted mt-1"><span><?php echo array_key_first($chart); ?></span><span><?php echo array_key_last($chart); ?></span></div>
    <details class="small mt-2"><summary>Show numbers</summary><table class="no-dt table table-sm mb-0"><tbody>
        <?php foreach (array_reverse($chart) as $bucket => $value): ?><tr><td><?php echo $bucket; ?></td><td class="text-end"><?php echo $value; ?></td></tr><?php endforeach; ?>
    </tbody></table></details>
</div></div>
<?php endif; ?>
<div class="row g-3 mb-4">
    <div class="col-lg-6"><div class="card shadow-sm border-0 h-100"><div class="card-body">
        <h2 class="h6">Countries</h2>
        <table class="no-dt table table-sm align-middle mb-0"><thead><tr><th>Country</th><th class="text-end">Visitors</th><th class="text-end">Page views</th></tr></thead><tbody>
            <?php foreach ($countries as $row): ?><tr><td data-country="<?php echo htmlspecialchars($row['country']); ?>"><?php echo htmlspecialchars($row['country'] ?: 'Unknown'); ?></td><td class="text-end"><?php echo (int)$row['visitors']; ?></td><td class="text-end"><?php echo (int)$row['views']; ?></td></tr><?php endforeach; ?>
            <?php if (!$countries): ?><tr><td colspan="3" class="text-muted">No visits yet.</td></tr><?php endif; ?>
        </tbody></table>
    </div></div></div>
    <div class="col-lg-6"><div class="card shadow-sm border-0 mb-3"><div class="card-body">
        <h2 class="h6">Interactions</h2>
        <table class="no-dt table table-sm mb-0"><tbody>
            <?php foreach ($action_names as $type => $label): ?><tr><td><?php echo $label; ?></td><td class="text-end"><?php echo (int)($actions[$type] ?? 0); ?></td></tr><?php endforeach; ?>
        </tbody></table>
    </div></div>
    <div class="card shadow-sm border-0"><div class="card-body">
        <h2 class="h6">Pages</h2>
        <table class="no-dt table table-sm mb-0"><thead><tr><th>Page</th><th class="text-end">Visitors</th><th class="text-end">Views</th></tr></thead><tbody>
            <?php foreach ($pages as $row): ?><tr><td><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $row['page']))); ?></td><td class="text-end"><?php echo (int)$row['visitors']; ?></td><td class="text-end"><?php echo (int)$row['views']; ?></td></tr><?php endforeach; ?>
            <?php if (!$pages): ?><tr><td colspan="3" class="text-muted">No visits yet.</td></tr><?php endif; ?>
        </tbody></table>
    </div></div></div>
</div>
<p class="small text-muted">Times are Ashgabat time. A visitor is one browser on one network, so the count is an estimate; a VPN changes the country. <a href="https://db-ip.com" target="_blank" rel="noopener noreferrer">IP Geolocation by DB-IP</a></p>
<script>
const countryNames = new Intl.DisplayNames(['en'], {type: 'region'});
document.querySelectorAll('[data-country]').forEach(cell => {
    const code = cell.dataset.country;
    if (code) cell.textContent = String.fromCodePoint(...[...code].map(c => 127397 + c.charCodeAt(0))) + ' ' + countryNames.of(code);
});
</script>

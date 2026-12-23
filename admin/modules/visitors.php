<?php
require_once __DIR__ . '/../../inc/visitor-stats.php';
stats_create_table($pdo);

$periods = [1 => 'Today', 7 => '7 days', 30 => '30 days', 365 => '12 months'];
$days = (int)($_GET['days'] ?? 30);
if (!isset($periods[$days])) $days = 30;
['since' => $since, 'total' => $total, 'chart' => $chart] = stats_summary($pdo, $days);
$rows = function ($sql) use ($pdo, $since) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$since]);
    return $stmt->fetchAll();
};
$countries = $rows("SELECT country, COUNT(DISTINCT visitor) visitors, SUM(type='view') views FROM site_visits WHERE created_at>=? GROUP BY country ORDER BY visitors DESC, views DESC LIMIT 20");
$pages = $rows("SELECT page, COUNT(DISTINCT visitor) visitors, COUNT(*) views FROM site_visits WHERE created_at>=? AND type='view' GROUP BY page ORDER BY views DESC");
$actions = array_column($rows("SELECT type, COUNT(*) total FROM site_visits WHERE created_at>=? AND type<>'view' GROUP BY type"), 'total', 'type');
$action_names = ['contact' => 'Contact messages', 'download' => 'Catalogue downloads', 'phone' => 'Phone clicks', 'mail' => 'E-mail clicks'];
?>
<div class="btn-group mb-3" role="group" aria-label="<?= __('Period') ?>">
    <?php foreach ($periods as $value => $label): ?>
        <a class="btn btn-sm <?php echo $value === $days ? 'btn-primary' : 'btn-outline-primary'; ?>" href="index.php?module=visitors&days=<?php echo $value; ?>"<?php echo $value === $days ? ' aria-current="true"' : ''; ?>><?php echo __($label); ?></a>
    <?php endforeach; ?>
</div>
<div class="card mb-3"><div class="card-body">
    <?php stats_show_totals($total); ?>
    <?php if ($days > 1): ?>
        <h2 class="h6"><?php echo $days > 30 ? __('Visitors per month') : __('Visitors per day'); ?> <span class="text-muted fw-normal"><?= __('(highest:') ?> <?php echo max($chart); ?>)</span></h2>
        <?php stats_show_chart($chart); ?>
        <details class="mt-2"><summary><?= __('Show numbers') ?></summary><table class="no-dt table"><tbody>
            <?php foreach (array_reverse($chart) as $bucket => $value): ?><tr><td><?php echo $bucket; ?></td><td class="text-end"><?php echo $value; ?></td></tr><?php endforeach; ?>
        </tbody></table></details>
    <?php endif; ?>
</div></div>
<div class="row g-3 mb-3">
    <div class="col-lg-6"><div class="card h-100"><div class="card-body">
        <h2 class="card-title mb-2"><?= __('Countries') ?></h2>
        <table class="no-dt table"><thead><tr><th><?= __('Country') ?></th><th class="text-end"><?= __('Visitors') ?></th><th class="text-end"><?= __('Page views') ?></th></tr></thead><tbody>
            <?php foreach ($countries as $row): ?><tr><td data-country="<?php echo htmlspecialchars($row['country']); ?>"><?php echo htmlspecialchars($row['country'] ?: __('Unknown')); ?></td><td class="text-end"><?php echo (int)$row['visitors']; ?></td><td class="text-end"><?php echo (int)$row['views']; ?></td></tr><?php endforeach; ?>
            <?php if (!$countries): ?><tr><td colspan="3" class="text-muted"><?= __('No visits in this period.') ?></td></tr><?php endif; ?>
        </tbody></table>
    </div></div></div>
    <div class="col-lg-6"><div class="card mb-3"><div class="card-body">
        <h2 class="card-title mb-2"><?= __('Interactions') ?></h2>
        <table class="no-dt table"><tbody>
            <?php foreach ($action_names as $type => $label): ?><tr><td><?php echo __($label); ?></td><td class="text-end"><?php echo (int)($actions[$type] ?? 0); ?></td></tr><?php endforeach; ?>
        </tbody></table>
    </div></div>
    <div class="card"><div class="card-body">
        <h2 class="card-title mb-2"><?= __('Pages') ?></h2>
        <table class="no-dt table"><thead><tr><th><?= __('Page') ?></th><th class="text-end"><?= __('Visitors') ?></th><th class="text-end"><?= __('Views') ?></th></tr></thead><tbody>
            <?php foreach ($pages as $row): ?><tr><td><?php echo htmlspecialchars(__(ucfirst(str_replace('_', ' ', $row['page'])))); ?></td><td class="text-end"><?php echo (int)$row['visitors']; ?></td><td class="text-end"><?php echo (int)$row['views']; ?></td></tr><?php endforeach; ?>
            <?php if (!$pages): ?><tr><td colspan="3" class="text-muted"><?= __('No visits in this period.') ?></td></tr><?php endif; ?>
        </tbody></table>
    </div></div></div>
</div>
<p class="small text-muted"><?= __('Times are Ashgabat time. A visitor is one browser on one network, so the count is an estimate; a VPN changes the country.') ?> <a href="https://db-ip.com" target="_blank" rel="noopener noreferrer">IP Geolocation by DB-IP</a></p>
<script>
const countryNames = new Intl.DisplayNames(['<?= panel_lang() ?>'], {type: 'region'});
document.querySelectorAll('[data-country]').forEach(cell => {
    const code = cell.dataset.country;
    if (code) cell.textContent = String.fromCodePoint(...[...code].map(c => 127397 + c.charCodeAt(0))) + ' ' + countryNames.of(code);
});
</script>

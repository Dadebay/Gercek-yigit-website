<?php
require_once __DIR__ . '/../../inc/visitor-stats.php';
stats_create_table($pdo);
$visits = stats_summary($pdo, 30);
$news = $pdo->query("SELECT title_en, title_tm, date, images FROM posts ORDER BY date DESC, id DESC LIMIT 4")->fetchAll();
$contents = [
    'posts' => 'News', 'gallery' => 'Gallery albums', 'catalogues' => 'Catalogues', 'our_partners' => 'Certificates',
    'services' => 'Services', 'sliders' => 'Sliders', 'projects' => 'Projects',
];
?>
<div class="row g-3">
    <div class="col-xl-8"><section class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="card-title"><?= __('Website visits, last 30 days') ?></h2>
            <a href="index.php?module=visitors"><?= __('Details') ?></a>
        </div>
        <?php stats_show_totals($visits['total']); stats_show_chart($visits['chart']); ?>
    </div></section></div>
    <div class="col-xl-4"><section class="card h-100"><div class="card-body">
        <h2 class="card-title mb-3"><?= __('Quick actions') ?></h2>
        <div class="quick">
            <a href="index.php?module=posts&add=1"><i class="bi bi-newspaper" aria-hidden="true"></i><?= __('Add news') ?></a>
            <a href="index.php?module=gallery&add=1"><i class="bi bi-image" aria-hidden="true"></i><?= __('Add gallery album') ?></a>
            <a href="index.php?module=catalogues"><i class="bi bi-journal-richtext" aria-hidden="true"></i><?= __('Add catalogue') ?></a>
            <a href="index.php?module=company_infos"><i class="bi bi-building" aria-hidden="true"></i><?= __('Edit company details') ?></a>
        </div>
    </div></section></div>
    <div class="col-xl-8"><section class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <h2 class="card-title"><?= __('Latest news') ?></h2>
            <a href="index.php?module=posts"><?= __('All news') ?></a>
        </div>
        <?php if ($news): ?>
            <ul class="news-list">
                <?php foreach ($news as $post): $image = strtok((string)$post['images'], ','); ?>
                    <li>
                        <?php if ($image): ?><img src="<?php echo htmlspecialchars($image); ?>" alt="" loading="lazy"><?php endif; ?>
                        <div><strong class="fw-semibold"><?php echo htmlspecialchars($post['title_en'] ?: $post['title_tm']); ?></strong><time><?php echo htmlspecialchars($post['date']); ?></time></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?><p class="text-muted mb-0"><?= __('No news yet. Use "Add news" to publish the first one.') ?></p><?php endif; ?>
    </div></section></div>
    <div class="col-xl-4"><section class="card h-100"><div class="card-body">
        <h2 class="card-title mb-1"><?= __('On the website') ?></h2>
        <ul class="count-list">
            <?php foreach ($contents as $table => $label): ?>
                <li><a href="index.php?module=<?php echo $table; ?>"><?php echo __($label); ?><b><?php echo (int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn(); ?></b></a></li>
            <?php endforeach; ?>
        </ul>
    </div></section></div>
</div>

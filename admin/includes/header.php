<?php
require_once 'db.php'; // sets the session cookie options, so it comes before session_start()
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'functions.php';
check_auth();

require_once 'i18n.php';
panel_lang_switch('index.php?' . http_build_query(array_filter(['module' => $_GET['module'] ?? '', 'service_id' => $_GET['service_id'] ?? ''], 'is_string')));

// Sidebar structure, also the source of every page title: module => [label, icon, short explanation]
$navigation = [
    '' => [
        'dashboard' => ['Dashboard', 'house', ''],
        'visitors' => ['Visitors', 'bar-chart', 'Who opens the website, from which country, and what they do there.'],
    ],
    'Website content' => [
        'posts' => ['News', 'newspaper', 'News shown on the website.'],
        'sliders' => ['Sliders', 'images', 'Slider images and texts.'],
        'gallery' => ['Gallery', 'image', 'Photo albums on the gallery page.'],
        'catalogues' => ['Catalogues', 'journal-richtext', 'PDF catalogues that visitors can download.'],
        'our_partners' => ['Certificates', 'patch-check', 'Certificates shown on the website.'],
        'about_us' => ['About us', 'info-circle', 'Texts and pictures of the company page.'],
        'our_mission' => ['Our partners', 'people', 'Partner text and logos.'],
        'services' => ['Services', 'gear', 'Business areas and their pictures.'],
        'projects' => ['Projects', 'kanban', 'Finished projects.'],
    ],
    'Settings' => [
        'company_infos' => ['Company details', 'building', 'Name, address, phone numbers, e-mail and logo.'],
        'page_headers' => ['Page headers', 'card-image', 'The large picture at the top of each page.'],
        'menu_settings' => ['Menu', 'menu-button-wide', 'Choose what appears in the website menu.'],
        'social_media' => ['Social media', 'share', 'Links to your social media pages.'],
        'translations' => ['Translations', 'translate', 'Short texts of the website in three languages.'],
        'smtp_settings' => ['E-mail sending', 'envelope-at', 'The mailbox that sends messages from the contact form.'],
        'users' => ['Users', 'person-gear', 'People who can sign in to this panel.'],
    ],
];
$page_info = array_merge(...array_values($navigation)) + [
    'profile' => ['My profile', '', 'Your sign-in name, password and picture.'],
    'service_images' => ['Service pictures', '', ''],
];

// Determine which module to load
$module = $_GET['module'] ?? 'dashboard';
$action = $_GET['action'] ?? 'list';

$common_logo = $pdo->query("SELECT logo_bent_tech FROM company_info_common LIMIT 1")->fetchColumn();
$panel_logo = $common_logo && is_file(__DIR__ . '/../' . $common_logo) ? $common_logo : '';
$stmt = $pdo->prepare("SELECT username, image FROM users WHERE id=? LIMIT 1");
$stmt->execute([$_SESSION['user_id'] ?? 0]);
$user_row = $stmt->fetch() ?: [];
$current_user = [
    'username' => $user_row['username'] ?? 'User',
    'image' => !empty($user_row['image']) && is_file(__DIR__ . '/../' . $user_row['image']) ? $user_row['image'] : '',
];
[$page_title, , $page_text] = $page_info[$module] ?? [ucfirst(str_replace('_', ' ', $module)), '', ''];
?>
<!DOCTYPE html>
<html lang="<?= panel_lang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?php echo htmlspecialchars(__($page_title)); ?> | Gerçek Ýigit Admin</title>
    <?php if ($panel_logo): ?><link rel="icon" href="<?php echo htmlspecialchars($panel_logo); ?>"><?php endif; ?>
    <link href="./assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="./assets/css/admin.css?v=20261223c">
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/jquery.dataTables.min.js"></script>
</head>
<body>
<a class="skip-link" href="#content"><?= __('Skip to content') ?></a>
<aside class="side offcanvas-lg offcanvas-start" id="sidebarMenu" tabindex="-1" aria-label="<?= __('Admin menu') ?>">
    <a class="side-brand" href="index.php">
        <?php if ($panel_logo): ?><img src="<?php echo htmlspecialchars($panel_logo); ?>" alt=""><?php endif; ?>
        <span>Gerçek Ýigit<small><?= __('Admin panel') ?></small></span>
    </a>
    <nav class="side-nav">
        <?php foreach ($navigation as $group => $links): ?>
            <?php if ($group): ?><h2><?php echo __($group); ?></h2><?php endif; ?>
            <ul>
                <?php foreach ($links as $name => [$label, $icon]): $current = $module === $name || ($module === 'service_images' && $name === 'services'); ?>
                    <li><a href="index.php?module=<?php echo $name; ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><i class="bi bi-<?php echo $icon; ?>" aria-hidden="true"></i><?php echo __($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </nav>
</aside>
<div class="shell">
    <header class="top">
        <button class="top-link d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu"><i class="bi bi-list fs-4" aria-hidden="true"></i><?= __('Menu') ?></button>
        <a class="top-link ms-auto" href="../index.php" aria-label="<?= __('View website') ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="d-none d-sm-inline"><?= __('View website') ?></span></a>
        <div class="dropdown">
            <button class="top-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="<?= __('Panel language') ?>"><i class="bi bi-translate" aria-hidden="true"></i><?= strtoupper(panel_lang()) ?></button>
            <div class="dropdown-menu dropdown-menu-end"><?php panel_lang_links('index.php?' . http_build_query(array_filter(['module' => $module, 'service_id' => $_GET['service_id'] ?? ''], 'is_string')), 'dropdown-item'); ?></div>
        </div>
        <div class="dropdown">
            <button class="top-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php if ($current_user['image']): ?>
                    <img src="<?php echo htmlspecialchars($current_user['image']); ?>" class="avatar" alt="">
                <?php else: ?>
                    <span class="avatar avatar-letter" aria-hidden="true"><?php echo htmlspecialchars(strtoupper(substr($current_user['username'], 0, 1))); ?></span>
                <?php endif; ?>
                <span class="d-none d-sm-inline"><?php echo htmlspecialchars($current_user['username']); ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="index.php?module=profile"><i class="bi bi-person" aria-hidden="true"></i><?= __('My profile') ?></a></li>
                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><?= __('Sign out') ?></a></li>
            </ul>
        </div>
    </header>
    <main class="main-content" id="content" tabindex="-1">
        <div class="page-head">
            <h1><?php echo htmlspecialchars(__($page_title)); ?></h1>
            <?php if ($page_text): ?><p><?php echo htmlspecialchars(__($page_text)); ?></p><?php endif; ?>
        </div>

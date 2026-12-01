<?php
$he = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
// Primary links are defined once and rendered for both the desktop bar and the mobile panel.
$nav_primary = [];
if ((int)($menu_enabled['about'] ?? 1)) $nav_primary[] = ['href'=>$base_path.'index.php?page=about','label'=>$home_copy['company'],'aria'=>$current_page === 'about' ? 'page' : ''];
if ((int)($menu_enabled['services'] ?? 1)) $nav_primary[] = ['href'=>$base_path.'index.php?page=services','label'=>$home_copy['expertise'],'aria'=>in_array($current_page,['services','service_detail'],true) ? 'location' : ''];
$nav_primary[] = ['href'=>$base_path.'index.php?page=agriculture','label'=>$home_copy['agriculture'],'aria'=>$current_page === 'agriculture' ? 'page' : ''];
$nav_primary[] = ['href'=>$base_path.'index.php?page=gallery','label'=>$home_copy['inside'],'aria'=>$current_page === 'gallery' ? 'page' : ''];
if ((int)($menu_enabled['news'] ?? 1)) $nav_primary[] = ['href'=>$base_path.'index.php?page=news','label'=>$home_copy['journal'],'aria'=>in_array($current_page,['news','news_detail'],true) ? 'location' : ''];
$nav_more = [
  ['href'=>$base_path.'index.php?page=komteks','label'=>'Komteks Kompresör','aria'=>$current_page === 'komteks' ? 'page' : '','ext'=>false],
];
foreach (['services','gallery','certificates','catalogues'] as $nav_page) {
  if (!(int)($menu_enabled[$nav_page] ?? 1)) continue;
  $nav_more[] = ['href'=>$base_path.'index.php?page='.$nav_page,'label'=>t($nav_page),'aria'=>$current_page === $nav_page ? 'page' : '','ext'=>false];
}
foreach ($custom_header_links as $custom) {
  $nav_more[] = ['href'=>$custom['url'],'label'=>$custom['label_'.$lang] ?: $custom['label_en'],'aria'=>'','ext'=>($custom['target'] ?? '') === '_blank'];
}
$nav_lang_labels = ['en'=>'EN','ru'=>'RU','tm'=>'TKM'];
$nav_icon_out = huge_icon('arrow-up-right', 'h-nav-icon');
$nav_attr = static fn($item) => ($item['aria'] ?? '') !== '' ? ' aria-current="'.$item['aria'].'"' : '';
$nav_ext = static fn($item) => !empty($item['ext']) ? ' target="_blank" rel="noopener noreferrer"' : '';
$nav_more_current = !array_filter($nav_primary, static fn($item) => $item['aria'] !== '')
    && array_filter($nav_more, static fn($item) => $item['aria'] !== '');
?>
<a class="h-skip" href="#home-main"><?= $he($home_copy['skip']) ?></a>
<header class="h-nav" id="site-nav">
 <a class="h-brand" href="<?= $base_path ?>index.php" aria-label="<?= $he($site_title) ?>"<?= $current_page === 'home' ? ' aria-current="page"' : '' ?>>
  <?php if ($logo_sm): ?><img src="<?= $he(site_media_url($logo_sm)) ?>" width="44" height="44" alt=""><?php endif; ?>
  <span>GERÇEK ÝIGIT<small><?= $he($home_copy['brand_line']) ?></small></span>
 </a>
 <nav class="h-nav-links" aria-label="<?= $he(t('menu')) ?>">
  <?php foreach ($nav_primary as $item): ?><a href="<?= $he($item['href']) ?>"<?= $nav_attr($item) ?>><?= $he($item['label']) ?></a><?php endforeach; ?>
  <details class="h-dropdown h-nav-more"<?= $nav_more_current ? ' data-current="true"' : '' ?>><summary aria-label="<?= $he($home_copy['more']) ?>"><?= $he($home_copy['more']) ?><?= huge_icon('chevron-down', 'h-nav-icon h-nav-chevron') ?></summary>
   <div class="h-popover">
    <?php foreach ($nav_more as $item): ?><a href="<?= $he($item['href']) ?>"<?= $nav_attr($item) ?><?= $nav_ext($item) ?>><?= $he($item['label']) ?><?= $nav_icon_out ?></a><?php endforeach; ?>
   </div>
  </details>
 </nav>
 <div class="h-nav-actions">
  <a class="h-nav-contact" href="<?= $base_path ?>index.php?page=contact"<?= $current_page === 'contact' ? ' aria-current="page"' : '' ?>><?= $he(t('contact_us')) ?><?= huge_icon('arrow-up-right', 'h-nav-icon') ?></a>
  <a class="h-nav-icon-button h-search-link" href="<?= $base_path ?>index.php?page=search" aria-label="<?= $he(t('search')) ?>"<?= $current_page === 'search' ? ' aria-current="page"' : '' ?>><?= huge_icon('search', 'h-nav-icon') ?></a>
  <details class="h-dropdown h-lang">
   <summary aria-label="<?= $he(t('language')) ?>"><?= huge_icon('globe', 'h-nav-icon') ?><span><?= $he($nav_lang_labels[$lang] ?? strtoupper($lang)) ?></span><?= huge_icon('chevron-down', 'h-nav-icon h-nav-chevron') ?></summary>
   <div class="h-popover h-lang-menu">
    <?php foreach ($nav_lang_labels as $code => $label): ?><a href="<?= $he(current_url_with_lang($code)) ?>" lang="<?= $he(html_lang($code)) ?>" hreflang="<?= $he(html_lang($code)) ?>"<?= $lang === $code ? ' aria-current="true"' : '' ?>><span><?= $he(t($code.'_lang')) ?></span><b><?= $label ?></b></a><?php endforeach; ?>
   </div>
  </details>
  <button class="h-nav-icon-button h-menu-toggle" type="button" aria-expanded="false" aria-controls="h-mobile-menu" aria-label="<?= $he(t('toggle_navigation')) ?>" data-open-label="<?= $he(t('toggle_navigation')) ?>" data-close-label="<?= $he(t('close')) ?>"><?= huge_icon('menu', 'h-nav-icon rd-menu-icon') ?><?= huge_icon('close', 'h-nav-icon rd-close-icon') ?></button>
 </div>
 <div class="h-mobile-menu" id="h-mobile-menu" hidden>
  <nav aria-label="<?= $he(t('menu')) ?>">
   <ul class="h-mobile-list">
    <?php foreach ($nav_primary as $item): ?><li><a href="<?= $he($item['href']) ?>"<?= $nav_attr($item) ?>><?= $he($item['label']) ?><?= $nav_icon_out ?></a></li><?php endforeach; ?>
   </ul>
   <p class="h-mobile-heading"><?= $he($home_copy['more']) ?></p>
   <ul class="h-mobile-list h-mobile-list--secondary">
    <?php foreach ($nav_more as $item): if (in_array($item['href'], array_column($nav_primary,'href'), true)) continue; ?><li><a href="<?= $he($item['href']) ?>"<?= $nav_attr($item) ?><?= $nav_ext($item) ?>><?= $he($item['label']) ?></a></li><?php endforeach; ?>
   </ul>
  </nav>
  <div class="h-mobile-foot">
   <?php require __DIR__ . '/language-switcher.php'; ?>
   <a class="h-mobile-search" href="<?= $base_path ?>index.php?page=search"<?= $current_page === 'search' ? ' aria-current="page"' : '' ?>><?= huge_icon('search', 'h-nav-icon') ?><?= $he(t('search')) ?></a>
   <a class="h-mobile-cta" href="<?= $base_path ?>index.php?page=contact"<?= $current_page === 'contact' ? ' aria-current="page"' : '' ?>><?= $he(t('contact_us')) ?><?= huge_icon('arrow-up-right') ?></a>
  </div>
 </div>
 <div class="h-reading-progress" aria-hidden="true"></div>
</header>

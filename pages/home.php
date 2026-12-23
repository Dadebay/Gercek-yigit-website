<?php
// The homepage shares the existing PHP router, languages and CMS content.
$home_news = [];
if (isset($pdo)) {
    try {
        $home_news = $pdo->query('SELECT * FROM posts ORDER BY date DESC, id DESC LIMIT 2')->fetchAll();
    } catch (Exception $e) { error_log('Homepage content unavailable: ' . $e->getMessage()); }
}
$sector_config = [
    2 => ['key'=>'textile', 'image'=>'img/products/cotton-blankets-card.webp', 'thumb'=>'img/products/cotton-blankets-thumb.webp', 'w'=>800, 'h'=>547],
    3 => ['key'=>'socks', 'image'=>'img/products/cotton-socks-card.webp', 'thumb'=>'img/products/cotton-socks-thumb.webp', 'w'=>800, 'h'=>533],
    1 => ['key'=>'machinery', 'image'=>'img/research/df903h-hero-landscape-card.webp', 'thumb'=>'img/research/df903h-hero-landscape-thumb.webp', 'w'=>800, 'h'=>450],
];
$home_sectors = $sector_config;
$home_machines = require __DIR__.'/../inc/machinery-catalogue.php';
?>
<section class="hv-hero" aria-labelledby="hero-title">
 <div class="hv-slides" aria-hidden="true">
  <img class="hv-bg is-active" src="<?= $base_path ?>img/banners/spinning.webp" srcset="<?= $base_path ?>img/banners/spinning-card.webp 800w, <?= $base_path ?>img/banners/spinning.webp 1600w" sizes="100vw" alt="" width="1600" height="900" fetchpriority="high">
  <img class="hv-bg" data-src="<?= $base_path ?>img/banners/weaving.webp" data-srcset="<?= $base_path ?>img/banners/weaving-card.webp 800w, <?= $base_path ?>img/banners/weaving.webp 1600w" sizes="100vw" alt="" width="1600" height="900">
  <img class="hv-bg" data-src="<?= $base_path ?>img/banners/finished-textiles.webp" data-srcset="<?= $base_path ?>img/banners/finished-textiles-card.webp 800w, <?= $base_path ?>img/banners/finished-textiles.webp 1600w" sizes="100vw" alt="" width="1600" height="900">
 </div>
 <span class="hv-shade" aria-hidden="true"></span>
 <div class="hm-wrap hv-inner">
  <h1 id="hero-title"><?= $he($home_copy['hero_line']) ?> <span><?= $he($home_copy['hero_line2']) ?></span></h1>
  <div class="hv-row">
   <p class="hv-lede"><?= $he($home_copy['hero_desc']) ?></p>
   <div class="hv-cta">
    <a class="hv-btn" href="<?= $base_path ?>index.php?page=contact"><?= $he($home_copy['contact_link']) ?><?= huge_icon('arrow-up-right') ?></a>
    <a class="hv-ghost" href="#expertise"><?= $he($home_copy['discover']) ?><?= huge_icon('arrow-down') ?></a>
   </div>
  </div>
 </div>
 <nav class="hm-wrap hv-tiles" aria-label="<?= $he($home_copy['fields']) ?>">
  <?php foreach ([1,2,3] as $tile_index=>$id): $sector=$home_sectors[$id]; $key=$sector['key']; ?>
  <a class="hv-tile" href="<?= $base_path ?>index.php?page=<?= $id === 1 ? 'agriculture' : 'service_detail&amp;id='.$id ?>">
   <img src="<?= $he(site_media_url($sector['thumb'])) ?>" alt="" width="72" height="72">
   <span><small>0<?= $tile_index + 1 ?></small><strong><?= $he($home_copy[$key]) ?></strong></span>
   <?= huge_icon('arrow-up-right') ?>
  </a>
  <?php endforeach; ?>
 </nav>
</section>

<section class="hm-intro hm-wrap" id="introduction" aria-labelledby="intro-title">
 <p class="hm-label hm-reveal"><?= $he($home_copy['intro_label']) ?></p>
 <h2 class="hm-h2 hm-reveal" id="intro-title"><?= $he($home_copy['intro']) ?> <span><?= $he($home_copy['intro_em']) ?></span></h2>
 <div class="hm-intro-side hm-reveal">
  <p><?= $he($home_copy['intro_desc']) ?></p>
  <a class="hm-link" href="<?= $base_path ?>index.php?page=about"><?= $he($home_copy['story_link']) ?><?= huge_icon('arrow-up-right') ?></a>
 </div>
 <dl class="hm-facts hm-reveal">
  <div><dt><?= $he($home_copy['founded']) ?></dt><dd>2020</dd></div>
  <div><dt><?= $he($home_copy['fields']) ?></dt><dd><?= count($home_sectors) ?></dd></div>
  <div><dt><?= $he($home_copy['turkmenistan']) ?> · <?= $he($home_copy['home']) ?></dt><dd><?= $he($home_copy['ashgabat']) ?></dd></div>
 </dl>
</section>

<?php if ($home_sectors && (int)($menu_enabled['services'] ?? 1)): ?>
<section class="hm-sectors" id="expertise" aria-labelledby="expertise-title">
 <div class="hm-wrap">
  <div class="hm-head">
   <div><p class="hm-label hm-reveal"><?= $he($home_copy['expertise_label']) ?></p><h2 class="hm-h2 hm-reveal" id="expertise-title"><?= $he($home_copy['expertise_title']) ?> <span><?= $he($home_copy['expertise_em']) ?></span></h2></div>
   <p class="hm-aside hm-reveal"><?= $he($home_copy['expertise_desc']) ?></p>
  </div>
  <div class="hm-cards">
  <?php foreach ($home_sectors as $id=>$sector): $key=$sector['key']; ?>
   <a class="hm-card hm-card--<?= $he($key) ?> hm-reveal" href="<?= $base_path ?>index.php?page=<?= $id === 1 ? 'agriculture' : 'service_detail&amp;id='.$id ?>">
    <span class="hm-card-img"><img src="<?= $he(site_media_url($sector['image'])) ?>" alt="" width="<?= (int)$sector['w'] ?>" height="<?= (int)$sector['h'] ?>" loading="lazy"></span>
    <span class="hm-card-body"><h3><?= $he($home_copy[$key]) ?></h3><p><?= $he($home_copy[$key.'_desc']) ?></p><span class="hm-card-cta"><?= $he($home_copy['service_link']) ?><?= huge_icon('arrow-up-right') ?></span></span>
   </a>
  <?php endforeach; ?>
  </div>
 </div>
</section>
<?php endif; ?>

<section class="hm-inside hm-wrap" id="inside" aria-labelledby="inside-title">
 <div class="hm-inside-photos hm-reveal">
  <figure class="hm-photo-main"><img src="<?= $base_path ?>img/concepts/blanket-folding-enhanced-card.webp" srcset="<?= $base_path ?>img/concepts/blanket-folding-enhanced-card.webp 720w, <?= $base_path ?>img/concepts/blanket-folding-enhanced.webp 1122w" sizes="(max-width: 900px) 100vw, 45vw" alt="<?= $he($home_copy['enhanced_alt']) ?>" width="1122" height="1402" loading="lazy"></figure>
 </div>
 <div class="hm-inside-copy">
  <p class="hm-label hm-reveal"><?= $he($home_copy['inside_label']) ?></p>
  <h2 class="hm-h2 hm-reveal" id="inside-title"><?= $he($home_copy['inside_title']) ?> <span><?= $he($home_copy['inside_em']) ?></span></h2>
  <p class="hm-body hm-reveal"><?= $he($home_copy['inside_desc']) ?></p>
  <dl class="hm-values hm-reveal"><?php foreach ($home_copy['values'] as $i=>$value): ?><div><dt><?= $he($value) ?></dt><dd><?= $he($home_copy['values_desc'][$i]) ?></dd></div><?php endforeach; ?></dl>
  <a class="hm-link hm-reveal" href="<?= $base_path ?>index.php?page=gallery"><?= $he($home_copy['gallery_link']) ?><?= huge_icon('arrow-up-right') ?></a>
 </div>
</section>

<section class="hm-agri" aria-labelledby="build-title">
 <div class="hm-agri-stage">
  <img src="<?= $base_path ?>img/research/df903h-hero-landscape-1280.webp" srcset="<?= $base_path ?>img/research/df903h-hero-landscape-card.webp 800w, <?= $base_path ?>img/research/df903h-hero-landscape-1280.webp 1280w" sizes="(max-width: 900px) 100vw, 60vw" alt="DFAM DF903H" width="1280" height="720" loading="lazy">
  <div class="hm-agri-panel hm-reveal">
   <p class="hm-label"><?= $he($home_copy['build_label']) ?></p>
   <h2 class="hm-h2" id="build-title"><?= $he($home_copy['build_title']) ?> <span><?= $he($home_copy['build_em']) ?></span></h2>
   <p class="hm-body"><?= $he($home_copy['build_desc']) ?></p>
   <a class="hm-btn" href="<?= $base_path ?>index.php?page=agriculture"><?= $he($home_copy['build_link']) ?><?= huge_icon('arrow-right') ?></a>
  </div>
 </div>
 <ul class="hm-models hm-wrap" aria-label="<?= $he($home_copy['agriculture']) ?>">
  <?php foreach ($home_machines as $machine): ?>
  <li class="hm-reveal"><a href="<?= $base_path ?>index.php?page=agriculture"><img src="<?= $he(site_media_url($machine['card_image'])) ?>" alt="<?= $he($machine['brand'].' '.$machine['model']) ?>" data-fit="<?= $he($machine['fit']) ?>" width="768" height="576" loading="lazy"><span><?= $he($machine['model']) ?><?= huge_icon('arrow-up-right') ?></span></a></li>
  <?php endforeach; ?>
 </ul>
</section>

<?php if ($home_news && (int)($menu_enabled['news'] ?? 1)): ?>
<section class="hm-news hm-wrap" id="journal" aria-labelledby="journal-title">
 <div class="hm-head"><div><p class="hm-label hm-reveal"><?= $he($home_copy['journal_label']) ?></p><h2 class="hm-h2 hm-reveal" id="journal-title"><?= $he($home_copy['journal_title']) ?> <span><?= $he($home_copy['journal_em']) ?></span></h2></div><a class="hm-link hm-reveal" href="<?= $base_path ?>index.php?page=news"><?= $he($home_copy['all_news']) ?><?= huge_icon('arrow-up-right') ?></a></div>
 <div class="hm-news-grid"><?php foreach ($home_news as $news):
 $news_title=$news['title_'.$lang] ?? $news['title'] ?? '';
 $images=json_decode($news['images'] ?? '', true);
 $news_image=is_array($images) ? ($images[0] ?? '') : trim(explode(',', $news['images'] ?? '')[0]);
 $news_date=!empty($news['date']) ? date('d.m.Y', strtotime($news['date'])) : '';
 ?><article class="hm-news-item hm-reveal"><a href="<?= $base_path ?>index.php?page=news_detail&amp;id=<?= (int)$news['id'] ?>"><span class="hm-news-img"><img src="<?= $he(site_media_url($news_image, 'img/research/textile-spinning-original.webp')) ?>" alt="" width="800" height="520" loading="lazy"></span><span class="hm-news-meta"><span><?= $he(t('news')) ?></span><time><?= $he($news_date) ?></time></span><h3><?= $he($news_title) ?></h3></a></article><?php endforeach; ?></div>
</section>
<?php endif; ?>

<section class="hm-contact" aria-labelledby="contact-title"><div class="hm-wrap hm-contact-in">
 <div><p class="hm-label hm-reveal"><?= $he($home_copy['contact_label']) ?></p><h2 id="contact-title" class="hm-reveal"><?= $he($home_copy['contact_title']) ?> <?= $he($home_copy['contact_em']) ?></h2></div>
 <div class="hm-contact-side hm-reveal"><p><?= $he($home_copy['contact_desc']) ?></p><a class="hm-btn hm-btn-dark" href="<?= $base_path ?>index.php?page=contact"><?= $he($home_copy['contact_link']) ?><?= huge_icon('arrow-up-right') ?></a><a class="hm-mail" href="mailto:<?= $he($common_email) ?>"><?= $he($common_email) ?></a></div>
</div></section>

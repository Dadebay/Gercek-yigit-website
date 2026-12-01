<?php
$agri_languages = require __DIR__ . '/../inc/agriculture-content.php';
$agri = $agri_languages[$lang] ?? $agri_languages['en'];
$new_tractor_film = is_file(__DIR__.'/../media/hero-tractor.mp4');
$machines = require __DIR__.'/../inc/machinery-catalogue.php';
?>
<section class="a-hero" aria-labelledby="agri-title">
 <?php if ($new_tractor_film): ?><video class="a-hero-image" controls muted playsinline preload="none" poster="<?= e($base_path) ?>img/concepts/tractor-field.webp" aria-label="<?= e($agri['video_alt']) ?>"><source src="<?= e($base_path) ?>media/hero-tractor.mp4" type="video/mp4"></video><?php else: ?><img class="a-hero-image" src="<?= e(site_media_url('img/research/df903h-hero-landscape.webp')) ?>" alt="<?= e($agri['hero_alt']) ?>" fetchpriority="high" width="1672" height="941"><?php endif; ?>
 <div class="a-hero-shade" aria-hidden="true"></div>
 <div class="a-hero-content h-shell"><p class="a-kicker"><?= e($agri['eyebrow']) ?></p><h1 id="agri-title"><?= e($agri['title']) ?></h1><p class="a-hero-intro"><?= e($agri['intro']) ?></p><a class="h-button h-button-light" href="#machines"><?= e($agri['explore']) ?><span class="h-button-arrow" aria-hidden="true"><?= huge_icon('arrow-down') ?></span></a></div>
</section>

<section class="a-brands h-shell h-section" aria-labelledby="brands-title">
 <div class="a-section-intro"><h2 id="brands-title"><?= e($agri['market_title']) ?></h2><p><?= e($agri['market_intro']) ?></p></div>
 <div class="a-brand-grid">
  <article><span class="a-brand-mark">FM</span><div>
   <h3><?= e($agri['fm_title']) ?></h3><p><?= e($agri['fm_body']) ?></p>
   <details class="a-brand-details" id="fmworld-info">
    <summary class="h-text-link"><?= e($agri['brand_more']) ?><?= huge_icon('chevron-down') ?></summary>
    <dl class="a-brand-facts"><?php foreach ($agri['fm_facts'] as [$label,$value]): ?><div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?></dl>
    <a class="h-text-link" href="<?= e($base_path) ?>index.php?page=contact"><?= e($agri['contact']) ?><?= huge_icon('arrow-up-right') ?></a>
   </details>
  </div></article>
  <article><span class="a-brand-mark">DF</span><div>
   <h3><?= e($agri['df_title']) ?></h3><p><?= e($agri['df_body']) ?></p>
   <details class="a-brand-details" id="dfam-info">
    <summary class="h-text-link"><?= e($agri['brand_more']) ?><?= huge_icon('chevron-down') ?></summary>
    <p class="a-brand-profile"><?= e($agri['df_profile']) ?></p>
    <h4><?= e($agri['df_models']) ?></h4>
    <nav class="a-brand-models" aria-label="<?= e($agri['df_models']) ?>">
     <?php foreach ($machines as $machine): if ($machine['brand'] !== 'DFAM') continue; ?>
     <a href="#machine-<?= e(strtolower($machine['model'])) ?>"><?= e($machine['model']) ?><?= huge_icon('arrow-down') ?></a>
     <?php endforeach; ?>
    </nav>
    <a class="h-text-link" href="<?= e($base_path) ?>index.php?page=contact"><?= e($agri['quote']) ?><?= huge_icon('arrow-up-right') ?></a>
   </details>
  </div></article>
 </div>
</section>

<section class="a-machines" id="machines" aria-labelledby="machines-title"><div class="h-shell">
 <div class="a-section-intro"><h2 id="machines-title"><?= e($agri['products_title']) ?></h2><p><?= e($agri['products_intro']) ?></p></div>
 <div class="a-machine-grid">
  <?php foreach ($machines as $machine): ?>
  <article class="a-machine-card" id="machine-<?= e(strtolower($machine['model'])) ?>">
   <div class="a-machine-image" data-fit="<?= e($machine['fit']) ?>"><img src="<?= e(site_media_url($machine['card_image'])) ?>" srcset="<?= e(site_media_url($machine['card_image'])) ?> 768w, <?= e(site_media_url($machine['image'])) ?> 1280w" sizes="(max-width:760px) 100vw, 50vw" width="1280" height="960" alt="<?= e($machine['brand'].' '.$machine['model'].' — '.$agri[$machine['desc']]) ?>" loading="lazy" decoding="async"></div>
   <div class="a-machine-info">
    <p class="a-machine-type"><?= e($machine['brand'].' / '.$agri[$machine['type']]) ?></p>
    <h3><?= e($machine['model']) ?></h3><p class="a-machine-desc"><?= e($agri[$machine['desc']]) ?></p>
    <?php if ($machine['facts']): ?><dl><?php foreach ($machine['facts'] as [$key,$value]): ?><div><dt><?= e($agri[$key]) ?></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
    <a class="h-text-link" href="<?= e($base_path) ?>index.php?page=contact"><?= e($agri['quote']) ?><span aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></a>
   </div>
  </article>
  <?php endforeach; ?>
 </div>
</div></section>

<section class="a-textile h-shell h-section" aria-labelledby="textile-title"><div class="a-textile-copy"><p class="a-kicker">GERÇEK ÝIGIT / MARY</p><h2 id="textile-title"><?= e($agri['textile_title']) ?></h2><p><?= e($agri['textile_body']) ?></p><a class="h-button" href="<?= e($base_path) ?>index.php?page=services"><?= e($agri['textile_link']) ?><span class="h-button-arrow" aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></a></div><figure><img src="<?= e(site_media_url('img/research/textile-spinning-original.webp')) ?>" alt="<?= e($agri['real_footage']) ?>" loading="lazy"><figcaption><?= e($agri['real_footage']) ?></figcaption></figure></section>

<?php page_cta(); ?>

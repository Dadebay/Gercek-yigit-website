<?php $company_copy = (require __DIR__.'/../inc/company-content.php')[$lang] ?? []; ?>
<div class="cp-page">
 <div class="h-shell cp-top"><nav class="p-breadcrumb" aria-label="<?= e(ui('breadcrumb')) ?>"><a href="index.php"><?= e(t('home')) ?></a><span aria-hidden="true">/</span><span><?= e(t('about_us')) ?></span></nav></div>
 <section class="h-shell cp-about-hero" aria-labelledby="company-title">
  <div class="cp-about-copy">
   <h1 id="company-title">Gerçek Ýigit</h1>
   <p class="cp-intro"><?= e(ui('about_intro')) ?></p>
   <dl class="cp-company-facts"><div><dt><?= e($home_copy['founded']) ?></dt><dd>2020</dd></div><div><dt><?= e($home_copy['find']) ?></dt><dd><?= e(t('ashgabat')) ?>, <?= e(t('turkmenistan')) ?></dd></div></dl>
   <a class="cp-button" href="index.php?page=services"><?= e($home_copy['expertise']) ?><?= huge_icon('arrow-up-right') ?></a>
  </div>
  <figure class="cp-factory-film">
   <video controls preload="none" playsinline width="1280" height="720" poster="<?= e($base_path) ?>img/banners/factory-brand-film.webp" aria-label="<?= e($company_copy['film_title']) ?>"><source src="<?= e($base_path) ?>media/factory-brand-film.mp4" type="video/mp4"><a href="<?= e($base_path) ?>media/factory-brand-film.mp4"><?= e($company_copy['film_title']) ?></a></video>
   <figcaption><span><?= e($company_copy['film_title']) ?></span><span><?= huge_icon('play') ?> 00:10</span></figcaption>
  </figure>
 </section>
 <section class="cp-production"><div class="h-shell cp-production-inner">
  <div><h2><?= e($home_copy['inside_title'].' '.$home_copy['inside_em']) ?></h2><p class="cp-intro"><?= e($home_copy['inside_desc']) ?></p><a class="cp-text-link" href="index.php?page=gallery"><?= e($home_copy['gallery_link']) ?><?= huge_icon('arrow-up-right') ?></a></div>
  <div class="cp-process-list"><?php foreach($home_copy['values'] as $i=>$value): ?><div><h3><?= e($value) ?></h3><p><?= e($home_copy['values_desc'][$i]) ?></p></div><?php endforeach; ?></div>
 </div></section>
 <section class="h-shell cp-portfolios" aria-labelledby="company-products-title">
  <div class="cp-section-heading"><h2 id="company-products-title"><?= e($company_copy['portfolio']) ?></h2><a class="cp-text-link" href="index.php?page=services"><?= e($company_copy['all_products']) ?><?= huge_icon('arrow-up-right') ?></a></div>
  <div class="cp-preview-grid"><?php foreach([1,2,3] as $sector_id): $sector=sector_data($sector_id); ?><a class="cp-preview" href="index.php?page=<?= $sector_id===1 ? 'agriculture' : 'service_detail&amp;id='.$sector_id ?>"><img src="<?= e(site_media_url('', $sector['image'])) ?>" alt="<?= e($sector['title']) ?>" width="950" height="650" loading="lazy" decoding="async"><span><?= e($sector['title']) ?><?= huge_icon('arrow-up-right') ?></span></a><?php endforeach; ?></div>
 </section>
 <section class="h-shell cp-contact-strip"><h2><?= e($home_copy['contact_title'].' '.$home_copy['contact_em']) ?></h2><a class="cp-button" href="index.php?page=contact"><?= e($home_copy['contact_link']) ?><?= huge_icon('arrow-up-right') ?></a></section>
</div>

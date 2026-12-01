<?php
$company_copy = (require __DIR__.'/../inc/company-content.php')[$lang] ?? [];
$services_by_id=[];
foreach (records("SELECT s.* FROM services s LEFT JOIN menu_item_settings m ON m.type='service' AND m.item_id=s.id WHERE s.id IN (2,3) AND COALESCE(m.is_enabled,1)=1 ORDER BY FIELD(s.id,2,3)") as $service_row) $services_by_id[(int)$service_row['id']]=$service_row;
$preview_models = require __DIR__.'/../inc/machinery-catalogue.php';
$first_model = $preview_models[0];
?>
<div class="cp-page">
 <header class="h-shell cp-top cp-catalogue-heading">
  <nav class="p-breadcrumb" aria-label="<?= e(ui('breadcrumb')) ?>"><a href="index.php"><?= e(t('home')) ?></a><span aria-hidden="true">/</span><span><?= e(t('services')) ?></span></nav>
  <div><h1><?= e(ui('our_world')) ?></h1><p><?= e(ui('world_desc')) ?></p></div>
 </header>
 <section class="h-shell cp-tractor-showcase" aria-labelledby="machinery-title">
  <div class="cp-tractor-copy"><h2 id="machinery-title"><?= e($home_copy['agriculture']) ?></h2><p class="cp-intro"><?= e($home_copy['machinery_desc']) ?></p><a class="cp-button" href="index.php?page=agriculture"><?= e($home_copy['build_link']) ?><?= huge_icon('arrow-up-right') ?></a>
   <fieldset class="cp-model-picker">
    <legend><?= e($company_copy['choose_model']) ?> (<?= count($preview_models) ?>)</legend>
    <div><?php foreach($preview_models as $i=>$model): ?>
     <button type="button" data-product-preview data-image="<?= e(site_media_url($model['image'])) ?>" data-model="<?= e($model['model']) ?>" data-brand="<?= e($model['brand']) ?>" data-fit="<?= e($model['fit']) ?>" aria-pressed="<?= $i===0?'true':'false' ?>" aria-controls="catalogue-model-image">
      <img src="<?= e(site_media_url($model['thumbnail'])) ?>" width="320" height="240" alt="" loading="lazy">
      <span><?= e($model['model']) ?></span>
     </button>
    <?php endforeach; ?></div>
   </fieldset>
  </div>
  <figure class="cp-model-stage"><a href="index.php?page=agriculture"><img id="catalogue-model-image" src="<?= e(site_media_url($first_model['image'])) ?>" alt="<?= e($first_model['brand'].' '.$first_model['model']) ?>" data-fit="<?= e($first_model['fit']) ?>" width="1280" height="960" fetchpriority="high"></a><figcaption><span aria-live="polite"><span data-product-brand><?= e($first_model['brand']) ?></span> <strong data-product-name><?= e($first_model['model']) ?></strong></span><a href="index.php?page=agriculture"><?= e($home_copy['service_link']) ?><?= huge_icon('arrow-up-right') ?></a></figcaption></figure>
 </section>
 <section class="cp-textile-collection"><div class="h-shell">
  <div class="cp-section-heading"><h2><?= e($company_copy['textile_collection']) ?></h2><p><?= e($company_copy['textile_collection_desc']) ?></p></div>
  <div class="cp-product-grid"><?php foreach([2,3] as $sector_id): $sector=sector_data($sector_id); $svc=$services_by_id[$sector_id] ?? null; $title=$svc ? loc($svc,'title') : $sector['title']; ?><article class="cp-product"><a class="cp-product-photo" href="index.php?page=service_detail&amp;id=<?= $sector_id ?>"><img src="<?= e(site_media_url('', $sector['image'])) ?>" alt="<?= e($title) ?>" width="950" height="650" loading="lazy" decoding="async"></a><div class="cp-product-info"><h3><a href="index.php?page=service_detail&amp;id=<?= $sector_id ?>"><?= e($title) ?><?= huge_icon('arrow-up-right') ?></a></h3><p><?= e($sector['desc']) ?></p></div></article><?php endforeach; ?></div>
 </div></section>
 <section class="h-shell cp-komteks" aria-labelledby="catalogue-komteks"><a class="cp-komteks-photo" href="index.php?page=komteks"><img src="<?= e($base_path) ?>img/products/komteks/screw.webp" alt="Komteks KSK D 55" width="1534" height="1052" loading="lazy" decoding="async"></a><div><h2 id="catalogue-komteks"><?= e($home_copy['komteks_title']) ?></h2><p><?= e($home_copy['komteks_desc']) ?></p><a class="cp-text-link" href="index.php?page=komteks"><?= e($home_copy['komteks_link']) ?><?= huge_icon('arrow-up-right') ?></a></div></section>
 <section class="h-shell cp-contact-strip"><h2><?= e($home_copy['contact_title'].' '.$home_copy['contact_em']) ?></h2><a class="cp-button" href="index.php?page=contact"><?= e($home_copy['contact_link']) ?><?= huge_icon('arrow-up-right') ?></a></section>
</div>
<script src="<?= e($base_path) ?>js/product-preview.js?v=20261128-models6" defer></script>

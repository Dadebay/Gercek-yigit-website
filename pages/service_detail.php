<?php
$id=max(0,(int)($_GET['id'] ?? 0));
$service=records('SELECT * FROM services WHERE id=? LIMIT 1',[$id])[0] ?? null;
if (!$service && in_array($id,[2,3],true)) {
 $fallback_sector=sector_data($id);
 $service=['id'=>$id,'title_'.$lang=>$fallback_sector['title'],'description_'.$lang=>$fallback_sector['desc']];
}
if(!$service){page_intro(t('service_not_found'),t('services'));empty_panel(t('service_not_found'),ui('world_desc'),'img/generated/sector-textile.webp','index.php?page=services',ui('back_services'));return;}
$sector=sector_data($id);$rows=records('SELECT * FROM service_images WHERE service_id=? ORDER BY id',[$id]);
$items=array_map(function($r) use($sector) {
 return [
  'src'=>site_media_url($r['image'],$sector['image']),
  'title'=>loc($r,'title'), 'desc'=>loc($r,'description'), 'credit'=>'',
 ];
},$rows);
if (!$items) {
 $fallback_images=[
  2=>['img/products/cotton-blankets.webp','img/research/textile-spinning-original.webp','img/research/textile-weaving-original.webp'],
  3=>['img/products/cotton-socks.webp'],
 ];
 foreach ($fallback_images[$id] ?? [] as $image) {
  $items[]=['src'=>site_media_url('', $image),'title'=>$sector['title'],'desc'=>'','credit'=>''];
 }
}
$focus=[2=>['cotton','blankets','weaving'],3=>['everyday','families','knitting']][$id] ?? ['cotton','blankets','weaving'];
?>
<header class="p-sector-hero p-sector-<?= e($sector['key']) ?>">
 <img class="p-sector-cover" src="<?= e(site_media_url('', $sector['image'])) ?>" alt="<?= e($sector['title']) ?>" fetchpriority="high">
 <div class="p-sector-shade"></div><div class="h-shell p-sector-hero-content"><nav class="p-breadcrumb" aria-label="<?= e(ui('breadcrumb')) ?>"><a href="index.php?page=services"><?= e(t('services')) ?></a><span>/</span><span>0<?= $sector['index'] ?></span></nav><p class="h-eyebrow">GERÇEK ÝIGIT / <?= e(t('turkmenistan')) ?></p><h1><?= e(loc($service,'title')) ?></h1><div class="p-sector-hero-bottom"><p><?= e($sector['desc']) ?></p><a class="h-button h-button-light" href="#collection"><?= e(ui('collection')) ?><span class="h-button-arrow" aria-hidden="true"><?= huge_icon('arrow-down') ?></span></a></div></div>
</header>
<nav class="p-section-nav h-shell" aria-label="<?= e(t('menu')) ?>"><a href="#overview"><?= e(ui('overview')) ?></a><a href="#collection"><?= e(ui('products_work')) ?> <span><?= str_pad(count($items),2,'0',STR_PAD_LEFT) ?></span></a><a href="index.php?page=contact"><?= e(t('contact_us')) ?> <?= huge_icon('arrow-up-right') ?></a></nav>
<section class="h-shell h-section p-overview" id="overview"><p class="h-eyebrow">01 / <?= e(ui('our_approach')) ?></p><div><h2 class="h-display h-reveal"><?= e(ui($sector['key'].'_head')) ?></h2><p class="p-overview-copy h-reveal"><?= e($sector['desc']) ?></p><div class="p-focus-list"><?php foreach($focus as $i=>$key): ?><div class="h-reveal"><span>0<?= $i+1 ?></span><h3><?= e(ui($key)) ?></h3><span aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></div><?php endforeach; ?></div><?php if(strlen(loc($service,'description'))>100): ?><details class="p-details"><summary><?= e(ui('our_approach')) ?><span aria-hidden="true">+</span></summary><p><?= nl2br(e(loc($service,'description'))) ?></p></details><?php endif; ?></div></section>
<section class="p-collection" id="collection"><div class="h-shell"><div class="h-section-heading"><div><p class="h-eyebrow">02 / <?= e(ui('products_work')) ?></p><h2 class="h-display"><?= e(ui('collection')) ?></h2></div><p class="h-heading-aside"><?= e(ui('collection_desc')) ?></p></div><?php if($items) media_cards($items,'p-product-grid'); else echo '<p class="p-notice">'.e(t('no_images')).'</p>'; ?></div></section>
<section class="h-shell p-other-sectors"><p class="h-eyebrow"><?= e(ui('next_sector')) ?></p><div><?php foreach([2,3] as $other): if($other===$id)continue; $next=sector_data($other); ?><a href="index.php?page=service_detail&amp;id=<?= $other ?>"><span>0<?= $next['index'] ?></span><h3><?= e($next['title']) ?></h3><span aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></a><?php endforeach; ?><a href="index.php?page=agriculture"><span>03</span><h3><?= e($home_copy['agriculture']) ?></h3><span aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></a></div></section>
<?php page_cta(); ?>

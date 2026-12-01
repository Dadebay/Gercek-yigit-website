<?php
$groups=array_values(array_filter(records('SELECT * FROM gallery ORDER BY id DESC'), static fn($group)=>(int)$group['id']!==1));
if (!$groups) {
 $groups=[
  [
   'id'=>90,
   'title_en'=>'Production in Mary','title_tm'=>'Marydaky önümçilik','title_ru'=>'Производство в Мары',
   'description_en'=>'Frames from company-supplied factory material.','description_tm'=>'Kompaniýanyň beren fabrika materialyndan kadrlar.','description_ru'=>'Кадры из материалов фабрики, предоставленных компанией.',
   'images'=>['img/research/textile-spinning-original.webp','img/research/textile-blankets-original.webp','img/research/textile-weaving-original.webp'],
   'source_fallback'=>true,
  ],
  [
   'id'=>91,
   'title_en'=>'Agricultural machinery','title_tm'=>'Oba hojalyk tehnikasy','title_ru'=>'Сельскохозяйственная техника',
   'description_en'=>'DFAM product images from company-supplied materials.','description_tm'=>'Kompaniýanyň beren materiallaryndaky DFAM tehnikalarynyň suratlary.','description_ru'=>'Изображения техники DFAM из материалов, предоставленных компанией.',
   'images'=>['img/research/df903h-source.webp','img/research/df904e-source.webp','img/research/df1804e-source.webp','img/research/c260-4-source.webp'],
   'source_fallback'=>true,
  ],
 ];
}
page_intro(ui('gallery_title'),t('gallery'),ui('gallery_intro'));
?>
<section class="h-shell p-gallery"><div class="p-filters" aria-label="<?= e(t('gallery')) ?>"><button type="button" data-filter="all" aria-pressed="true"><?= e(ui('all')) ?></button><?php foreach($groups as $group): ?><button type="button" data-filter="<?= (int)$group['id'] ?>" aria-pressed="false"><?= e(loc($group,'title')) ?></button><?php endforeach; ?></div>
<?php foreach($groups as $group):
 $images=media_list($group['images']);
 $items=array_map(function($src) use($group,$home_copy) {
  $models=['df903h-source.webp'=>'DFAM DF903H','df904e-source.webp'=>'DFAM DF904E','df1804e-source.webp'=>'DFAM DF1804E','c260-4-source.webp'=>'DFAM C260-4'];
  $fallback_title=empty($group['source_fallback']) ? loc($group,'title') : ($models[basename($src)] ?? loc($group,'title'));
  return [
   'src'=>site_media_url($src),
   'title'=>$fallback_title,
   'credit'=>!empty($group['source_fallback']) ? $home_copy['image_note'] : '',
  ];
 },$images);
?>
 <section class="p-gallery-group" id="gallery-<?= (int)$group['id'] ?>" data-category="<?= (int)$group['id'] ?>">
  <div class="p-gallery-heading"><h2><?= e(loc($group,'title')) ?></h2><p><?= e(loc($group,'description')) ?></p><span class="h-eyebrow"><?= count($images) ?> <?= e(t('images')) ?></span></div>
  <?php media_cards($items,'p-gallery-grid'); ?>
 </section>
<?php endforeach; if(!$groups): ?><p class="p-notice"><?= e(t('no_gallery_items')) ?></p><?php endif; ?>
</section>
<?php page_cta(); ?>

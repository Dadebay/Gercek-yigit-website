<?php
$komteks_languages = require __DIR__ . '/../inc/komteks-content.php';
$komteks = $komteks_languages[$lang] ?? $komteks_languages['en'];
$product_families = [
 ['key'=>'screw','url'=>'https://komteks.com/portfolyo/vidali-kompresorler/'],
 ['key'=>'turbo','url'=>'https://komteks.com/portfolyo/turbo-kompresorler/'],
 ['key'=>'dryer','url'=>'https://komteks.com/portfolyo/basincli-hava-kurutuculari/'],
 ['key'=>'tank','url'=>'https://komteks.com/portfolyo/basincli-hava-tanklari/'],
];
?>
<section class="k-hero" aria-labelledby="komteks-title"><div class="h-shell k-hero-inner"><div class="k-hero-copy"><p class="h-eyebrow"><?= e($komteks['eyebrow']) ?></p><h1 id="komteks-title"><?= e($komteks['title']) ?></h1><p><?= e($komteks['intro']) ?></p><a class="h-button h-button-light" href="<?= e($base_path) ?>index.php?page=contact"><?= e($komteks['contact']) ?><span class="h-button-arrow" aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></a></div><figure class="k-hero-photo"><img src="<?= e($base_path) ?>img/products/komteks/screw.webp" alt="Komteks KSK D 55" width="1534" height="1052" fetchpriority="high"></figure></div></section>
<section class="h-shell h-section k-products" aria-labelledby="komteks-products"><div class="a-section-intro"><h2 id="komteks-products"><?= e($komteks['products']) ?></h2><p><?= e($komteks['products_intro']) ?></p></div><div class="k-grid"><?php foreach($product_families as $family): ?><article><a class="k-product-photo" href="<?= e($family['url']) ?>" target="_blank" rel="noopener noreferrer"><img src="<?= e($base_path) ?>img/products/komteks/<?= e($family['key']) ?>.webp" alt="<?= e($komteks[$family['key']]) ?>" width="1534" height="1052" loading="lazy" decoding="async"></a><h3><?= e($komteks[$family['key']]) ?></h3><p><?= e($komteks[$family['key'].'_desc']) ?></p><a class="h-text-link" href="<?= e($family['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($komteks['view']) ?><span aria-hidden="true"><?= huge_icon('arrow-up-right') ?></span></a></article><?php endforeach; ?></div></section>
<aside class="h-shell k-note"><p><?= e($komteks['note']) ?></p><a href="https://komteks.com/" target="_blank" rel="noopener noreferrer">komteks.com <?= huge_icon('arrow-up-right') ?></a></aside>
<?php page_cta(); ?>

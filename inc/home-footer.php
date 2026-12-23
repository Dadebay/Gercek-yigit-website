 </main>
 <footer class="h-footer" id="site-footer">
  <div class="h-shell">
   <div class="rd-footer-top">
    <div class="rd-footer-brand">
     <a class="h-brand" href="<?= $base_path ?>index.php" aria-label="<?= $he($site_title) ?>">
      <?php if ($logo_sm): ?><img src="<?= $he(site_media_url($logo_sm)) ?>" width="46" height="46" alt=""><?php endif; ?>
      <span>GERÇEK ÝIGIT<small><?= $he($home_copy['brand_line']) ?></small></span>
     </a>
     <p><?= $he($home_copy['footer_line']) ?></p>
    </div>
    <nav class="rd-footer-nav" aria-label="<?= $he($home_copy['company']) ?>"><h2><?= $he($home_copy['company']) ?></h2>
     <div class="rd-footer-links">
      <?php foreach (['about','gallery','news','contact'] as $footer_page): if (!(int)($menu_enabled[$footer_page] ?? 1)) continue; ?>
       <a href="<?= $base_path ?>index.php?page=<?= $footer_page ?>"><?= $he(t($footer_page === 'about' ? 'about_us' : $footer_page)) ?></a>
      <?php endforeach; ?>
     </div>
    </nav>
    <nav class="rd-footer-nav" aria-label="<?= $he($home_copy['expertise']) ?>"><h2><?= $he($home_copy['expertise']) ?></h2>
     <div class="rd-footer-links">
      <a href="<?= $base_path ?>index.php?page=agriculture"><?= $he($home_copy['agriculture']) ?></a>
      <?php if ((int)($menu_enabled['services'] ?? 1)): ?><a href="<?= $base_path ?>index.php?page=services"><?= $he(t('services')) ?></a><?php endif; ?>
     </div>
    </nav>
    <div class="rd-footer-contact"><h2><?= $he($home_copy['follow']) ?></h2>
     <a class="rd-footer-email" href="mailto:<?= $he($common_email) ?>"><span><?= $he($common_email) ?></span><?= huge_icon('arrow-up-right') ?></a>
     <?php if ($common_phone): ?><a href="tel:<?= $he(preg_replace('/[^+0-9]/', '', $common_phone)) ?>"><?= $he($common_phone) ?></a><?php endif; ?>
     <a class="rd-footer-location" href="https://maps.app.goo.gl/FZgbxQoPjz5ViL2X7" target="_blank" rel="noopener noreferrer"><span><?= $he(t('head_office')) ?></span><address>1/2, 2127 (G. Kuliyev) St.,<br>Nurly Gadam Building,<br>Ashgabat, Turkmenistan</address></a>
     <?php foreach (['Instagram'=>$social_instagram,'LinkedIn'=>$social_linkedin,'Facebook'=>$social_facebook] as $social_name=>$social_url): if (!filter_var($social_url, FILTER_VALIDATE_URL)) continue; ?><a href="<?= $he($social_url) ?>" target="_blank" rel="noopener noreferrer"><?= $social_name ?> <?= huge_icon('arrow-up-right') ?></a><?php endforeach; ?>
    </div>
   </div>
   <div class="h-footer-bottom"><span>© <?= date('Y') ?> <?= $he($site_title) ?> <span class="rd-footer-rights"><?= $he(t('all_rights_reserved')) ?></span></span><a href="#home-main"><?= $he($home_copy['back']) ?> <span class="rd-footer-up"><?= huge_icon('arrow-up') ?></span></a></div>
  </div>
 </footer>
 <?php require __DIR__ . '/media-dialog.php'; ?>
 <script src="<?= $base_path ?>js/pages.js?v=20261014" defer></script>
 <script src="<?= $base_path ?>js/home.js?v=20261223-srcset1" defer></script>
 <script type="speculationrules">{"prefetch":[{"where":{"and":[{"href_matches":"<?= $base_path ?>index.php\\?page=*"},{"not":{"selector_matches":"[href*='lang=']"}}]},"eagerness":"moderate"}]}</script>
</body>
</html>

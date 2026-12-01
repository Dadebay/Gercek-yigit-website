<dialog class="p-viewer" id="media-viewer" aria-labelledby="viewer-title">
 <div class="p-viewer-top"><span class="h-eyebrow" id="viewer-count" aria-live="polite"></span><button class="p-viewer-close" type="button" data-viewer-close aria-label="<?= e(t('close')) ?>"><?= huge_icon('close') ?></button></div>
 <div class="p-viewer-content"><div class="p-viewer-stage"><img id="viewer-image" alt=""><div class="p-viewer-arrows"><button type="button" data-viewer-prev aria-label="<?= e(t('previous')) ?>"><?= huge_icon('arrow-left') ?></button><button type="button" data-viewer-next aria-label="<?= e(t('next')) ?>"><?= huge_icon('arrow-right') ?></button></div></div><div class="p-viewer-caption"><h2 id="viewer-title"></h2><p id="viewer-description"></p></div></div>
</dialog>

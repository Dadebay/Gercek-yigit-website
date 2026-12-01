# Higgsfield için iki kısa video

Kareler `media/higgsfield-frames/` klasöründedir. Her çift aynı sahnenin başlangıç ve bitişidir; dosyaları **Frames** modunda ilgili alanlara yükleyin. Hesabınızda seçtiğiniz ücretsiz modelde Frames alanı kapalıysa yalnızca başlangıç karesini **References / Image-to-video** alanına yükleyip aynı komutu kullanın. Model ve ücretsiz haklar değişebildiği için son ekrandaki kredi bilgisini kontrol edin. Ses gerekmez.

## 1. Tekstil hattı

- Başlangıç: `media/higgsfield-frames/textile-start.png`
- Bitiş: `media/higgsfield-frames/textile-end.png`
- Ayar: 16:9, 5 saniye, mümkünse 1080p, ses kapalı, tek plan.

```text
Create one continuous 5-second photorealistic documentary shot using the uploaded start and end images as exact keyframes. The camera makes a smooth, slow dolly forward down the central aisle of the same clean cotton spinning hall. The white yarn bobbins rotate subtly and the threads remain physically plausible. Preserve the same machines, ceiling, skylights, windows, floor markings, daylight, perspective and colour. No cuts, zoom jumps, new equipment, rust, dirt, abandoned-factory look, workers, text, logos, dramatic effects, warping or object morphing. Natural industrial motion only. Silent. 16:9 landscape.
```

## 2. Tarladaki traktör

- Başlangıç: `media/higgsfield-frames/tractor-start.png`
- Bitiş: `media/higgsfield-frames/tractor-end.png`
- Ayar: 16:9, 5 saniye, mümkünse 1080p, ses kapalı, tek plan.

```text
Create one continuous 5-second photorealistic agricultural film shot using the uploaded start and end images as exact keyframes. Make a very slow camera dolly closer and slightly to the right of the SAME blue tractor. The tractor stays nearly stationary; a trace of natural dust moves behind the rear wheel. Keep the entire front hood, grille, headlights, front axle and both front wheels visible throughout. Preserve the exact same cab, tires, field rows, hills, sky, sunlight and mechanical geometry. No cuts, extra vehicles, changing wheel count, changing tractor design, logos, text, people, warping, CGI sheen or exaggerated motion. Silent. 16:9 landscape.
```

Bu traktör bir **temsili görseldir**; belirli bir DFAM modeli olarak etiketlenmemelidir. Tekstil hattı da gerçek fabrikanın fotoğrafı değildir. Gerçek şirket fotoğrafları sitede ayrı kaynak notlarıyla gösterilir.

## Sitede kullanma

Higgsfield’den MP4 dosyalarını indirdikten sonra yerel projede şunları çalıştırın:

```bash
./scripts/prepare-higgsfield-video.sh /indirilen/dokuma.mp4 textile
./scripts/prepare-higgsfield-video.sh /indirilen/traktor.mp4 tractor
```

Betik 1280 piksel genişlikte, 24 fps H.264 video üretir; ses verisini çıkarır ve MP4'ü hızlı başlangıç için düzenler. Sonuçlar `media/hero-textile.mp4` ve `media/hero-tractor.mp4` olur. Site bu dosyaları otomatik algılar. `preload="none"` kullanıldığı için ziyaretçi videoyu başlatmadan MP4 indirilmez; ilk ekranda 176–180 KB WebP posterler görünür.

# Machinery image generation — 28 November 2026

Method: built-in `image_gen` (reference-guided generation and targeted edits). Six selected originals are saved in `output/machinery-images/`; web images and small selector thumbnails are in `img/products/machinery-v2/`. Source files have been retained unchanged. These are generated product visualisations based on supplied references, not documentary photographs.

Website delivery: 1280 × 960 WebP (quality 86), 768 × 576 WebP cards (quality 84), plus 320 × 240 WebP thumbnails (quality 82). Card filenames append `-card` to the listed web image filenames. All catalogue containers use the image's 4:3 ratio to preserve the complete product without side padding or blur. Technical specifications were not changed.

## Shared generation prompt

```text
Use case: product-mockup, photorealistic-natural.
Asset type: agricultural machinery website catalogue photography, one standalone landscape photograph, 4:3 aspect ratio.
Primary request: Recreate the supplied product reference as a genuinely believable high-resolution commercial photograph with greatly improved clarity and natural materials. Treat the input as the authoritative product identity reference, not a stylistic inspiration. Preserve exact mechanical design, proportions, paint colours, cabin shape, grille, wheel arrangement, visible lamps, exhaust, steps and equipment count.
Scene/backdrop: a quiet, flat dry agricultural field with fine brown tilled soil, low muted tan hills far on the horizon, pale natural daylight sky. Keep the horizon in the upper third. No dramatic mountains or extra machinery.
Lighting/mood: soft late-morning daylight with gentle true-to-life shadows, neutral white balance, restrained colour, 50mm photography, realistic rubber treads, metal, glass and subtle paint texture. Clean well-maintained machine with only a little normal soil on tyres.
Composition/framing: full product, three-quarter front view, centrally composed. Entire vehicle or implement fits within the central 76% of image width and central 70% of height; generous real environment on all four sides so a 1.6:1 thumbnail crop still preserves every wheel, roof, exhaust and working part. Camera level and normal perspective, no extreme wide angle.
Constraints: photograph a SINGLE product. Do not alter its model identity or redesign its mechanics. No people, no inset panels, no collage, no borders. No big corner logos, no captions, no overlay text, no watermarks. Do not invent model lettering; tiny indistinct original manufacturer markings may remain unobtrusive. No blurred side padding or artificial vignette. Sharp coherent subject, naturally quieter background. No CGI, no glossy 3D render, no illustration, no theatrical sunset, no oversharpening, no rust, no floating parts.
```

## DF904E

Identity reference: `/Users/dadebay/Downloads/dfam/WhatsApp Image 2026-11-26 at 15.54.43 (3).jpeg`.

Final original: `output/machinery-images/df904e.png`.
Web image: `img/products/machinery-v2/df904e.webp`.
Thumbnail: `img/products/machinery-v2/df904e-thumb.webp`.

Specific product identity prompt (appended to shared prompt):

```text
Blue DF904E enclosed-cab four-wheel tractor. Match THIS reference's blue rounded bonnet, black front weight stack, silver wheels, front 4WD tyres and larger rear tyres. Remove only the promotional corner logos, use the vehicle as supplied.
```

## DF1804E

Identity reference: `/Users/dadebay/Downloads/dfam/WhatsApp Image 2026-11-26 at 15.54.44.jpeg`.

Final original: `output/machinery-images/df1804e.png`.
Web image: `img/products/machinery-v2/df1804e.webp`.
Thumbnail: `img/products/machinery-v2/df1804e-thumb.webp`.

Specific product identity prompt (appended to shared prompt):

```text
Red DF1804E enclosed-cab four-wheel tractor. Preserve the red bonnet and roof, black front weight stack, silver wheel rims, heavy rear tyres and front driven tyres exactly as the reference. Remove promotional corner logos.
Input roles: Image 1 is the authoritative product identity. Image 2 is LIGHTING, field backdrop, framing and photographic treatment only; do not copy its blue tractor. Keep the red product from Image 1. Match image 2's generous headroom and ground margin.
```

## C260-4

Identity reference: `/Users/dadebay/Downloads/dfam/WhatsApp Image 2026-11-26 at 15.54.46.jpeg`.

Final original: `output/machinery-images/c260-4.png`.
Web image: `img/products/machinery-v2/c260-4.webp`.
Thumbnail: `img/products/machinery-v2/c260-4-thumb.webp`.

Specific product identity prompt (appended to shared prompt):

```text
Blue C260-4 cotton picker with yellow pointed cotton row-divider noses. Preserve the exact number and spacing of picking units and noses shown in the reference, elevated curved glass cab at front, tall rectangular blue rear basket, yellow side tank and blue access ladder. Keep the complete header and upper basket inside the frame. Set on firm soil at the edge of a cotton field, with low white cotton plants far behind. Do not convert to a grain combine, no grain reel, no generic tractor.
Input roles: Image 1 is the authoritative PRODUCT reference. Image 2 is only the photographic style, ground, sky, daylight and framing reference. Do NOT include a tractor from image 2; render ONLY the product in image 1. Leave at least 15% of the image height as headroom above its tallest point and at least 15% below the lowest point.
```

## DF903H

Identity reference: `/Users/dadebay/Downloads/dfam/WhatsApp Image 2026-11-26 at 15.54.45 (1).jpeg`.

Final original: `output/machinery-images/df903h.png`.
Web image: `img/products/machinery-v2/df903h.webp`.
Thumbnail: `img/products/machinery-v2/df903h-thumb.webp`.

Specific product identity prompt (appended to shared prompt):

```text
Blue DF903H high-clearance row-crop tractor. CRITICAL: preserve its narrow paired front tyres mounted close together on the central front assembly as shown, NOT a conventional wide four-wheel front axle. Preserve the tall blue cab, large widely spaced rear tyres, rounded blue bonnet, vertical exhaust and air intake, black front weight bar and exposed red undercarriage. Its nose points toward the right in the reference; retain the same viewing direction. Do not modernize or replace with DF904E.
```

Final targeted edit:

```text
Use case: precise-object-edit. Edit Image 1 only for catalogue framing. Preserve EXACTLY the same blue DF903H tractor, its paired close-set front tyres, rear wheels, exhaust, roof, glass, bonnet, grille, lighting and viewpoint. Pull the camera BACK by 30% so the complete tractor occupies at most 68% of image height. Add natural continuous field around it, including at least 15% clear sky above the tallest exhaust and at least 15% clear ground below the tyres. Center the machine vertically within the 4:3 landscape composition. Image 2 is the style and generous margin reference only, never substitute its conventional four-wheel tractor. Same natural pale sky and flat brown field, sharp true photographic detail, no text overlays, no corner logos, no side blur, no borders, no artificial cutout edges.
```

## GÝDF160

Identity reference: `/Users/dadebay/Downloads/dfam/WhatsApp Image 2026-11-26 at 15.54.45 (3).jpeg`.

Final original: `output/machinery-images/gydf160.png`.
Web image: `img/products/machinery-v2/gydf160.webp`.
Thumbnail: `img/products/machinery-v2/gydf160-thumb.webp`.

Specific product identity prompt (appended to shared prompt):

```text
Red GÝDF160 four-wheel tractor, exactly the distinct red tractor in this input. Preserve its red cab roof, red sweeping bonnet, black grille with vertically arranged lights, black rectangular front weight block, chunky front tyres and larger rear tyres, grey/silver rims, enclosed black-framed cab and tall vertical intakes. Do not substitute another red model.
Input roles: Image 1 is the authoritative product identity. Image 2 is LIGHTING, field backdrop, framing and photographic treatment only; do not copy its blue tractor. Keep the red product from Image 1. Match image 2's generous headroom and ground margin.
```

## 1LF-445A

Identity reference: `/Users/dadebay/Developer/apps/projects/Gercek-yigit-website/img/products/1lf-445a-card.webp`.

Final original: `output/machinery-images/1lf-445a.png`.
Web image: `img/products/machinery-v2/1lf-445a.webp`.
Thumbnail: `img/products/machinery-v2/1lf-445a-thumb.webp`.

Specific product identity prompt (appended to shared prompt):

```text
Blue 1LF-445A hydraulic reversible plough, a tractor implement with NO tractor attached. Reconstruct clean realistic detail from the low-resolution video reference. Preserve its blue longitudinal steel main frame, FOUR mirrored pairs of curved reversible mouldboards (eight working mouldboards total), tall blue three-point mounting head with hydraulic ram and hoses, small black depth/support wheel, and support leg. Match the reference orientation with the hitch at right and the four working bodies extending left in depth. Render realistic polished steel wear faces and painted blue structural parts, clearly separate rather than melted metal. Remove the video's cyan cast, grid lines and bright animated light streaks completely. Full implement visible.
Input roles: Image 1 is the authoritative PRODUCT reference. Image 2 is only the photographic style, ground, sky, daylight and framing reference. Do NOT include a tractor from image 2; render ONLY the product in image 1. Leave at least 15% of the image height as headroom above its tallest point and at least 15% below the lowest point.
```

Final targeted edit:

```text
Use case: precise-object-edit. Image 1 is the edit target: the blue reversible plough photographed outdoors. Correct the MECHANICAL BODY COUNT ONLY. This specific model must have exactly FOUR reversible plough body stations: four large upper curved mouldboards and four matching lower curved mouldboards, eight mouldboards TOTAL, on four equally spaced bolted body standards along the main beam. The current image has five stations; REMOVE the extra complete station closest to the hitch on the right (the small narrow fifth upper/lower curved body immediately to the left of the vertical hydraulic mounting head). Keep exactly the remaining four complete pairs, reposition their four mounting standards to be evenly spaced on a correspondingly slightly shorter main beam. Do not add a fifth standard, fifth coulter or fifth mouldboard. Keep the hydraulic head, hoses, small depth wheel, blue paint, natural metal details and photographic field backdrop, daylight and landscape 4:3 framing unchanged. Image 2 is the original low-resolution model reference for the four-pair construction. Do not copy its cyan cast or video graphics. Entire implement and both hose ends fully visible with clear image margins. No tractor, no text, no logos, no collage, no 3D render.
```

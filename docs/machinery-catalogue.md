# Machinery catalogue source inventory

Reviewed 28 November 2026. All 20 original JPEGs in `/Users/dadebay/Downloads/dfam` were inspected, including collage and brochure variants. The machinery sequence in `gercek_yigit 88.mp4.mp4` supplied two additional product identities. Shared website data: `inc/machinery-catalogue.php`.

| Website model | Supplied source | Website card asset |
| --- | --- | --- |
| DF904E | `WhatsApp Image 2026-11-26 at 15.54.43 (3).jpeg`; brochure `.45 (2).jpeg` | `img/products/df904e-card.webp` (existing) |
| DF1804E | `WhatsApp Image 2026-11-26 at 15.54.44.jpeg`; brochure `.45.jpeg` | `img/products/df1804e-card.webp` (existing) |
| C260-4 | `WhatsApp Image 2026-11-26 at 15.54.44 (1).jpeg`; brochure `.44 (2).jpeg` | `img/products/c260-4-card.webp` (existing) |
| DF903H | `WhatsApp Image 2026-11-26 at 15.54.45 (1).jpeg`; brochure `.41 (3).jpeg` | `img/products/df903h-card.webp` |
| GÝDF160 | `WhatsApp Image 2026-11-26 at 15.54.45 (3).jpeg`; matching red tractor caption at approximately 69 seconds in `gercek_yigit 88.mp4.mp4` | `img/products/gydf160-card.webp` |
| 1LF-445A | Blue reversible plough at approximately 75–76 seconds in `gercek_yigit 88.mp4.mp4`; caption `GÝ1LF-445A` | `img/products/1lf-445a-card.webp` |

- Six distinct products: four tractors, one cotton picker and one reversible plough. Repeated brochure photographs and colour/layout variations are not counted as additional models.
- The video label `GÝDF1804E` refers to the existing DF1804E entry, not an additional tractor.
- GÝDF160 uses the supplied video name. No engine, horsepower or lift figures have been inferred from its model number or small hood lettering.
- The plough image is a crop of the supplied video, not a newly generated photograph. Crop from the frame at approximately 76 seconds: x=1030, y=345, width=510, height=390, encoded as WebP. Its original video graphics remain visible; a higher quality original product photograph would improve it.
- GÝDF160 and 1LF-445A are presented under the Gerçek Ýigit catalogue identity without asserting a manufacturer or adding unsupported specifications.
- Homepage cards, services selector and agriculture catalogue now use the same six records. New assets are local WebP files, loaded lazily in lists.

## Catalogue photography update

At the user's request, all six website product visuals were regenerated from the above identity references on 28 November 2026. The original supplied material and first-pass crops are retained. Active images are now in `img/products/machinery-v2/`, with full PNG exports in `output/machinery-images/`. Prompts, generation method and final paths are documented in `docs/machinery-image-prompts.md`. The plough's active website visual is now the generated four-pair reconstruction rather than the old cyan video crop.

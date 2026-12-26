# Plan

The finished Next.js design, rebuilt so its owner can change every word, price and photo in the WordPress editor. Built and tested on WordPress 7.2.

## Where things are
| Folder | What |
| --- | --- |
| `themes/fernhollow/` | The theme. GPL. No build step: the files are served as they are |
| `plugins/fernhollow-clinic/` | The appointment request form, page descriptions and sharing pictures |
| `demo/` | Photos, service data and `seed.php`, which fills a site. Not part of the theme. Also the notice in the Playground demo and the page before it |
| `scripts/serve.sh` | A fresh local site with everything in it, on port 9400 |
| `scripts/static.mjs`, `scripts/package.py` | The fast static copy and the ZIPs, written to `site/` |

## Templates
| Template | Used by |
| --- | --- |
| `page-designed` | Every page with its own layout. Header, the page's blocks, footer. No automatic title |
| `singular` | Plain pages and posts: title and text in a 680px column |
| `404` | Page not found |
| `index` | The fallback WordPress requires |

Parts: header, footer, and the menu on small screens (WordPress's own "navigation overlay" area). Each part is one line that loads a pattern, so its words can be translated.

## Patterns
- **Sections:** opening with lead photo, first visit steps, paying, services with prices, panel over a photo, hours and map, service row.
- **Whole pages:** home, services list, one service, team, new patients, visit, booking, privacy. They are offered when someone adds a page, so a ninth service is: new page, pick "One service page", type.

## What the owner can edit, and where
- **Words, photos, buttons, prices on a page:** open the page and click on them.
- **Prices and opening hours:** one synced pattern per price, and one for the week's hours. Change one once and every page follows. The text under "Cost" no longer repeats the number.
- **A service's line in the lists:** one synced pattern per service, with its price inside.
- **Steps and hours:** an ordinary list and table with a named style. A new step numbers itself; "Today" finds the right row by the site's time zone.
- **Header, menu, footer, page not found:** Appearance, Editor.
- **Colours, type, spacing:** Styles. Only the design's own values are offered.
- **Not editable without code:** the drawn fern, the icons and the map pin. The fern can be switched off per photo (Styles panel).

## Where WordPress's defaults forced a difference
1. **Headline sizes glide** between 390 and 768px instead of jumping at 768px. Same sizes as the original at 390 and below, and at 768 and above. Section spacing does the same between 768 and 1024px.
2. **The menu** turns into a row at 600px in WordPress. The design needs 1024px, so the stylesheet moves it.
3. **Stand-in fonts** use `local()`, which theme.json can't express. They are in `style.css`.
4. **Grids that change with the window** and overlapping sections are in `style.css`: the block settings have no 12-column layout with these widths.
5. **Service rows are headings, not list items.** The whole row is still one link. On phones the price sits under the name, so the name never ends on a lone word.
6. **The map** is a PNG, because WordPress refuses SVG uploads. Street names, credit and pin are laid over it.

## Photos
They are not in the theme: WordPress.org lists unsplash.com as not compatible with the GPL. The theme ships one drawn placeholder. The photos sit in `demo/photos/` under their own licence, and `seed.php` puts them in the media library. Fonts (SIL OFL) and icons (MIT) may ship in the theme, with their licence files.

## The fast copy
- **Files keep a code from their contents in their name,** so browsers may keep them for a year. Pages are checked again on every visit.
- **The security policy** allows scripts by their code only. Styles written into the page are allowed, because WordPress puts each block's styles there.
- **The Playground demo** is one ZIP with its blueprint, the theme, the plugin and the content inside. Only that folder may be loaded by other sites. The link asks Playground for a temporary site.

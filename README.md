# Fernhollow Dental on WordPress

The website of a small dental clinic, built as a custom WordPress block theme with one small plugin. The owner can change the words, prices and photos in the ordinary WordPress editor. There is no page builder and no build step.

This is a demo. The clinic and everyone in it are made up.

- **Look at the site:** [fernhollow-wordpress.vercel.app](https://fernhollow-wordpress.vercel.app). A fast copy, without WordPress behind it.
- **Try the real WordPress:** [open it in WordPress Playground](https://playground.wordpress.net/?storage=temp&blueprint-url=https%3A%2F%2Ffernhollow-wordpress.vercel.app%2Fplayground%2Ffernhollow-demo.zip). It runs in your browser and you are logged in from the start. Everything you change disappears when you close or reload the tab. [What to try there](https://fernhollow-wordpress.vercel.app/try-wordpress/).

![The home page on a computer: a large headline beside a photo of a sunlit wall with a drawn fern](docs/images/home.jpg)

![A service's page in the WordPress editor, with a photo selected and its toolbar open](docs/images/editor.jpg)

The design was first built in Next.js: [the original](https://fernhollow-dental-demo.vercel.app).

## Change something
These steps are for the finished site, as in the Playground demo.

**A price.** Go to Appearance, Editor, Patterns, search for "Price" and open the service, such as "Price: Crowns". Type the new number and save. Every page that shows the price follows. The opening hours work the same way, under "Opening hours".

**A photo.** Open the page in the editor, click the photo and choose Replace. Save.

**Words.** Open the page in the editor, click on the words and type. Save.

| Also | Where |
| --- | --- |
| Header, menu, footer | Appearance, Editor |
| Colours and type | Appearance, Editor, Styles |
| Notes around the request form | The form's block settings |
| A page's description and sharing picture | The page's excerpt and featured image |

The phone number and the address are typed in more than one place: header, menu, footer and several pages. When they change, search for them.

## Install it
You need WordPress 7.2. The code is written for PHP 7.4 and newer, and tested on 8.3.

1. Download [fernhollow.zip](site/playground/fernhollow.zip) and [fernhollow-clinic.zip](site/playground/fernhollow-clinic.zip).
2. **Theme:** Appearance, Themes, Add New Theme, Upload Theme. Choose `fernhollow.zip`, install and activate.
3. **Plugin:** Plugins, Add Plugin, Upload Plugin. Choose `fernhollow-clinic.zip`, install and activate.
4. Add a page and pick one of the designs under "Fernhollow: whole pages".

The ZIPs hold no photos and no finished pages, and there a price is plain text on each page. The Playground demo has the photos, the pages and the shared prices.

## The request form
Requests are saved in WordPress under "Requests", with a status, for administrators and editors. A request is deleted after 30 days.

Every send needs a valid nonce, input is checked on the server, and a hidden field catches simple bots. One visitor can send 5 requests in 10 minutes and 20 a day. More in the plugin's [readme.txt](plugins/fernhollow-clinic/readme.txt).

## Limits
- **No email is sent.** Someone has to look under "Requests".
- **Deleting needs a visit.** The first visit after the 30 days does it. A site nobody opens needs a server cron job on `wp-cron.php`.
- **All visitors together can send 200 requests a day.** After that the form asks people to call.
- **In the fast copy the form is switched off,** and the page says so.
- **English only.** The theme's own words can be translated, but no translation is included.
- **Tested** on WordPress 7.2 with PHP 8.3, in Chromium at widths from 320 to 1440 pixels. Not tested with other plugins or on a live server.

## Checks
| Check | Result |
| --- | --- |
| Theme Check 20260901 | Passed: no errors, no warnings |
| Plugin Check 2.2.0 | No errors, no warnings |
| Lighthouse, 17 pages of the fast copy, phone and desktop, run locally | 100 in every category |
| axe, the same pages and the page for wrong addresses, 390 and 1440 pixels | Nothing found |

## Work on it
You need Node.js 24 or newer and pnpm.

```sh
pnpm install
scripts/serve.sh
```

Open http://127.0.0.1:9400. To edit, go to `/wp-admin/` and log in as `admin` with the password `password`. Every start is a fresh site. The server listens on every network address of your computer, so keep it off public networks.

| Folder | What |
| --- | --- |
| `themes/fernhollow/` | The theme |
| `plugins/fernhollow-clinic/` | The request form, page descriptions and sharing pictures |
| `demo/` | Photos, service data and the script that fills a site |
| `site/` | The fast copy and the ZIPs, ready to be served |
| `docs/PLAN.md` | How it is built, and why |

After a change, make the fast copy and the ZIPs again while the server runs:

```sh
SITE_URL=https://fernhollow-wordpress.vercel.app node scripts/static.mjs
python3 scripts/package.py
node scripts/check-site.mjs
```

## Licences
The code is free software under the [GNU General Public License](LICENSE), version 2 or later (GPL-2.0-or-later). These parts keep their own licences:

| What | Where | Licence |
| --- | --- | --- |
| Photos | `demo/photos/*.jpg`, their copies in `site/assets/` and in `fernhollow-demo.zip` | [Unsplash License](https://unsplash.com/license). Photographers are listed in [demo/content.json](demo/content.json) and on the [Photo credits](https://fernhollow-wordpress.vercel.app/credits/) page |
| Map | `demo/photos/map-leslieville.png` and its copies | © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright), Open Database License |
| Young Serif, Atkinson Hyperlegible Next | `themes/fernhollow/assets/fonts/` | SIL Open Font License 1.1 |
| Phosphor Icons | `assets/icons/` in the theme and the plugin | MIT |

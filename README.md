# Opening Hours Block

A WordPress block that shows weekly opening hours and whether the business is open right now.

![The block on a page](screenshot.png)

## Features

- Edit hours directly in the block editor
- "Open now" or "Closed now" status, using the site's own timezone
- Handles hours that run past midnight, such as 18:00 to 02:00
- Follows the site's time format and language, and marks today's row
- Rendered on the server, with no JavaScript on the public page

## Install

Needs WordPress 6.5+ and PHP 7.4+. Building needs Node.js 20 or newer.

```bash
cd wp-content/plugins
git clone https://github.com/junejonaeem/opening-hours-block.git
cd opening-hours-block
npm install
npm run build
```

Activate **Opening Hours Block** in WordPress, then add the **Opening Hours** block to a page.

## Page caching

The status is worked out when the page is built. If the site uses full-page caching, the status can be out of date until the cache refreshes. Use a short cache time for that page, or turn the status off in the block settings.

## How it is built

- `src/edit.js`: the editor interface (React)
- `src/render.php`: the public markup
- `includes/class-opening-hours.php`: the time rules, with no WordPress calls so they are easy to test

## Tests

```bash
npm test
npm run test:php
npm run lint:js
```

## License

GPL-2.0-or-later

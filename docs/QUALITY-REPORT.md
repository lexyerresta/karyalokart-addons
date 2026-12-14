# Quality report: Karyalokart Addons 1.0.0 (release candidate)

Date: 2026-12-14. Environment: Docker, `wordpress:6-php8.3-apache` (PHP 8.3), MariaDB 11.
Test harness: `tests/wp-checks.php` (server), `tests/e2e/` (Playwright, fixtures, compose file).

## PRD Section 10.2 table

| Check | Result | Evidence / Notes |
| --- | --- | --- |
| PHP syntax | PASS | `php -l` on every PHP file, PHP 7.4.33 and 8.3: 0 errors |
| Plugin activation | PASS | Installed from the built ZIP with `wp plugin install --activate` on WP 6.9.4 and 7.2; `debug.log` empty |
| Elementor dependency | PASS | Activation refused without Elementor (`Requires Plugins`). Elementor removed after activation: front end HTTP 200, admin notice shown, no PHP notice after fixing early translation loading |
| Widget rendering | PASS | All six render on the front end and in the Elementor editor preview (Elementor 3.20.0 and 4.4.3); empty widgets show an editor-only hint and nothing on the live page |
| Responsive | PASS | 360, 390, 768, 1024, 1440 px: no horizontal overflow, no element outside the viewport, widget wrappers hug content, tour images keep 3:2. Hello Elementor and Twenty Twenty-Five |
| Accessibility | PASS (automated + scripted) | Keyboard: lightbox opens with Enter, focus on Close, arrows move, Tab stays in dialog, Escape closes, focus returns to the opener; accordion opens/closes with Enter/Space with a visible focus ring; tap targets >= 44 px; reduced motion removes transitions; plugin-set colors checked with the antislop contrast script. Not done: screen reader session (NVDA/VoiceOver) |
| Security review | PASS | Output escaped at render; `javascript:` link rejected (button hidden); `<script>` in itinerary text stripped by `wp_kses_post`; bad nonce on settings returns 403 and leaves the option unchanged; Editor role gets 403 on the settings page; unknown slugs dropped by the sanitizer; no public endpoints |
| Asset loading | PASS | Per page only `kla-common` plus the widget's own CSS; the only JS (`kla-destination-gallery`, deferred) loads only on gallery pages; a disabled widget loads no assets and does not render (after an Elementor element-cache fix) |
| Antislop Delivery Gate | PASS | Full report below |

Counts from the final run (WP 7.2, Elementor 4.4.3): 33 server checks, 164 browser checks, 17 admin/editor checks, 0 failures. Twenty Twenty-Five: 164/164. Elementor 3.20.0: 33 + 164, 0 failures.

## Defects found and fixed during testing

1. `container-type: inline-size` made Elementor flex containers size the widget wrapper to 1559 px for a 464 px card. Replaced container queries with flex-wrap layouts; added a "wrapper hugs content" check.
2. Disabled widgets still rendered: the widgets declare static content, so Elementor served cached HTML. The cache is now cleared when the widget list changes and on deactivation.
3. Translations were triggered before `init` when Elementor was missing (PHP notice since WP 6.7). Checks are now boolean before `init`; messages are translated when the notice prints.
4. Lightbox caption was dark-on-dark and buttons turned pink on focus under Hello Elementor's button styles. Selectors hardened.
5. In equal-height grids a tour image could shrink below 3:2. Media is now `flex: none`.

## Editor panel marker

A "KL" mark on the six widget cards in the Elementor panel (`assets/css/editor.css`, enqueued on
`elementor/editor/after_enqueue_styles` only). Verified: present on exactly the six `kla-*` cards,
absent from other widgets, stylesheet not loaded on the front end, #515962 on #FFFFFF is 7.11:1,
hidden from assistive technology via `content: "KL" / ""`.

## Known limitations

See `readme.txt`. Untested: WordPress below 6.9.4, running on PHP 7.4 (syntax check only), Elementor between 3.20.0 and 4.4.3, real screen readers, real phones (only emulated viewports), RTL languages.

## Antislop Delivery Gate (full)

antislop 4.1.1, mode `during` (session override). Design Read: widget toolkit inside other people's themes, Contemporary Editorial, ENERGY 2 / RHYTHM 2 / MOTION 1 (`DESIGN.md`).

**Block 1: Hard Gate (all must be "no")**

- R-02 no: 0 em dashes in shipped code, readme, docs (grep).
- R-03 no: overflow, clipping and tap-target checks pass at all five widths.
- R-17 no: no numbers shown unless the editor types them.
- R-18 no: no testimonials.
- R-23 no: no logo, avatar or sample content created; the test fixtures stay in the test harness and are labelled "Test".
- R-24 no: the plugin adds no navigation.
- R-25 no: plugin-set colors measured: #FFF on #075E54 7.67:1, on #054A42 10.17:1, on #111 18.88:1. Everything else inherits the theme text color.
- R-26 no: buttons render only with a valid link; WhatsApp only with a valid number; lightbox buttons all act.
- R-27 no: empty state = editor hint (live page renders nothing); lightbox has loading and error states (error tested with a broken image). No remote data, so no other loading state.
- R-28 no: readme FAQ answers three product-specific questions only.
- R-32 no: keyboard flows scripted and passing; no `outline: none`.
- R-33 no: no patch scripts.
- R-34 no: no theme toggle shipped.
- R-35 no: run and clicked through, see above. Click-through: Tour CTA -> /sample-page/; external tour CTA -> new tab with sr note; `javascript:` CTA -> not rendered; gallery link -> viewer opens, Next/Previous/Close act, Escape closes; accordion summary -> toggles; WhatsApp -> `https://wa.me/62812...?text=...`; settings checkbox + Save -> stored, widget removed from panel and page.
- R-36 no: no claims; readme states only tested versions.
- R-37 no: built from `DESIGN.md`.
- R-38 no: no fabricated content.
- R-39 no: `cursor: pointer` on buttons, summary and links; native `a`, `button`, `details`; accessible names (sr-only suffixes, dialog `aria-label`); hover differs by underline and fill, not color alone; reduced motion respected.
- R-40 no: images come from `wp_get_attachment_image` with width/height, frames reserve space with `aspect-ratio`; the single script is deferred in the footer; no performance numbers claimed.

**Block 2: Purpose-Gate (all must be "no")**

- R-01 no: no gradients or glow.
- R-04 no: the only icons are the WhatsApp mark (names the destination app) and check/dash marks (included vs not included).
- R-06 no: no font is set; type inherits the theme. No tracked uppercase.
- R-07 no: no background patterns.
- R-08 no: no arrows on buttons.
- R-09 no: the only label is the editor-typed highlight label, plain text.
- R-10 no: no glass.
- R-12 no: shadow is an opt-in control, off by default.
- R-13 no: no glow.
- R-14 no: grid breaks rhythm with an optional featured first tour; pricing highlight uses border weight.
- R-19 no: motion is limited to 0.15 s color transitions on hover, matching MOTION 1.
- R-22 no: no illustrations.

**Block 3: Liveliness (all must be "yes")**

- Dials set: yes (`DESIGN.md`).
- Output matches dials: yes; calm, typographic, hover-only motion.
- Focal point: yes; the price in tour and plan widgets, the photo in the gallery.
- Structural whitespace: yes; 0.5 / 1 / 1.5 em scale, larger grid row gaps.
- One deliberate accent: yes; typographic (price weight), plus the WhatsApp fill.
- Identity motif: yes; the ledger line (hairline above price, itinerary spine, plan rules) and the middle-dot meta line.
- Design Read declared: yes.

**Block 4: Craftsmanship and Quality Locks (all must be "no")**

- C-1 to C-5 no: each choice is reasoned in `DESIGN.md`; no dead controls; no template sections; states tested; no fabricated claims.
- R-05 no: one plan per widget, no forced three columns; itinerary has three distinct presentations.
- R-11 no: 2 px button radius, square photos, no pills.
- R-15 no: default labels "View tour", "Choose this package", "Chat with us on WhatsApp", all editable.
- R-16 no: buzzword grep returned 0.
- R-20 no: identity from the ledger line and price typography.
- R-21 no: no forced dark mode; the lightbox is dark for photo viewing (reason in CSS).
- R-29 no: the plugin adds two colors at most (WhatsApp green, lightbox black).
- R-30 no: not modelled on another product.
- R-31 no: reasons recorded in `DESIGN.md` and in short CSS comments.

Result: **PASS**, no open FAIL items.

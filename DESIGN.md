# DESIGN.md: Karyalokart Addons for Elementor

Source: Section 7 of `KARYALOKART_ADDONS_PRD.md`. This file is the visual direction for every
widget and for the admin screen. Antislop is the filter applied on top of it.

## Design Read

Reading this as: a widget toolkit dropped into other people's WordPress themes, for travel and
small-business sites, in a Contemporary Editorial language, dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

- ENERGY 2: confident type hierarchy and photography carry the page; nothing shouts.
- RHYTHM 2: consistent spacing system with deliberate breaks (a featured first tour, a lead image
  in the gallery, a heavier rule on a highlighted plan).
- MOTION 1: hover and focus states only. No entrance animations, no loops.

## Identity

The widgets live inside someone else's brand, so identity comes from **structure and typography**,
not from a palette.

- **Inherit first.** Font family, text color and background come from the theme and Elementor
  Global Fonts/Colors. The plugin ships no fonts and no brand color.
- **Identity motif: the ledger line.** A 1px hairline rule in the inherited text color (25% mix)
  separates "what it is" from "what it costs / what to do". It appears above the price row of a
  tour, as the day spine of the itinerary, and between features of a plan.
- **Meta line.** Location and duration are set as one run of text separated by a middle dot
  (`Ubud · 5 days`), not as rows of icons.
- **Prices are the focal point** of tour and pricing widgets: larger size, heavier weight,
  tabular figures, currency set smaller beside the number.

## Color

- Default: `currentColor` everywhere. Text, rules, outline buttons and focus rings all derive from
  the inherited text color, so contrast matches whatever the theme already passes.
- Hairlines: `color-mix(in srgb, currentColor 25%, transparent)`. Decorative separators only;
  they never carry meaning on their own.
- Accent: one, and typographic by default (the price). Color accents are the site owner's choice
  through Style controls, which accept Elementor Global Colors.
- Exception, WhatsApp CTA: default fill `#075E54` with `#FFFFFF` text (contrast checked, see
  report). Reason: it names the destination app at a glance. Fully overridable.

## Typography

- No font family is set. Sizes are set in `em` relative to the inherited body size so the widgets
  scale with the theme.
- Scale used by the CSS fallbacks: meta `0.875em`, body `1em`, card title `1.375em`,
  price `1.75em`, plan price `2.5em`, itinerary day numeral `2em`.
- No uppercase tracking labels. Labels are sentence case, set by weight, not by letter-spacing.
- Prices use `font-variant-numeric: tabular-nums lining-nums` so columns of prices line up.

## Shape, surface, elevation

- Photographs: square corners by default (editorial print reference). Radius is a Style control.
- Buttons: 2px radius, 1px border. Not pills.
- Cards: no border, no background, no shadow by default. Whitespace and the ledger line group
  content. Shadow exists as an opt-in Style control, off by default.
- No gradients, glass, glow, grids or textures.

## Composition per widget

| Widget | Composition | Reason |
| --- | --- | --- |
| Tour Card | Image on top (or beside, on wide containers), label, meta line, title, description, ledger line, price + action row | Scanning order a traveller uses: where, how long, what, how much |
| Tour Grid | Catalogue grid; optional featured first tour spanning the row in side-by-side layout | Breaks the identical-card rhythm with an editor decision, not decoration |
| Tour Itinerary | Timeline (numeral + spine), stacked sections, or native accordion | Progression is carried by numerals and order, never by color |
| Destination Gallery | Uniform grid or lead image (first image spans two columns and two rows); captions below images | Photography first, no overlays |
| Pricing Table | One plan per widget; price block, ledger line, inclusion list with text + mark for included/not included | Comparison happens across columns; each plan reads top to bottom |
| WhatsApp CTA | A single solid button with the WhatsApp mark and a specific label | A conversion action, placed by the editor, never floating |
| Trip Facts | Description list in columns, each fact opened by a hairline; small bold label over the value | Facts scan like a ledger; empty facts never leave gaps |
| Inclusions / Exclusions | Two lists side by side (wrap under 16rem), check and dash marks, hairline rows | Same marks as Pricing Table, so the meaning carries across widgets |
| Best Time to Visit | Twelve cells; rating as pattern (solid, hatched, outlined) in one color, named in text for screen readers, plus a key | Color-blind safe and printable; one color keeps it inside any theme |
| Route Stops | Numbered square markers joined by a hairline; leg text under each stop | Order and distance carried by numerals and text, not a map |
| Departure Dates | Plain table with hairline rows; on phones each date becomes a block with column names above values | Dates are compared down a column; no countdowns or scarcity badges |
| Packing Checklist | Square checkboxes on hairline rows, grouped by fieldset; clear button | Native form controls: keyboard and screen readers work without script |
| Image Comparison | Second photo cut at a divider over the first; round handle with two chevrons | The photos are the content; the handle is the only chrome |
| FAQ Accordion | Native details/summary, hairline rows, plus/minus | Same pattern as the itinerary accordion |

## Panel icons

Fourteen line icons on a 24px grid, 1.5 stroke, square caps and mitered joins, each standing on
the same baseline rule (the ledger line). Drawn as CSS masks so they follow the Elementor panel's
text color in light and dark mode. Editor only. Sources: `tools/icons/*.svg`, built into
`assets/css/editor.css` by `tools/build-icons.py`.

## Spacing

Base unit `0.5em`. Inside components: `0.5em` (tight pairs), `1em` (groups), `1.5em` (sections
of a component). Grid gaps default to `2em` columns / `2.5em` rows so rows read as a catalogue.

## Responsive

- Side-by-side compositions use flex-wrap with a minimum text width (20rem for a tour card, 22rem
  for itinerary details), so they stack by the width they are given inside an Elementor column,
  not by the viewport alone. Container queries were tried and dropped: `container-type` makes
  Elementor flex containers miscalculate the widget height.
- Grid columns are responsive controls (desktop 3, tablet 2, mobile 1 by default).
- Tap targets: buttons are at least 44px tall.
- Checked at 360, 390, 768, 1024 and 1440px.

## Interaction

- Hover: buttons gain a 8% tint of their own color; links underline.
- Focus: `2px solid currentColor` outline with `3px` offset on `:focus-visible`. Never removed.
- Accordion: native `<details>/<summary>` for built-in keyboard and state support.
- Lightbox: native `<dialog>`; Escape closes, arrows move, focus returns to the opened image.
- `prefers-reduced-motion: reduce` removes the only transitions (color/background on hover).

## Copy

- Plain, specific labels. No em dashes. No buzzwords.
- No invented content: no sample tours, prices, ratings, reviews, plan badges or online status.
  Empty widgets show an editor-only hint and render nothing on the live site.

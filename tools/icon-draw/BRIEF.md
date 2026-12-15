# Drawing brief for a Karyalokart icon set

You are drawing new icons for the Karyalokart icon library (a free WordPress/Elementor plugin for travel and
small-business sites in Indonesia). Every icon is drawn from scratch for this project.

## Hard rules
- **Draw it yourself.** Never reproduce path data from Lucide, Tabler, Feather, Heroicons, Phosphor, Material,
  Font Awesome or any other icon set, even from memory. If a path comes to mind "ready made", draw it differently.
- **No brand logos, no flags, no religious symbols as standalone marks, no text or letters** (except where the icon
  is about text, like a font or heading icon, drawn as strokes). Buildings of worship as generic architecture are fine.
- **No real people, no specific named landmarks.** Generic objects only.
- Only write your own file `tools/icon-draw/set_<key>.py`. Do not edit any other file in the repo.

## Format
`tools/icon-draw/set_<key>.py` defines one dict:
```python
SET = {
    "food": {
        "satay": '<path d="..."/><path d="..."/>',
    },
}
```
- Body = inner SVG markup. It is wrapped in `<g fill="none" stroke="currentColor" stroke-width="2"
  stroke-linecap="round" stroke-linejoin="round">` on a `0 0 24 24` viewBox.
- Use `<path>`, `<circle>`, `<rect>`, `<ellipse>`, `<line>`, `<polyline>`. Double quotes for attributes, never `'`.
- Dots: `M8 14h.01` (a round dot from the cap). Avoid fills; a small `fill="currentColor"` dot is allowed but rare.
- Helper functions inside your file are fine (Python), as long as SET ends up as plain strings.
- Names: lowercase English kebab-case, specific and searchable (`rice-cooker`, not `cooker2`). People search by
  name in Elementor, so pick the word a user would type.
- Groups allowed: travel, business, shopping, food, nature, weather, animals, property, health, education, people,
  communication, devices, media, files, charts, text, layout, arrows, shapes, interface, sports, tools, code.

## Style (match the existing icons)
Read `tools/icon-draw/core.py` and `tools/icon-draw/extra.py` first to see the look: simple, clean, geometric,
friendly but professional, like modern UI icon sets.
- Live area 2..22 (keep everything inside 1..23). Most icons fill about 18x18.
- 2px stroke, so keep parallel strokes at least 3.5 units apart (centre to centre) and avoid details smaller than
  ~2 units. Fewer strokes beat more strokes: every icon must still read at 16px.
- Use whole and half coordinates where you can (5, 5.5), one decimal at most. Corners usually rounded (rx 1.5-2).
- Optical balance: centre the shape; round shapes can be slightly bigger than square ones.
- Consistency inside a family (all your vehicles share wheel size, all your buildings share a ground line at y=21).

## Process
1. Plan the full name list for your theme first (the target count is in your task). Skip names that already exist:
   the current names are in `tools/icon-library/groups.json`; other set_*.py files may exist too.
2. Draw in batches of ~40. After each batch run:
   `python tools/icon-draw/preview.py tools/icon-draw/set_<key>.py <your scratch dir>/sheets`
   It prints rule problems (fix all of them) and writes PNG sheets (36px plus 16px and 24px). **Open every sheet
   with the Read tool and look at every icon.** Redraw anything that is unclear, lopsided, cramped at 16px,
   clipped, or does not look like its name. Delete an icon you cannot make good; quality beats count.
3. Finish with a final full check run with no problems.

## Report back (short)
Final count per group, the names you deleted or are unsure about, and anything you noticed that the lead should
know. Do not paste the icon markup.

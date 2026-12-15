# Home, property, appliances, tools and local services. Drawn for Karyalokart on a 24 grid, 2px round stroke.
# Buildings share a ground line at y=21.
import math


def rot(deg, inner, cx=12, cy=12):
    return f'<g transform="rotate({deg} {cx} {cy})">{inner}</g>'


def p(d):
    return f'<path d="{d}"/>'


GROUND = "M2.5 21h19"


def gear(cx, cy, ro, ri, n, phase=0):
    pts = []
    for i in range(n):
        a = phase + i * 360 / n
        for r, da in ((ri, -0.3), (ro, -0.17), (ro, 0.17), (ri, 0.3)):
            t = math.radians(a + da * 360 / n)
            pts.append(f"{cx + r * math.cos(t):.1f} {cy + r * math.sin(t):.1f}")
    return '<path d="M' + "L".join(pts) + 'z"/>'

PROPERTY = {
    # buildings
    "townhouse": p("M2.5 11.5 8 6l4 4 4-4 5.5 5.5M4 10v11M20 10v11M12 10v11" + GROUND
                   + "M6.5 21v-3.5h3V21M14.5 21v-3.5h3V21M8 13.5h.01M16 13.5h.01"),
    "villa": p("M2.5 10.5 6.5 5h11l4 5.5zM4.5 10.5V21M19.5 10.5V21" + GROUND
               + "M10 21v-5h4v5M7.5 14.5h.01M16.5 14.5h.01"),
    "apartment": p("M3.5 21V8.5a1 1 0 0 1 1-1H11M11 21V4a1 1 0 0 1 1-1h7.5a1 1 0 0 1 1 1v17" + GROUND
                   + "M7 11h.01M7 14.5h.01M7 18h.01M14.5 7h.01M17 7h.01M14.5 10.5h.01M17 10.5h.01M14.5 14h.01"
                   "M17 14h.01M14 21v-3h3.5v3"),
    "cottage": p("M3 11.5 12 4l9 7.5M16.5 7.75V4.5H19v5.3M5 10v11M19 10v11" + GROUND
                 + "M7.5 21v-5h3.5v5M14 14.5h3v3h-3z"),
    "stilt-house": p("M3 10.5 12 4l9 6.5M5 9v7M19 9v7M3.5 16h17M6.5 16v5M17.5 16v5M12 16v5" + GROUND
                     + "M10.5 16v-3.5h3V16"),
    "for-sale-sign": p("M5 21V3M3 21h5M5 5h14M9 5v3M17 5v3") + '<rect x="7" y="8" width="12" height="7.5" rx="1.5"/>'
                     + p("M10 13.5 13 11l3 2.5"),
    "floor-plan": '<rect x="3" y="3" width="18" height="18" rx="1.5"/>' + p("M12 3v6M3 12h5.5M12 12h9M12 12v4.5"),
    "blueprint": p("M4.5 3a2 2 0 0 1 2 2v12.5h-2a2 2 0 0 0-2 2V5a2 2 0 0 1 2-2zM6.5 5H21v16H4.5a2 2 0 0 1-2-2")
                 + p("M10 9h7.5v8H10zM13.5 9v3.5"),
    "floor-area": p("M3 8V4a1 1 0 0 1 1-1h4M16 3h4a1 1 0 0 1 1 1v4M21 16v4a1 1 0 0 1-1 1h-4M8 21H4a1 1 0 0 1-1-1v-4"
                    "M8 16l8-8M11.5 8H16v4.5M8 11.5V16h4.5"),
    "land-plot": p("M2.5 20 6 14h15.5L18 20zM12.5 16.5s-4-3.2-4-6.5a4 4 0 0 1 8 0c0 3.3-4 6.5-4 6.5zM12.5 10h.01"),
    "balcony": p("M6 13V4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V13M12 3v10M3 13h18M3 21h18"
                 "M4.5 13v8M8.25 13v8M12 13v8M15.75 13v8M19.5 13v8"),
    "fireplace": p("M7 7V3h10v4M2.5 7h19M4 7v14M20 7v14" + GROUND
                   + "M7.5 21v-8a1.5 1.5 0 0 1 1.5-1.5h6a1.5 1.5 0 0 1 1.5 1.5v8"
                   "M12 19.5c-1.3 0-2.2-.9-2.2-2 0-1.3 1.3-2 2.2-3.5.9 1.5 2.2 2.2 2.2 3.5 0 1.1-.9 2-2.2 2z"),
    "gazebo": p("M2.5 10c4-1 7-3.5 9.5-6.5 2.5 3 5.5 5.5 9.5 6.5zM12 3.5V2M5 10v11M19 10v11M3 21h18M5 15.5h14M12 10v5.5"),
    "garage": p("M2.5 10 12 4l9.5 6M4.5 8.7V21M19.5 8.7V21" + GROUND + "M7.5 21v-8.5h9V21M7.5 16h9"),
    "carport": p("M2.5 8.5 12 4l9.5 4.5M4.5 7.5V21M19.5 7.5V21" + GROUND
                 + "M7.5 18.5V16l1.5-3h6l1.5 3v2.5zM9.5 18.5V21M14.5 18.5V21"),
    "garden-gate": p("M3.5 21V5M20.5 21V5M6.5 21V10.3c3.5-1.7 7.5-1.7 11 0V21M10 21V9.2M14 21V9.2M6.5 15.5h11"
                     + GROUND),
    # doors and windows
    "door-open": p("M6 21V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v17M3.5 21h17M6 3l7 2.5V21M10.5 12.5h.01"),
    "double-door": p("M4 21V4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v17" + GROUND + "M12 3v18M9.5 12.5h.01M14.5 12.5h.01"),
    "sliding-door": '<rect x="3" y="3" width="18" height="18" rx="1.5"/>' + p("M12 3v18M9 12H6M7.5 10.5 6 12l1.5 1.5M15 12h3M16.5 10.5 18 12l-1.5 1.5"),
    "window-open": '<rect x="7" y="3" width="10" height="18" rx="1"/>' + p("M7 3 3 5.5v13L7 21M17 3l4 2.5v13L17 21"),
    "arched-window": p("M5 21V10a7 7 0 0 1 14 0v11zM12 3v18M5 13h14M3 21h18"),
    "elevator": '<rect x="3.5" y="3" width="17" height="18" rx="2"/>' + p("M8.5 9v7M6.5 11l2-2 2 2M15.5 8v7M13.5 13l2 2 2-2"),
    "escalator": p("M2.5 20.5H7l9-12h5.5V4.5H15l-9 12H2.5z"),
    "key-card": '<rect x="4" y="5" width="16" height="14" rx="2" transform="rotate(-10 12 12)"/>'
                + p("M8.5 9.5h4M8 14h.01"),
    # safety and security
    "mailbox": p("M7 5h10a4 4 0 0 1 4 4v6H3V9a4 4 0 0 1 4-4zM7 5a4 4 0 0 1 4 4v6M12 15v6M9 21h6M15 11V8h2.5"),
    "doorbell": '<rect x="7" y="3" width="10" height="18" rx="3"/><circle cx="12" cy="14.5" r="2.5"/>' + p("M12 7.5h.01"),
    "intercom": '<rect x="5" y="2.5" width="14" height="19" rx="2"/>' + p("M9 7h6M9 10.5h6") + '<circle cx="12" cy="16" r="2"/>',
    "smart-lock": '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/>' + p("M10 7h.01M14 7h.01M10 10.5h.01M14 10.5h.01M10 14h.01M14 14h.01M10 18h4"),
    "door-handle": '<rect x="4" y="3" width="6" height="18" rx="3"/>' + p("M7 9h12a1.5 1.5 0 0 1 0 3H9.5M7 15.5v1.5"),
    "siren": p("M6 17v-5a6 6 0 0 1 12 0v5M4 17h16v4H4zM12 9a3 3 0 0 0-3 3M12 2.5V4M3.5 6l1.2 1M20.5 6l-1.2 1"),
    "fire-extinguisher": p("M7 21V11.5a3.5 3.5 0 0 1 7 0V21zM10.5 8V5M7.5 5h7.5c3 0 4.5 2 4.5 5v4M7 15h7"),
    "smoke-detector": p("M4 3.5h16V6a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM8 14c0 1.5 1.5 1.5 1.5 3S8 18.5 8 20M12 14c0 1.5 1.5 1.5 1.5 3S12 18.5 12 20M16 14c0 1.5 1.5 1.5 1.5 3S16 18.5 16 20"),
    # power and lighting
    "power-outlet": '<rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="12" cy="12" r="6"/>' + p("M9.5 12h.01M14.5 12h.01"),
    "light-switch": '<rect x="5" y="3" width="14" height="18" rx="2"/><rect x="9" y="7" width="6" height="10" rx="1.5"/>' + p("M9 12h6"),
    "electricity-meter": '<rect x="4.5" y="3" width="15" height="18" rx="2"/><rect x="7.5" y="6" width="9" height="4.5" rx="1"/>' + p("M12.5 13l-2 3h3l-2 3"),
    "tube-light": '<rect x="3.5" y="8" width="17" height="5" rx="2.5"/>' + p("M2 9.5v2M22 9.5v2M7 16.5v2.5M12 16.5V20M17 16.5v2.5"),
    "desk-lamp": p("M4.5 21h9M8.5 21l-3-7.5L11 8.5M11.5 6.5l2-2 6 6-2 2zM16 15l1.5 1.5"),
    "floor-lamp": p("M4 21h6M7 21V8a5 5 0 0 1 10 0v1M13.5 13l1.5-4h4l1.5 4z"),
    "wall-lamp": p("M4 7v10M4 15h6.5a2 2 0 0 0 2-2v-2M8.5 4h9l-2 7h-5z"),
    "pendant-lamp": p("M12 2.5V6M4.5 13.5a7.5 7.5 0 0 1 15 0zM10 16.5a2 2 0 0 0 4 0M12 20.5v.01"),
    "chandelier": p("M12 2.5V17M12 14c-4 0-7.5-1.5-7.5-5M12 14c4 0 7.5-1.5 7.5-5M12 14c-2 0-3.5-1-3.5-3.5M12 14c2 0 3.5-1 3.5-3.5M4.5 6v.01M8.5 7.5v.01M15.5 7.5v.01M19.5 6v.01M10.5 20h3"),
    "ceiling-fan": p("M12 2.5v4M3.5 8.5h5.5M15 8.5h5.5M3.5 8.5a1.5 1.5 0 0 0 0 3H9M20.5 8.5a1.5 1.5 0 0 1 0 3H15M10 13v1a2 2 0 0 0 4 0v-1")
                   + '<rect x="9" y="6.5" width="6" height="6.5" rx="2"/>',
    "standing-fan": '<circle cx="12" cy="9" r="6.5"/><circle cx="12" cy="9" r="1.5"/>' + p("M12 7.5V4M13.3 9.8l3 1.7M10.7 9.8l-3 1.7M12 15.5V21M7.5 21h9"),
    "heater": '<rect x="3" y="5" width="18" height="13" rx="2"/>' + p("M7.5 8.5v6M12 8.5v6M16.5 8.5v6M5.5 18v3M18.5 18v3"),
    "air-purifier": '<rect x="5.5" y="2.5" width="13" height="19" rx="3"/>' + p("M9 6.5h6M9 10h6M9 13.5h6") + p("M12 17.5h.01"),
    "thermostat": '<rect x="4" y="3" width="16" height="18" rx="3"/><circle cx="12" cy="11" r="4"/>' + p("M12 11l1.5-1.5M8.5 17.5h7"),
    # water and bathroom
    "water-heater": '<rect x="6" y="2.5" width="12" height="16.5" rx="3"/><circle cx="12" cy="7.5" r="2"/>'
                    + p("M9 19v2.5M15 19v2.5M12 16.5c-1.2 0-2-.8-2-1.8 0-1.2 1.2-1.8 2-3 .8 1.2 2 1.8 2 3 0 1-.8 1.8-2 1.8z"),
    "water-tower": '<ellipse cx="12" cy="5" rx="6" ry="2"/>' + p("M6 5v6a6 2 0 0 0 12 0V5M7.5 12.5 6.5 21M16.5 12.5l1 8.5M7 17h10"),
    "water-pump": '<rect x="2.5" y="10" width="9" height="7" rx="1.5"/><circle cx="16" cy="13.5" r="3.5"/>' + p("M7 10v7M16 10V4.5h4.5M4.5 20.5h14M5.5 17v3.5M16 17v3.5"),
    "faucet": p("M3 7v6M3 9.5h9a3 3 0 0 1 3 3V15M8 9.5v-3M5.5 6.5h5M15 19v1.5"),
    "toilet": '<rect x="4" y="3" width="5.5" height="9" rx="1"/>' + p("M4 12h16a6 6 0 0 1-6 6H9.5A5.5 5.5 0 0 1 4 12zM8.5 17.5 8 21h6l-.5-3"),
    "sink": p("M3 11h18v1a6 6 0 0 1-6 6H9a6 6 0 0 1-6-6zM12 11V6.5A1.5 1.5 0 0 1 13.5 5H16M10 18v3h4v-3"),
    "towel": p("M3 5.5h18M5.5 5.5v14.5h9V5.5M14.5 5.5H18v10h-3.5M5.5 16h9"),
    # furniture
    "single-bed": '<rect x="6" y="3" width="12" height="18" rx="1.5"/><rect x="8.5" y="5.5" width="7" height="3.5" rx="1"/>' + p("M6 11.5h12"),
    "double-bed": '<rect x="3" y="3" width="18" height="18" rx="1.5"/><rect x="5.5" y="5.5" width="5" height="3.5" rx="1"/><rect x="13.5" y="5.5" width="5" height="3.5" rx="1"/>' + p("M3 11.5h18"),
    "bunk-bed": p("M4 3v18M20 3v18M4 10.5h16M4 18.5h16M6.5 10.5V9a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v1.5M6.5 18.5V17a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v1.5"),
    "crib": p("M4 4v17M20 4v17M4 17h16M4 8h16M8 8v9M12 8v9M16 8v9"),
    "wardrobe": '<rect x="4" y="2.5" width="16" height="17" rx="1.5"/>' + p("M12 2.5v17M9.5 10v2.5M14.5 10v2.5M6.5 19.5v2M17.5 19.5v2"),
    "dresser": '<rect x="3" y="4" width="18" height="14" rx="1.5"/>' + p("M3 8.7h18M3 13.3h18M12 6.35h.01M12 11h.01M12 15.65h.01M5.5 18v2.5M18.5 18v2.5"),
    "nightstand": '<rect x="5" y="9" width="14" height="10" rx="1.5"/>' + p("M5 13.5h14M12 16.25h.01M7 19v2M17 19v2M9 9V6.5h6V9M10.5 3.5h3"),
    "mirror": '<ellipse cx="12" cy="10" rx="6" ry="7.5"/>' + p("M12 17.5V21M8.5 21h7M9.5 9.5a3 3 0 0 1 2-3"),
    "armchair": p("M6.5 11V6a3 3 0 0 1 3-3h5a3 3 0 0 1 3 3v5M3.5 13a2 2 0 0 1 4 0v2h9v-2a2 2 0 0 1 4 0v5a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM5.5 19v2M18.5 19v2"),
    "dining-table": '<circle cx="12" cy="12" r="5"/>' + p("M9 3.5h6M9 20.5h6M3.5 9v6M20.5 9v6"),
    "chair": p("M7 3v18M7 13h10v8M7 3h0"),
    "office-chair": '<rect x="7" y="2.5" width="10" height="8.5" rx="2"/>' + p("M5 13.5h14M12 13.5V18M6.5 20.5 12 18l5.5 2.5M5 13.5V11M19 13.5V11"),
    "stool": p("M5 5h14M8 5 5.5 21M16 5l2.5 16M7 14h10"),
    "desk": p("M2.5 9h19M4 9v12M20 9v12M13 9v8h7M15.5 13h2"),
    "tv-stand": '<rect x="4" y="3" width="16" height="10" rx="1.5"/><rect x="3" y="15.5" width="18" height="5.5" rx="1"/>' + p("M12 15.5V21"),
    "rug": '<rect x="5" y="4" width="14" height="16" rx="1"/>' + p("M12 8l4 4-4 4-4-4zM6.5 4V2M10 4V2M13.5 4V2M17 4V2M6.5 20v2M10 20v2M13.5 20v2M17 20v2"),
    "curtain": p("M2.5 3h19M4 3v18h3.5c0-6 1.5-8.5 3.5-10C9 9 8 6.5 8 3M20 3v18h-3.5c0-6-1.5-8.5-3.5-10 2-2 3-4.5 3-8"),
    "pillow": p("M5 4.5c4 1 10 1 14 0-1 4-1 11 0 15-4-1-10-1-14 0 1-4 1-11 0-15z"),
    "blanket": p("M3 17V7a3 3 0 0 1 3-3h13a2 2 0 0 1 2 2v7.5H6.5A3.5 3.5 0 0 0 3 17a3 3 0 0 0 3 3h15v-6.5"),
    "coat-rack": p("M12 3v18M8.5 21h7M12 6 8.5 4M12 6l3.5-2M12 10l-3 2M12 10l3 2"),
    "hanger": p("M10 5a2 2 0 1 1 2 2v1.5M12 8.5l-8.7 6.6a1 1 0 0 0 .6 1.9h16.2a1 1 0 0 0 .6-1.9z"),
    "picture-frame": p("M8 6l4-3.5L16 6") + '<rect x="3" y="6" width="18" height="15" rx="1"/>' + p("M6.5 18l4-4.5 3 3 2-2 2 3.5"),
    "vase": p("M9 3h6M10 3v3c-3 1.5-4 4.5-4 8 0 3 1.5 5.5 3 7h6c1.5-1.5 3-4 3-7 0-3.5-1-6.5-4-8V3"),
    "hanging-plant": p("M12 2.5 6.5 11M12 2.5l5.5 8.5M5 11h14l-1.5 5h-11zM8 16c0 2-1 3-2 4.5M12 16v4.5M16 16c0 2 1 3 2 4.5"),
    "flower-pot": '<rect x="4" y="5" width="16" height="4.5" rx="1"/>' + p("M5.5 9.5 7 21h10l1.5-11.5"),
    # laundry and cleaning
    "laundry-basket": p("M3 9h18M4.5 9l1.5 12h12l1.5-12M9 12.5v5M12 12.5v5M15 12.5v5M7 9c0-2.5 2-4.5 4.5-4.5 2 0 3.5 1 4 2.5"),
    "iron": p("M2.5 18 5 12.5A3 3 0 0 1 7.8 10.5H18a2 2 0 0 1 2 2V18zM9.5 10.5V7a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v3.5M7 15h.01"),
    "ironing-board": p("M4.5 7h12l4.5 1.5-4.5 1.5h-12a1.5 1.5 0 0 1 0-3zM7 10l9 11M16 10 7 21"),
    "clothes-line": p("M3 4v17M21 4v17M3 6.5h18M6.5 6.5v8h4v-8M14 6.5v6h4v-6"),
    "vacuum-cleaner": p("M3 20.5v-4a3 3 0 0 1 3-3h3a3 3 0 0 1 3 3v4zM9 13.5c0-4 2-6.5 5-6.5h2.5M16.5 3.5V18M13.5 20.5h6l-1-2.5h-4z"),
    "broom": rot(25, p("M12 2v11M8 13h8l2.5 8h-13zM10.5 17v4M13.5 17v4")),
    "mop": p("M12 2.5v11M7 13.5h10M7.5 13.5 6 21M10.5 13.5 10 21M13.5 13.5l.5 7.5M16.5 13.5l1.5 7.5"),
    "bucket": p("M4.5 8.5h15l-1.5 12.5H6zM4.5 8.5C4.5 3 19.5 3 19.5 8.5"),
    "dustpan": p("M3.5 20 5.5 10h10l2 10zM10.5 10V3.5M7 15h7"),
    "spray-bottle": p("M8 9h6l1.5 3v8a1 1 0 0 1-1 1h-7a1 1 0 0 1-1-1v-8zM9 9V5.5h5L17 7M9 5.5H6.5M19.5 5.5h.01M20.5 8.5h.01"),
    "sponge": '<rect x="3" y="8" width="18" height="10" rx="2.5"/>' + p("M3 12.5h18M7.5 15.25h.01M12 15.25h.01M16.5 15.25h.01"),
    "wheelie-bin": p("M5 7h14l-1.5 11h-11zM3.5 7l1-2.5h15l1 2.5M17 4.5V3") + '<circle cx="7.5" cy="19.5" r="1.5"/>',
    "pedal-bin": p("M6 10h12v9.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 19.5zM5 10a7 5 0 0 1 14 0zM12 4.5V3.5M8.5 21h3"),
    # kitchen and utilities
    "microwave": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><rect x="5.5" y="8" width="9" height="8" rx="1"/>' + p("M18 8.5v.01M18 12v.01M18 15.5v.01"),
    "gas-stove": '<rect x="2.5" y="10" width="19" height="7.5" rx="1.5"/>' + p("M4.5 10V7.5h6V10M13.5 10V7.5h6V10M7.5 4.5v.01M16.5 4.5v.01M5 17.5v2.5M19 17.5v2.5") + '<circle cx="7.5" cy="13.75" r="1.25"/><circle cx="16.5" cy="13.75" r="1.25"/>',
    "gas-cylinder": p("M6.5 9a3 3 0 0 1 3-3h5a3 3 0 0 1 3 3v10a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2zM8.5 6V3h7v3M6.5 12h11M6.5 16h11"),
    "toaster": p("M3.5 11a4 4 0 0 1 4-4h9a4 4 0 0 1 4 4v8a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM7.5 7V4a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v3M17 11.5v2.5M6 20v1.5M18 20v1.5"),
    "blender": p("M6 3h12l-2 11H8zM17.6 5.5h2v5.5h-2.6") + '<rect x="6.5" y="14" width="11" height="7" rx="1.5"/><circle cx="12" cy="17.5" r="1.25"/>',
    "range-hood": p("M9.5 2.5V9M14.5 2.5V9M4 14.5 9.5 9h5l5.5 5.5zM4 14.5v2h16v-2M9 20v.01M12 19.5v1.5M15 20v.01"),
    "dishwasher": '<rect x="4" y="2.5" width="16" height="19" rx="2"/>' + p("M4 7h16M7 4.75h.01M7.5 17v-3.5a2 2 0 0 1 4 0V17M12.5 17v-3.5a2 2 0 0 1 4 0V17M7 17h10"),
    "air-fryer": p("M6.5 3.5h11a1.5 1.5 0 0 1 1.5 1.5L18.5 20a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1L5 5a1.5 1.5 0 0 1 1.5-1.5zM5.3 12h13.4M10 15.5h4M10 7.5h4"),
    "toilet-paper": '<ellipse cx="12" cy="6" rx="7" ry="2.5"/>' + p("M5 6v12a7 2.5 0 0 0 14 0V6M12 6h.01"),
    "soap-dispenser": p("M7 11a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2zM10.5 9V6.5h3V9M12 6.5v-3H8.5"),
    "hammock": p("M3 4v17M21 4v17M3 8l3.5 3.5M21 8l-3.5 3.5M6.5 11.5h11M6.5 11.5c2.5 4 8.5 4 11 0"),
    "rocking-chair": p("M6 3l2 10h9M17 13v-4.5H8.9M9 13l-1 5M16 13l1 5M3.5 17.5c4 2.5 13 2.5 17 0"),
    "dog-house": p("M3 11 12 4l9 7M5 9.5V21M19 9.5V21" + GROUND + "M9 21v-3.5a3 3 0 0 1 6 0V21"),
    "house-cleaning": p("M3 13 9.5 7l6.5 6M5 11.5V21h9v-9.5M8 21v-4h3v4M18.5 2.5c.3 2 1 2.7 3 3-2 .3-2.7 1-3 3-.3-2-1-2.7-3-3 2-.3 2.7-1 3-3zM20 11.5v.01"),
    "boom-barrier": '<rect x="3" y="10" width="5" height="11" rx="1"/>' + p("M8 11h13a1.5 1.5 0 0 1 0 3H8M12.5 11v3M17 11v3M2 21h7"),
    "water-meter": '<circle cx="12" cy="12" r="6"/>' + p("M3 10h3.2M3 14h3.2M17.8 10H21M17.8 14H21M12 12l2.5-2.5M10 6V4h4v2"),
    "fuse-box": '<rect x="3" y="3" width="18" height="18" rx="2"/>' + p("M3 15.5h18M7.5 7v4.5M12 7v4.5M16.5 7v4.5M7.5 18.25h.01M12 18.25h.01"),
    "generator": '<rect x="3" y="7" width="18" height="11" rx="1.5"/>' + p("M7 7V4.5h10V7M5 18v3M19 18v3M12.5 9.5l-2 3h3l-2 3"),
    "cable-reel": '<circle cx="10" cy="10" r="7"/><circle cx="10" cy="10" r="2.5"/>' + p("M17 10h2a1.5 1.5 0 0 1 1.5 1.5V17M18.5 17h4M19.5 17v3M21.5 17v3"),
    "keyhole": '<circle cx="12" cy="12" r="9"/>' + p("M12 7.5a2 2 0 0 0-1 3.7L10 16h4l-1-4.8a2 2 0 0 0-1-3.7z"),
    "ceiling-light": p("M3 5h18M5 5a7 7 0 0 0 14 0M12 15.5v3M7 14.5l-1.5 2.5M17 14.5l1.5 2.5"),
    "garbage-bag": p("M9 3.5l3 3 3-3M12 6.5c-4 0-7 4-7 8.5 0 3.5 2 6 7 6s7-2.5 7-6c0-4.5-3-8.5-7-8.5z"),
    "roller-shutter": p("M2.5 3h19M4.5 3v18M19.5 3v18M4.5 7h15M4.5 10.5h15M4.5 14h15M4.5 17.5h15M10 21h4"),
    "log-cabin": p("M3 11 12 4l9 7M5 9.5V21M19 9.5V21" + GROUND + "M5 13.5h4M15 13.5h4M5 17.25h4M15 17.25h4M10 21v-6.5h4V21"),
    "bean-bag": p("M6 20c-2 0-3-1.5-2.5-3.5C5 12 7 5 12 5s7 7 8.5 11.5c.5 2-.5 3.5-2.5 3.5zM8 12.5c2.5 1.5 5.5 1.5 8 0"),
    "street-light": p("M6 21V7a4 4 0 0 1 4-4h3.5M13 3h6l-1 3h-4zM16 9v.01M3.5 21h5"),
    "detergent": p("M6 9a2 2 0 0 1 2-2h4.5l2.5 2.5h1a2 2 0 0 1 2 2V19a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2zM7.5 7V3.5H11V7M9 14h6"),
    "doorknob": '<rect x="8" y="3" width="8" height="18" rx="4"/><circle cx="12" cy="10" r="2.5"/>' + p("M12 15.5v2"),
    "water-valve": p("M2.5 14h19M2.5 19h19M9 14v-3h6v3M12 11V7M7.5 7h9"),
}

TOOLS = {
    "tools": rot(-45, '<rect x="8" y="3" width="8" height="4" rx="1"/>' + p("M12 7v14")) + rot(45, p("M9.5 3v2.5a2.5 2.5 0 0 0 5 0V3M12 8v13")),
    "screwdriver": rot(45, '<rect x="9.5" y="2" width="5" height="9" rx="1.5"/>' + p("M12 4.5v4M12 11v9")),
    "spanner": rot(-45, p("M12 7.5v9M9 2.5V5a3 3 0 0 0 6 0V2.5M9 21.5V19a3 3 0 0 1 6 0v2.5")),
    "pliers": p("M10 9.5 10.5 4a1.5 1.5 0 0 1 3 0l.5 5.5zM10.5 12.5 7 21M13.5 12.5 17 21") + '<circle cx="12" cy="11" r="1.5"/>',
    "hand-saw": p("M9 5H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h4zM6 9.5v3.5M9 7h11.5a1 1 0 0 1 1 1.2L20 15H9M10 15l1.5 1.5L13 15l1.5 1.5L16 15l1.5 1.5L19 15"),
    "drill": '<rect x="3" y="5" width="12" height="6" rx="2"/>' + p("M15 7h2.5v2H15M17.5 8H21M7.5 11l-1 7M12 11l-.5 7M5 18h8.5v3H5z"),
    "tape-measure": '<rect x="2.5" y="5" width="14" height="14" rx="3"/><circle cx="9.5" cy="12" r="3"/>' + p("M16.5 16.5h5v2.5"),
    "spirit-level": '<rect x="2" y="8.5" width="20" height="7" rx="1.5"/>' + p("M9.5 8.5v7M14.5 8.5v7M12 12h.01M5 12h.01M19 12h.01"),
    "paint-brush": rot(45, p("M12 2v7.5M9.5 9.5h5v3h-5zM9.5 12.5h5v4c0 2-1.2 3.6-2.5 4.5-1.3-.9-2.5-2.5-2.5-4.5z")),
    "spray-paint": '<rect x="5" y="9" width="9" height="12" rx="1.5"/>' + p("M7 9V6.5h5V9M9.5 6.5V4M17.5 4.5h.01M20.5 3.5h.01M18.5 7.5h.01M21 9h.01M17.5 10.5h.01"),
    "trowel": p("M14.5 9.5C9 9 4.5 13.5 3 21c7.5-1.5 12-6 11.5-11.5zM14.5 9.5 21 3"),
    "scraper": '<rect x="10" y="2.5" width="4" height="7" rx="1.5"/>' + p("M12 9.5v2M7.5 11.5h9l1.5 9.5h-12z"),
    "ladder": p("M7.5 3 5.5 21M16.5 3l2 18M7 7.5h10M6.5 12h11M6 16.5h12"),
    "toolbox": '<rect x="2.5" y="8" width="19" height="12" rx="2"/>' + p("M8.5 8V5.5a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1V8M2.5 13h7.5M14 13h7.5M10 12v2.5h4V12"),
    "nail": rot(45, p("M7 3.5h10M10.5 3.5v13l1.5 4.5 1.5-4.5v-13")),
    "screw": rot(45, p("M6.5 6.5h11L16 3.5H8zM10 6.5v10l2 4.5 2-4.5v-10M8.5 10.5l7-2M8.5 14.5l7-2")),
    "hex-bolt": p("M7 3h10v4.5H7zM9.5 7.5v13h5v-13M9.5 11h5M9.5 14.5h5M9.5 18h5"),
    "hex-nut": p("M21 12l-4.5 7.8h-9L3 12l4.5-7.8h9z") + '<circle cx="12" cy="12" r="3.5"/>',
    "hard-hat": p("M5 15.5V14a7 7 0 0 1 14 0v1.5M2.5 15.5h19v2a1 1 0 0 1-1 1h-17a1 1 0 0 1-1-1zM12 7v4.5"),
    "safety-vest": p("M8.5 3 5 5v16h14V5l-3.5-2L12 10zM12 10v11M5 14h14M5 17.5h14"),
    "safety-goggles": p("M3 9h18v5a3 3 0 0 1-3 3h-2.5l-2-2h-3l-2 2H6a3 3 0 0 1-3-3zM3 11.5H2M21 11.5h1"),
    "welding-mask": p("M5 10a7 7 0 0 1 14 0v5a6 6 0 0 1-6 6h-2a6 6 0 0 1-6-6zM3 12h2M19 12h2") + '<rect x="8" y="10.5" width="8" height="3.5" rx="1"/>',
    "soldering-iron": rot(45, '<rect x="9.5" y="12" width="5" height="9.5" rx="2.5"/>' + p("M10.5 12V7.5h3V12M12 7.5V2.5")),
    "multimeter": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><rect x="8" y="5.5" width="8" height="4.5" rx="1"/><circle cx="12" cy="15.5" r="2.5"/>' + p("M12 15.5l1.5-1.5"),
    "power-strip": '<rect x="2.5" y="8.5" width="16" height="7" rx="2"/><circle cx="6.75" cy="12" r="1.5"/><circle cx="11.5" cy="12" r="1.5"/>' + p("M18.5 12h3M15.5 11v2"),
    "flashlight": rot(45, p("M8 2.5h8l-1.5 5h-5zM9.5 7.5h5v13.5h-5zM12 11.5v2.5")),
    "sewing-machine": p("M20 19.5V6.5a2 2 0 0 0-2-2H6.5a2 2 0 0 0-2 2V11H8V8.5h8.5v11M2.5 19.5h19M6.5 11v3.5M11 4.5V2.5"),
    "scissors": '<circle cx="7" cy="17.5" r="3"/><circle cx="17" cy="17.5" r="3"/>' + p("M9 15.3 17 3M15 15.3 7 3"),
    "needle-thread": p("M4 20 16.5 7.5M16.5 4.5c3-1.5 4.5 2.5 1.5 4M17 5c-4-3-11-1-10 4s7 4 6 8") + '<circle cx="18" cy="6" r="2"/>',
    "tailor-tape": '<circle cx="8.5" cy="9.5" r="5.5"/><circle cx="8.5" cy="9.5" r="2"/>' + p("M8.5 15H21v4.5H8.5M12.5 19.5V17.5M16 19.5V17.5M19.5 19.5V17.5"),
    "hair-dryer": '<circle cx="8.5" cy="8.5" r="5.5"/><circle cx="8.5" cy="8.5" r="2"/>' + p("M13.7 6h5.8a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-5.8M7 14l-1 6.5a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1l.5-6.5"),
    "comb": rot(-20, '<rect x="3" y="6" width="18" height="4" rx="1.5"/>' + p("M5 10v8M8.5 10v8M12 10v8M15.5 10v8M19 10v8")),
    "hairbrush": rot(-35, '<rect x="7" y="2.5" width="10" height="11" rx="4"/>' + p("M10 5.5h.01M14 5.5h.01M10 8.5h.01M14 8.5h.01M10 11h.01M14 11h.01M12 13.5v8")),
    "razor": '<rect x="4" y="3" width="16" height="4.5" rx="1.5"/><rect x="10.5" y="7.5" width="3" height="13.5" rx="1.5"/>',
    "hair-clipper": p("M7.5 9h9l-1 11.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1zM7 3.5h10V9H7zM12 13v3"),
    "nail-polish": p("M6.5 13a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2zM9.5 11V3.5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1V11"),
    "lipstick": '<rect x="7.5" y="14" width="9" height="7.5" rx="1"/>' + p("M9 14v-4h6v4M10 10V5.5l4-3V10"),
    "salon-chair": p("M6.5 2.5V13H16l3 4.5h2M6.5 8.5H15V13M11.5 13v5.5M7.5 21h8"),
    "barber-pole": '<rect x="8.5" y="5" width="7" height="14" rx="1"/>' + p("M7 5h10M7 19h10M12 2.5V5M12 19v2.5M8.5 11 15.5 7.5M8.5 15l7-3.5M8.5 19l7-3.5"),
    # local services
    "oil-can": '<rect x="3.5" y="11" width="10" height="9.5" rx="1.5"/>' + p("M13.5 14 21 9M6 11V8.5h4.5V11M21 13v1.5"),
    "spark-plug": rot(45, p("M12 2v3.5M10.5 5.5h3V10h-3zM9 10h6v3H9zM10.5 13v4.5h3V13M12 17.5V20h2")),
    "laundry": p("M12 5.5V5a1.5 1.5 0 1 0-1.5-1.5M12 5.5 5 9.5v3.5h2.5v8h9v-8H19V9.5z"),
    "dry-cleaning": p("M12 5.5V5a1.5 1.5 0 1 0-1.5-1.5M12 5.5 5 9v12h14V9zM12 9.5V21"),
    "key-duplicate": '<circle cx="7.5" cy="7" r="3.5"/><circle cx="16.5" cy="7" r="3.5"/>' + p("M7.5 10.5V21M7.5 15H10M7.5 18.5h2M16.5 10.5V21M16.5 15H19M16.5 18.5h2"),
    "pipe": p("M3 5h9a6.5 6.5 0 0 1 6.5 6.5V21M3 9.5h8.5a2.5 2.5 0 0 1 2.5 2.5v9M3 3.5v7.5M12.5 21h7.5"),
    "water-leak": p("M2.5 5h19M2.5 10h19M10 3v9M14 3v9M12 14.5c-1 1.5-2 2.5-2 3.8a2 2 0 0 0 4 0c0-1.3-1-2.3-2-3.8z"),
    "plunger": p("M12 2.5v9M5 17a7 6 0 0 1 14 0v1H5zM4 21h16"),
    "high-voltage": p("M12 3 21.5 20h-19zM12.5 8.5 10 13h4l-2.5 4.5"),
    "lawn-mower": p("M3.5 17.5v-3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3M15.5 12.5 19 4.5h2") + '<circle cx="6" cy="18.5" r="2"/><circle cx="14" cy="18.5" r="2"/>',
    "excavator": '<rect x="2.5" y="16" width="12" height="5" rx="2.5"/>' + p("M4 16v-5h5l2 3v2M11 12.5l5-7 5 4.5M21 10v4h-3.5"),
    "pickaxe": rot(35, p("M12 6v15.5M3 9c3-4 15-4 18 0")),
    "utility-knife": rot(-45, '<rect x="9.5" y="9" width="5" height="12.5" rx="1.5"/>' + p("M9.5 9 12 3.5h2.5V9M12 13v3.5")),
    "duct-tape": '<circle cx="11" cy="11" r="7.5"/><circle cx="11" cy="11" r="3"/>' + p("M18.5 11v9.5H14"),
    "saw-blade": '<path d="' + "M" + "L".join(
        f"{12 + r * math.cos(math.radians(a)):.1f} {12 + r * math.sin(math.radians(a)):.1f}"
        for i in range(12) for r, a in ((9.5, i * 30), (7.3, i * 30 + 22))) + 'z"/><circle cx="12" cy="12" r="2.5"/>',
    "glue-gun": p("M3 6h13a2 2 0 0 1 2 2v1.5a2 2 0 0 1-2 2H3zM18 8.75h3M8 11.5 6.5 20h4L12 11.5M3 8.75H1.5"),
    "cement-bag": p("M5.5 4h13M6 4 4.5 8 6 20h12l1.5-12L18 4M8.5 12h7"),
    "makeup-brush": rot(45, p("M12 12.5v9M10.5 9.5h3v3h-3zM10 9.5c-.5-3 .5-5.5 2-7 1.5 1.5 2.5 4 2 7z")),
    "cream-jar": '<rect x="4" y="7.5" width="16" height="4" rx="1"/>' + p("M5 11.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7.5M9 16h6"),
    "mallet": rot(-45, '<rect x="5" y="3" width="14" height="6.5" rx="2.5"/>' + p("M12 9.5v12")),
    "chainsaw": '<rect x="2.5" y="9" width="9" height="8" rx="2"/>' + p("M11.5 10.5h8.5a2.5 2.5 0 0 1 0 5h-8.5M5 9V6.5h5V9"),
    "scaffolding": p("M5 3v18M12 3v18M19 3v18M5 8h14M5 14h14M5 8l7 6M12 8l7 6M3 21h18"),
    "drafting-compass": p("M12 7 6 21M12 7l6 14M8 16h8") + '<circle cx="12" cy="5" r="2"/>',
    "fuse": p("M7 8.5h10v7H7zM3 12h4M17 12h4M3 9.5v5M21 9.5v5"),
    "pressure-gauge": '<circle cx="12" cy="10" r="7"/>' + p("M12 10l3-3M12 17v4M9 21h6M8 10h.01"),
}

SET = {"property": PROPERTY, "tools": TOOLS}

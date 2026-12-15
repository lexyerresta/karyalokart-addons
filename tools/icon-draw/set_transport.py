"""Transport and getting around: vehicles, airport, road, navigation, rental and travel gear.

Drawn from scratch on a 24 grid. Side-view road vehicles face right and share wheels of r=2 on y=17.
"""

import math


def ring_arrows(cx=12, cy=12, r=5):
    out = []
    for i in range(3):
        a0, a1 = math.radians(-75 + 120 * i), math.radians(-75 + 120 * i + 75)
        x0, y0 = cx + r * math.cos(a0), cy + r * math.sin(a0)
        x1, y1 = cx + r * math.cos(a1), cy + r * math.sin(a1)
        t = a1 + math.pi / 2
        hx = [x1 - 2.2 * math.cos(t + d) for d in (math.radians(40), math.radians(-40))]
        hy = [y1 - 2.2 * math.sin(t + d) for d in (math.radians(40), math.radians(-40))]
        out.append(f"M{x0:.1f} {y0:.1f}A{r} {r} 0 0 1 {x1:.1f} {y1:.1f}M{hx[0]:.1f} {hy[0]:.1f}L{x1:.1f} {y1:.1f}L{hx[1]:.1f} {hy[1]:.1f}")
    return '<path d="' + "".join(out) + '"/>'


def ticks(cx, cy, r0, r1, n, rot=0):
    d = ""
    for i in range(n):
        a = math.radians(rot + i * 360 / n)
        d += f"M{cx + r0 * math.cos(a):.1f} {cy + r0 * math.sin(a):.1f}L{cx + r1 * math.cos(a):.1f} {cy + r1 * math.sin(a):.1f}"
    return f'<path d="{d}"/>'


def fan_blades(cx=12, cy=12, r0=2.5, r1=7, n=6):
    d = ""
    for i in range(n):
        a = math.radians(i * 360 / n)
        b = math.radians(i * 360 / n + 40)
        c = math.radians(i * 360 / n + 5)
        rm = (r0 + r1) / 2
        d += (f"M{cx + r0 * math.cos(a):.1f} {cy + r0 * math.sin(a):.1f}"
              f"Q{cx + rm * math.cos(c):.1f} {cy + rm * math.sin(c):.1f} {cx + r1 * math.cos(b):.1f} {cy + r1 * math.sin(b):.1f}")
    return f'<path d="{d}"/>'


def rot(deg, inner):
    return f'<g transform="rotate({deg} 12 12)">{inner}</g>'


def wh(x, y=17, r=2):
    return f'<circle cx="{x}" cy="{y}" r="{r}"/>'


CAR_WHEELS = wh(7) + wh(17)

VEHICLES = {
    "sedan": '<path d="M5 17H3.5a1 1 0 0 1-1-1v-3a1 1 0 0 1 .8-1l3.2-.6L9.5 8h5.5l3.5 3.5 2.2.5a1 1 0 0 1 .8 1V16a1 1 0 0 1-1 1h-1M9 17h6M6.5 11.5h12M12 8v3.5"/>' + CAR_WHEELS,
    "hatchback": '<path d="M5 17H3.5a1 1 0 0 1-1-1v-4.5L5 7.5h8.5l4 4 2.7.6a1 1 0 0 1 .8 1V16a1 1 0 0 1-1 1h-1M9 17h6M3 11.5h14.5M10 7.5v4"/>' + CAR_WHEELS,
    "suv": '<path d="M5 17H3.5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h11l4 5 2 .6a1 1 0 0 1 .7 1V16a1 1 0 0 1-1 1h-1M9 17h6M2.5 11h16M10 6v5"/>' + CAR_WHEELS,
    "pickup-truck": '<path d="M5 17H3.5a1 1 0 0 1-1-1v-4h9V6.5h4.5l4 5h.5a1 1 0 0 1 1 1V16a1 1 0 0 1-1 1h-1.5M9 17h6"/>' + CAR_WHEELS,
    "van": '<path d="M5 17H3.5a1 1 0 0 1-1-1V6.5A1.5 1.5 0 0 1 4 5h11.5l5 6v5a1 1 0 0 1-1 1H19M9 17h6M2.5 11h18M15 5v6M9 5v6"/>' + CAR_WHEELS,
    "minibus": '<path d="M4.5 17H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h14.5l4.5 5.5V16a1 1 0 0 1-1 1h-.5M8.5 17h7M2 10.5h20M7 5v5.5M12 5v5.5"/>' + wh(6.5) + wh(17.5),
    "minivan": '<path d="M5 17H3.5a1 1 0 0 1-1-1V8.5a1 1 0 0 1 1-1h12l4 4.5.8.3a1 1 0 0 1 .7 1V16a1 1 0 0 1-1 1h-1M9 17h6M2.5 12h17M9.5 7.5V12M4 4h11M5.5 4v3.5M13.5 4v3.5"/>' + CAR_WHEELS,
    "motorbike-taxi": '<circle cx="5" cy="18.5" r="2.5"/><circle cx="19" cy="18.5" r="2.5"/><path d="M7.5 18.5h7l3-5M5 18.5l2-4.5h8.5M16 9.5h1.5l1.5 4M8.5 14l1-4.5M13 14l1-5 2.5 1.5"/><circle cx="9.5" cy="5" r="2"/><circle cx="14.5" cy="4.5" r="2"/>',
    "pedicab": '<circle cx="5" cy="18" r="2.5"/><circle cx="19" cy="18" r="2.5"/><path d="M2.5 13V9.5a5.5 5.5 0 0 1 5.5-5.5h1.5v9M2.5 13H12l3.5-5H18M15.5 8l3.5 10M7.5 18h4l3.5-5"/>',
    "cargo-bike": '<rect x="2.5" y="8.5" width="8" height="6" rx="1"/><circle cx="6" cy="18.5" r="2"/><circle cx="18.5" cy="18" r="2.5"/><path d="M8 18.5h3.5L15 11M13.5 7.5h2.5l2.5 10.5M15 11h-4.5"/>',
    "auto-rickshaw": '<path d="M4 18H3V9.5a5.5 5.5 0 0 1 5.5-5.5h6a5.5 5.5 0 0 1 5.5 5.5V12l1.5 2v4h-1M8 18h8M13.5 4v8H20"/>' + wh(6, 18) + wh(18, 18),
    "tram": '<rect x="2" y="6" width="20" height="10" rx="2"/><path d="M2 11h20M8 6v5M16 6v5M9.5 2.5 12 6l2.5-3.5M5 2.5h14"/>' + wh(6.5, 19, 1.5) + wh(17.5, 19, 1.5),
    "subway": '<path d="M3 21V12a9 9 0 0 1 18 0v9"/><rect x="7.5" y="9" width="9" height="9" rx="2"/><path d="M7.5 13h9M10 15.5h.01M14 15.5h.01M10 18l-1.5 3M14 18l1.5 3"/>',
    "cable-car": '<path d="M2 7 22 3M12 5v3"/><rect x="5.5" y="8" width="13" height="12" rx="2"/><path d="M5.5 13.5h13M12 8v5.5"/>',
    "gondola": '<path d="M2 9.5c1 4.5 4 7 8 7h4.5c3.5 0 6-2 7.5-5.5-2.5 1.5-5 2-7.5 2H9c-3 0-5-1.5-7-3.5zM19 3.5l-2.5 10"/>',
    "helicopter": '<path d="M3 4.5h15M10.5 4.5v3"/><path d="M8.5 7.5h5a3.5 3.5 0 0 1 3.5 3.5v1.5a2 2 0 0 1-2 2H8.5a3.5 3.5 0 0 1 0-7zM12 7.5V11h5M17 10.5h4.5M21.5 8.5v4M6.5 18.5h10M9 14.5v4M14 14.5v4"/>',
    "ferry": '<path d="M2 15h20l-2.5 5h-15zM4.5 15v-2.5L6 9.5h5.5l1.5 3V15M16 15V7h4v8M16 10.5h4"/>',
    "speedboat": '<path d="M2 13h19.5l-3.5 5H6.5zM10 13l2-3.5h2.5M2 8.5h4M3 5h4"/>',
    "sailing-ship": '<path d="M2.5 15h19l-3 5h-13zM9 3v12M15.5 5v10M9 4.5 4.5 12.5H9M15.5 6.5l4 6h-4"/>',
    "canoe": '<path d="M2.5 10c1 4.5 5 7 9.5 7s8.5-2.5 9.5-7c-3 1.5-6 2-9.5 2s-6.5-.5-9.5-2z"/><path d="M16 3 9.5 20"/>',
    "kayak": rot(-45, '<path d="M2 12c3-3.5 17-3.5 20 0-3 3.5-17 3.5-20 0z"/><path d="M12 6v12"/><ellipse cx="12" cy="4.5" rx="1.5" ry="2.5"/><ellipse cx="12" cy="19.5" rx="1.5" ry="2.5"/>'),
    "cruise-ship": '<path d="M2 15h20l-2.5 5h-15zM4 15v-3.5h15.5V15M6 11.5V8h11v3.5M13 8V4.5h3V8M7 13.2h.01M10.5 13.2h.01M14 13.2h.01M17.5 13.2h.01"/>',
    "yacht": '<path d="M2 14h20l-3 5H5.5z"/><path d="M5 14l2.5-4H17l3 4M9.5 10l1.5-3h4.5"/>',
    "jet-ski": '<path d="M3 15.5h13.5a4 4 0 0 0 3.6-2.2l.9-1.8H12l-1.5-1.5H5a2 2 0 0 0-2 2z"/><path d="M12 11.5 14 6h2.5M3 20h3M9 20h3M15 20h3"/>',
    "hot-air-balloon": '<path d="M12 2.5A7.5 7.5 0 0 0 4.5 10c0 3.5 3.5 6 5 7.5h5c1.5-1.5 5-4 5-7.5A7.5 7.5 0 0 0 12 2.5z"/><path d="M12 2.5c-2 2.5-3 5.5-2.5 15M12 2.5c2 2.5 3 5.5 2.5 15M10 17.5v2M14 17.5v2"/><rect x="9.5" y="19.5" width="5" height="2.5" rx=".5"/>',
    "kick-scooter": wh(5, 18) + wh(19, 18) + '<path d="M7 18h9l1.5-3M19 18 16 4.5h-2.5"/>',
    "double-decker-bus": '<path d="M4.5 18H3a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h17.5A1.5 1.5 0 0 1 22 4.5V17a1 1 0 0 1-1 1h-.5M8.5 18h7M2 7.5h20M2 13h20M12 3v4.5M12 9.5v3.5"/>' + wh(6.5, 18) + wh(17.5, 18),
    "caravan": '<path d="M9 17H5a2 2 0 0 1-2-2V7a3 3 0 0 1 3-3h11a4 4 0 0 1 4 4v7a2 2 0 0 1-2 2h-6M21 15h1.5M15 17V9h3v8"/><rect x="6" y="7" width="5" height="4" rx="1"/>' + wh(11),
    "tow-truck": '<path d="M12 17V8h5l3.5 4.5V16a1 1 0 0 1-1 1h-.5M9 17h6M3 17h2M2.5 13H12M12 9 5 4.5v5"/><path d="M5 9.5a1.5 1.5 0 1 0 1.5 1.5"/>' + CAR_WHEELS,
    "car-front": '<path d="M4 11.5 6 6.4A2 2 0 0 1 7.9 5h8.2a2 2 0 0 1 1.9 1.4l2 5.1"/><path d="M5 19v1.5M19 19v1.5M2.5 10H4M20 10h1.5M8 15h.01M16 15h.01M10.5 15h3"/><rect x="2.5" y="11.5" width="19" height="7.5" rx="2"/>',
    "electric-car": '<path d="M5 17H3.5a1 1 0 0 1-1-1v-3a1 1 0 0 1 .8-1l3.2-.6L9.5 8h5.5l3.5 3.5 2.2.5a1 1 0 0 1 .8 1V16a1 1 0 0 1-1 1h-1M9 17h6M13 2.5l-2 3h3l-2 3"/>' + CAR_WHEELS,
    "sports-car": '<path d="M5 17H3a1 1 0 0 1-1-1v-2.5l4-1.5 4-3h5l4.5 3 2.5.5a1 1 0 0 1 .8 1V16a1 1 0 0 1-1 1h-1.5M9 17h6M8 12h11.5"/>' + CAR_WHEELS,
    "bullet-train": '<path d="M2 16.5h15a5 5 0 0 0 5-5c0-2.5-4.5-5-10-5H2M2 10.5h14M2 20.5h20"/>',
    "locomotive": '<path d="M4.5 18.5H3V8h7v4h9.5a1.5 1.5 0 0 1 1.5 1.5v5h-1M8.5 18.5h3.5M2 8h9M15 12V7.5M13.5 7.5h3M5.5 11h2"/>' + wh(6.5, 18.5) + wh(15.5, 18.5),
    "monorail": '<rect x="2" y="4" width="20" height="9" rx="3"/><path d="M2 8.5h20M2 16.5h20M7 13v3.5M17 13v3.5M12 16.5V21M9 21h6"/>',
    "drone": '<rect x="9.5" y="9.5" width="5" height="5" rx="1"/><path d="M9.5 9.5 7 7M14.5 9.5 17 7M9.5 14.5 7 17M14.5 14.5 17 17"/>' + wh(5.5, 5.5, 2.5) + wh(18.5, 5.5, 2.5) + wh(5.5, 18.5, 2.5) + wh(18.5, 18.5, 2.5),
    "paraglider": '<path d="M3 8c2-4.5 16-4.5 18 0M3 8l8 10M21 8l-8 10M8 6l3.5 12M16 6l-3.5 12"/><circle cx="12" cy="20" r="1.5"/>',
    "submarine": '<path d="M3 14a4.5 4.5 0 0 1 4.5-4.5h9a4.5 4.5 0 0 1 0 9h-9A4.5 4.5 0 0 1 3 14zM10 9.5V6h4v3.5M12.5 6V3h2M8 14h.01M12 14h.01M16 14h.01"/>',
    "fishing-boat": '<path d="M2.5 14h19l-3 5.5h-13zM13 14V9h5v5M6 14V3.5l5 5"/><path d="M11 8.5v2"/>',
    "outrigger-boat": '<path d="M2 12c3-4.5 17-4.5 20 0-3 4.5-17 4.5-20 0zM4.5 4h15M4.5 20h15M8 4v5.2M16 4v5.2M8 14.8V20M16 14.8V20"/>',
}

SIDE_PLANE = '<path d="M3 4h1.5L7 8h11a2.5 2.5 0 0 1 0 5H4.5zM9.5 13l-2 4.5H10l4-4.5"/>'

AIRPORT = {
    "plane-landing": '<g transform="translate(0 -1.5) rotate(18 12 12)">' + SIDE_PLANE + '</g><path d="M2.5 21h19"/>',
    "departures": '<rect x="2.5" y="3.5" width="19" height="17" rx="2"/><path d="M6 11 10 7M7 7h3v3M13.5 8h4.5M6 14.5h12M6 17h.01"/>',
    "arrivals": '<rect x="2.5" y="3.5" width="19" height="17" rx="2"/><path d="M6 7l4 4M10 8v3H7M13.5 10h4.5M6 14.5h12M6 17h.01"/>',
    "boarding-pass": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M12 5v5.5M9 8.5l3-1.5 3 1.5M10.5 11l1.5-.5 1.5.5M5 14.5h2M10.5 14.5h3M17 14.5h2M8.5 18h7"/>',
    "baggage-claim": '<rect x="8" y="6" width="8" height="8" rx="1.5"/><path d="M10.5 6V3.5h3V6"/><rect x="2.5" y="16.5" width="19" height="4.5" rx="2.25"/><path d="M6.5 18.75h.01M12 18.75h.01M17.5 18.75h.01"/>',
    "plane-seat": '<path d="M7 3a1.5 1.5 0 0 1 1.5 1.3L9.6 14H17a2 2 0 0 1 2 2v1.5H8.5a2 2 0 0 1-2-1.8L5.5 4.7A1.5 1.5 0 0 1 7 3zM10.5 10.5H15M10 17.5 8 21M16.5 17.5V21"/>',
    "seatbelt": '<path d="M2 9.5h5.5M2 14.5h5.5M16.5 9.5H22M16.5 14.5H22"/><rect x="7.5" y="7" width="6" height="10" rx="1.5"/><path d="M13.5 10h3v4h-3"/>',
    "luggage-trolley": '<path d="M3 3h2.5l3 14.5H20"/><rect x="9.5" y="6.5" width="6" height="8" rx="1"/><rect x="15.5" y="9.5" width="4" height="5" rx="1"/>' + wh(10, 20, 1.5) + wh(18, 20, 1.5),
    "security-check": '<path d="M5 21V5a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v16M3 21h18M9.5 21v-5a2.5 2.5 0 0 1 5 0v5"/><circle cx="12" cy="9.5" r="2"/>',
    "plane-window": '<rect x="4.5" y="2" width="15" height="20" rx="7.5"/><rect x="8.5" y="6" width="7" height="12" rx="3.5"/><path d="M8.5 10.5h7"/>',
}

ROAD = {
    "traffic-light": '<rect x="7" y="2" width="10" height="17" rx="2"/><circle cx="12" cy="6" r="1.5"/><circle cx="12" cy="10.5" r="1.5"/><circle cx="12" cy="15" r="1.5"/><path d="M12 19v3"/>',
    "road": '<path d="M4 21 9 3M20 21 15 3M12 4v2M12 10v3M12 17v4"/>',
    "toll-gate": '<path d="M3.5 21V9.5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1V21M2 21h20M9.5 13.5H21M2.5 5.5 6.5 3l4 2.5M5.5 12h2"/>',
    "roundabout": '<circle cx="12" cy="12" r="9.5"/>' + ring_arrows(),
    "gas-station": '<path d="M3.5 6.5l1-3.5h15l1 3.5zM5 6.5V21M19 6.5V21M2.5 21h19"/><rect x="9" y="11" width="6" height="10" rx="1"/><path d="M9 14h6"/>',
    "jerry-can": '<path d="M6 21h12a1 1 0 0 0 1-1V8l-4-4.5H9L5 7.5V20a1 1 0 0 0 1 1zM9 11l6 6M15 11l-6 6M5 7.5 3 5.5"/>',
    "ev-charger": '<rect x="4" y="3" width="10" height="18" rx="2"/><path d="M10 7l-2 3.5h3l-2 3.5M14 11h2a2 2 0 0 1 2 2v4a1.5 1.5 0 0 0 3 0V8M19.5 5v3h-2V5"/>',
    "ev-plug": '<circle cx="12" cy="10" r="7"/><path d="M9.5 8.5h.01M14.5 8.5h.01M12 12.5h.01M12 17v4.5"/>',
    "steering-wheel": '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/><path d="M3.2 11 9.5 11.8M14.5 11.8l6.3-.8M12 14.5V21"/>',
    "car-key": '<rect x="6" y="2.5" width="8" height="11" rx="3"/><path d="M10 6h.01M10 9.5h.01M10 13.5v8M10 17.5h2.5M10 20.5h2"/>',
    "car-rental": '<path d="M2.5 5.5h7l2.5 3-2.5 3h-7z"/><path d="M5 8.5h.01M12 8.5h2"/><circle cx="17" cy="8.5" r="3"/><path d="M17 11.5V21M17 15.5h2.5M17 19h2"/>',
    "speedometer": '<path d="M5.6 18.4a9 9 0 1 1 12.8 0"/><path d="M12 14l3.5-4.5M12 6v1.5M6.5 12H8M16 12h1.5M12 14h.01"/>',
    "stop-sign": '<path d="M9.1 2h5.8l4.1 4.1v5.8L14.9 16H9.1L5 11.9V6.1zM12 16v5.5"/>',
    "yield-sign": '<path d="M4 3h16l-8 13zM12 16v5.5"/>',
    "road-sign": '<path d="M12 1.5 19 8.5 12 15.5 5 8.5zM12 15.5v6"/>',
    "no-entry": '<circle cx="12" cy="12" r="9"/><path d="M7.5 12h9"/>',
    "one-way": '<rect x="2.5" y="7" width="19" height="10" rx="2"/><path d="M6.5 12h10M13.5 9.5 16.5 12l-3 2.5"/>',
    "railroad-crossing": '<path d="M4.5 4 19.5 15M19.5 4 4.5 15M12 9.5V21M8.5 21h7"/>',
    "crosswalk": '<path d="M3 3v18M21 3v18M7 5.5h10M7 10h10M7 14.5h10M7 19h10"/>',
    "parking-meter": '<path d="M7 9.5a5 5 0 0 1 10 0V12a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1zM10 9h4M12 13v8.5M9 21.5h6"/>',
    "parking-space": '<path d="M3 3v18M21 3v18M3 21h18"/><rect x="8" y="5" width="8" height="13" rx="2"/><path d="M8 8.5h8M8 14.5h8"/>',
    "engine-oil": '<path d="M3 11h9l3.5-2.5 6 1-5.5 8.5H5a2 2 0 0 1-2-2zM7 11V8.5M5 8.5h4M3 13 1.5 12"/><path d="M20.5 14.5c0 1-1 1.5-1 2.5a1 1 0 0 0 2 0c0-1-1-1.5-1-2.5z"/>',
    "gear-shift": '<circle cx="6" cy="4.5" r="2"/><circle cx="12" cy="4.5" r="2"/><circle cx="18" cy="4.5" r="2"/><circle cx="6" cy="19.5" r="2"/><circle cx="12" cy="19.5" r="2"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/>',
    "license-plate": '<rect x="2" y="6.5" width="20" height="11" rx="2"/><path d="M5 9.5h.01M19 9.5h.01M7 14.5h10"/>',
    "highway": '<path d="M2 21 8 3M22 21 16 3M12 3v2.5M12 9v3M12 15.5V21M2.5 9h19"/>',
    "intersection": '<path d="M8.5 2v6.5H2M15.5 2v6.5H22M8.5 22v-6.5H2M15.5 22v-6.5H22M12 4v1.5M12 18.5V20M4 12h1.5M18.5 12H20"/>',
    "road-tunnel": '<path d="M2 20.5h20M3 20.5V12a9 9 0 0 1 18 0v8.5M7.5 20.5V13a4.5 4.5 0 0 1 9 0v7.5M12 15v1.5M12 19v1.5"/>',
    "speed-bump": '<path d="M2 18h4c2 0 3-4 6-4s4 4 6 4h4M2 21.5h20M12 3v6M9 6l3 3 3-3"/>',
    "traffic-jam": '<path d="M3 8.5 4.2 5.4A1.5 1.5 0 0 1 5.6 4.5h5.8a1.5 1.5 0 0 1 1.4.9L14 8.5"/><rect x="2" y="8.5" width="13" height="4.5" rx="1.5"/><path d="M10 16.5l1.2-3M21 16.5l-1.2-3.1a1.5 1.5 0 0 0-1.4-.9h-1.9M4 13v1.5M13 13v1.5"/><rect x="9" y="16.5" width="13" height="4.5" rx="1.5"/>',
    "headlight": '<path d="M11 5c-4.5 0-7.5 3-7.5 7s3 7 7.5 7c1.5 0 2-1 2-2.5v-9C13 6 12.5 5 11 5zM16.5 6.5H21M16.5 10.5H21M16.5 14H21M16.5 17.5H21"/>',
    "car-insurance": '<path d="M12 2.5 19.5 5v6c0 5-3.5 8.5-7.5 10.5C8 19.5 4.5 16 4.5 11V5z"/><path d="M8 15v-3l1-2.5h6l1 2.5v3M8 12h8M9.5 15v1M14.5 15v1"/>',
    "u-turn": '<path d="M7.5 21V10a4.5 4.5 0 0 1 9 0v9M13 15.5l3.5 3.5 3.5-3.5"/>',
}

NAVIGATION = {
    "direction-sign": '<path d="M4 4.5h13l3 3-3 3H4zM8 10.5V21M5 21h6M8 4.5V2.5"/>',
    "compass-rose": '<path d="M12 2 14 10 22 12 14 14 12 22 10 14 2 12 10 10z"/>',
    "gps": '<path d="M10 21s-5.5-4.5-5.5-9a5.5 5.5 0 0 1 11 0c0 4.5-5.5 9-5.5 9z"/><circle cx="10" cy="12" r="2"/><path d="M15 3a5 5 0 0 1 5 5M15 6.5a1.5 1.5 0 0 1 1.5 1.5"/>',
    "distance": '<path d="M6 12s-3.5-3-3.5-6a3.5 3.5 0 0 1 7 0c0 3-3.5 6-3.5 6zM18 12s-3.5-3-3.5-6a3.5 3.5 0 0 1 7 0c0 3-3.5 6-3.5 6zM3 18.5h18M5.5 16 3 18.5 5.5 21M18.5 16l2.5 2.5-2.5 2.5"/>',
    "navigation": '<path d="M3.5 11 20.5 3.5 13 20.5 11 13z"/>',
    "destination": '<ellipse cx="12" cy="19" rx="7" ry="2.5"/><path d="M10 19V3M10 3.5h8l-2 3 2 3h-8"/>',
    "itinerary": '<circle cx="5.5" cy="5" r="2"/><circle cx="5.5" cy="12" r="2"/><circle cx="5.5" cy="19" r="2"/><path d="M5.5 7v3M5.5 14v3M10.5 5H20M10.5 12H20M10.5 19h6"/>',
    "milestone": '<path d="M6.5 21V9a5.5 5.5 0 0 1 11 0v12M4.5 21h15M9.5 12h5M9.5 15.5h5"/>',
    "location-radius": '<ellipse cx="12" cy="18" rx="9" ry="3.5"/><path d="M12 18s-4.5-3.5-4.5-7.5a4.5 4.5 0 0 1 9 0c0 4-4.5 7.5-4.5 7.5z"/><path d="M12 10.5h.01"/>',
    "waypoint": '<path d="M12 13s-4.5-3.5-4.5-7a4.5 4.5 0 0 1 9 0c0 3.5-4.5 7-4.5 7z"/><path d="M12 6h.01M4 21h.01M8 19.5h.01M12 18h.01M16 19.5h.01M20 21h.01"/>',
}

MINI_PLANE = 'M12 5v5.5M9 8.5l3-1.5 3 1.5M10.5 11l1.5-.5 1.5.5'

RENTAL = {
    "pickup-point": '<path d="M12 11s-3.5-3-3.5-6a3.5 3.5 0 0 1 7 0c0 3-3.5 6-3.5 6zM12 5h.01M5 20H3.5v-3l2-3.5h13l2 3.5v3H19M9 20h6"/>' + wh(7, 20, 1.5) + wh(17, 20, 1.5),
    "shuttle-bus": '<path d="M4.5 18H3a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1h14.5l4.5 4.5V17a1 1 0 0 1-1 1h-.5M8.5 18h7M2 12.5h20M5.5 3.5h13M7.5 1.5l-2 2 2 2M16.5 1.5l2 2-2 2"/>' + wh(6.5, 18) + wh(17.5, 18),
    "airport-transfer": '<g transform="translate(0 3)"><path d="M5 17H3.5a1 1 0 0 1-1-1v-3a1 1 0 0 1 .8-1l3.2-.6L9.5 8h5.5l3.5 3.5 2.2.5a1 1 0 0 1 .8 1V16a1 1 0 0 1-1 1h-1M9 17h6"/>' + CAR_WHEELS + '</g><path d="M18 2v5.5M15 5.5l3-1.5 3 1.5M16.5 8l1.5-.5 1.5.5"/>',
}

GEAR = {
    "neck-pillow": '<path d="M7 5.5A9 9 0 1 0 17 5.5A2.25 2.25 0 0 0 14.5 9.3A4.5 4.5 0 1 1 9.5 9.3A2.25 2.25 0 0 0 7 5.5z"/>',
    "eye-mask": '<path d="M3 9c0-1.5 1-2.5 3-2.5 2 0 4 1.5 6 1.5s4-1.5 6-1.5 3 1 3 2.5v3c0 3-2 5-4.5 5-2.5 0-3-2-4.5-2s-2 2-4.5 2C5 17 3 15 3 12z"/><path d="M6.5 11.5c1 1 2.5 1 3.5 0M14 11.5c1 1 2.5 1 3.5 0"/>',
    "travel-adapter": '<rect x="6" y="8" width="13" height="13" rx="2.5"/><path d="M10 4v4M15 4v4M6 12.5H3M6 16.5H3"/><circle cx="12.5" cy="14.5" r="2.5"/>',
    "luggage": '<rect x="5" y="6" width="14" height="14" rx="2.5"/><path d="M10 6V3.5h4V6M5 11h14M5 15h14M8 20v1.5M16 20v1.5"/>',
    "travel-insurance": '<path d="M12 2.5 19.5 5v6c0 5-3.5 8.5-7.5 10.5C8 19.5 4.5 16 4.5 11V5z"/><path d="M12 7.5v8M9 11.5l3-1.5 3 1.5M10.5 15.5 12 15l1.5.5"/>',
    "combination-lock": '<rect x="4.5" y="10.5" width="15" height="10.5" rx="2"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5M8.5 15.75h.01M12 15.75h.01M15.5 15.75h.01"/>',
    "visa": '<rect x="4" y="2.5" width="16" height="19" rx="2"/><rect x="7.5" y="6" width="9" height="7.5" rx="1.5"/><path d="m10 9.8 1.5 1.5 2.5-2.8M8 17.5h8"/>',
    "travel-guide": '<path d="M5 19.5v-15A2 2 0 0 1 7 2.5h12v15H7a2 2 0 0 0-2 2 2 2 0 0 0 2 2h12v-4"/><path d="M12 13s-3-2.5-3-5a3 3 0 0 1 6 0c0 2.5-3 5-3 5z"/>',
}

WATER = {
    "ship-wheel": '<circle cx="12" cy="12" r="6.5"/><circle cx="12" cy="12" r="2"/>' + ticks(12, 12, 2, 9.5, 8, -90),
    "cargo-ship": '<path d="M2 14h20l-2.5 6h-15z"/><rect x="4" y="10" width="5" height="4"/><rect x="9" y="10" width="5" height="4"/><rect x="6.5" y="6" width="5" height="4"/><path d="M16.5 14V5.5h3V14"/>',
    "airship": '<ellipse cx="12.5" cy="9" rx="8.5" ry="5"/><path d="M4.5 6.5 2 4.5v9l2.5-2M10.5 14v2.5h4V14"/>',
    "parachute": '<path d="M3 10a9 9 0 0 1 18 0c-1.5-1-3-1-4.5 0-1.5-1-3-1-4.5 0-1.5-1-3-1-4.5 0-1.5-1-3-1-4.5 0zM3 10l8 9M21 10l-8 9M12 10v9"/><rect x="10" y="19" width="4" height="3" rx=".5"/>',
}

MORE_VEHICLES = {
    "plane-front": '<circle cx="12" cy="12" r="3.5"/><path d="M2.5 11 8.5 12M15.5 12l6-1M12 8.5V3.5M10 5.5h4M12 15.5V19"/>' + wh(6.5, 15, 1.75) + wh(17.5, 15, 1.75),
    "police-car": '<g transform="translate(0 1.5)"><path d="M4 11.5 6 6.4A2 2 0 0 1 7.9 5h8.2a2 2 0 0 1 1.9 1.4l2 5.1"/><path d="M5 19v1.5M19 19v1.5M8 15h.01M16 15h.01M10.5 15h3"/><rect x="2.5" y="11.5" width="19" height="7.5" rx="2"/></g><path d="M10.5 6.5V4a1.5 1.5 0 0 1 3 0v2.5"/>',
    "semi-truck": '<rect x="2" y="4" width="13" height="10" rx="1"/><path d="M2 17h1.5M8.5 17h7.5M16 17V8h3.5l2.5 4v5h-1"/>' + wh(6, 17) + wh(18.5, 17),
}

TRANSIT = {
    "transit-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M7 10.5a2 2 0 0 1 0 3M10 9a5 5 0 0 1 0 6M13 7.5a7.5 7.5 0 0 1 0 9M17 15.5h1.5"/>',
    "rail-track": '<path d="M7 21 10 3M17 21 14 3M5.5 18h13M6.5 13h11M7.3 8.5h9.4M8 4.5h8"/>',
    "ticket-machine": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><rect x="8" y="5.5" width="8" height="5" rx="1"/><path d="M9 14.5h6M10 18h4"/>',
    "check-in": '<path d="M2.5 13.5h19M4 13.5V21M20 13.5V21M17.5 10v3.5"/><rect x="5.5" y="6" width="7" height="7.5" rx="1"/><path d="M7.5 6V4h3v2"/><rect x="15" y="5" width="5" height="5" rx="1"/>',
    "luggage-scale": '<rect x="7" y="5" width="10" height="8" rx="2"/><path d="M10 5V2.5h4V5M9.5 9h5M12 13v3a2 2 0 1 1-2 2"/>',
    "car-engine": '<path d="M3 10v6M3 13h2M5 9h3V6.5h6.5L17 9h2v2h2.5v5H19v2h-3l-2 2H8l-1.5-2H5z"/>',
    "tire-pressure": '<path d="M7 20c-2-2-3-4.5-3-7.5 0-3 1-5.5 2.5-7.5h11C19 7 20 9.5 20 12.5s-1 5.5-3 7.5M12 8.5v5M12 16.5h.01"/>',
    "speed-camera": '<rect x="3" y="4" width="12" height="7" rx="1.5"/><path d="M15 6.5l5-2v8l-5-2M8 11v10M5 21h6"/>',
}

EXTRA = {
    "propeller-plane": '<g transform="translate(-1 0)">' + SIDE_PLANE + '</g><path d="M21.5 6v9"/>',
    "raft": '<rect x="2.5" y="12" width="19" height="6.5" rx="3.25"/><path d="M8 3.5 10 12M16 3.5 14 12"/>',
    "limousine": '<path d="M4 17H3a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h2l2.5-3.5h11L21 12h.5a.5.5 0 0 1 .5.5V16a1 1 0 0 1-1 1h-1M8 17h8M2 12h20M10.5 8.5V12M15 8.5V12"/>' + wh(6) + wh(18),
    "convertible": '<path d="M5 17H3.5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h12l-2-3.5M15.5 12h3l2.2.5a1 1 0 0 1 .8 1V16a1 1 0 0 1-1 1h-1M9 17h6M7 12V9.5a1 1 0 0 1 2 0V12"/>' + CAR_WHEELS,
    "no-u-turn": '<circle cx="12" cy="12" r="9.5"/><path d="M9.5 17V10.5a2.5 2.5 0 0 1 5 0V15M12.5 13.5l2 2 2-2M5.3 5.3l13.4 13.4"/>',
    "warning-triangle": '<path d="M12 3 22 20H2zM12 10l4 6.5H8z"/>',
    "detour": '<rect x="2.5" y="4" width="19" height="16" rx="2"/><path d="M6 15h3V9h6v6h3M16 13l2 2-2 2"/>',
    "elevation": '<path d="M2 20.5 8.5 11l4 5 2.5-3 7 7.5zM18 9V3M15.5 5.5 18 3l2.5 2.5"/>',
    "baggage-check": '<rect x="2.5" y="7" width="10" height="13" rx="2"/><path d="M5.5 7V4.5h4V7M5.5 11v5M9.5 11v5M19.5 18l2 2"/><circle cx="17" cy="15.5" r="3.5"/>',
    "traveler": '<circle cx="7" cy="4" r="2"/><path d="M7 7v6.5M7 13.5 4.5 21M7 13.5 9.5 21M7 9h7v3.5M14 20.5v1M18 20.5v1"/><rect x="12" y="12.5" width="8" height="8" rx="1.5"/>',
    "waist-bag": '<path d="M2 9.5h20M5 9.5h14V13a5 5 0 0 1-5 5h-4a5 5 0 0 1-5-5zM8 13h8"/>',
    "rearview-mirror": '<rect x="2.5" y="8" width="19" height="9" rx="4.5"/><path d="M12 8V3.5M7 12.5l2.5-2"/>',
    "windshield-wiper": '<path d="M2.5 18c0-7 4-11.5 9.5-11.5S21.5 11 21.5 18zM12 18l-5-6.5"/>',
    "luggage-locker": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 3v18M3 12h18M8.5 7.5h.01M15.5 7.5h.01M8.5 16.5h.01M15.5 16.5h.01"/>',
    "off-road-car": '<path d="M4.5 17.5h-1a1 1 0 0 1-1-1V11H5V6.5h9l2.5 4.5 3.5.5a1 1 0 0 1 .9 1v4a1 1 0 0 1-1 1h-.4M9.5 17.5h5M5 11h11.5M10.5 6.5V11"/>' + wh(7, 17.5, 2.5) + wh(17, 17.5, 2.5),
}

MORE = {
    "fire-truck": '<path d="M5 17H3.5a1 1 0 0 1-1-1V9.5H14V17M14 9.5h4l3 3.5V16a1 1 0 0 1-1 1h-1M9 17h6M2.5 5.5h11M4.5 5.5v4M8 5.5v4M11.5 5.5v4M16 9.5V7.5"/>' + CAR_WHEELS,
    "golf-cart": '<path d="M3 4.5h14M4.5 4.5v8M15.5 4.5l2 8M5 17H3.5v-4.5h17l1 2.5V17h-2.5M9 17h6M7.5 12.5V9.5h4v3"/>' + CAR_WHEELS,
    "electric-bike": '<circle cx="5.5" cy="16.5" r="3.5"/><circle cx="18.5" cy="16.5" r="3.5"/><path d="M5.5 16.5h6l4-7M9 9.5l2.5 7M15.5 9.5l3 7M7.5 6.5h3M9 6.5v3M14.5 3.5h3M13 2.5 11.5 5H14l-1.5 2.5"/>',
    "bike-rack": '<path d="M2 21h20M3.5 21v-8a3 3 0 0 1 6 0v8M14.5 21v-8a3 3 0 0 1 6 0v8"/>',
    "tugboat": '<path d="M2 14h20l-2 5.5H4.5zM7.5 14V9h7v5M17 14V6.5h3V14M10 11.5h2"/>',
    "jet-engine": '<circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="12" r="2.5"/>' + fan_blades(),
    "propeller": '<circle cx="12" cy="12" r="2"/>' + "".join(rot(a, '<path d="M12 10c-1.8-1.5-2.5-3.5-2.5-5.5a2.5 2.5 0 0 1 5 0c0 2-.7 4-2.5 5.5"/>') for a in (0, 120, 240)),
    "two-way-traffic": '<path d="M8 20V4M5 7l3-3 3 3M16 4v16M13 17l3 3 3-3"/>',
    "lane-merge": '<path d="M7 3v4c0 3.5 5 5 5 8.5V21M17 3v4c0 3.5-5 5-5 8.5"/>',
    "keep-left": '<circle cx="12" cy="12" r="9.5"/><path d="M16 8l-8 8M8 11v5h5"/>',
    "steep-grade": '<path d="M12 2.5 22 20H2zM6.5 17h11v-4.5z"/>',
    "fog-light": '<path d="M10 5C5.5 5 2.5 8 2.5 12s3 7 7.5 7c1.5 0 2-1 2-2.5v-9C12 6 11.5 5 10 5zM14.5 6.5H22M14.5 10.5H22M14.5 14H22M14.5 17.5H22M18 4c-1.5 2.5 1.5 5 0 8s1.5 5.5 0 8"/>',
    "parking-sensor": '<rect x="7" y="2" width="10" height="11" rx="2.5"/><path d="M8.5 6h7M8 16.5a6 6 0 0 0 8 0M5 19.5a10 10 0 0 0 14 0"/>',
    "selfie-stick": '<rect x="13" y="2.5" width="7.5" height="11" rx="1.5"/><path d="M15 13.5 4 21.5M16.75 11h.01"/>',
    "sightseeing-bus": '<path d="M4.5 18H3a1 1 0 0 1-1-1V9h20v8a1 1 0 0 1-1 1h-.5M8.5 18h7M2 13h20M2 4.5h20M2 4.5V9M7 4.5V9M12 4.5V9M17 4.5V9M22 4.5V9"/>' + wh(6.5, 18) + wh(17.5, 18),
    "car-top": '<rect x="6.5" y="2" width="11" height="20" rx="3.5"/><path d="M8 8.5c2.5-1 5.5-1 8 0M8 16c2.5 1 5.5 1 8 0M6.5 9.5H5M17.5 9.5H19"/>',
}

CAR_FRONT = '<path d="M4 11.5 6 6.4A2 2 0 0 1 7.9 5h8.2a2 2 0 0 1 1.9 1.4l2 5.1"/><path d="M5 19v1.5M19 19v1.5M8 15h.01M16 15h.01M10.5 15h3"/><rect x="2.5" y="11.5" width="19" height="7.5" rx="2"/>'

LAST = {
    "car-wheel": '<circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="12" r="5.5"/><path d="M12 12h.01"/>' + ticks(12, 12, 2, 5.5, 5, -90),
    "commuter-train": '<rect x="2" y="4" width="20" height="12" rx="2"/><path d="M2 9.5h20M9 9.5V16M15 9.5V16M5.5 4v5.5M18.5 4v5.5"/>' + wh(6, 18.5, 1.5) + wh(18, 18.5, 1.5),
    "car-alarm": '<g transform="translate(0 2.5)">' + CAR_FRONT + '</g><path d="M2.5 5.5a4 4 0 0 1 2-3M21.5 5.5a4 4 0 0 0-2-3"/>',
    "turn-signal": '<path d="M2 12 7.5 6.5v3.5h2.5v4H7.5v3.5zM22 12l-5.5-5.5v3.5H14v4h2.5v3.5z"/>',
    "low-beam": '<path d="M10 5C5.5 5 2.5 8 2.5 12s3 7 7.5 7c1.5 0 2-1 2-2.5v-9C12 6 11.5 5 10 5zM15 6l6.5 2M15 10.5l6.5 2M15 15l6.5 2"/>',
    "pocket-wifi": '<rect x="5" y="10" width="14" height="11" rx="2.5"/><path d="M8.5 6.5a5 5 0 0 1 7 0M6 3.5a8.5 8.5 0 0 1 12 0M9 15.5h.01M12 15.5h.01M15 15.5h.01"/>',
    "trailer": '<path d="M8 15H4a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-4M17 13h4.5"/>' + wh(10, 15),
}

SET = {
    "travel": {**VEHICLES, **AIRPORT, **ROAD, **NAVIGATION, **RENTAL, **GEAR, **WATER, **MORE_VEHICLES, **TRANSIT, **EXTRA, **MORE, **LAST},
}

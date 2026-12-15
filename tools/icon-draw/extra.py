# Base icons added for 1.2.0, same rules: 24 grid, 2px round stroke, drawn for this project.
# Runs after core.py and more.py in one namespace, so star(), wave() and HEART are available.
import math


def pt(cx, cy, r, deg):
    a = math.radians(deg)
    return cx + r * math.cos(a), cy + r * math.sin(a)


def f(v):
    return f"{v:.2f}".rstrip("0").rstrip(".")


def rays(n, r1, r2, start=0, cx=12, cy=12):
    d = ""
    for i in range(n):
        x1, y1 = pt(cx, cy, r1, start + i * 360 / n)
        x2, y2 = pt(cx, cy, r2, start + i * 360 / n)
        d += f"M{f(x1)} {f(y1)}L{f(x2)} {f(y2)}"
    return d


def rot(deg, inner):
    return f'<g transform="rotate({deg} 12 12)">{inner}</g>'


def snowflake():
    d = ""
    for a in (90, 30, -30):
        for s in (0, 180):
            x1, y1 = pt(12, 12, 9.5, a + s)
            d += f"M12 12L{f(x1)} {f(y1)}"
            cx, cy = pt(12, 12, 7, a + s)
            for side in (-1, 1):
                bx, by = pt(cx, cy, 2, a + s + 180 + side * 50)
                d += f"M{f(cx)} {f(cy)}L{f(bx)} {f(by)}"
    return f'<path d="{d}"/>'


def cog():
    pts = []
    for i in range(8):
        a = i * 45
        for r, da in ((7, -14), (9.5, -8), (9.5, 8), (7, 14)):
            x, y = pt(12, 12, r, a + da)
            pts.append(f"{f(x)} {f(y)}")
    return '<path d="M' + "L".join(pts) + 'z"/><circle cx="12" cy="12" r="3"/>'


def virus():
    d = ""
    for i in range(8):
        a = i * 45
        x1, y1 = pt(12, 12, 5.5, a)
        x2, y2 = pt(12, 12, 8.5, a)
        d += f"M{f(x1)} {f(y1)}L{f(x2)} {f(y2)}"
        bx1, by1 = pt(x2, y2, 1.4, a + 90)
        bx2, by2 = pt(x2, y2, 1.4, a - 90)
        d += f"M{f(bx1)} {f(by1)}L{f(bx2)} {f(by2)}"
    return f'<circle cx="12" cy="12" r="5.5"/><path d="{d}M10.5 11h.01M13.5 13.5h.01"/>'


def fan():
    blade = '<path d="M12 10.5C11 7.5 11.8 3.5 14.8 3.5c2 0 2.7 2.5 1.2 4.2-1.2 1.4-2.6 2-4 2.8z"/>'
    return blade + rot(120, blade) + rot(240, blade) + '<circle cx="12" cy="12" r="1.5"/>'


CLOUD_RAIN = "M7 16.5a4 4 0 0 1-.5-8A5.5 5.5 0 0 1 17.5 8a4.25 4.25 0 0 1-.5 8.5z"
CLOUD_OPEN = "M7 16.5a4 4 0 0 1-.5-8A5.5 5.5 0 0 1 17.5 8a4.25 4.25 0 0 1-.5 8.5M7 16.5h1M16 16.5h1"
CLOUD_SMALL = "M7.5 14a3.5 3.5 0 0 1-.5-7A5 5 0 0 1 16.8 6.5a3.75 3.75 0 0 1-.3 7.5z"
FILE = "M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5"
SPEAKER = "M11 5 6.5 9H3.5v6h3l4.5 4z"
FACE = '<circle cx="12" cy="12" r="9"/>'
EYES = "M9 9.5h.01M15 9.5h.01"
THUMB = "M7 10.5v10M3.5 10.5H7l3.5-7a2.3 2.3 0 0 1 3.3 2.6L13 10h5.3a2 2 0 0 1 2 2.4l-1.3 6.5a2 2 0 0 1-2 1.6H3.5z"

TEXT = {
    "bold": '<path d="M7 4h6a3.75 3.75 0 0 1 0 7.5H7zM7 11.5h7a4.25 4.25 0 0 1 0 8.5H7z"/>',
    "italic": '<path d="M10 4h8M6 20h8M14.5 4l-5 16"/>',
    "underline": '<path d="M6.5 4v7a5.5 5.5 0 0 0 11 0V4M5 20.5h14"/>',
    "strikethrough": '<path d="M16.5 6.5C15.7 5 14 4 12 4 9.2 4 7 5.5 7 8c0 1.5.8 2.6 2.5 3.3M4 12h16M7.5 16.5c.8 2 2.5 3.5 4.8 3.5 3 0 5.2-1.5 5.2-4 0-.9-.3-1.6-.8-2.2"/>',
    "align-left": '<path d="M4 6h16M4 10h10M4 14h16M4 18h10"/>',
    "align-center": '<path d="M4 6h16M7 10h10M4 14h16M7 18h10"/>',
    "align-right": '<path d="M4 6h16M10 10h10M4 14h16M10 18h10"/>',
    "align-justify": '<path d="M4 6h16M4 10h16M4 14h16M4 18h16"/>',
    "list": '<path d="M9 6h11M9 12h11M9 18h11M4.5 6h.01M4.5 12h.01M4.5 18h.01"/>',
    "list-ordered": '<path d="M11 6h9M11 12h9M11 18h9M4 5l1.5-1v4.5M4 11a1.5 1.5 0 0 1 3 0c0 1.5-3 2-3 3.5h3M4 17h2.8l-1.4 1.6a1.3 1.3 0 1 1-1.4 1.9"/>',
    "list-check": '<path d="M11 6h9M11 12h9M11 18h9M3.5 6l1.5 1.5 3-3M3.5 12l1.5 1.5 3-3M3.5 18l1.5 1.5 3-3"/>',
    "heading": '<path d="M6 4v16M18 4v16M6 12h12"/>',
    "heading-1": '<path d="M4 5v14M13 5v14M4 12h9M17 10l3-2v11"/>',
    "heading-2": '<path d="M4 5v14M13 5v14M4 12h9M16.5 11a2 2 0 0 1 4 0c0 2-4 3.5-4 7h4"/>',
    "heading-3": '<path d="M4 5v14M13 5v14M4 12h9M16.5 9h4l-2.2 3a2.4 2.4 0 1 1-1.8 4.3"/>',
    "type": '<path d="M4 7V4h16v3M12 4v16M9 20h6"/>',
    "code": '<path d="m8 7-5 5 5 5M16 7l5 5-5 5"/>',
    "code-slash": '<path d="m7.5 7-4.5 5 4.5 5M16.5 7l4.5 5-4.5 5M14 4l-4 16"/>',
    "indent": '<path d="M4 6h16M11 10h9M11 14h9M4 18h16M4 9.5 7 12l-3 2.5"/>',
    "outdent": '<path d="M4 6h16M11 10h9M11 14h9M4 18h16M7 9.5 4 12l3 2.5"/>',
    "pilcrow": '<path d="M13 4v16M17 4v16M19 4H9.5a4.5 4.5 0 0 0 0 9H13"/>',
    "eraser": '<path d="M7 20.5h13M4.6 15.4 14.4 5.6a2 2 0 0 1 2.8 0l2.2 2.2a2 2 0 0 1 0 2.8L10 20H8.5l-3.9-3.9a.5.5 0 0 1 0-.7zM9 11l5 5"/>',
    "wrap-text": '<path d="M4 6h16M4 12h13a3 3 0 0 1 0 6h-4M15 16l-2 2 2 2M4 18h5"/>',
    "quote-block": '<path d="M4 4v16M9 7h11M9 12h11M9 17h7"/>',
}

LAYOUT = {
    "layout-grid": '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
    "layout-list": '<rect x="3.5" y="4" width="5" height="5" rx="1"/><rect x="3.5" y="15" width="5" height="5" rx="1"/><path d="M12 5h8.5M12 8h5M12 16h8.5M12 19h5"/>',
    "layout-dashboard": '<rect x="3.5" y="3.5" width="7" height="9" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="5" rx="1.5"/><rect x="13.5" y="11.5" width="7" height="9" rx="1.5"/><rect x="3.5" y="15.5" width="7" height="5" rx="1.5"/>',
    "columns-2": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M12 3.5v17"/>',
    "columns-3": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M9.2 3.5v17M14.8 3.5v17"/>',
    "rows-2": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M3.5 12h17"/>',
    "rows-3": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M3.5 9.2h17M3.5 14.8h17"/>',
    "grid-3x3": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M3.5 9.2h17M3.5 14.8h17M9.2 3.5v17M14.8 3.5v17"/>',
    "sidebar-left": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M9 3.5v17"/>',
    "sidebar-right": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M15 3.5v17"/>',
    "panel-top": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M3.5 9h17"/>',
    "panel-bottom": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M3.5 15h17"/>',
    "app-window": '<rect x="2.5" y="4" width="19" height="16" rx="2"/><path d="M2.5 8.5h19M6 6.25h.01M9 6.25h.01"/>',
    "kanban": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M8 7.5v6M12 7.5v9.5M16 7.5v4"/>',
    "maximize": '<path d="M8 3.5H5.5a2 2 0 0 0-2 2V8M16 3.5h2.5a2 2 0 0 1 2 2V8M20.5 16v2.5a2 2 0 0 1-2 2H16M8 20.5H5.5a2 2 0 0 1-2-2V16"/>',
    "minimize": '<path d="M8 3.5V6a2 2 0 0 1-2 2H3.5M20.5 8H18a2 2 0 0 1-2-2V3.5M16 20.5V18a2 2 0 0 1 2-2h2.5M3.5 16H6a2 2 0 0 1 2 2v2.5"/>',
    "expand": '<path d="M14 3.5h6.5V10M20.5 3.5 14 10M10 20.5H3.5V14M3.5 20.5 10 14"/>',
    "shrink": '<path d="M20.5 3.5 14 10M14 4.5V10h5.5M3.5 20.5 10 14M10 19.5V14H4.5"/>',
    "align-top": '<path d="M4 3.5h16"/><rect x="6" y="7" width="4" height="11" rx="1"/><rect x="14" y="7" width="4" height="7" rx="1"/>',
    "align-bottom": '<path d="M4 20.5h16"/><rect x="6" y="6" width="4" height="11" rx="1"/><rect x="14" y="10" width="4" height="7" rx="1"/>',
    "align-middle": '<path d="M3 12h3M10 12h4M18 12h3"/><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="8" width="4" height="8" rx="1"/>',
    "align-start": '<path d="M3.5 4v16"/><rect x="7" y="6" width="11" height="4" rx="1"/><rect x="7" y="14" width="7" height="4" rx="1"/>',
    "align-end": '<path d="M20.5 4v16"/><rect x="6" y="6" width="11" height="4" rx="1"/><rect x="10" y="14" width="7" height="4" rx="1"/>',
    "align-center-x": '<path d="M12 3v3M12 10v4M12 18v3"/><rect x="5" y="6" width="14" height="4" rx="1"/><rect x="8" y="14" width="8" height="4" rx="1"/>',
    "frame": '<path d="M7.5 3v18M16.5 3v18M3 7.5h18M3 16.5h18"/>',
}

CHARTS = {
    "chart-column": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5M8.5 16.5v-5M13 16.5v-9M17.5 16.5v-3"/>',
    "chart-bar": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5M7.5 7.5h6M7.5 12h10M7.5 16.5h4"/>',
    "chart-line": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5M7.5 16l3.5-5 3.5 2.5 5-6.5"/>',
    "chart-down": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5"/><path d="m7.5 8 4 4 3-3 5.5 5.5M16 14.5h4v-4"/>',
    "chart-area": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5M7.5 16.5V13l3.5-4 3.5 3 5-5v9.5z"/>',
    "chart-scatter": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5M8 15h.01M11 11h.01M14.5 13h.01M17.5 8h.01M18 13.5h.01M9.5 7.5h.01"/>',
    "chart-pie": '<path d="M11 4a8 8 0 1 0 9 9h-9z"/><path d="M14 2.5A8 8 0 0 1 21.5 10H14z"/>',
    "chart-donut": '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><path d="M12 3v5M16 12h5"/>',
    "gauge": '<path d="M3.5 16a8.5 8.5 0 1 1 17 0M12 16l4-5"/><path d="M12 16h.01"/>',
    "activity": '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
    "presentation": '<path d="M3 4h18M4 4v10a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V4M12 15v3M8 21l4-3 4 3M8 11l2.5-2.5 2 2L16 7.5"/>',
    "trending-up": '<path d="m3 17 6-6 4 4 8-8M15 7h6v6"/>',
    "trending-down": '<path d="m3 7 6 6 4-4 8 8M15 17h6v-6"/>',
}

MEDIA2 = {
    "media-play": '<path d="M7 4.5v15l12-7.5z"/>',
    "media-pause": '<rect x="6" y="4.5" width="4" height="15" rx="1"/><rect x="14" y="4.5" width="4" height="15" rx="1"/>',
    "media-stop": '<rect x="5" y="5" width="14" height="14" rx="2"/>',
    "skip-forward": '<path d="M5 5v14l10-7zM19 5v14"/>',
    "skip-back": '<path d="M19 5v14L9 12zM5 5v14"/>',
    "fast-forward": '<path d="M3 6v12l8.5-6zM12.5 6v12l8.5-6z"/>',
    "rewind": '<path d="M21 6v12l-8.5-6zM11.5 6v12L3 12z"/>',
    "repeat": '<path d="M17 2.5 20.5 6 17 9.5M3.5 11V9.5A3.5 3.5 0 0 1 7 6h13.5M7 21.5 3.5 18 7 14.5M20.5 13v1.5A3.5 3.5 0 0 1 17 18H3.5"/>',
    "shuffle": '<path d="M3 7h3.5c2 0 3.5 1 4.5 2.5l3 5c1 1.5 2.5 2.5 4.5 2.5H21M3 17h3.5c2 0 3.5-1 4.5-2.5M14 9.5c1-1.5 2.5-2.5 4.5-2.5H21M18 4l3 3-3 3M18 14l3 3-3 3"/>',
    "record": '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3.5" fill="currentColor" stroke="none"/>',
    "eject": '<path d="m12 4 7.5 9h-15zM4.5 18.5h15"/>',
    "volume-low": f'<path d="{SPEAKER}M15 9.5a3.5 3.5 0 0 1 0 5"/>',
    "volume-high": f'<path d="{SPEAKER}M15 9.5a3.5 3.5 0 0 1 0 5M18 6.5a8 8 0 0 1 0 11"/>',
    "volume-off": f'<path d="{SPEAKER}M16 9.5l5 5M21 9.5l-5 5"/>',
    "film": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7.5 3v18M16.5 3v18M3 7.5h4.5M3 12h18M3 16.5h4.5M16.5 7.5H21M16.5 16.5H21"/>',
    "disc": '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/><path d="M7.5 7.5A6.4 6.4 0 0 1 12 5.6"/>',
    "radio": '<rect x="3" y="8" width="18" height="12" rx="2"/><path d="M6.5 8 16 3.5M6.5 12.5h3M6.5 15.5h3"/><circle cx="15.5" cy="14" r="2.5"/>',
    "cast": '<path d="M3 8V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6M3 12a8 8 0 0 1 8 8M3 16a4 4 0 0 1 4 4M3 20h.01"/>',
    "headphones": '<path d="M3.5 18v-5a8.5 8.5 0 0 1 17 0v5M20.5 15h-2a1 1 0 0 0-1 1v3.5a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1zM3.5 15h2a1 1 0 0 1 1 1v3.5a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1z"/>',
    "list-music": '<path d="M3.5 6h12M3.5 11h12M3.5 16h7M19 18V9.5l2.5-1"/><circle cx="17" cy="18" r="2"/>',
    "clapperboard": '<path d="M3.5 10h17v9a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 19zM3.5 10 3 6.5a1.5 1.5 0 0 1 1.2-1.7l13.4-2.4a1.5 1.5 0 0 1 1.7 1.2l.5 3M8 4.3l2.5 4.8M13.5 3.3l2.5 4.8"/>',
}

DEVICES = {
    "monitor": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M8.5 21h7M12 16.5V21"/>',
    "smartphone": '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
    "laptop": '<path d="M4.5 15.5V6a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v9.5M2.5 19h19l-2-3.5h-15z"/>',
    "tablet": '<rect x="4" y="2.5" width="16" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
    "watch": '<rect x="6" y="6" width="12" height="12" rx="3"/><path d="m9 6 .7-3.5h4.6L15 6M9 18l.7 3.5h4.6L15 18M12 9.5V12l1.5 1.5"/>',
    "tv": '<rect x="2.5" y="6.5" width="19" height="13" rx="2"/><path d="m8 2.5 4 4 4-4"/>',
    "keyboard": '<rect x="2" y="5.5" width="20" height="13" rx="2"/><path d="M6 9.5h.01M10 9.5h.01M14 9.5h.01M18 9.5h.01M6 12.5h.01M18 12.5h.01M10 12.5h.01M14 12.5h.01M8 15.5h8"/>',
    "mouse": '<rect x="6" y="3" width="12" height="18" rx="6"/><path d="M12 7v3"/>',
    "server": '<rect x="3" y="3.5" width="18" height="7" rx="2"/><rect x="3" y="13.5" width="18" height="7" rx="2"/><path d="M7 7h.01M7 17h.01"/>',
    "database": '<ellipse cx="12" cy="5.5" rx="8" ry="2.5"/><path d="M4 5.5v13c0 1.4 3.6 2.5 8 2.5s8-1.1 8-2.5v-13M4 12c0 1.4 3.6 2.5 8 2.5s8-1.1 8-2.5"/>',
    "hard-drive": '<path d="m2.5 14 3-9a1.5 1.5 0 0 1 1.4-1h10.2a1.5 1.5 0 0 1 1.4 1l3 9"/><rect x="2.5" y="13" width="19" height="7" rx="2"/><path d="M6.5 16.5h.01M10 16.5h.01"/>',
    "cpu": '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2.5V5M15 2.5V5M9 19v2.5M15 19v2.5M2.5 9H5M2.5 15H5M19 9h2.5M19 15h2.5"/>',
    "battery": '<rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 10.5v3"/>',
    "battery-low": '<rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 10.5v3M5.5 10.5v3"/>',
    "battery-medium": '<rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 10.5v3M5.5 10.5v3M9 10.5v3"/>',
    "battery-full": '<rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 10.5v3M5.5 10.5v3M9 10.5v3M12.5 10.5v3M15.5 10.5v3"/>',
    "battery-charging": '<rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 10.5v3M11.5 9l-2 3h3l-2 3"/>',
    "plug": '<path d="M9 2.5V7M15 2.5V7M6 7h12v3a6 6 0 0 1-12 0zM12 16v5.5"/>',
    "power": '<path d="M12 3v8.5M7 5.5a8 8 0 1 0 10 0"/>',
    "signal": '<path d="M4 20v-2M9 20v-6M14 20V10M19 20V6"/>',
    "gamepad": '<path d="M6 8.5h12a4 4 0 0 1 4 4v1a4 4 0 0 1-7 2.6l-.4-.6H9.4l-.4.6A4 4 0 0 1 2 13.5v-1a4 4 0 0 1 4-4zM6.5 12.5h3M8 11v3M15.5 12h.01M17.5 13.5h.01"/>',
    "speaker": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><circle cx="12" cy="14" r="3.5"/><path d="M12 6.5h.01"/>',
    "webcam": '<circle cx="12" cy="10" r="7"/><circle cx="12" cy="10" r="2.5"/><path d="M8 21h8M12 17v4"/>',
    "router": '<rect x="2.5" y="13" width="19" height="7" rx="2"/><path d="M6.5 16.5h.01M10 16.5h.01M17 13V7M14 6a4 4 0 0 1 6 0"/>',
    "printer-3d": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 8h18M9 8v3h6V8M8 17h8"/>',
    "satellite-dish": '<path d="M4.5 9.5a10 10 0 0 0 10 10zM9.5 14.5 13 11M13 11h.01M15 5a4 4 0 0 1 4 4M15 2a7 7 0 0 1 7 7M7 21l2-3"/>',
}

COMM = {
    "at-sign": '<circle cx="12" cy="12" r="4"/><path d="M16 8v5.5a2.5 2.5 0 0 0 5 0V12a9 9 0 1 0-3.5 7.1"/>',
    "send": '<path d="M21 3 10.5 13.5M21 3l-6.5 18-4-7.5L3 9.5z"/>',
    "inbox": '<path d="M3 13.5V18a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4.5L18 5.5a1.5 1.5 0 0 0-1.4-1H7.4a1.5 1.5 0 0 0-1.4 1zM3 13.5h5l1.5 2.5h5l1.5-2.5h5"/>',
    "reply": '<path d="M9.5 6 4 11.5 9.5 17M4 11.5h10a6 6 0 0 1 6 6v1"/>',
    "forward": '<path d="m14.5 6 5.5 5.5-5.5 5.5M20 11.5H10a6 6 0 0 0-6 6v1"/>',
    "mail-open": '<path d="m3 10 9-6 9 6v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM3 10l9 6 9-6"/>',
    "message-circle": '<path d="M7.5 19.5A9 9 0 1 0 4.5 16.5L3 21z"/>',
    "messages": '<path d="M15 8h3.5a2 2 0 0 1 2 2v7.5l-3-2.5H11a2 2 0 0 1-2-2v-1M3 5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H7l-4 3z"/>',
    "chat-dots": '<path d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H9.5L5 20.5V17a2 2 0 0 1-2-2z"/><path d="M8 10.5h.01M12 10.5h.01M16 10.5h.01"/>',
    "contact": '<rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="10" r="2.5"/><path d="M8.5 16.5a3.5 3.5 0 0 1 7 0M3 7.5h2M3 12h2M3 16.5h2"/>',
    "phone-call": '<path d="M8.5 3.5H6a2 2 0 0 0-2 2c0 8 6.5 14.5 14.5 14.5a2 2 0 0 0 2-2v-2.5l-4-1.5-2 2a11 11 0 0 1-5-5l2-2zM14.5 3a6.5 6.5 0 0 1 6.5 6.5M14.5 6.5a3 3 0 0 1 3 3"/>',
    "voicemail": '<circle cx="6.5" cy="12" r="3.5"/><circle cx="17.5" cy="12" r="3.5"/><path d="M6.5 15.5h11"/>',
    "rss": '<path d="M4 11a9 9 0 0 1 9 9M4 4a16 16 0 0 1 16 16M5 19h.01"/>',
    "hash": '<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',
    "video-call": '<rect x="2.5" y="6" width="13" height="12" rx="2"/><path d="m15.5 10.5 6-3.5v10l-6-3.5"/><circle cx="9" cy="10.5" r="1.8"/><path d="M5.8 15a3.5 3.5 0 0 1 6.4 0"/>',
    "translate": '<path d="M3.5 5h9M8 3v2M10.5 5c-.5 4-3 7-6.5 9M6 8.5c1 2 3 3.5 5.5 4.5M13 21l4-9.5 4 9.5M14.5 18h5"/>',
}

SHOP = {
    "shopping-bag": '<path d="M6 7h12l1 14H5zM9 10V6.5a3 3 0 0 1 6 0V10"/>',
    "basket": '<path d="M3 10h18l-2 10H5zM7.5 10l3-6M16.5 10l-3-6M9.5 14v3M14.5 14v3"/>',
    "barcode": '<path d="M3.5 5v14M7 5v14M11 5v14M14 5v14M17.5 5v14M20.5 5v14"/>',
    "scan": '<path d="M3.5 8V5.5a2 2 0 0 1 2-2H8M16 3.5h2.5a2 2 0 0 1 2 2V8M20.5 16v2.5a2 2 0 0 1-2 2H16M8 20.5H5.5a2 2 0 0 1-2-2V16M7 12h10"/>',
    "handbag": '<path d="M4 10h16l-1.5 10h-13zM8 10a4 4 0 0 1 8 0"/>',
    "shirt": '<path d="M8.5 3.5 4 6 2.5 11l3.5 1.5v8h12v-8l3.5-1.5L20 6l-4.5-2.5c0 2-1.5 3.5-3.5 3.5S8.5 5.5 8.5 3.5z"/>',
    "gem": '<path d="M6.5 3.5h11L21 9l-9 11.5L3 9zM3 9h18M9.5 3.5 8 9l4 11.5L16 9l-1.5-5.5"/>',
    "scale": '<path d="M12 3.5v17M7 20.5h10M4.5 7h15M4.5 7 2 13a3 3 0 0 0 5 0zM19.5 7 17 13a3 3 0 0 0 5 0z"/>',
    "percent": '<path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
    "coupon": '<path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1.5a2.5 2.5 0 0 0 0 5V16a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1.5a2.5 2.5 0 0 0 0-5z"/><path d="m9.5 14.5 5-5M10 10h.01M14 14h.01"/>',
    "piggy-bank": '<path d="M19 10.5c.6.6 1 1.5 1 2.5h1.5v3h-2l-1.5 2v2.5h-2.5V19h-5v1.5H8V18c-2-1-3.5-3-3.5-5.5 0-3.5 3-6 7-6h3c1 0 2 .3 2.8.7l2.2-1.7zM15.5 11h.01M4.5 11.5c-1 0-2-.5-2-1.5"/>',
    "banknote": '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/>',
    "safe": '<rect x="3" y="3.5" width="18" height="16" rx="2"/><circle cx="12" cy="11.5" r="3.5"/><path d="M12 8v.01M6 19.5V21M18 19.5V21"/>',
    "dollar": '<path d="M12 3v18M16.5 7C16 5.5 14.3 4.5 12 4.5 9.5 4.5 7.5 5.8 7.5 8s2 3 4.5 3.5 4.5 1.5 4.5 3.8-2 3.7-4.5 3.7c-2.3 0-4-1-4.5-2.5"/>',
    "rupiah": '<path d="M4 18V6h3.5a3 3 0 0 1 0 6H4M7 12l3 6M13 21v-9h2.5a3 3 0 0 1 0 6H13"/>',
    "invoice": '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 11.5h6M13 15h2"/>',
    "hand-coins": '<path d="M3 15.5h3l4.5 1.5h3a1.5 1.5 0 0 1 0 3H9M14 18.5l5.5-2a1.5 1.5 0 0 1 1.5 2.5L14 22.5H7L3 20.5"/><circle cx="15" cy="7" r="3.5"/><circle cx="8" cy="10" r="2.5"/>',
    "box-open": '<path d="M3.5 8 12 12l8.5-4M12 12v9M3.5 8v8.5L12 21l8.5-4.5V8M3.5 8 7 4l8.5 4M20.5 8 17 4 8.5 8"/>',
}

WEATHER = {
    "cloud-lightning": f'<path d="{CLOUD_OPEN}M12.5 13 10.5 17h3l-2 4"/>',
    "cloud-snow": f'<path d="{CLOUD_RAIN}M8.5 19.5h.01M12 21h.01M15.5 19.5h.01"/>',
    "cloud-drizzle": f'<path d="{CLOUD_RAIN}M8 19.5v1.5M12 19.5v1.5M16 19.5v1.5"/>',
    "cloud-fog": f'<path d="{CLOUD_SMALL}M5 17.5h14M8 20.5h8"/>',
    "cloud-moon": f'<path d="M10 7.5A4 4 0 1 1 5.5 3a3 3 0 0 0 4.5 4.5z"/><g transform="translate(2 5)"><path d="{CLOUD_SMALL}"/></g>',
    "cloudy": f'<g transform="translate(3 -1)"><path d="M7.5 14a3.5 3.5 0 0 1-.5-7A5 5 0 0 1 16.8 6.5"/></g><g transform="translate(-1 5)"><path d="{CLOUD_SMALL}"/></g>',
    "snowflake": snowflake(),
    "rainbow": '<path d="M3 18a9 9 0 0 1 18 0M6.5 18a5.5 5.5 0 0 1 11 0M10 18a2 2 0 0 1 4 0"/>',
    "tornado": '<path d="M21 4H3M18 8H6M19 12H9M16 16h-6M11 20H9"/>',
    "sunset": '<path d="M3 18h18M6 18a6 6 0 0 1 12 0M12 3v5.5M9.5 6l2.5 2.5L14.5 6M4.2 11.2l1.6 1.6M19.8 11.2l-1.6 1.6M8 21h8"/>',
    "droplets": '<path d="M8 4s4.5 4.8 4.5 8a4.5 4.5 0 0 1-9 0C3.5 8.8 8 4 8 4zM16.5 10s4 4.3 4 7a4 4 0 0 1-8 0"/>',
    "sun-moon": '<path d="M12 3a9 9 0 1 0 9 9 6.5 6.5 0 0 1-9-9z"/><path d="M17 3v1.5M21 7h-1.5M19.8 4.2l-1 1"/>',
    "thermometer-sun": '<path d="M17 14.8V5a2 2 0 0 0-4 0v9.8a4 4 0 1 0 4 0zM3 7.5h1.5M8.5 2v1.5M4.5 3.5l1 1M8.5 6.5a2 2 0 1 0-3 1.7"/>',
    "waves-sun": '<path d="M12 3v1.5M5.6 5.6l1.1 1.1M18.4 5.6l-1.1 1.1M3 12h1.5M19.5 12H21M7.5 12a4.5 4.5 0 0 1 9 0"/>' + wave(16) + wave(20),
}

ANIMALS = {
    "paw": '<path d="M8 17.5c0-2.6 1.8-4.5 4-4.5s4 1.9 4 4.5c0 1.8-1.5 3-4 3s-4-1.2-4-3z"/><circle cx="5.8" cy="11" r="1.8"/><circle cx="9.5" cy="6.5" r="1.8"/><circle cx="14.5" cy="6.5" r="1.8"/><circle cx="18.2" cy="11" r="1.8"/>',
    "bird": '<path d="M16 7.5h.01M3.5 19.5c4.5 0 8-1 10.5-4 2-2.5 2.5-5 3-7L21 8l-3.5-2C16 4 13.5 4 12.5 5.5c-1 1.6-.7 3.6.3 5-3 .8-6.3 3.5-9.3 9z"/>',
    "cat": '<path d="M5 10.5 4 3.5l5 3h6l5-3-1 7c1 1.3 1.5 2.8 1.5 4.3C20.5 19 16.5 21 12 21s-8.5-2-8.5-6.2c0-1.5.5-3 1.5-4.3z"/><path d="M9 13.5h.01M15 13.5h.01M11 16.5h2l-1 1z"/>',
    "dog": '<path d="M8 4.5c-2 0-4.5 1-4.5 3.5 0 2 .5 4 2 5.5V17c0 2.5 3 4 6.5 4s6.5-1.5 6.5-4v-3.5c1.5-1.5 2-3.5 2-5.5 0-2.5-2.5-3.5-4.5-3.5-1.5 0-2.5.5-4 .5s-2.5-.5-4-.5z"/><path d="M9.5 11.5h.01M14.5 11.5h.01M11 15h2l-1 1.2z"/>',
    "rabbit": '<circle cx="12" cy="15" r="5.5"/><path d="M10 10C9 7 8.5 3 10 2.5s2.5 3.5 2 7.2M14 10c1-3 1.5-7 0-7.5S11.5 6 12 9.7M10 14.5h.01M14 14.5h.01"/>',
    "turtle": '<path d="M4 15a8 7 0 0 1 16 0zM8 15l1.5-3.5h5L16 15M6.5 15v2.5M17.5 15v2.5M3.5 15h17"/><circle cx="20.5" cy="12.5" r="1.5"/>',
    "bug": '<rect x="8" y="8" width="8" height="12" rx="4"/><path d="M9.5 8a2.5 2.5 0 0 1 5 0M10 5.5 8.5 3M14 5.5 15.5 3M12 12v8M8 11.5 4.5 10M8 15H4M8 18.5 4.5 20M16 11.5l3.5-1.5M16 15h4M16 18.5l3.5 1.5"/>',
    "butterfly": '<path d="M12 8C9.5 4 4 2.5 3.5 6s1.5 6 5.5 6c-3 .5-4.5 3-3.5 5s4.5 2 6.5-3M12 8c2.5-4 8-5.5 8.5-2s-1.5 6-5.5 6c3 .5 4.5 3 3.5 5s-4.5 2-6.5-3M12 7v12"/>',
    "snail": '<circle cx="13" cy="13" r="6"/><path d="M13 13a1.5 1.5 0 0 1 1.5-1.5 3 3 0 0 1 3 3A4.5 4.5 0 0 1 13 19M2.5 19h16.5M2.5 19c0-1.5.5-4 2-5.5M4.5 13.5 3.5 10M6 14l.5-3.5"/>',
    "feather": '<path d="M20.5 3.5C12 4 6.5 9 6.5 17v3.5M6.5 17c6 0 11.5-4 14-13.5M3.5 20.5h6M10.5 13.5l4-4"/>',
    "bone": '<path d="m8.5 15.5 7-7a2.5 2.5 0 1 1 3.5-3 2.5 2.5 0 1 1-3 3.5l-7 7a2.5 2.5 0 1 1-3.5 3 2.5 2.5 0 1 1 3-3.5z"/>',
    "egg": '<path d="M12 21.5c-4 0-6.5-3-6.5-7C5.5 9 8.5 2.5 12 2.5S18.5 9 18.5 14.5c0 4-2.5 7-6.5 7z"/>',
    "shell": '<path d="M12 20.5c-5 0-8.5-3-8.5-7.5C3.5 8 7 4 12 4s8.5 4 8.5 9c0 4.5-3.5 7.5-8.5 7.5zM12 20.5V4M12 20.5 6.5 6M12 20.5l5.5-14.5M12 20.5 3.8 11M12 20.5l8.2-9.5"/>',
}

FOOD2 = {
    "pizza": '<path d="M12 21 3.5 5.5a16 16 0 0 1 17 0zM5.5 9a12 12 0 0 1 13 0M10 12h.01M14 13h.01M12 16.5h.01"/>',
    "cookie": '<circle cx="12" cy="12" r="9"/><path d="M9 8h.01M15 9.5h.01M8.5 14h.01M13 15.5h.01M12 11.5h.01"/>',
    "donut": '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>',
    "carrot": '<path d="M15.5 8.5c-2-2-5-1.5-6.5.5L3.5 20.5 15 15c2-1 3-4.5.5-6.5zM15.5 8.5 19 5M16 4.5l-1 4M20 9l-4.5.5M8 12.5l2 2M10.5 17 9 15.5"/>',
    "cherry": '<circle cx="7.5" cy="16.5" r="3.5"/><circle cx="16.5" cy="17" r="3.5"/><path d="M7.5 13c1-4 3.5-7.5 7-9.5M16.5 13.5c-.5-4-1.5-7-2-10M14.5 3.5c1.5-1 4-1 5.5.5"/>',
    "grape": '<circle cx="8" cy="9.5" r="2"/><circle cx="12" cy="9.5" r="2"/><circle cx="16" cy="9.5" r="2"/><circle cx="10" cy="13.5" r="2"/><circle cx="14" cy="13.5" r="2"/><circle cx="12" cy="17.5" r="2"/><path d="M12 7.5v-4l2.5-1"/>',
    "citrus": '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="5"/><path d="M12 7v10M7.7 9.5l8.6 5M7.7 14.5l8.6-5"/>',
    "milk": '<path d="M8 2.5h8M8.5 2.5v3L6.5 9v11a1 1 0 0 0 1 1h9a1 1 0 0 0 1-1V9l-2-3.5v-3M6.5 13h11"/>',
    "glass": '<path d="M7.5 3h9l.5 5a5 5 0 0 1-10 0zM12 13v8M8.5 21h7M7.2 7h9.6"/>',
    "cup-soda": '<path d="M5.5 8h13l-1.5 13h-10zM4.5 8h15M12.5 8l1-5h3M6 12.5h12"/>',
    "popsicle": '<path d="M7 15.5v-8a5 5 0 0 1 10 0v8zM12 15.5v6"/>',
    "soup": '<path d="M3.5 12h17a8.5 8.5 0 0 1-17 0zM8 3.5c1 1 1 2 0 3s-1 2 0 3M12 3.5c1 1 1 2 0 3s-1 2 0 3M16 3.5c1 1 1 2 0 3s-1 2 0 3"/>',
    "egg-fried": '<path d="M5 9c1.5-4.5 7-6 10.5-4S21 10 20 14s-4 6.5-8.5 6S3.5 13.5 5 9z"/><circle cx="12" cy="12" r="3"/>',
    "bread": '<path d="M6 21V11.5C3 11 2.5 4 8 3.5h8c5.5.5 5 7.5 2 8V21z"/>',
    "candy": rot(-45, '<rect x="7.5" y="8.5" width="9" height="7" rx="3.5"/><path d="M7.5 12 4 9v6zM16.5 12 20 9v6z"/>'),
    "tea": '<path d="M4.5 9h11v4a5.5 5.5 0 0 1-11 0zM15.5 10h1a2.5 2.5 0 0 1 0 5h-1.3M3 21h15M10 9V5.5"/><rect x="8.5" y="3" width="3" height="3" rx=".5"/>',
    "chili": '<path d="M8.5 7c-1 4-2 8.5-5.5 13 6.5 0 12-3.5 13.5-9.5.4-2-.3-3.5-2-4.3C12.5 5.2 10 5.5 8.5 7zM13 6.3c0-1.5.8-2.8 2.5-3.5"/>',
    "sandwich": '<path d="M3 9.5 12 4l9 5.5zM3.5 13h17M4 16.5c2.5-1.5 5.5-1.5 8 0s5.5 1.5 8 0M3.5 20h17"/>',
}

TRAVEL2 = {
    "plane-takeoff": '<path d="M2.5 21h19M5.5 15l12-6.5c1.5-.8 3.5-.4 4 .8.4.9-.2 2-1.2 2.5L6.5 18.5 3 16l1.5-.8 1.5 1zM9 13 6.5 7.5l2-1 5 3.5"/>',
    "ship": '<path d="M3 15l1.5 5.5h15L21 15zM5 15V9.5h14V15M8 9.5V6h8v3.5M12 6V3"/>',
    "taxi": '<path d="m5 11 1.5-4.5a2 2 0 0 1 1.9-1.5h7.2a2 2 0 0 1 1.9 1.5L19 11M5 17v2.5M19 17v2.5M7 14h.01M17 14h.01M10 5V3h4v2"/><rect x="3" y="11" width="18" height="6" rx="2"/>',
    "fuel": '<path d="M4 20.5V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v15.5M3 20.5h12M4 10h10M14 9.5h2a2 2 0 0 1 2 2V16a1.5 1.5 0 0 0 3 0V8.5L18 5.5"/>',
    "restroom": '<circle cx="7" cy="5" r="1.5"/><circle cx="17" cy="5" r="1.5"/><path d="M5 9.5h4v5h-.5v6h-3v-6H5zM17 9.5l-3 7h6zM15.5 16.5v4M18.5 16.5v4M12 3v18"/>',
    "shower": '<path d="M4 21V7.5a4 4 0 0 1 7.5-2M9 8.5a4 4 0 0 1 7 0zM10.5 12.5v.01M12.5 14v.01M14.5 12.5v.01M11.5 16.5v.01M13.5 18v.01"/>',
    "id-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5.5 16a3 3 0 0 1 6 0M14 10h4.5M14 14h3"/>',
    "flag": '<path d="M5 21V4M5 4.5h12l-2.5 4 2.5 4H5"/>',
    "trees": '<path d="M8 21v-3.5M8 4l4.5 6.5H10l2.5 3.5h-9L6 10.5H3.5zM17 21v-4M15 8.5 17 6l4 6h-2l2 3h-5"/>',
    "traffic-cone": '<path d="M9.5 3.5h5l4 15h-13zM7.5 11h9M6.5 15h11M3 20.5h18"/>',
    "surfboard": rot(-40, '<path d="M12 2c3 3 4 6.5 4 10s-1 7-4 10c-3-3-4-6.5-4-10s1-7 4-10zM12 6v12"/>'),
    "diving-mask": '<path d="M3 10a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a3 3 0 0 1-3 3h-2.5L13 15h-2l-1.5 2H6a3 3 0 0 1-3-3zM21 10h.5M3 10h-.5"/>',
    "sunglasses": '<path d="M2.5 9.5h19M3.5 9.5l.6 3.8A3 3 0 0 0 7 16h.8a3 3 0 0 0 3-2.6l.4-3.9M20.5 9.5l-.6 3.8A3 3 0 0 1 17 16h-.8a3 3 0 0 1-3-2.6l-.4-3.9"/>',
    "mosque": '<path d="M3 21h18M5 21v-9h14v9M7 12a5 5 0 0 1 10 0M12 7V4M12 3h.01M10 21v-3a2 2 0 0 1 4 0v3M20.5 21V9M20.5 7h.01"/>',
    "church": '<path d="M12 2.5v4M10 4.5h4M6.5 21v-9.5L12 7l5.5 4.5V21M3 21h18M10 21v-3.5a2 2 0 0 1 4 0V21"/>',
    "campfire": '<path d="M3 20.5 21 17M3 17l18 3.5M12 15a3.5 3.5 0 0 0 3.5-3.5c0-2.3-1.7-3.5-2.3-5.5-.6 1.2-.9 1.7-1.7 2.3-.6-.6-.9-1.2-.9-1.7-1.1 1.3-2.1 3-2.1 4.9A3.5 3.5 0 0 0 12 15z"/>',
    "stamp": '<path d="M5 21h14M5 17.5h14v-2a2 2 0 0 0-2-2h-3V10a3.5 3.5 0 1 0-4 0v3.5H7a2 2 0 0 0-2 2z"/>',
    "motorcycle": '<circle cx="5.5" cy="16.5" r="3"/><circle cx="18.5" cy="16.5" r="3"/><path d="M8.5 16.5h5l3-6H19M14 6.5h2.5l2 4M6 10.5h4.5l3 6M5.5 16.5l2-6"/>',
    "helmet": '<path d="M3.5 15a8.5 8.5 0 0 1 17 0v1.5a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM12 6.5V11M12 11h8.5"/>',
    "suitcase-rolling": '<rect x="6" y="6" width="12" height="13" rx="2"/><path d="M10 6V3h4v3M10 10v5M14 10v5M8.5 19v2M15.5 19v2"/>',
}

BUSINESS2 = {
    "clipboard": '<rect x="5" y="4" width="14" height="17" rx="2"/><rect x="8.5" y="2.5" width="7" height="3.5" rx="1"/>',
    "factory": '<path d="M2.5 21V10.5l5 3.5v-3.5l5 3.5v-3.5l5 3.5V3.5h4V21zM7 17.5h2M12 17.5h2"/>',
    "warehouse": '<path d="M3 21V9l9-5.5L21 9v12M7 21v-8h10v8M7 16h10"/>',
    "hourglass": '<path d="M6 3h12M6 21h12M7 3c0 4 2 5.5 5 9-3 3.5-5 5-5 9M17 3c0 4-2 5.5-5 9 3 3.5 5 5 5 9"/>',
    "timer": '<circle cx="12" cy="13.5" r="7.5"/><path d="M12 13.5V10M10 2.5h4M18.5 6.5 20 5"/>',
    "alarm": '<circle cx="12" cy="13" r="7.5"/><path d="M12 9.5V13l2 1.5M3.5 5.5 6 3M20.5 5.5 18 3M6.5 20 5 21.5M17.5 20l1.5 1.5"/>',
    "crown": '<path d="m3.5 8 4 4 4.5-6.5 4.5 6.5 4-4-1.5 10.5h-14zM5.5 21h13"/>',
    "network": '<rect x="9.5" y="2.5" width="5" height="4.5" rx="1"/><rect x="3" y="16.5" width="5" height="4.5" rx="1"/><rect x="16" y="16.5" width="5" height="4.5" rx="1"/><path d="M12 7v6M5.5 16.5V13h13v3.5"/>',
    "newspaper": '<path d="M4 21h14a2 2 0 0 0 2-2V3H6v16a2 2 0 0 1-2 2zm0 0a2 2 0 0 1-2-2V9h4M9.5 7h7M9.5 11h7M9.5 15h4.5"/>',
    "pen": '<path d="m12.5 4.5 7 7L15 17l-9.5 2.5L8 10zM5.5 19.5l5-5M12.5 4.5 15 2l7 7-2.5 2.5"/>',
    "signature": '<path d="M3 17c2.5-4 4.5-9 3.5-11S3 8 4 12s3 7 5 6 2-5 3.5-4.5 1 3.5 2.5 3.5 2-2 3.5-2M3 21h18"/>',
    "badge-check": star(12, 12, 9.5, 7.8, n=8) + '<path d="m8.5 12 2.5 2.5 4.5-5"/>',
    "id-badge": '<rect x="5" y="3.5" width="14" height="17.5" rx="2"/><path d="M10 3.5V2h4v1.5"/><circle cx="12" cy="10.5" r="2.5"/><path d="M8.5 17a3.5 3.5 0 0 1 7 0"/>',
    "calendar-range": '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4M7 14h4M13 17h4"/>',
    "contract": f'<path d="{FILE}M8.5 17.5c1-1.5 1.5-3 2.2-3s.5 2 1.3 2 1-1 2-1h1.5M9 12h5"/>',
}

PEOPLE = {
    "smile": FACE + f'<path d="M8 14a5 5 0 0 0 8 0{EYES}"/>',
    "frown": FACE + f'<path d="M8 16.5a5 5 0 0 1 8 0{EYES}"/>',
    "meh": FACE + f'<path d="M8.5 15h7{EYES}"/>',
    "laugh": FACE + f'<path d="M7.5 13.5h9a4.5 4.5 0 0 1-9 0z{EYES}"/>',
    "wink": FACE + '<path d="M8 14a5 5 0 0 0 8 0M9 9.5h.01M14 9.5h2.5"/>',
    "user-circle": '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5a6.5 6.5 0 0 1 11 0"/>',
    "user-square": '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="12" cy="10" r="3"/><path d="M7 21a5.5 5.5 0 0 1 10 0"/>',
    "thumbs-up": f'<path d="{THUMB}"/>',
    "thumbs-down": f'<g transform="matrix(1 0 0 -1 0 24)"><path d="{THUMB}"/></g>',
    "person": '<circle cx="12" cy="4.5" r="2"/><path d="M12 8v6.5M8 21l4-6.5 4 6.5M6.5 10.5 12 9l5.5 1.5"/>',
    "users-three": '<circle cx="12" cy="7.5" r="3"/><path d="M6.5 18a5.5 5.5 0 0 1 11 0M5.5 6a2.5 2.5 0 0 0 0 5M3 16a4 4 0 0 1 2.5-3.5M18.5 6a2.5 2.5 0 0 1 0 5M21 16a4 4 0 0 0-2.5-3.5"/>',
    "baby": '<circle cx="12" cy="12" r="9"/><path d="M9.5 15a3 3 0 0 0 5 0M9 11h.01M15 11h.01M12 3c-1.5 1-1.5 3 0 3.5"/>',
    "hand": '<path d="M8 13V5.5a1.5 1.5 0 0 1 3 0V12M11 11V4a1.5 1.5 0 0 1 3 0v7M14 11V5.5a1.5 1.5 0 0 1 3 0V13M17 10a1.5 1.5 0 0 1 3 0v4a8 8 0 0 1-8 7.5c-3 0-4.5-1.5-6.5-4L3.5 15a1.6 1.6 0 0 1 2.5-2L8 15"/>',
    "accessibility": '<circle cx="12" cy="4.5" r="2"/><path d="M5 8.5l7 1.5 7-1.5M12 10v4.5M8.5 21l3.5-6.5 3.5 6.5"/>',
}

PROPERTY2 = {
    "lamp": '<path d="M8 3h8l3 8H5zM12 11v8M8 21h8"/>',
    "plant": '<path d="M7 14h10l-1.5 7h-7zM12 14V8.5M12 10c0-3 2-5 5.5-5.5 0 3.5-2 5.5-5.5 5.5zM12 12c0-2.5-1.5-4.5-5-5 0 3 1.5 5 5 5z"/>',
    "window": '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M12 3v18M4 12h16"/>',
    "air-conditioner": '<rect x="2.5" y="4" width="19" height="8" rx="2"/><path d="M6 9h12M8 15.5c0 1.5-1 2-1 3.5M12 15.5c0 1.5-1 2-1 3.5M16 15.5c0 1.5-1 2-1 3.5"/>',
    "fridge": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M5 10h14M8.5 5.5v2M8.5 13v3"/>',
    "washing-machine": '<rect x="4" y="2.5" width="16" height="19" rx="2"/><circle cx="12" cy="13.5" r="4.5"/><path d="M7.5 6h.01M10.5 6h.01M14.5 6h2"/>',
    "fan": fan(),
    "oven": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 8h18M7 5.5h.01M11 5.5h.01"/><rect x="7" y="11" width="10" height="6" rx="1"/>',
    "hammer": rot(-45, '<rect x="6" y="3" width="12" height="5" rx="1.5"/><path d="M12 8v13"/>'),
    "wrench": rot(45, '<path d="M12 9v12.5M9 3.5V6a3 3 0 0 0 6 0V3.5"/>'),
    "ruler": rot(-45, '<rect x="2" y="8.5" width="20" height="7" rx="1.5"/><path d="M6 8.5V11M9.5 8.5V12M13 8.5V11M16.5 8.5V12"/>'),
    "paint-roller": '<rect x="3" y="3" width="14" height="5" rx="1.5"/><path d="M17 5.5h2.5a1 1 0 0 1 1 1V10a1 1 0 0 1-1 1H11v3.5"/><rect x="9.5" y="14.5" width="3" height="7" rx="1"/>',
    "brick": '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 9.3h18M3 14.7h18M9 4v5.3M15 4v5.3M6 9.3v5.4M12 9.3v5.4M18 9.3v5.4M9 14.7V20M15 14.7V20"/>',
    "fence": '<path d="M5 21V6l1.5-2L8 6v15M16 21V6l1.5-2L19 6v15M10.5 21V6L12 4l1.5 2v15M3 10h18M3 16h18"/>',
    "house-key": '<path d="M3.5 10.5 12 3.5l8.5 7M5.5 9v10a1.5 1.5 0 0 0 1.5 1.5h10a1.5 1.5 0 0 0 1.5-1.5V9"/><circle cx="10" cy="14" r="2"/><path d="M12 14h4v2"/>',
    "blinds": '<path d="M3 3.5h18M5 3.5v12M19 3.5v12M5 7.5h14M5 11.5h14M5 15.5h14M12 15.5V20"/><circle cx="12" cy="20.5" r=".5"/>',
}

HEALTH2 = {
    "stethoscope": '<path d="M5 3.5v5a5 5 0 0 0 10 0v-5M5 3.5h1.5M15 3.5h-1.5M10 13.5V16a4.5 4.5 0 0 0 9 0v-2"/><circle cx="19" cy="12" r="2"/>',
    "syringe": rot(45, '<rect x="9" y="6" width="6" height="11" rx="1"/><path d="M12 17v4.5M12 2.5V6M9.5 2.5h5M9 9.5h3M9 12.5h3"/>'),
    "virus": virus(),
    "face-mask": '<path d="M4 9.5c3-1.5 5-2 8-2s5 .5 8 2v4c0 3-4 5.5-8 5.5S4 16.5 4 13.5zM4 10H2.5M20 10h1.5M4 13.5l-1.5.5M20 13.5l1.5.5M8 11.5h8M8.5 14.5h7"/>',
    "ambulance": '<path d="M3 17V7a1 1 0 0 1 1-1h10v11M3 17h2M9 17h6M14 9h4l3 3.5V16a1 1 0 0 1-1 1h-1M8.5 9v4M6.5 11h4"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>',
    "pill-bottle": '<path d="M7 7h10v12a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2zM12 11v5M9.5 13.5h5"/><rect x="6" y="3" width="12" height="4" rx="1"/>',
    "microscope": '<path d="M6 21h12M9 17.5h6M12 17.5V15M14.5 4l-5 8.7 2.6 1.5 5-8.7zM13 3l3 1.7M16 9.5a5 5 0 0 1 1 7"/>',
    "test-tube": rot(30, '<path d="M9 3h6M10 3v14.5a2 2 0 0 0 4 0V3M10 12h4"/>'),
    "dna": '<path d="M7 3c0 4.5 10 6 10 9s-10 4.5-10 9M17 3c0 4.5-10 6-10 9s10 4.5 10 9M8.5 6.5h7M8.5 17.5h7"/>',
    "weight-scale": '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 9a5 5 0 0 1 8 0M12 9l1.5-1.5"/>',
    "brain": '<path d="M12 5.5A3 3 0 0 0 6.5 4 3 3 0 0 0 4 8a3.5 3.5 0 0 0 .5 6.5A3.5 3.5 0 0 0 9 19.5a3 3 0 0 0 3-1.5zM12 5.5A3 3 0 0 1 17.5 4 3 3 0 0 1 20 8a3.5 3.5 0 0 1-.5 6.5 3.5 3.5 0 0 1-4.5 5 3 3 0 0 1-3-1.5zM12 5.5V18"/>',
    "wheelchair": '<circle cx="10" cy="4" r="1.8"/><path d="M10 7.5V13h6l2.5 5.5H20M10 10h5"/><path d="M14.5 17.5a5 5 0 1 1-6.5-6"/>',
}

EDU2 = {
    "school": '<path d="M3 21V11l9-5 9 5v10M3 21h18M9.5 21v-4.5a2.5 2.5 0 0 1 5 0V21M12 6V2.5l3 1.2-3 1.3M6.5 14h.01M17.5 14h.01"/>',
    "notebook": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M5 7H3M5 12H3M5 17H3M9.5 7.5h5"/>',
    "library": '<rect x="3" y="4" width="4.5" height="16.5" rx="1"/><rect x="9.5" y="6.5" width="4.5" height="14" rx="1"/><path d="m15 7.5 3.9-1 3.1 13-3.9 1z"/>',
    "atom": '<circle cx="12" cy="12" r="1.2"/><ellipse cx="12" cy="12" rx="9.5" ry="3.8"/><ellipse cx="12" cy="12" rx="9.5" ry="3.8" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="9.5" ry="3.8" transform="rotate(-60 12 12)"/>',
    "flask": '<path d="M9.5 3h5M10 3v6.5L4.5 19a1.5 1.5 0 0 0 1.3 2.2h12.4a1.5 1.5 0 0 0 1.3-2.2L14 9.5V3M7.5 14.5h9"/>',
    "certificate": '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M7 8.5h10M7 12h5"/><circle cx="16.5" cy="15.5" r="2.5"/><path d="m15 17.5-.5 3.5 2-1 2 1-.5-3.5"/>',
    "chalkboard": '<rect x="2.5" y="3.5" width="19" height="13" rx="1.5"/><path d="m7 21 2-4.5M17 21l-2-4.5M6.5 8h6M6.5 11.5h9"/>',
    "shapes": '<circle cx="7.5" cy="7.5" r="4"/><path d="m17 3 4 7h-8z"/><rect x="8.5" y="13.5" width="7" height="7" rx="1.5"/>',
    "glasses": '<circle cx="6.5" cy="14" r="3.5"/><circle cx="17.5" cy="14" r="3.5"/><path d="M10 14a2 2 0 0 1 4 0M3 14l1-6.5h2M21 14l-1-6.5h-2"/>',
    "backpack-school": '<path d="M6 10a6 6 0 0 1 12 0v9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2zM9 4.5V3.5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1M6 13h12M10 13v2.5"/>',
}

FILES2 = {
    "file-blank": f'<path d="{FILE}"/>',
    "file-code": f'<path d="{FILE}M10 12.5l-2 2 2 2M14 12.5l2 2-2 2"/>',
    "file-image": f'<path d="{FILE}M8 18.5l3-3.5 2.5 2.5 1.5-1.5 2 2.5"/><circle cx="10" cy="11.5" r="1.3"/>',
    "file-video": f'<path d="{FILE}M10 12v5l4-2.5z"/>',
    "file-audio": f'<path d="{FILE}M11.5 17v-5l2.5 1"/><circle cx="10" cy="17" r="1.5"/>',
    "file-spreadsheet": f'<path d="{FILE}M8 12h8v6H8zM12 12v6M8 15h8"/>',
    "file-archive": f'<path d="{FILE}M10 3v1.5M10 7v1.5M10 11v1.5"/><rect x="8.5" y="15" width="3" height="3" rx="1"/>',
    "files": '<path d="M8 7V5a2 2 0 0 1 2-2h6l4 4v10a2 2 0 0 1-2 2h-2M13 7H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-9z"/>',
    "folder-open": '<path d="M3 19V6a2 2 0 0 1 2-2h4l2 2.5h6a2 2 0 0 1 2 2V11M3 19l2.5-7a1.5 1.5 0 0 1 1.4-1H21a1 1 0 0 1 1 1.3l-2.3 6.5a2 2 0 0 1-1.9 1.4H5a2 2 0 0 1-2-2z"/>',
    "archive": '<rect x="3" y="4" width="18" height="5" rx="1"/><path d="M5 9v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9M10 13h4"/>',
    "save": '<path d="M5 3h11l5 5v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM7 3v5h8V3M7 21v-7h10v7"/>',
    "folders": '<path d="M7 17V6a2 2 0 0 1 2-2h3l2 2h5a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2zM3 8v11a2 2 0 0 0 2 2h11"/>',
}

UI2 = {
    "zoom-in": '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M10.5 8v5M8 10.5h5"/>',
    "zoom-out": '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M8 10.5h5"/>',
    "log-in": '<path d="M14 3.5h4a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-4M3.5 12H14M10 8l4 4-4 4"/>',
    "log-out": '<path d="M10 3.5H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h4M9.5 12h11M16.5 8l4 4-4 4"/>',
    "toggle-on": '<rect x="2" y="6.5" width="20" height="11" rx="5.5"/><circle cx="16.5" cy="12" r="3"/>',
    "toggle-off": '<rect x="2" y="6.5" width="20" height="11" rx="5.5"/><circle cx="7.5" cy="12" r="3"/>',
    "grip": '<path d="M9 6h.01M15 6h.01M9 12h.01M15 12h.01M9 18h.01M15 18h.01"/>',
    "loader": f'<path d="{rays(8, 4.5, 8.5, -90)}"/>',
    "cursor": '<path d="M4.5 3.5 19 9.5l-6.5 2-2 6.5zM13 13l5.5 5.5"/>',
    "crosshair": '<circle cx="12" cy="12" r="8.5"/><path d="M12 2v4.5M12 17.5V22M2 12h4.5M17.5 12H22"/>',
    "pin": '<path d="M12 16.5v5M8 3.5h8M9 3.5v5l-3 4v4h12v-4l-3-4v-5"/>',
    "sort": '<path d="M7 4v16M3.5 16.5 7 20l3.5-3.5M17 20V4M13.5 7.5 17 4l3.5 3.5"/>',
    "list-filter": '<path d="M4 6.5h16M7 12h10M10 17.5h4"/>',
    "contrast": '<circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor" stroke="none"/>',
    "palette": '<path d="M12 21a9 9 0 1 1 9-9c0 2.5-2 4-4.5 4H15a2 2 0 0 0-1.5 3.3A1.5 1.5 0 0 1 12 21z"/><path d="M7.5 11h.01M10 7h.01M14.5 7h.01M17 10.5h.01"/>',
    "wand": '<path d="M4 20 15 9M13.5 7.5l3 3M19 3v3M17.5 4.5h3M20 11v2M19 12h2M10 3v2M9 4h2"/>',
    "cog": cog(),
    "more-vertical": '<path d="M12 5h.01M12 12h.01M12 19h.01"/>',
    "bell-ring": '<path d="M6 9.5a6 6 0 0 1 12 0c0 6 2.5 7.5 2.5 7.5h-17S6 15.5 6 9.5zM10 20.5a2.3 2.3 0 0 0 4 0M3 7.5A9 9 0 0 1 5 3M21 7.5A9 9 0 0 0 19 3"/>',
    "history": '<path d="M3.5 12a8.5 8.5 0 1 0 2.5-6L3.5 8.5M3.5 3.5v5h5M12 7.5V12l3 2"/>',
    "fingerprint": '<path d="M6.5 6a8 8 0 0 1 13 6v1.5M4.5 9.5a8 8 0 0 0-.5 3V15M8 18.5c.5-1.5.5-3 .5-6a3.5 3.5 0 0 1 7 0V14M12 12.5V15c0 2.5-.5 4.5-1.5 6M15.5 17.5c-.3 1.5-.7 2.7-1.3 3.7M19.3 17c-.2.8-.4 1.6-.8 2.3"/>',
}

"""Gap fillers: concepts that need a careful silhouette to read at 16px.

Drawn from scratch on a 24 grid, 2px round stroke. Side-view animals face right where they have a direction.
"""
import math


def f(v):
    s = f"{round(v, 1):.1f}".rstrip("0").rstrip(".")
    return "0" if s == "-0" else s


def pt(cx, cy, r, deg):
    a = math.radians(deg)
    return cx + r * math.cos(a), cy + r * math.sin(a)


def rot(deg, inner, cx=12, cy=12):
    return f'<g transform="rotate({deg} {cx} {cy})">{inner}</g>'


def leaf(x, y, deg, length, w):
    """Pointed leaf from (x, y) along angle deg."""
    tx, ty = pt(x, y, length, deg)
    mx, my = pt(x, y, length / 2, deg)
    nx, ny = -math.sin(math.radians(deg)), math.cos(math.radians(deg))
    return (f"M{f(x)} {f(y)}Q{f(mx + nx * w)} {f(my + ny * w)} {f(tx)} {f(ty)}"
            f"Q{f(mx - nx * w)} {f(my - ny * w)} {f(x)} {f(y)}z")


def mirrored(start, segs):
    """Closed path from a right half (start at the top on x=12) and its mirror image on the left."""
    P = lambda p: f"{f(p[0])} {f(p[1])}"
    M = lambda p: (24 - p[0], p[1])
    d = "M" + P(start)
    pts = [start]
    for s in segs:
        if s[0] == "L":
            d += "L" + P(s[1])
        else:
            d += "C" + P(s[1]) + " " + P(s[2]) + " " + P(s[3])
        pts.append(s[-1])
    for i in range(len(segs) - 1, -1, -1):
        s, prev = segs[i], pts[i]
        if s[0] == "L":
            d += "L" + P(M(prev))
        else:
            d += "C" + P(M(s[2])) + " " + P(M(s[1])) + " " + P(M(prev))
    return d + "z"


MONSTERA = mirrored((12, 3), [
    ("C", (15, 3), (17.3, 4), (18.7, 5.8)),
    ("L", (15, 8.3)),
    ("L", (20.3, 9)),
    ("C", (20.9, 10.4), (21.2, 11.8), (21.1, 13.2)),
    ("L", (16, 13.6)),
    ("L", (20.2, 16.2)),
    ("C", (19, 18.8), (16, 20.3), (13.2, 19.7)),
    ("L", (12, 18.5)),
])


def laurel():
    d = ""
    for side in (-1, 1):
        a0, a1 = 100, 215
        sx, sy = pt(12, 11, 8.5, a0)
        ex, ey = pt(12, 11, 8.5, a1)
        if side > 0:
            sx, ex = 24 - sx, 24 - ex
        d += f"M{f(sx)} {f(sy)}A8.5 8.5 0 0 {1 if side < 0 else 0} {f(ex)} {f(ey)}"
        for a in (128, 160, 192):
            x, y = pt(12, 11, 8.5, a)
            out = a + 50
            if side > 0:
                x, out = 24 - x, 180 - out
            d += leaf(x, y, out, 4.2, 1.5)
        x, y = pt(12, 11, 8.5, a1)
        out = a1 + 75
        if side > 0:
            x, out = 24 - x, 180 - out
        d += leaf(x, y, out, 4, 1.5)
    return d


def wave(y, x0=2, x1=22, amp=0.8, step=4):
    d = f"M{f(x0)} {f(y)}"
    x = x0
    up = True
    while x < x1 - 0.01:
        nx = min(x + step / 2, x1)
        d += f"q{f((nx - x) / 2)} {f(-amp if up else amp)} {f(nx - x)} 0"
        x = nx
        up = not up
    return d


def scallops(x0, x1, y, n, depth=2):
    w = (x1 - x0) / n
    d = f"M{f(x0)} {f(y)}"
    for i in range(n):
        d += f"a{f(w / 2)} {f(depth)} 0 0 0 {f(w)} 0"
    return d


def anise():
    d = ""
    for i in range(8):
        d += leaf(*pt(12, 12, 2.2, i * 45 - 90), i * 45 - 90, 7.3, 1.9)
    return d


def lobes_fan(cx=12, cy=13, r=9, a0=165, a1=375, n=5):
    """Peacock fan: scalloped edge from angle a0 to a1 round (cx, cy)."""
    step = (a1 - a0) / n
    x, y = pt(cx, cy, r, a0)
    d = f"M{f(x)} {f(y)}"
    for i in range(n):
        ex, ey = pt(cx, cy, r, a0 + (i + 1) * step)
        mx, my = pt(cx, cy, r + 2.4, a0 + (i + .5) * step)
        d += f"Q{f(mx)} {f(my)} {f(ex)} {f(ey)}"
    return d


NATURE = {
    "waterfall": '<path d="M2.5 3H10a7 7 0 0 1 7 7v6.5M2.5 6.5H10a3.5 3.5 0 0 1 3.5 3.5v6.5M2.5 10H7v11.5"/><path d="' + wave(20, 10, 22, 1, 4) + '"/>',
    "monstera": '<path d="' + MONSTERA + 'M12 18.5V8M12 18.5v3"/>',
    "fern": '<path d="M8 21.5C8 16 6.5 12.5 7 8a6 6 0 0 1 12 0 4.5 4.5 0 0 1-9 0 2 2 0 0 1 4 0"/><path d="' + leaf(7.8, 17.5, 195, 4.2, 1.5) + leaf(7.5, 13.5, 345, 3.8, 1.4) + '"/>',
    "orchid": '<path d="' + leaf(12, 9.5, -90, 6.5, 2.4) + leaf(10.5, 11, 195, 7.5, 3.2) + leaf(13.5, 11, -15, 7.5, 3.2) + leaf(11, 13, 115, 7, 1.8) + leaf(13, 13, 65, 7, 1.8) + '"/><circle cx="12" cy="11.5" r="1.6"/>',
    "bouquet": '<path d="M6 12.5h12l-4.5 9h-3zM9 12.5 7.5 9M12 12.5V8M15 12.5l1.5-3.5"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="12" cy="5" r="2.5"/><circle cx="17.5" cy="6.5" r="2.5"/>',
    "coconut": '<circle cx="14.5" cy="9" r="6"/><path d="M2.5 14h13a6.5 6.5 0 0 1-13 0zM6 14a3 3 0 0 0 6 0M13.5 6.5h.01M16.5 7h.01"/>',
}

WEATHER = {
    "uv-index": '<circle cx="8.5" cy="8.5" r="3"/><path d="M8.5 2.5v.5M8.5 14v.5M2.5 8.5H3M14 8.5h.5M4.3 4.3l.4.4M12.3 12.3l.4.4M4.3 12.7l.4-.4M12.3 4.7l.4-.4M13.5 21.5v-2M17 21.5v-4.5M20.5 21.5v-7"/>',
    "hurricane": '<circle cx="12" cy="12" r="3"/><path d="M9 12C9 7 12 3.5 17.5 3.5M15 12c0 5-3 8.5-8.5 8.5"/>',
}

ANIMALS = {
    "eagle": '<path d="M6 21C4.5 15 4.5 5 12 4.5c4-.3 7.5 1.5 8.8 4.5.6 1.5.6 3-.3 4l-1.5-2.2H16l-2.2 3c-.6 2.2-.2 4.4.7 6.7l-2.5-1.2-1.5 2-1.5-2-1.8 2z"/><path d="M13.5 8.5h.01M11 6.8l3.5.4"/>',
    "parrot": '<path d="M14.5 9c.2 3.5-.7 6.5-2.5 8.5l-1 4.2M14.5 9c.8 0 1.8.5 2.5 1.5l.5-3c-.5-2.5-2.5-4-5-4-3 0-5 2.5-5 5.5 0 3.5.5 6.5 2.5 8.5l.2 4.2"/><path d="M12.5 7h.01M5 17.5h12"/>',
    "crocodile": '<path d="M2 16.5c3.5-.5 5.5-5 9-5.5h3l1.5-1.5 1.5 1.5h2.5a2 2 0 0 1 2 2v1.5h-6M21.5 14.5v.5a1.5 1.5 0 0 1-1.5 1.5H11c-3 0-5.5.5-9 0M7.5 16.5l-1 3M14.5 16.5l1 3"/>',
    "camel": '<path d="M5 21.5V14.5C3.5 13.5 3 12 3.5 10.5S5.5 8.5 7 8.5c.5-2.5 2-4 4-4s3 1.5 3.5 4c1 .5 2 .3 2.5-.8l1-3.2c.3-1 1.3-1.5 2.5-1.5l1 1.5-1.5 1-1.5 6.5c-.3 1.3-1.2 2-2.5 2.3v6.7M15.5 14.5H5"/>',
    "kangaroo": '<path d="M13.5 5C10 7 8 10.5 8 14.5c0 2 .7 3.7 2 5l.5 2h8.5l-.5-1.5-4.5-.7c1.2-1.8 1.5-3.5 1-5.3-.5-1.8 0-3.2 1-4l1-1h1.5a1.5 1.5 0 0 0 0-3l-2-1.5L14 2.5zM9 18 2.5 21.5M15.5 11.5l2 2"/>',
    "lizard": '<ellipse cx="12" cy="5" rx="2.5" ry="2.5"/><rect x="10" y="7.5" width="4" height="8.5" rx="2"/><path d="M12 16c0 3-2 5-5.5 5.5M10 9.5 7 8.5 6 6M14 9.5l3-1 1-2.5M10 14l-3 1-1 2.5M14 14l3 1 1 2.5"/>',
    "seahorse": '<path d="M10.5 8.5C8 10 7.5 13 9 15.5c.8 1.4 2 2.2 3.5 2.4M10.5 8.5a3 3 0 1 1 5-1.3c-.3.8-.5 1.5 0 2.3 1.5 2 2 4 1.5 6-.5 2.5-2.5 4-4.5 4.5-1.5.4-2.5 1.5-2 2.5.4.8 1.5.8 2 0M10.5 6.5 4 8.5M15 13.5 18 12"/>',
    "rhino": '<path d="M3 15C3 10 5.5 7.5 9 7.5h4l1-2 1.2 2.5c1.3.5 2.3 1.5 3 3l2.3-4.5.5 5.5c.4.8.4 1.8 0 2.5H18l-2 1.5v5.5M3 15c0 1.5.5 2.5 1.5 3.5v3M8.5 17.5v4M8.5 17.5H16M16.5 11h.01"/>',
    "squirrel": '<path d="M10 21c-4 0-7-2.5-7-7s3-5.5 3-8.5c0-1.5-.5-2.5-1-3 3.5 0 6.5 2.5 6.5 6.5 0 2-1 3.5-1.5 5"/><path d="M10 21h7c1.5 0 2.5-1 2.5-2.5 0-2-1-3.5-2.5-4.5l1.5-2c1.5 0 2.5-1 2.5-2.5 0-2-1.5-3.5-3.5-3.5L16 4.5l-.5 2c-1.5.5-2.5 2-2.5 3.5 0 1.5.5 2.5 1.5 3.5M17.5 9h.01"/>',
    "dove": '<path d="M2.5 15c2.5 0 4-1.5 6-1.5h5c1-3 3.5-5 7-5.5l-1.5 1.8 2 .7-2.5 1c-1 4-4 6.5-8.5 6.5l-5 3 1.5-4z"/><path d="M8.5 13.5C7 9.5 7.5 5.5 10 2.5c2.5 2.5 3.5 6.5 3 11"/><path d="M17.5 10.5h.01"/>',
    "whale-tail": '<path d="M12 18V12.5C11 9.5 7.5 7.5 3 6.5c2.5-1.5 6.5-1.5 9 1.5 2.5-3 6.5-3 9-1.5-4.5 1-8 3-9 6"/><path d="' + wave(19.5, 2, 22, 1, 4) + '"/>',
    "crab": '<ellipse cx="12" cy="15" rx="5.5" ry="3.5"/><path d="M8.5 12 6 9M15.5 12 18 9M6 9a2.5 2.5 0 0 1-2.5-3.5L5.5 7l.5-2.5A2.5 2.5 0 0 1 6 9zM18 9a2.5 2.5 0 0 0 2.5-3.5L18.5 7 18 4.5A2.5 2.5 0 0 0 18 9zM6.5 15.5H3M7 18l-3 2M17.5 15.5H21M17 18l3 2M10.5 11.5v-1.5M13.5 11.5v-1.5"/>',
    "toucan": '<path d="M9.5 21.5c-3 0-5-3-5-8s2-9 6-9c1.5 0 2.7.5 3.5 1.5h4c2 0 3.5 1.5 3.5 3.5-2.5 0-5 .5-7.5 2l-.5 4c-.5 3-1.5 4.5-1.5 6"/><path d="M14 6v3.5M11 8h.01"/>',
}

TRAVEL = {
    "seaplane": '<circle cx="12" cy="9.5" r="3"/><path d="M2 9.5h7M15 9.5h7M12 6.5V2.5M7 9.5v5.5M17 9.5v5.5M4.5 15.5h5M14.5 15.5h5"/><path d="' + wave(19.5, 3, 21, 0.8, 4.5) + '"/>',
    "rowboat": '<path d="M12 2.5c3 2.5 4 6 4 9.5s-1 7-4 9.5c-3-2.5-4-6-4-9.5s1-7 4-9.5zM8.5 9.5h7M8.5 14.5 3 18.5M15.5 14.5l5.5 4"/><path d="' + leaf(3.5, 18.2, 145, 2.5, 1.3) + leaf(20.5, 18.2, 35, 2.5, 1.3) + '"/>',
    "beach-umbrella": '<path d="M3.5 11.5a9 9 0 0 1 16.5-5zM11.7 9 7 21.5M3 21.5h18M10 4.5c.5 2 1.2 3.5 1.7 4.5"/>',
    "kayak-paddle": rot(45, '<path d="M12 7.5v9M10 2.5h4v4l-2 1.5-2-1.5zM10 21.5h4v-4l-2-1.5-2 1.5z"/>'),
}

TOOLS = {
    "axe": rot(-40, '<path d="M12 21.5v-17"/><path d="M12 5H8.5L5 2.5v9.5l3.5-2.5H12z"/>'),
    "clothespin": rot(25, '<path d="M9.5 2.5h5v7l-1 1.5 1 1.5v9h-5v-9l1-1.5-1-1.5zM12 13v8.5"/>'),
    "allen-key": '<path d="M5.5 3h3.5v12.5a1 1 0 0 0 1 1h10.5V20H9a3.5 3.5 0 0 1-3.5-3.5z"/>',
    "tweezers": rot(30, '<path d="M11 2.5 7.5 18.5l2 3M13 2.5l3.5 16-2 3M11 2.5h2"/>'),
    "safety-pin": rot(-45, '<path d="M5 10h10.5M5 14h12.5M5 10a2 2 0 0 0 0 4"/><path d="M15.5 8.5h4a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-4z"/>'),
    "thread-spool": '<rect x="4" y="2.5" width="16" height="3" rx="1.5"/><rect x="4" y="18.5" width="16" height="3" rx="1.5"/><path d="M7 5.5v13M17 5.5v13M7 10.5l10-2.5M7 15l10-2.5"/>',
}

PROPERTY = {
    "drawer": '<path d="M5 12V7.5h14V12"/><rect x="3" y="12" width="18" height="8.5" rx="2"/><path d="M10 16.25h4"/>',
}

FOOD = {
    "mixing-bowl": '<path d="M3 13h18c0 4.5-4 8-9 8s-9-3.5-9-8zM8.5 13c-.5-3.5 1.5-6.5 5.5-7.5.5 3.5-1 6-3 7.5M14 5.5l4-3.5"/>',
    "burrito": rot(-35, '<rect x="2.5" y="8.5" width="19" height="7" rx="3.5"/><ellipse cx="6" cy="12" rx="1.5" ry="3.5"/><path d="M11 8.5 13 15.5M15.5 8.5l2 7"/>'),
    "bento": '<rect x="3" y="4.5" width="18" height="15" rx="2"/><path d="M11 4.5v15M11 12h10"/><circle cx="7" cy="12" r="1.5"/>',
}

BUSINESS = {
    "stapler": '<path d="M3 20.5h17.5a1 1 0 0 0 1-1V18H3zM4 15V11.5A2.5 2.5 0 0 1 6.5 9H18a3 3 0 0 1 3 3v1.5H6.5"/><circle cx="5" cy="16" r="1"/>',
    "name-tag": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15c1-1.5 2-1.5 3 0s2 1.5 3 0 2-1.5 3 0 2 1.5 3 0"/>',
    "awning": '<path d="M4 3.5h16l2 6H2zM8.5 3.5 7 9.5M15.5 3.5l1.5 6"/><path d="' + scallops(2, 22, 9.5, 4, 2.5) + '"/><path d="M4 15v6.5M20 15v6.5"/>',
    "stopwatch": '<circle cx="12" cy="13.5" r="8"/><path d="M10 2.5h4M12 2.5v3M12 13.5V9.5M18 7.5l1.5-1.5"/>',
    "stamp-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><circle cx="7" cy="10.5" r="1.75"/><circle cx="12" cy="10.5" r="1.75"/><circle cx="17" cy="10.5" r="1.75"/><path d="M6 15.5h12"/>',
}

SHOPPING = {
    "earrings": '<path d="M7 2.5a2 2 0 0 0-2 2v4M17 2.5a2 2 0 0 0-2 2v4"/><path d="M5 9 2.5 14a2.5 2.5 0 0 0 5 0zM15 9l-2.5 5a2.5 2.5 0 0 0 5 0z"/>',
    "belt": '<rect x="4.5" y="6" width="7.5" height="12" rx="2"/><path d="M12 9.5h8a1.5 1.5 0 0 1 1.5 1.5v2a1.5 1.5 0 0 1-1.5 1.5h-8M2.5 9.5h2M2.5 14.5h2M8 12h5.5M17.5 12h.01"/>',
}

HEALTH = {
    "inhaler": '<rect x="6.5" y="2.5" width="5" height="7" rx="1"/><path d="M5.5 9.5h7v6H17v5.5H6.5a1 1 0 0 1-1-1zM20 16.5h.01M21.5 19h.01M20.5 21h.01"/>',
}

SPORTS = {
    "baseball-cap": '<path d="M2.5 16a7.5 7.5 0 0 1 15 0zM17.5 16h3.5c.7 0 1-.8.5-1.3L17.2 12.5M10 8.5V9.5M10 8.5c-2 1.5-3 4.5-3 7.5"/>',
    "dart": rot(45, '<path d="M12 21.5V18M10.5 18h3v-6h-3zM12 12V7.5M12 7.5 8.5 4V2.5L12 5l3.5-2.5V4z"/>'),
    "billiards": '<circle cx="9" cy="14" r="6.5"/><circle cx="9" cy="14" r="2.5"/><path d="M15 8 21.5 2.5"/>',
    "laurel-wreath": '<path d="' + laurel() + '"/>',
}

CODE = {
    "pipeline": '<rect x="2" y="9.5" width="5" height="5" rx="1.5"/><rect x="9.5" y="9.5" width="5" height="5" rx="1.5"/><rect x="17" y="9.5" width="5" height="5" rx="1.5"/><path d="M7 12h2.5M14.5 12H17"/>',
    "debug": '<rect x="8.5" y="8" width="7" height="11" rx="3.5"/><path d="M10 8a2 2 0 0 1 4 0M12 11v8M8.5 11.5h-1M15.5 11.5h1M8.5 15.5h-1M15.5 15.5h1M5 7.5 2.5 12 5 16.5M19 7.5l2.5 4.5-2.5 4.5"/>',
}

INTERFACE = {
    "accordion": '<rect x="3" y="2.5" width="18" height="5.5" rx="1.5"/><rect x="3" y="10.5" width="18" height="11" rx="1.5"/><path d="M15.5 4.5l1.5 1.5 1.5-1.5M15.5 14l1.5-1.5 1.5 1.5M6.5 13.25h5M6.5 17.5h11"/>',
}

SET = {
    "nature": NATURE,
    "weather": WEATHER,
    "animals": ANIMALS,
    "travel": TRAVEL,
    "tools": TOOLS,
    "property": PROPERTY,
    "food": FOOD,
    "business": BUSINESS,
    "shopping": SHOPPING,
    "health": HEALTH,
    "sports": SPORTS,
    "code": CODE,
    "interface": INTERFACE,
}

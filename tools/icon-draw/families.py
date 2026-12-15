# Systematic families built from the drawn icons: corner badges, -off slashes, arrows, frames and digits.
# Runs after extra.py in the same namespace.
KNOCK = '<rect width="24" height="24" fill="#fff" stroke="none"/>'


def masked(name, base, knock, top):
    mid = f"kli-m-{name}"
    return f'<mask id="{mid}">{KNOCK}{knock}</mask><g mask="url(#{mid})">{base}</g>{top}'


BADGES = {
    "plus": '<path d="M18 14.5v7M14.5 18h7"/>',
    "minus": '<path d="M14.5 18h7"/>',
    "check": '<path d="m14.5 18 2.3 2.3 4.2-4.6"/>',
    "x": '<path d="m15 15 6 6m0-6-6 6"/>',
    "search": '<circle cx="17.3" cy="17.3" r="2.8"/><path d="m19.4 19.4 2.1 2.1"/>',
    "clock": '<circle cx="18" cy="18" r="4"/><path d="M18 16.3V18l1.2 1"/>',
    "alert": '<path d="M18 14.5v4M18 21.5h.01"/>',
    "lock": '<rect x="14.5" y="17.5" width="7" height="4.5" rx="1"/><path d="M16 17.5V16a2 2 0 0 1 4 0v1.5"/>',
    "heart": '<path d="M18 21.5s-3.5-2-3.5-4.6a1.8 1.8 0 0 1 3.5-.9 1.8 1.8 0 0 1 3.5.9c0 2.6-3.5 4.6-3.5 4.6z"/>',
    "star": star(18, 18.4, 4.2, 1.9),
    "up": '<path d="M18 22v-7M15 17.5l3-3 3 3"/>',
    "down": '<path d="M18 14v7M15 18.5l3 3 3-3"/>',
}
CORNER = '<circle cx="18" cy="18" r="6.5" fill="#000" stroke="none"/>'
DOT_KNOCK = '<circle cx="18.5" cy="5.5" r="5" fill="#000" stroke="none"/>'
DOT = '<circle cx="18.5" cy="5.5" r="3" fill="currentColor" stroke="none"/>'
SLASH_KNOCK = '<path d="M3 3l18 18" fill="none" stroke="#000" stroke-width="6" stroke-linecap="round"/>'
SLASH = '<path d="M3 3l18 18"/>'

U = ["plus", "minus", "check", "x", "search", "clock", "alert", "lock"]
HS = ["heart", "star"]
UD = ["up", "down"]
# base icon: (badges, notification dot, -off slash)
VARIANTS = {
    "file-blank": (U + HS + UD, False, False), "folder": (U + HS + UD, False, False),
    "user": (U + HS, True, False), "users": (U, False, False), "calendar": (U + HS, True, False),
    "mail": (U + HS + UD, True, False), "message": (U + HS, True, True), "phone": (U, False, True),
    "bell": (U, True, True), "cart": (U + HS, False, False), "shopping-bag": (U + HS, False, False),
    "card": (U + UD, False, False), "wallet": (U + UD, False, False), "home": (U + HS, True, False),
    "building": (U, False, False), "store": (U + HS, False, False), "map-pin": (U + HS, False, True),
    "map": (U, False, False), "globe": (U, False, False), "cloud": (U + UD, False, True),
    "image": (U + HS + UD, False, True), "video": (U + HS + UD, False, True), "music": (U + HS, False, False),
    "camera": (U + HS, False, True), "book": (U + HS, False, False), "bookmark": (U, False, False),
    "clipboard": (U, False, False), "database": (U + UD, False, False), "server": (U, False, False),
    "monitor": (U + UD, False, True), "smartphone": (U + UD, False, True), "laptop": (U, False, False),
    "link": (U, False, True), "shield": (["plus", "minus", "x", "search", "clock", "alert", "lock"], False, True),
    "key": (U, False, False), "ticket": (U + HS, False, False), "tag": (U + HS, False, False),
    "package": (U, False, False), "truck": (U, False, False), "receipt": (U, False, False),
    "briefcase": (U + HS, False, False), "heart": (U, False, False), "star": (U, False, False),
    "plane": (U + HS, False, False), "bed": (U + HS, False, False), "eye": ([], False, True),
    "mic": ([], False, True), "wifi": ([], False, True), "volume-high": ([], False, False),
}
SHIELD = '<path d="m12 3 7.5 3v5.5c0 4.5-3 8-7.5 9.5-4.5-1.5-7.5-5-7.5-9.5V6z"/>'


def variants(all_icons):
    out = {}
    bases = dict(all_icons, shield=SHIELD)
    for base, (badges, dot, off) in VARIANTS.items():
        stem = "file" if base == "file-blank" else base
        src = bases[base]
        for b in badges:
            out[f"{stem}-{b}"] = (base, masked(f"{stem}-{b}", src, CORNER, BADGES[b]))
        if dot:
            out[f"{stem}-dot"] = (base, masked(f"{stem}-dot", src, DOT_KNOCK, DOT))
        if off:
            out[f"{stem}-off"] = (base, masked(f"{stem}-off", src, SLASH_KNOCK, SLASH))
    out["shield"] = ("shield", SHIELD)
    return out


DIRS = {"up": -90, "up-right": -45, "right": 0, "down-right": 45, "down": 90, "down-left": 135, "left": 180, "up-left": -135}
FOUR = {k: DIRS[k] for k in ("up", "right", "down", "left")}


def turned(d, inner):
    return inner if d == 0 else rot(d, inner)


def arrows():
    a = {}
    for k, d in DIRS.items():
        a[f"arrow-{k}"] = turned(d, '<path d="M5 12h14M13 6l6 6-6 6"/>')
    for k, d in FOUR.items():
        a[f"chevron-{k}"] = turned(d, '<path d="m9.5 6 6 6-6 6"/>')
        a[f"chevrons-{k}"] = turned(d, '<path d="m5.5 6 6 6-6 6M12.5 6l6 6-6 6"/>')
        a[f"arrow-{k}-to-line"] = turned(d, '<path d="M4 12h12M10.5 6.5 16 12l-5.5 5.5M20 5v14"/>')
        a[f"arrow-{k}-from-line"] = turned(d, '<path d="M4 5v14M8 12h12M14.5 6.5 20 12l-5.5 5.5"/>')
        a[f"arrow-big-{k}"] = turned(d, '<path d="M3.5 9h8V4.5L20 12l-8.5 7.5V15h-8z"/>')
    corner = "M4.5 4v7a4 4 0 0 0 4 4h11M15 10.5l4.5 4.5-4.5 4.5"
    for mx in (1, -1):
        for my in (1, -1):
            for tr in (False, True):
                first = (0, my)
                second = (mx, 0)
                m = f"{mx} 0 0 {my} {12 - 12 * mx} {12 - 12 * my}"
                if tr:
                    first, second = (mx, 0), (0, my)
                    m = f"0 {my} {mx} 0 {12 - 12 * mx} {12 - 12 * my}"
                name = {(0, 1): "down", (0, -1): "up", (1, 0): "right", (-1, 0): "left"}
                a[f"corner-{name[first]}-{name[second]}"] = f'<g transform="matrix({m})"><path d="{corner}"/></g>'
    a["arrow-left-right"] = '<path d="M3.5 12h17M7.5 8 3.5 12l4 4M16.5 8l4 4-4 4"/>'
    a["arrow-up-down"] = rot(90, a["arrow-left-right"])
    a["move"] = '<path d="M12 2.5v19M2.5 12h19M9 5.5l3-3 3 3M9 18.5l3 3 3-3M5.5 9l-3 3 3 3M18.5 9l3 3-3 3"/>'
    a["rotate-cw"] = '<path d="M20 12a8 8 0 1 1-2.3-5.7L20 8.5M20 3.5v5h-5"/>'
    a["rotate-ccw"] = '<g transform="matrix(-1 0 0 1 24 0)"><path d="M20 12a8 8 0 1 1-2.3-5.7L20 8.5M20 3.5v5h-5"/></g>'
    a["undo"] = '<path d="M9 14 4 9l5-5M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/>'
    a["redo"] = '<g transform="matrix(-1 0 0 1 24 0)"><path d="M9 14 4 9l5-5M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/></g>'
    a["switch"] = '<path d="M16 3.5 20 7.5l-4 4M20 7.5H4M8 20.5l-4-4 4-4M4 16.5h16"/>'
    return a


GLYPHS = {
    "check": "m8 12.5 2.5 2.5L16 9.5", "x": "m9 9 6 6m0-6-6 6", "plus": "M12 8v8M8 12h8", "minus": "M8 12h8",
    "help": "M9.5 9.5a2.5 2.5 0 0 1 4.9.7c0 1.7-2.4 2.3-2.4 3.8M12 17h.01", "dot": "M12 12h.01",
    "slash": "M9 15l6-6", "play": "M10 8.5v7l5.5-3.5z", "pause": "M10 9v6M14 9v6", "stop": "M9.5 9.5h5v5h-5z",
    "percent": "m9 15 6-6M9.5 9.5h.01M14.5 14.5h.01", "equal": "M8 10h8M8 14h8", "divide": "M8 12h8M12 8.5h.01M12 15.5h.01",
    "asterisk": "M12 8v8M8.5 10l7 4M8.5 14l7-4", "power": "M12 7.5V12M9 9a4.2 4.2 0 1 0 6 0",
    "info": "M12 11v5M12 8h.01", "alert": "M12 8v5M12 16h.01",
}
for k, d in FOUR.items():
    GLYPHS[f"arrow-{k}"] = ("M8 12h8M12.5 8.5 16 12l-3.5 3.5", d)
    GLYPHS[f"chevron-{k}"] = ("m10.5 8.5 3.5 3.5-3.5 3.5", d)
CIRCLE = '<circle cx="12" cy="12" r="9"/>'
SQUARE = '<rect x="3" y="3" width="18" height="18" rx="3"/>'
SKIP_CIRCLE = {"check", "info", "alert", "play", "percent"}

DIGITS = {
    "0": '<rect x="9" y="7" width="6" height="10" rx="3"/>',
    "1": '<path d="M10.5 9 13 7v10"/>',
    "2": '<path d="M9.5 9.5a2.75 2.75 0 0 1 5.5 0c0 2.5-5.5 4-5.5 7.5H15"/>',
    "3": '<path d="M9.5 7H15l-3 4a3 3 0 1 1-2.5 5"/>',
    "4": '<path d="M13.5 17V7L9 13.5h6.5"/>',
    "5": '<path d="M15 7h-5l-.5 4.3c.7-.5 1.6-.8 2.5-.8a3 3 0 0 1 0 6.5c-1.2 0-2.3-.5-3-1.5"/>',
    "6": '<circle cx="12" cy="14" r="3"/><path d="M9 14c0-3.5 2-6.2 5.5-7"/>',
    "7": '<path d="M9 7h6l-4 10"/>',
    "8": '<circle cx="12" cy="9.5" r="2.5"/><circle cx="12" cy="14.5" r="2.5"/>',
    "9": '<circle cx="12" cy="10" r="3"/><path d="M15 10c0 3.5-2 6.2-5.5 7"/>',
}


def frames():
    out = {}
    for g, v in GLYPHS.items():
        d, deg = v if isinstance(v, tuple) else (v, 0)
        glyph = turned(deg, f'<path d="{d}"/>')
        if g not in SKIP_CIRCLE:
            out[f"circle-{g}"] = CIRCLE + glyph
        out[f"square-{g}"] = SQUARE + glyph
    for n, glyph in DIGITS.items():
        out[f"circle-{n}"] = CIRCLE + glyph
        out[f"square-{n}"] = SQUARE + glyph
    return out

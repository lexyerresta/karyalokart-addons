"""Draws the Karyalokart icon library into tools/icon-library/ (one SVG per icon plus groups.json).

The icons are drawn for this project in code: core.py, more.py and extra.py hold hand-placed paths on a 24 grid
with a 2px round stroke; families.py derives badge variants, arrows, frames and digits from them. Each set_*.py
adds more drawn icons as SET = {group: {name: body}}; check one with preview.py before adding it.
Run: python tools/icon-draw/draw.py, then python tools/build-icon-library.py
"""
import json
import pathlib

HERE = pathlib.Path(__file__).resolve().parent
OUT = HERE.parent / "icon-library"
ns = {}
for part in ("core.py", "more.py", "extra.py", "families.py"):
    exec(compile((HERE / part).read_text(encoding="utf-8"), part, "exec"), ns)

ORDER = ["travel", "business", "shopping", "food", "nature", "weather", "animals", "property", "health",
         "education", "people", "communication", "devices", "media", "files", "charts", "text", "layout",
         "arrows", "shapes", "interface", "sports", "tools", "code"]
MOVE = {
    "sun": "weather", "message": "communication", "phone": "communication", "mail": "communication",
    "chart-up": "charts", "users": "people", "user": "people", "card": "shopping", "wallet": "shopping",
    "discount": "shopping", "tag": "shopping", "receipt": "shopping", "coins": "shopping", "bank": "shopping",
    "cart": "shopping", "qr-code": "shopping", "leaf": "nature", "wave": "nature",
    "cloud": "weather", "cloud-rain": "weather", "cloud-sun": "weather", "moon": "weather", "umbrella": "weather",
    "wind": "weather", "thermometer": "weather", "droplet": "weather", "sunrise": "weather",
    "file": "files", "folder": "files", "paperclip": "files", "printer": "devices", "wifi": "devices",
    "bell": "interface", "share": "interface", "bookmark": "interface", "image": "media", "play": "media",
    "quote": "text", "arrow-right": "arrows", "arrow-left": "arrows", "arrow-up-right": "arrows",
    "chevron-right": "arrows", "chevron-down": "arrows", "refresh": "arrows", "download": "arrows",
    "upload": "arrows", "external-link": "arrows", "trees": "nature", "campfire": "nature",
    "hammer": "tools", "wrench": "tools", "ruler": "tools", "paint-roller": "tools",
}
SOURCES = [
    ("travel", {**ns["T"], **ns["T2"], **ns["TRAVEL2"]}), ("business", {**ns["B"], **ns["B2"], **ns["BUSINESS2"]}),
    ("shopping", ns["SHOP"]), ("food", {**ns["F"], **ns["FOOD2"]}), ("nature", ns["N"]), ("weather", ns["WEATHER"]),
    ("animals", ns["ANIMALS"]), ("property", {**ns["P"], **ns["PROPERTY2"]}), ("health", {**ns["H"], **ns["HEALTH2"]}),
    ("education", {**ns["E"], **ns["EDU2"]}), ("people", ns["PEOPLE"]), ("communication", ns["COMM"]),
    ("devices", ns["DEVICES"]), ("media", {**ns["M"], **ns["MEDIA2"]}), ("files", ns["FILES2"]),
    ("charts", ns["CHARTS"]), ("text", ns["TEXT"]), ("layout", ns["LAYOUT"]), ("arrows", ns["arrows"]()),
    ("shapes", ns["frames"]()), ("interface", {**ns["I"], **ns["I2"], **ns["UI2"]}),
]

icons, group_of = {}, {}
groups = {g: [] for g in ORDER}
for default, src in SOURCES:
    for name, body in src.items():
        if name in icons:
            continue
        icons[name] = body
        g = MOVE.get(name, default)
        group_of[name] = g
        groups[g].append(name)
# Drawn but left out after review: they read as something else at small sizes.
DROP = {"shadow-puppet", "sushi-roll", "regex", "wolf", "monstera", "parrot", "seaplane"}
# set_extra.py fills gaps after review, so it goes last and the main sets lead each group.
for path in sorted(HERE.glob("set_*.py"), key=lambda f: (f.name == "set_extra.py", f.name)):
    scope = {}
    exec(compile(path.read_text(encoding="utf-8"), path.name, "exec"), scope)
    for g, src in scope["SET"].items():
        for name, body in src.items():
            if name in DROP:
                continue
            if name in icons:
                print("skipped, name taken:", path.name, name)
                continue
            icons[name] = body
            group_of[name] = g
            groups[g].append(name)
for name, (base, body) in ns["variants"](icons).items():
    if name in icons:
        continue
    icons[name] = body
    g = group_of.get(base, "business")
    group_of[name] = g
    groups[g].append(name)

G = '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
for old in OUT.glob("*.svg"):
    old.unlink()
for name, body in icons.items():
    assert "'" not in body, name
    (OUT / f"{name}.svg").write_text(
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">{G}{body}</g></svg>\n', encoding="utf-8", newline="\n"
    )
(OUT / "groups.json").write_text(json.dumps(groups, indent=1) + "\n", encoding="utf-8", newline="\n")
print(len(icons), "icons drawn:", ", ".join(f"{g} {len(n)}" for g, n in groups.items()))

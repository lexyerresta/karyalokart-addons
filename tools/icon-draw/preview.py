"""Checks one icon set file and renders review sheets for it.

Usage: python tools/icon-draw/preview.py tools/icon-draw/set_food.py OUT_DIR

A set file defines SET = {group: {name: body}}, where body is the inner SVG markup drawn on a 24 grid. The checks
catch what breaks the build or the style: bad names, names already taken, markup that does not parse, quotes,
fills, and points outside the 1..23 safe area. Sheets show every icon at 36px with its name, plus a strip at
16px and 24px, the sizes where cramped details show up first.
"""
import json
import pathlib
import re
import sys
import xml.etree.ElementTree as ET

HERE = pathlib.Path(__file__).resolve().parent
LIB = HERE.parent / "icon-library"
GROUPS = ["travel", "business", "shopping", "food", "nature", "weather", "animals", "property", "health",
          "education", "people", "communication", "devices", "media", "files", "charts", "text", "layout",
          "arrows", "shapes", "interface", "sports", "tools", "code"]
G = '<g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'


def load(path):
    ns = {}
    exec(compile(pathlib.Path(path).read_text(encoding="utf-8"), str(path), "exec"), ns)
    return ns["SET"]


def check(sets, taken):
    problems, seen = [], set()
    for group, icons in sets.items():
        if group not in GROUPS:
            problems.append(f"unknown group {group}")
        for name, body in icons.items():
            where = f"{group}/{name}"
            if not re.fullmatch(r"[a-z0-9]+(-[a-z0-9]+)*", name):
                problems.append(f"{where}: name must be lowercase kebab-case")
            if name in taken:
                problems.append(f"{where}: name already exists in the library")
            if name in seen:
                problems.append(f"{where}: name used twice in this set")
            seen.add(name)
            if "'" in body:
                problems.append(f"{where}: no single quotes in markup")
            if re.search(r'fill="(?!none|currentColor)', body) or "mask" in body or "<text" in body:
                problems.append(f"{where}: only stroke drawing (fill none or small currentColor dots), no masks or text")
            try:
                ET.fromstring(f'<svg xmlns="http://www.w3.org/2000/svg">{body}</svg>')
            except ET.ParseError as e:
                problems.append(f"{where}: markup does not parse ({e})")
            for attr in ("cx", "cy", "x", "y"):
                for v in re.findall(rf'\b{attr}="(-?[\d.]+)"', body):
                    if not 1 <= float(v) <= 23:
                        problems.append(f"{where}: {attr}={v} outside 1..23")
            m = re.findall(r'\sd="M\s*(-?[\d.]+)[ ,](-?[\d.]+)', body)
            for x, y in m:
                if not (1 <= float(x) <= 23 and 1 <= float(y) <= 23):
                    problems.append(f"{where}: path starts at {x},{y}, outside 1..23")
    return problems


def sheets(sets, out):
    from playwright.sync_api import sync_playwright
    out = pathlib.Path(out)
    out.mkdir(parents=True, exist_ok=True)
    items = [(g, n, b) for g, icons in sets.items() for n, b in icons.items()]
    chunks = [items[i:i + 112] for i in range(0, len(items), 112)]
    svg = lambda b, s: f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="{s}" height="{s}">{G}{b}</g></svg>'
    with sync_playwright() as p:
        browser = p.chromium.launch()
        page = browser.new_page(viewport={"width": 1300, "height": 600})
        for i, chunk in enumerate(chunks):
            cells = "".join(
                f'<figure>{svg(b, 36)}<div class=s>{svg(b, 16)}{svg(b, 24)}</div><figcaption>{n}</figcaption></figure>'
                for g, n, b in chunk
            )
            page.set_content(
                "<style>body{font:10px system-ui;margin:8px;color:#111}.g{display:grid;grid-template-columns:repeat(14,1fr);gap:4px}"
                "figure{margin:0;border:1px solid #e3e3e3;border-radius:6px;padding:6px 0 3px;text-align:center}"
                ".s{display:flex;justify-content:center;align-items:end;gap:6px;margin-top:4px;color:#444}"
                "figcaption{color:#555;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding:0 2px}</style>"
                f"<div class=g>{cells}</div>"
            )
            page.screenshot(path=str(out / f"sheet{i:02}.png"), full_page=True)
        browser.close()
    return len(chunks)


if __name__ == "__main__":
    sets = load(sys.argv[1])
    taken = {n for names in json.loads((LIB / "groups.json").read_text(encoding="utf-8")).values() for n in names}
    for other in HERE.glob("set_*.py"):
        if other.resolve() != pathlib.Path(sys.argv[1]).resolve():
            try:
                taken |= {n for icons in load(other).values() for n in icons}
            except Exception:
                pass
    problems = check(sets, taken)
    total = sum(len(v) for v in sets.values())
    print(f"{total} icons in {len(sets)} groups")
    print("\n".join(problems) if problems else "checks passed")
    if len(sys.argv) > 2:
        print(sheets(sets, sys.argv[2]), "sheets written to", sys.argv[2])

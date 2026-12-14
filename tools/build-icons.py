"""Writes the panel icon rules in assets/css/editor.css from the SVG files in tools/icons/.

Run after editing an icon: python tools/build-icons.py
"""
import pathlib
import re
import urllib.parse

root = pathlib.Path(__file__).resolve().parent.parent
css_path = root / "assets" / "css" / "editor.css"
start, end = "/* icons:start */", "/* icons:end */"

rules = []
for svg in sorted((root / "tools" / "icons").glob("*.svg")):
    markup = re.sub(r"\s+", " ", svg.read_text(encoding="utf-8")).strip().replace("\"", "'")
    uri = "data:image/svg+xml," + urllib.parse.quote(markup, safe=" =:/'.,-")
    rules.append(f'.kla-icon-{svg.stem} {{\n\t--kla-icon: url("{uri}");\n}}')

block = start + "\n" + "\n\n".join(rules) + "\n" + end
css = css_path.read_text(encoding="utf-8")
if start in css:
    css = re.sub(re.escape(start) + r".*?" + re.escape(end), lambda _: block, css, flags=re.S)
else:
    css = css.rstrip("\n") + "\n\n" + block + "\n"
css_path.write_text(css, encoding="utf-8", newline="\n")
print(f"{len(rules)} icons written to {css_path.relative_to(root)}")

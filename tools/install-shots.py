"""Screenshots for the install guide, in Indonesian and English WordPress.

Runs the real install against a throwaway WordPress with Elementor at http://localhost:8089
(tests/e2e/docker-compose.yml, user admin/admin) and saves one image per step to
site/theme/karyalokart-addons-site/assets/guide/<lang>-<step>.webp. The control to click in
each step is outlined in Karyalokart yellow.

Usage: python tools/install-shots.py path/to/karyalokart-addons-<version>.zip
"""
import io, os, subprocess, sys
from PIL import Image
from playwright.sync_api import sync_playwright

BASE = "http://localhost:8089"
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "site", "theme", "karyalokart-addons-site", "assets", "guide")
ZIP = os.path.abspath(sys.argv[1])
WP = os.environ.get("KLS_WP", "docker compose run --rm -T cli").split()

MARK = """(sel) => { document.querySelectorAll('[data-kls-mark]').forEach(e => { e.style.outline = e.style.boxShadow = ''; e.removeAttribute('data-kls-mark'); });
  const el = document.querySelector(sel); if (!el) return false;
  el.setAttribute('data-kls-mark', ''); el.scrollIntoView({block: 'center'});
  el.style.outline = '3px solid #FFE52A'; el.style.outlineOffset = '3px';
  el.style.boxShadow = '0 0 0 7px rgba(34,40,49,.85)'; el.style.borderRadius = '4px'; return true; }"""
QUIET = """#wpfooter, .notice:not(.updated), .update-nag, #screen-meta-links, .e-notice, .elementor-message,
  #elementor-panel-get-pro-elements, .elementor-panel-category-items-pro,
  .wp-filter, #plugin-filter { display: none !important; }"""


def wp(*args):
    return subprocess.run([*WP, *args], capture_output=True, text=True, env={**os.environ, "MSYS_NO_PATHCONV": "1"}).stdout.strip()


def save(page, lang, step, clip=None):
    """Full image at 1280 wide, plus <name>-m.webp: a 400x300 crop around the marked control for phones,
    where the full image would shrink the dashboard text below reading size."""
    png = page.screenshot(clip=clip) if clip else page.screenshot()
    im = Image.open(io.BytesIO(png)).convert("RGB")
    im.resize((im.width // 2, im.height // 2), Image.LANCZOS).save(os.path.join(OUT, f"{lang}-{step}.webp"), "WEBP", quality=82, method=6)
    box = page.locator("[data-kls-mark]").bounding_box()
    if box:
        vw = page.viewport_size["width"]
        left = box["x"] - 12 if box["width"] > 376 else box["x"] + box["width"] / 2 - 200  # wide rows: keep their start
        x = min(max(0, left), vw - 400)
        y = max(0, box["y"] + box["height"] / 2 - 150)
        page.screenshot(clip={"x": x, "y": y, "width": 400, "height": 300}, path=os.path.join(OUT, "_m.png"))
        Image.open(os.path.join(OUT, "_m.png")).convert("RGB").save(os.path.join(OUT, f"{lang}-{step}-m.webp"), "WEBP", quality=82, method=6)
        os.remove(os.path.join(OUT, "_m.png"))
    print("saved", lang, step)


def run(pw, lang, locale):
    wp("user", "meta", "update", "admin", "locale", locale)
    wp("plugin", "uninstall", "karyalokart-addons", "--deactivate")
    page_id = wp("post", "create", "--post_type=page", "--post_status=draft", "--post_title=Tur", "--porcelain")
    browser = pw.chromium.launch()
    ctx = browser.new_context(viewport={"width": 1280, "height": 760}, device_scale_factor=2, reduced_motion="reduce")
    page = ctx.new_page()
    page.goto(BASE + "/wp-login.php")
    page.fill("#user_login", "admin")
    page.fill("#user_pass", "admin")
    page.click("#wp-submit")
    page.wait_for_load_state("load")

    # 1. Plugins > Add New Plugin > Upload Plugin
    page.goto(BASE + "/wp-admin/plugin-install.php")
    page.add_style_tag(content=QUIET)
    page.evaluate(MARK, ".upload-view-toggle")
    save(page, lang, "1-upload", {"x": 0, "y": 0, "width": 1280, "height": 420})

    # 2. Choose the ZIP, Install Now
    page.click(".upload-view-toggle")
    page.set_input_files("#pluginzip", ZIP)
    page.evaluate(MARK, "#install-plugin-submit")
    save(page, lang, "2-install", {"x": 0, "y": 0, "width": 1280, "height": 420})

    # 3. Activate Plugin
    page.click("#install-plugin-submit")
    page.wait_for_selector(".wrap a.button-primary", timeout=60000)
    page.add_style_tag(content=QUIET)
    page.evaluate(MARK, ".wrap a.button-primary")
    save(page, lang, "3-activate", {"x": 0, "y": 0, "width": 1280, "height": 420})

    # 4. Active in the plugin list
    page.click(".wrap a.button-primary")
    page.wait_for_selector("tr[data-plugin^='karyalokart-addons/'].active")
    page.add_style_tag(content=QUIET)
    page.evaluate(MARK, "tr[data-plugin^='karyalokart-addons/']")
    row = page.locator("tr[data-plugin^='karyalokart-addons/']").bounding_box()
    top = max(0, int(row["y"]) - 24)
    save(page, lang, "4-active", {"x": 0, "y": top, "width": 1280, "height": int(row["height"]) + 48})

    # 5. Elementor panel: search Karyalokart
    page.goto(BASE + f"/wp-admin/post.php?post={page_id}&action=elementor")
    page.wait_for_selector("#elementor-panel-elements-search-input", timeout=90000)
    page.wait_for_timeout(4000)
    page.keyboard.press("Escape")
    page.add_style_tag(content=".dialog-widget, .e-route-notices, #elementor-navigator, .elementor-panel-heading-promotion, #elementor-editor-wrapper-v2 .MuiSnackbar-root { display: none !important; }")
    page.fill("#elementor-panel-elements-search-input", "Karyalokart")
    page.wait_for_timeout(1200)
    page.evaluate(MARK, "#elementor-panel-elements-search-wrapper")
    save(page, lang, "5-panel", {"x": 0, "y": 0, "width": 1280, "height": 760})

    # 6. Widget Manager
    page.goto(BASE + "/wp-admin/admin.php?page=karyalokart-addons")
    page.add_style_tag(content=QUIET)
    page.evaluate(MARK, "#toplevel_page_karyalokart-addons")
    save(page, lang, "6-manager", {"x": 0, "y": 0, "width": 1280, "height": 560})

    browser.close()
    wp("post", "delete", page_id, "--force")


os.makedirs(OUT, exist_ok=True)
with sync_playwright() as pw:
    for lang, locale in (("id", "id_ID"), ("en", "en_US")):
        run(pw, lang, locale)

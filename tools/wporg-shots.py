"""Screenshots for the WordPress.org plugin page, saved to .wordpress-org/screenshot-<n>.png.

The front-end shots come from the English template demos on addons.karyalokart.com, which are built
with the plugin's widgets; the editor and settings shots come from a throwaway WordPress with
Elementor and the plugin at http://localhost:8089 (user admin/admin, a page with Karyalokart
widgets whose id is given as the first argument). The captions live in readme.txt under
== Screenshots ==, in the same order.

Usage: python tools/wporg-shots.py <page id>
"""
import io, os, sys
from PIL import Image
from playwright.sync_api import sync_playwright

SITE = "https://addons.karyalokart.com/en/templates/"
BASE = "http://localhost:8089"
OUT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), ".wordpress-org")
PAGE = sys.argv[1]
CLEAN = "header, .site-header, .kls-tpl-top, footer, .site-footer { display: none !important; }"
EDITOR_QUIET = """#elementor-navigator, .e-route-notices, .MuiSnackbar-root, .elementor-panel-heading-promotion,
  #elementor-panel-get-pro-elements, .elementor-nerd-box, .dialog-lightbox-widget.e-onboarding { display: none !important; }"""
QUIET = "#wpfooter, .notice, .update-nag, #e-conversion-banner, .e-notice, #screen-meta-links { display: none !important; }"


def save(png, n):
    for old in (f"screenshot-{n}.png", f"screenshot-{n}.jpg"):
        if os.path.exists(os.path.join(OUT, old)):
            os.remove(os.path.join(OUT, old))
    Image.open(io.BytesIO(png)).convert("RGB").save(os.path.join(OUT, f"screenshot-{n}.jpg"), quality=85, optimize=True, progressive=True)
    print("saved", n)


def band(page, heading):
    """Screenshot of the full-width section that holds the given heading."""
    page.evaluate("""(h) => {
        const el = [...document.querySelectorAll('h1, h2')].find(e => e.textContent.trim() === h);
        let sec = el;
        while (sec.parentElement && !sec.parentElement.matches('[data-elementor-type]')) sec = sec.parentElement;
        sec.scrollIntoView(); sec.setAttribute('data-shot', '');
    }""", heading)
    page.wait_for_timeout(800)
    return page.locator("[data-shot]").screenshot()


with sync_playwright() as pw:
    browser = pw.chromium.launch()
    ctx = browser.new_context(viewport={"width": 1280, "height": 900}, device_scale_factor=1.25, reduced_motion="reduce")
    page = ctx.new_page()

    for n, (slug, heading) in enumerate((("tour-detail", "Itinerary"), ("tour-detail", "Dates and prices"), ("tour-list", "All packages"), ("small-business", "Clean, fresh and neatly folded laundry in 2 days")), start=1):
        page.goto(SITE + slug + "/", wait_until="networkidle")
        page.add_style_tag(content=CLEAN)
        for y in range(0, page.evaluate("document.body.scrollHeight"), 700):
            page.evaluate(f"scrollTo(0, {y})")
            page.wait_for_timeout(80)
        save(band(page, heading), n)

    page.goto(BASE + "/wp-login.php")
    page.fill("#user_login", "admin")
    page.fill("#user_pass", "admin")
    page.click("#wp-submit")
    page.wait_for_load_state("load")

    # 5. Elementor panel with the Karyalokart widgets
    page.goto(BASE + f"/wp-admin/post.php?post={PAGE}&action=elementor")
    page.wait_for_selector("#elementor-panel-elements-search-input", timeout=90000)
    page.wait_for_timeout(6000)
    page.keyboard.press("Escape")
    page.add_style_tag(content=EDITOR_QUIET)
    page.fill("#elementor-panel-elements-search-input", "Karyalokart")
    page.wait_for_timeout(1500)
    save(page.screenshot(), 5)

    # 6. Karyalokart tab in the icon picker
    page.evaluate("""() => { elementor.iconManager.show({ view: { model: new Backbone.Model({}), setValue() {},
        getControlValue() { return { value: '', library: '' }; } } }); }""")
    page.wait_for_timeout(2000)
    page.locator(".elementor-icons-manager__tab-link", has_text="Karyalokart").click()
    page.wait_for_selector(".elementor-icons-manager__tab__item")
    page.wait_for_timeout(1500)
    save(page.locator("#elementor-icons-manager-modal .dialog-widget-content").screenshot(), 6)

    # 7. Widget settings
    page.goto(BASE + "/wp-admin/admin.php?page=karyalokart-addons")
    page.add_style_tag(content=QUIET)
    save(page.screenshot(), 7)

    browser.close()

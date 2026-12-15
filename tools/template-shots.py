"""Screenshots for the template import guide, in Indonesian and English WordPress.

Runs the real import against a throwaway WordPress with Elementor and Karyalokart Addons at
http://localhost:8089 (user admin/admin) and saves one image per step to
site/theme/karyalokart-addons-site/assets/guide/<lang>-tpl-<step>.webp, plus a phone crop.
The control to click in each step is outlined in Karyalokart yellow.

Usage: python tools/template-shots.py <folder with karyalokart-tour-list-id.json and -en.json>
Set KLS_WP to the wp-cli command when WordPress runs elsewhere, for example
KLS_WP="ssh host 'cd ~/site && docker compose run --rm -T cli'".
"""
import io, os, shlex, subprocess, sys
from PIL import Image
from playwright.sync_api import sync_playwright

BASE = "http://localhost:8089"
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "site", "theme", "karyalokart-addons-site", "assets", "guide")
SRC = os.path.abspath(sys.argv[1])
WP = shlex.split(os.environ.get("KLS_WP", "docker compose run --rm -T cli"))

MARK = """(el) => { document.querySelectorAll('[data-kls-mark]').forEach(e => { e.style.outline = e.style.boxShadow = ''; e.removeAttribute('data-kls-mark'); });
  el.setAttribute('data-kls-mark', ''); el.scrollIntoView({block: 'center'});
  el.style.outline = '3px solid #FFE52A'; el.style.outlineOffset = '3px';
  el.style.boxShadow = '0 0 0 7px rgba(34,40,49,.85)'; el.style.borderRadius = '4px'; }"""
QUIET = """#wpfooter, .notice, .update-nag, #e-conversion-banner, .e-notice, .elementor-message, #screen-meta-links,
  .e-admin-top-bar__secondary-area { display: none !important; }"""
EDITOR_QUIET = """#elementor-navigator, .e-route-notices, .MuiSnackbar-root, .elementor-panel-heading-promotion,
  #elementor-panel-get-pro-elements, .elementor-nerd-box { display: none !important; }"""
VISIBLE = "(sel) => [...document.querySelectorAll(sel)].find(e => e.offsetParent)"


def wp(*args):
    # ssh hands the remote shell one joined string, so quote each argument for it.
    cmd = [*WP[:-1], WP[-1] + " " + " ".join(shlex.quote(a) for a in args)] if WP[0] == "ssh" else [*WP, *args]
    return subprocess.run(cmd, capture_output=True, text=True, env={**os.environ, "MSYS_NO_PATHCONV": "1"}).stdout.strip()


def mark(page, selector, frame=None):
    target = frame or page
    handle = None
    for _ in range(20):  # panels re-render after a change; wait for the control to come back
        handle = target.evaluate_handle(VISIBLE, selector).as_element()
        if handle:
            break
        page.wait_for_timeout(500)
    if not handle:
        raise SystemExit("not found: " + selector)
    handle.evaluate(MARK)
    return handle


def save(page, lang, step, clip=None, frame=None):
    """Full image at 1280 wide (saved at half the 2x pixels), plus <name>-m.webp: a 400x300 crop around the
    marked control for phones, where the full image would shrink the dashboard text below reading size."""
    png = page.screenshot(clip=clip) if clip else page.screenshot()
    im = Image.open(io.BytesIO(png)).convert("RGB")
    name = f"{lang}-tpl-{step}"
    im.resize((im.width // 2, im.height // 2), Image.LANCZOS).save(os.path.join(OUT, name + ".webp"), "WEBP", quality=82, method=6)
    box = (frame or page).locator("[data-kls-mark]").first.bounding_box()
    if box:
        vw = page.viewport_size["width"]
        left = box["x"] - 12 if box["width"] > 376 else box["x"] + box["width"] / 2 - 200
        x = min(max(0, left), vw - 400)
        y = min(max(0, box["y"] + box["height"] / 2 - 150), page.viewport_size["height"] - 300)
        crop = page.screenshot(clip={"x": x, "y": y, "width": 400, "height": 300})
        Image.open(io.BytesIO(crop)).convert("RGB").save(os.path.join(OUT, name + "-m.webp"), "WEBP", quality=82, method=6)
    print("saved", name)


def clean():
    ids = wp("post", "list", "--post_type=elementor_library", "--s=Karyalokart:", "--field=ID", "--posts_per_page=50")
    if ids:
        wp("post", "delete", *ids.split(), "--force")


def run(pw, lang, locale):
    wp("user", "meta", "update", "admin", "locale", locale)
    clean()
    page_id = wp("post", "create", "--post_type=page", "--post_status=draft", "--post_title=" + ("Paket tur" if lang == "id" else "Tours"), "--porcelain")
    browser = pw.chromium.launch()
    ctx = browser.new_context(viewport={"width": 1280, "height": 760}, device_scale_factor=2, reduced_motion="reduce")
    page = ctx.new_page()
    page.goto(BASE + "/wp-login.php")
    page.fill("#user_login", "admin")
    page.fill("#user_pass", "admin")
    page.click("#wp-submit")
    page.wait_for_load_state("load")

    # 1. Elementor > Templates > Saved Templates, Import Templates
    page.goto(BASE + "/wp-admin/edit.php?post_type=elementor_library&tabs_group=library")
    page.add_style_tag(content=QUIET)
    mark(page, "#elementor-import-template-trigger")
    save(page, lang, "1-saved", {"x": 0, "y": 0, "width": 1280, "height": 480})

    # 2. Choose the JSON, Import Now
    page.click("#elementor-import-template-trigger")
    page.set_input_files("#elementor-import-template-area input[type=file]", os.path.join(SRC, f"karyalokart-tour-list-{lang}.json"))
    mark(page, "#e-import-template-action")
    save(page, lang, "2-import", {"x": 0, "y": 0, "width": 1280, "height": 760})

    # 3. Elementor warns about JSON files: Continue
    page.click("#e-import-template-action")
    page.wait_for_timeout(800)
    mark(page, ".dialog-confirm-ok")
    save(page, lang, "3-warning")

    # 4. Unfiltered uploads: Import without enabling
    page.evaluate_handle(VISIBLE, ".dialog-confirm-ok").as_element().click()
    page.wait_for_timeout(800)
    mark(page, ".dialog-confirm-cancel")
    save(page, lang, "4-unfiltered")

    # 5. The template is in the list
    page.evaluate_handle(VISIBLE, ".dialog-confirm-cancel").as_element().click()
    page.wait_for_load_state("load")
    page.wait_for_selector("#the-list tr")
    page.add_style_tag(content=QUIET)
    row = page.locator("#the-list tr", has_text="Karyalokart:").first
    row.evaluate(MARK)
    box = row.bounding_box()
    top = max(0, int(box["y"]) - 140)
    save(page, lang, "5-list", {"x": 0, "y": top, "width": 1280, "height": 300})

    # 6. A page in Elementor: Page Settings, layout Elementor Full Width
    page.goto(BASE + f"/wp-admin/post.php?post={page_id}&action=elementor")
    page.wait_for_selector("#elementor-preview-iframe", timeout=90000)
    page.wait_for_timeout(6000)
    page.keyboard.press("Escape")
    page.add_style_tag(content=EDITOR_QUIET)
    settings = page.evaluate_handle("""() => [...document.querySelectorAll('#elementor-editor-wrapper-v2 button')]
        .find(b => /Pengaturan Halaman|Page Settings/.test(b.getAttribute('aria-label') || ''))""").as_element()
    settings.click()
    page.wait_for_selector(".elementor-control-template select")
    page.select_option(".elementor-control-template select", "elementor_header_footer")
    page.wait_for_timeout(3000)  # the preview reloads with the new layout and the panel may go back to the widgets
    if not page.evaluate(VISIBLE.replace("(sel) =>", "() => ((sel) =>") + ")('.elementor-control-template')"):
        settings = page.evaluate_handle("""() => [...document.querySelectorAll('#elementor-editor-wrapper-v2 button')]
            .find(b => /Pengaturan Halaman|Page Settings/.test(b.getAttribute('aria-label') || ''))""").as_element()
        settings.click()
        page.wait_for_timeout(1500)
    mark(page, ".elementor-control-template")
    save(page, lang, "6-layout")

    # 7. Folder icon > Templates tab > Insert
    frame = next(f for f in page.frames if "elementor-preview" in f.url)
    frame.click(".elementor-add-template-button")
    page.wait_for_selector("#elementor-template-library-modal")
    page.click("#elementor-template-library-modal [data-tab='templates/my-templates']")
    page.wait_for_selector("#elementor-template-library-modal .elementor-template-library-template-insert", timeout=60000)
    page.wait_for_timeout(800)
    item = page.locator("#elementor-template-library-modal .elementor-template-library-template", has_text="Karyalokart:").first
    item.locator(".elementor-template-library-template-insert").evaluate(MARK)
    save(page, lang, "7-insert")

    # 8. Fill in the WhatsApp number
    item.locator(".elementor-template-library-template-insert").click()
    page.wait_for_timeout(2500)
    ok = page.evaluate_handle(VISIBLE, ".dialog-confirm-ok, .dialog-ok").as_element()
    if ok:
        ok.click()
        page.wait_for_timeout(1500)
    frame.locator(".elementor-widget-kla-whatsapp-cta").first.scroll_into_view_if_needed()
    frame.locator(".elementor-widget-kla-whatsapp-cta").first.click()
    page.wait_for_selector(".elementor-control-phone input")
    page.wait_for_timeout(1500)
    mark(page, ".elementor-control-phone")
    save(page, lang, "8-phone")

    browser.close()
    wp("post", "delete", page_id, "--force")
    clean()


os.makedirs(OUT, exist_ok=True)
with sync_playwright() as pw:
    for lang, locale in (("id", "id_ID"), ("en", "en_US")):
        run(pw, lang, locale)

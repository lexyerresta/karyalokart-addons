import json, sys, os
from playwright.sync_api import sync_playwright
BASE = "http://localhost:8089"
OUT = os.path.join(os.path.dirname(__file__), "shots"); os.makedirs(OUT, exist_ok=True)
PAGES = ["kla-tour-card", "kla-tour-grid", "kla-itinerary", "kla-gallery", "kla-pricing", "kla-whatsapp"]
WIDTHS = [360, 390, 768, 1024, 1440]
results = []
def rec(name, ok, note=""):
    results.append((name, ok, note)); print(("PASS" if ok else "FAIL"), name, note)

with sync_playwright() as p:
    b = p.chromium.launch()
    for slug in PAGES:
        for w in WIDTHS:
            pg = b.new_page(viewport={"width": w, "height": 900})
            errs = []
            pg.on("console", lambda m: errs.append(m.text) if m.type == "error" else None)
            pg.on("pageerror", lambda e: errs.append(str(e)))
            pg.goto(f"{BASE}/{slug}/", wait_until="networkidle")
            ov = pg.evaluate("""() => {
              const vw = document.documentElement.clientWidth; const bad = [];
              document.querySelectorAll('[class*="kla-"]').forEach(el => { const r = el.getBoundingClientRect();
                if (r.right > vw + 0.5 || r.left < -0.5) bad.push(el.className + ' ' + Math.round(r.left) + '..' + Math.round(r.right)); });
              return {scroll: document.documentElement.scrollWidth, vw, bad: bad.slice(0,5)}; }""")
            rec(f"{slug}@{w} no horizontal overflow", ov["scroll"] <= ov["vw"] and not ov["bad"], json.dumps(ov) if ov["bad"] or ov["scroll"] > ov["vw"] else "")
            rec(f"{slug}@{w} no console errors", not errs, "; ".join(errs)[:300])
            slack = pg.evaluate("""() => [...document.querySelectorAll('[class*="elementor-widget-kla-"]')].map(w => { const c = w.firstElementChild;
                return c ? Math.round(w.getBoundingClientRect().height - c.getBoundingClientRect().height) : 0; }).filter(d => d > 2)""")
            rec(f"{slug}@{w} widget wrapper hugs content", not slack, str(slack))
            ratios = pg.evaluate("""() => [...document.querySelectorAll('.kla-tour-grid__item:not(:first-child) .kla-tour-card__media')].map(m => { const r = m.getBoundingClientRect(); return +(r.width / r.height).toFixed(2); })""")
            rec(f"{slug}@{w} tour images keep 3:2", all(abs(x - 1.5) < 0.02 for x in ratios), str(ratios))
            small = pg.evaluate("""() => [...document.querySelectorAll('.kla-button, .kla-itinerary__summary, .kla-lightbox__button')].filter(e=>e.offsetParent).map(e=>e.getBoundingClientRect()).filter(r=>r.height<44).length""")
            rec(f"{slug}@{w} tap targets >= 44px tall", small == 0, f"{small} small")
            pg.screenshot(path=os.path.join(OUT, f"{slug}-{w}.png"), full_page=True)
            if w == 1440:
                assets = pg.evaluate("""() => [...document.querySelectorAll('link[id^="kla-"],script[id^="kla-"]')].map(e=>e.id)""")
                print("   assets:", assets)
                results.append((f"{slug} assets", None, ",".join(assets)))
            pg.close()

    # Lightbox keyboard flow
    pg = b.new_page(viewport={"width": 1024, "height": 800})
    pg.goto(f"{BASE}/kla-gallery/", wait_until="networkidle")
    links = pg.locator("a.kla-gallery__link")
    links.nth(1).focus(); pg.keyboard.press("Enter")
    pg.wait_for_selector("dialog.kla-lightbox[open]")
    rec("lightbox opens with Enter", True)
    rec("lightbox focus on Close", pg.evaluate("document.activeElement.classList.contains('kla-lightbox__close')"))
    rec("lightbox has accessible name", pg.get_attribute("dialog.kla-lightbox", "aria-label") == "Image viewer")
    pg.wait_for_function("document.querySelector('.kla-lightbox__image').complete && !document.querySelector('.kla-lightbox__image').hidden")
    c1 = pg.text_content(".kla-lightbox__counter")
    pg.keyboard.press("ArrowRight"); pg.wait_for_timeout(300)
    c2 = pg.text_content(".kla-lightbox__counter")
    rec("ArrowRight moves to next image", c1 != c2, f"{c1} -> {c2}")
    pg.keyboard.press("Tab"); pg.keyboard.press("Tab"); pg.keyboard.press("Tab"); pg.keyboard.press("Tab")
    rec("focus stays inside dialog after Tabs", pg.evaluate("!!document.activeElement.closest('dialog.kla-lightbox') || document.activeElement === document.body"),
        pg.evaluate("document.activeElement.className"))
    pg.screenshot(path=os.path.join(OUT, "lightbox-open.png"))
    pg.keyboard.press("Escape"); pg.wait_for_timeout(200)
    rec("Escape closes lightbox", not pg.evaluate("document.querySelector('dialog.kla-lightbox').open"))
    rec("focus returns to opener", pg.evaluate("document.activeElement === document.querySelectorAll('a.kla-gallery__link')[1]"))
    rec("page scroll unlocked after close", not pg.evaluate("document.documentElement.classList.contains('kla-lightbox-open')"))
    # broken image -> error state
    pg.evaluate("document.querySelectorAll('a.kla-gallery__link')[0].href = '/missing.jpg'")
    pg.locator("a.kla-gallery__link").nth(0).click()
    pg.wait_for_timeout(800)
    rec("lightbox shows error state for broken image", "could not be loaded" in (pg.text_content(".kla-lightbox__status") or ""))
    pg.keyboard.press("Escape")
    pg.close()

    # Accordion keyboard
    pg = b.new_page(viewport={"width": 390, "height": 800})
    pg.goto(f"{BASE}/kla-itinerary/", wait_until="networkidle")
    det = pg.locator(".kla-itinerary--accordion details")
    rec("accordion first day open by default", det.nth(0).evaluate("d=>d.open") and not det.nth(1).evaluate("d=>d.open"))
    pg.locator(".kla-itinerary--accordion summary").nth(1).focus(); pg.keyboard.press("Enter")
    rec("Enter opens second day", det.nth(1).evaluate("d=>d.open"))
    pg.keyboard.press("Space")
    rec("Space closes second day", not det.nth(1).evaluate("d=>d.open"))
    outline = pg.locator(".kla-itinerary--accordion summary").nth(1).evaluate("e=>getComputedStyle(e).outlineStyle")
    rec("summary focus ring visible", outline == "solid", outline)
    pg.close()

    # Reduced motion
    ctx = b.new_context(reduced_motion="reduce"); pg = ctx.new_page()
    pg.goto(f"{BASE}/kla-whatsapp/", wait_until="networkidle")
    rec("reduced motion disables button transition", pg.locator(".kla-button").first.evaluate("e=>getComputedStyle(e).transitionDuration") in ("0s",))
    ctx.close()
    b.close()

fails = [r for r in results if r[1] is False]
print(f"\n{len([r for r in results if r[1]])} passed, {len(fails)} failed")

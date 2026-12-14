import json, sys, os
from playwright.sync_api import sync_playwright
BASE = "http://localhost:8089"
OUT = os.path.join(os.path.dirname(__file__), "shots"); os.makedirs(OUT, exist_ok=True)
PAGES = ["kla-tour-card", "kla-tour-grid", "kla-itinerary", "kla-gallery", "kla-pricing", "kla-whatsapp",
         "kla-trip-facts", "kla-inclusions", "kla-best-time", "kla-route", "kla-departures", "kla-packing", "kla-compare", "kla-faq"]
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
            small = pg.evaluate("""() => [...document.querySelectorAll('.kla-button, .kla-itinerary__summary, .kla-lightbox__button, .kla-faq__summary, .kla-packing__item, .kla-compare__handle')].filter(e=>e.offsetParent).map(e=>e.getBoundingClientRect()).filter(r=>r.height<44).length""")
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


    # Hidden on the live page: empty widgets render nothing, not even the editor hint
    pg = b.new_page(viewport={"width": 1024, "height": 800})
    for slug in ["kla-trip-facts", "kla-inclusions", "kla-best-time", "kla-departures", "kla-packing", "kla-compare", "kla-faq"]:
        pg.goto(f"{BASE}/{slug}/", wait_until="networkidle")
        rec(f"{slug}: no editor hint on live page", pg.locator(".kla-editor-hint").count() == 0)

    # Trip Facts / Inclusions
    pg.goto(f"{BASE}/kla-trip-facts/", wait_until="networkidle")
    rec("trip facts: empty value row hidden", pg.locator(".kla-facts__label").all_text_contents() == ["Duration", "Difficulty", "Pickup", "Guide languages"], str(pg.locator(".kla-facts__label").all_text_contents()))
    rec("trip facts: typed HTML escaped", pg.locator(".kla-facts__value b").count() == 0)
    pg.goto(f"{BASE}/kla-inclusions/", wait_until="networkidle")
    rec("inclusions: blank lines dropped, items trimmed", pg.locator(".kla-inclusions").first.locator(".kla-inclusions__list--yes li").count() == 3)
    rec("inclusions: empty list not rendered", pg.locator(".kla-inclusions").nth(1).locator(".kla-inclusions__column").count() == 1)
    rec("inclusions: sr text names state", "Not included:" in pg.locator(".kla-inclusions__list--no li").first.text_content())

    # Best time
    pg.goto(f"{BASE}/kla-best-time/", wait_until="networkidle")
    rec("best time: 12 months", pg.locator(".kla-season__cell").count() == 12)
    rec("best time: invalid rating ignored", pg.locator(".kla-season__cell").nth(11).locator(".kla-season__bar--unset").count() == 1)
    rec("best time: rating in text for screen readers", "July: Best" in pg.locator(".kla-season__cell").nth(6).text_content())
    rec("best time: key lists only used ratings", pg.locator(".kla-season__key-item").count() == 3)
    pats = pg.evaluate("""() => ['best','good','poor'].map(k => { const s = getComputedStyle(document.querySelector('.kla-season__months .kla-season__bar--' + k)); return s.backgroundColor + '|' + s.backgroundImage; })""")
    rec("best time: three ratings look different without color", len(set(pats)) == 3, str(pats))

    # Route
    pg.goto(f"{BASE}/kla-route/", wait_until="networkidle")
    rec("route: empty stop dropped", pg.locator(".kla-route").first.locator(".kla-route__stop").count() == 3)
    rec("route: no leg after last stop", "should not show" not in pg.content())

    # Departures
    pg.goto(f"{BASE}/kla-departures/", wait_until="networkidle")
    html = pg.content()
    rec("departures: past date hidden", "PAST ROW" not in html)
    rec("departures: invalid date dropped", "BAD ROW" not in html)
    rec("departures: sorted by date", pg.locator(".kla-departures__date time").evaluate_all("ts => ts.map(t => t.getAttribute('datetime')).every((d, i, a) => !i || a[i-1] <= d)"))
    rec("departures: closed row has no button", pg.locator(".kla-departures__row--closed a").count() == 0)
    rec("departures: unsafe link dropped", pg.locator('a[href^="javascript"]').count() == 0)
    rec("departures: button names its date", ":" in pg.locator(".kla-departures__cta .kla-sr-only").first.text_content())
    rec("departures: return date before start ignored", " to " not in pg.locator(".kla-departures__date").nth(2).text_content())

    # Packing checklist
    pg.goto(f"{BASE}/kla-packing/", wait_until="networkidle")
    rec("packing: empty group dropped", pg.locator(".kla-packing__group").count() == 2)
    store0 = pg.evaluate("JSON.stringify([{...localStorage}, {...sessionStorage}, document.cookie])")
    boxes = pg.locator(".kla-packing__box")
    pg.locator(".kla-packing__text").first.click()
    rec("packing: clicking the text ticks the box", boxes.nth(0).is_checked())
    boxes.nth(1).focus(); pg.keyboard.press("Space")
    rec("packing: Space ticks a focused box", boxes.nth(1).is_checked())
    rec("packing: ticked item struck through", "line-through" in pg.locator(".kla-packing__text").first.evaluate("e => getComputedStyle(e).textDecorationLine"))
    reqs = []
    pg.on("request", lambda r: reqs.append(r.url))
    pg.click(".kla-packing__reset")
    rec("packing: clear button unticks all", pg.locator(".kla-packing__box:checked").count() == 0)
    rec("packing: nothing sent when ticking or clearing", not reqs, str(reqs))
    rec("packing: nothing stored (storage and cookies unchanged)", pg.evaluate("JSON.stringify([{...localStorage}, {...sessionStorage}, document.cookie])") == store0)

    # Image comparison
    pg.goto(f"{BASE}/kla-compare/", wait_until="networkidle")
    rng = pg.locator(".kla-compare__range")
    rec("compare: script shows slider", pg.evaluate("!document.querySelector('.kla-compare__range').hidden"))
    rec("compare: starts at editor position", rng.input_value() == "40")
    rng.focus(); pg.keyboard.press("ArrowRight"); pg.keyboard.press("ArrowRight")
    rec("compare: arrow keys move divider", rng.input_value() == "42" and "42%" in pg.locator(".kla-compare").get_attribute("style"))
    rec("compare: value text announced", rng.get_attribute("aria-valuetext") == "42% of the first image shown", rng.get_attribute("aria-valuetext"))
    pg.keyboard.press("End")
    rec("compare: End jumps to 100", rng.input_value() == "100")
    ring = pg.evaluate("getComputedStyle(document.querySelector('.kla-compare__handle'), '::after').boxShadow")
    rec("compare: focus ring visible", ring.count("rgb") >= 2, ring)
    box = pg.locator(".kla-compare__frame").bounding_box()
    pg.mouse.click(box["x"] + box["width"] * 0.25, box["y"] + box["height"] / 2)
    v = int(rng.input_value())
    rec("compare: click moves divider under pointer", abs(v - 25) <= 2, str(v))
    hx = pg.locator(".kla-compare__handle").bounding_box()["x"]
    rec("compare: handle drawn at pointer", abs(hx - (box["x"] + box["width"] * 0.25)) <= 6, f"{hx} vs {box['x'] + box['width'] * 0.25}")
    rec("compare: incomplete widget hidden", pg.locator(".kla-compare").count() == 1)
    pg.close()
    # touch
    tctx = b.new_context(viewport={"width": 390, "height": 800}, has_touch=True, is_mobile=True); tp = tctx.new_page()
    tp.goto(f"{BASE}/kla-compare/", wait_until="networkidle")
    tb = tp.locator(".kla-compare__frame").bounding_box()
    tp.touchscreen.tap(tb["x"] + tb["width"] * 0.75, tb["y"] + tb["height"] / 2)
    tv = int(tp.locator(".kla-compare__range").input_value())
    rec("compare: tap moves divider on touch", abs(tv - 75) <= 3, str(tv))
    tctx.close()
    # no script fallback
    nctx = b.new_context(java_script_enabled=False); np_ = nctx.new_page()
    np_.goto(f"{BASE}/kla-compare/")
    rec("compare: without JS both images shown, slider hidden", np_.locator(".kla-compare__range[hidden]").count() == 1 and np_.locator(".kla-compare__img").count() == 2)
    nctx.close()

    # FAQ
    pg = b.new_page(viewport={"width": 390, "height": 800})
    pg.goto(f"{BASE}/kla-faq/", wait_until="networkidle")
    det = pg.locator(".kla-faq__item")
    rec("faq: question without answer dropped", det.count() == 3)
    rec("faq: first open on load", det.nth(0).evaluate("d => d.open"))
    pg.locator(".kla-faq__summary").nth(1).focus(); pg.keyboard.press("Enter")
    rec("faq: Enter opens, others close (one at a time)", det.nth(1).evaluate("d => d.open") and not det.nth(0).evaluate("d => d.open"))
    rec("faq: question is a heading", pg.locator(".kla-faq__summary h3").count() == 3)
    rec("faq: script in answer stripped", pg.locator(".kla-faq__answer script").count() == 0)
    lds = [x for x in pg.eval_on_selector_all('script[type="application/ld+json"]', "e => e.map(x => x.textContent)") if "FAQPage" in x]
    data = json.loads(lds[0]) if lds else {}
    names = [q["name"] for q in data.get("mainEntity", [])]
    rec("faq: schema is valid JSON with 3 questions", len(names) == 3, str(names))
    rec("faq: schema cannot close its script tag", bool(lds) and "</script>" not in lds[0] and "</script><b>three" in names[-1], lds[0][-200:] if lds else "")
    pg.close()

    # Reduced motion
    ctx = b.new_context(reduced_motion="reduce"); pg = ctx.new_page()
    pg.goto(f"{BASE}/kla-whatsapp/", wait_until="networkidle")
    rec("reduced motion disables button transition", pg.locator(".kla-button").first.evaluate("e=>getComputedStyle(e).transitionDuration") in ("0s",))
    ctx.close()
    b.close()

fails = [r for r in results if r[1] is False]
print(f"\n{len([r for r in results if r[1]])} passed, {len(fails)} failed")

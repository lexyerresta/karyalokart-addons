# Health, sports, people and education icons, drawn from scratch for Karyalokart.
# 24 grid, 2px round stroke, live area 2..22.


def rot(deg, inner, cx=12, cy=12):
    return f'<g transform="rotate({deg} {cx} {cy})">{inner}</g>'


DROP = "c-1 1.3-1.5 2-1.5 2.8a1.5 1.5 0 0 0 3 0c0-.8-.5-1.5-1.5-2.8z"

TOOTH = "M8.5 4C6 4 4.5 6 4.5 8.5c0 3 2 4.5 2.5 7.5.4 2.5.8 5 2.2 5S10.5 17 12 17s1.4 4 2.8 4 1.8-2.5 2.2-5c.5-3 2.5-4.5 2.5-7.5C19.5 6 18 4 15.5 4c-1.5 0-2.3.8-3.5.8S10 4 8.5 4z"

HEALTH = {
    "pills": '<circle cx="7.5" cy="16.5" r="4.5"/><path d="m4.3 19.7 6.4-6.4"/>'
             + rot(45, '<rect x="14.75" y="2" width="4.5" height="10" rx="2.25"/><path d="M14.75 7h4.5"/>', 17, 7),
    "blister-pack": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><circle cx="7" cy="9.5" r="1.3"/>'
                    '<circle cx="12" cy="9.5" r="1.3"/><circle cx="17" cy="9.5" r="1.3"/><circle cx="7" cy="14.5" r="1.3"/>'
                    '<circle cx="12" cy="14.5" r="1.3"/><circle cx="17" cy="14.5" r="1.3"/>',
    "medical-thermometer": rot(45, '<path d="M9.5 15V5a2.5 2.5 0 0 1 5 0v10zM11 15v4.5a1 1 0 0 0 2 0V15M12 6.5V11"/>'),
    "blood-pressure": '<circle cx="14.5" cy="9" r="6"/><path d="m14.5 9 2.5-2.5M14.5 15v2a3 3 0 0 1-3 3H8.5"/>'
                      '<rect x="3" y="16" width="5.5" height="5" rx="2.5"/>',
    "heart-monitor": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M6 10h2.5L10 7l3 6 1.5-3H18M12 16.5V20M8.5 20.5h7"/>',
    "lungs": '<path d="M8.5 8.5c-3 0-5.5 4.5-6 9.5-.2 2 .8 3 2.5 3 2.5 0 4.5-1.5 4.5-4V9.5a1 1 0 0 0-1-1z'
             'M15.5 8.5c3 0 5.5 4.5 6 9.5.2 2-.8 3-2.5 3-2.5 0-4.5-1.5-4.5-4V9.5a1 1 0 0 1 1-1z'
             'M12 3v7.5M12 10.5 9.5 13M12 10.5l2.5 2.5"/>',
    "x-ray": '<rect x="3" y="3" width="18" height="18" rx="2"/>' + rot(-45, '<path d="M9 10.5h6a1.8 1.8 0 1 1 1.5 1.5 1.8 1.8 0 1 1-1.5 1.5H9A1.8 1.8 0 1 1 7.5 12 1.8 1.8 0 1 1 9 10.5z"/>'),
    "toothbrush": rot(-45, '<rect x="13" y="7" width="8.5" height="4" rx="1"/><path d="M13 11.5v1.5H3.5a1 1 0 0 1 0-2H13M16 7v4M18.5 7v4"/>'),
    "ear": '<path d="M7 9a5.5 5.5 0 0 1 11 0c0 3-2 4-3 5.5S14 17.5 13.5 19a3 3 0 0 1-5.5.5M10 9.5a2.5 2.5 0 0 1 5 0c0 1.5-1.5 2-2 3.5"/>',
    "eye-drops": '<rect x="7.5" y="2.5" width="9" height="8" rx="2"/><path d="M10 10.5V12h4v-1.5M11 12l1 2.5 1-2.5M12 17' + DROP + '"/>',
    "hospital-bed": '<path d="M3 4v12.5M3 12.5h18v4H3M7.5 12.5v-1a1.5 1.5 0 0 1 1.5-1.5h10a2 2 0 0 1 2 2v.5"/>'
                    '<circle cx="5.5" cy="8.5" r="1.5"/><circle cx="6" cy="19.5" r="1.5"/><circle cx="18" cy="19.5" r="1.5"/>',
    "crutch": '<path d="M8.5 3h7M9.5 3 12 15M14.5 3 12 15M12 15v6M10.5 9h3"/>',
    "vaccine": '<rect x="9" y="2.5" width="6" height="4" rx="1"/><rect x="7" y="6.5" width="10" height="15" rx="2"/><path d="M12 11v6M9 14h6"/>',
    "prescription": '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M12 11v6M9 14h6"/>',
    "clinic": '<path d="M4 21V10l8-6.5 8 6.5v11M2.5 21h19M12 9v5M9.5 11.5h5M10 21v-3.5h4V21"/>',
    "pharmacy": '<path d="M3 9h18L19.5 4h-15zM5 9v12h14V9M3 21h18M12 11.5v6M9 14.5h6"/>',
    "baby-bottle": '<path d="M10.5 5.5c0-1.5.5-3 1.5-3s1.5 1.5 1.5 3M8.5 5.5h7v3h-7zM9 8.5h6l.5 2V19a2 2 0 0 1-2 2h-3a2 2 0 0 1-2-2v-8.5zM15.5 13h-2.5M15.5 16.5h-2.5"/>',
    "pregnant": '<circle cx="11" cy="4" r="2"/><path d="M10 7.5c-1.5 2-2 4.5-1.5 7l1 6.5M12 7.5c1 1 1.5 2.5 1.5 3.5 2.5.5 4 2 4 4s-1.5 3-3.5 3h-1.5l.5 3M9.5 11l3 1.5"/>',
    "spa-stones": '<ellipse cx="12" cy="18" rx="8.5" ry="3"/><ellipse cx="12" cy="12.5" rx="6.5" ry="2.5"/><ellipse cx="12" cy="7.5" rx="4.5" ry="2"/><path d="M12 5.5c0-1.5 1-2.5 2.5-3"/>',
    "yoga-mat": '<circle cx="16.5" cy="11.5" r="5"/><circle cx="16.5" cy="11.5" r="1.5"/><path d="M16.5 16.5H4a1 1 0 0 1-1-1v-1.5a1 1 0 0 1 1-1h7.6"/>',
    "meditation": '<circle cx="12" cy="4.5" r="2"/><path d="M7 15.5 9.5 9h5l2.5 6.5M10 9l.5 6M14 9l-.5 6M3.5 19.5c3-2.5 14-2.5 17 0"/>',
    "blood-drop": '<path d="M12 3c3.5 4.5 6.5 7.5 6.5 11a6.5 6.5 0 0 1-13 0c0-3.5 3-6.5 6.5-11zM12 11.5v5M9.5 14h5"/>',
    "medical-cross": '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
    "kidneys": '<path d="M8.5 4.5C5.5 4.5 3 7.5 3 12s2.5 7.5 5.5 7.5c1.5 0 2-1 1.5-2.5S9 14 9 12s.5-3 1-4.5-.5-3-1.5-3z'
               'M15.5 4.5c3 0 5.5 3 5.5 7.5s-2.5 7.5-5.5 7.5c-1.5 0-2-1-1.5-2.5S15 14 15 12s-.5-3-1-4.5.5-3 1.5-3z"/>',
    "dropper": rot(45, '<path d="M10 7V4.5a2 2 0 0 1 4 0V7M8.5 7h7M10.5 7v9l1.5 3 1.5-3V7"/>'),
    "iv-drip": '<path d="M8.5 3H17M17 3v18M14 21h6M8.5 3v2"/><rect x="5.5" y="5" width="6" height="7.5" rx="1.5"/><path d="M8.5 12.5V16a2.5 2.5 0 0 0 2.5 2.5h2"/>',
    "mortar-pestle": '<path d="M3.5 11h17M4.5 11a7.5 7.5 0 0 0 15 0M9.5 18.5 9 21h6l-.5-2.5M13.5 11l5-7"/>',
    "hand-sanitizer": '<rect x="6.5" y="10" width="11" height="11" rx="2"/><path d="M10 10V7h4v3M12 7V3.5M9.5 3.5h5l1.5 1.5M12 13' + DROP + '"/>',
    "scalpel": rot(-45, '<rect x="2.5" y="10.5" width="9" height="3" rx="1.5"/><path d="M11.5 12h2v-2.5h2c3 0 5.5 1.5 6 4.5h-8v-2"/>'),
    "petri-dish": '<ellipse cx="12" cy="11" rx="9" ry="4.5"/><path d="M3 11v3c0 2.5 4 4.5 9 4.5s9-2 9-4.5v-3M9 11h.01M13 9.5h.01M14.5 12.5h.01"/>',
    "medical-record": '<rect x="5" y="4" width="14" height="17" rx="2"/><rect x="9" y="2.5" width="6" height="3" rx="1"/><path d="M8 13h2l1.5-3 2 6 1.5-3h1"/>',
    "ointment": rot(-45, '<path d="M3 9.5h1.5v5H3M4.5 9.5 14.5 8.5v7l-10-1M14.5 10.5h2v3h-2"/><rect x="16.5" y="9.5" width="4.5" height="5" rx="1"/>'),
    "bacteria": rot(-35, '<rect x="5" y="8" width="14" height="8" rx="4"/><path d="M9.5 12h.01M12.5 11h.01M14.5 13h.01M19 12c1.5 0 1.5 2 3 2M5 12c-1.5 0-1.5-2-3-2"/>'),
    "mental-health": '<path d="M14.5 21v-3h2a2 2 0 0 0 2-2v-2.5l2-.5-2-4A7 7 0 1 0 7 14.5V21"/><path d="M11.5 13.5s-3-1.8-3-3.8a1.5 1.5 0 0 1 3-.5 1.5 1.5 0 0 1 3 .5c0 2-3 3.8-3 3.8z"/>',
    "dental-care": '<path d="' + TOOTH + '"/><path d="M8 7.5c-1 .5-1.5 1.5-1.5 2.5"/>',
    "tooth-decay": '<path d="' + TOOTH + '"/><path d="M10.5 9.5h.01M13.5 10.5h.01"/>',
    "walking-frame": '<path d="M5.5 21V8a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v13M5.5 12.5h13M3.5 21h4M16.5 21h4"/>',
    "essential-oil": '<rect x="10" y="2.5" width="4" height="4" rx="1"/><path d="M10 6.5 8 8.5v10.5a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V8.5l-2-2M12 13c-1 1.3-1.5 2-1.5 2.8a1.5 1.5 0 0 0 3 0c0-.8-.5-1.5-1.5-2.8z"/>',
    "pacifier": '<circle cx="12" cy="6.5" r="3.5"/><path d="M5 12.5c0-1.5 1-2.5 2.5-2.5h9c1.5 0 2.5 1 2.5 2.5 0 2-2.5 3.5-7 3.5s-7-1.5-7-3.5zM10.5 16v2.5a1.5 1.5 0 0 0 3 0V16"/>',
    "hearing-loss": '<path d="M7 9a5.5 5.5 0 0 1 11 0c0 3-2 4-3 5.5S14 17.5 13.5 19a3 3 0 0 1-5.5.5M3.5 3.5l17 17"/>',
    "oxygen-tank": '<path d="M10 5.5V3.5h4v2M8.5 3.5h7"/><rect x="7.5" y="5.5" width="9" height="16" rx="4"/><path d="M7.5 10.5h9"/>',
    "medical-gloves": '<path d="M7 21v-3.5L4.3 13a1.6 1.6 0 0 1 2.7-1.7L8.5 13.5V5a1.5 1.5 0 0 1 3 0v6M11.5 10V3.8a1.5 1.5 0 0 1 3 0V10M14.5 10V5a1.5 1.5 0 0 1 3 0v8c0 2-1 3.5-1.5 4.5V21zM7 18h9"/>',
    "stretcher": '<rect x="3" y="7.5" width="18" height="3.5" rx="1.5"/><path d="m7 11 10 7M17 11 7 18"/><circle cx="6" cy="19.5" r="1.5"/><circle cx="18" cy="19.5" r="1.5"/>',
    "eye-care": '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12zM12 9.5v5M9.5 12h5"/>',
    "sleep-mask": '<path d="M3 9.5C3 8 4 7 5.5 7h13C20 7 21 8 21 9.5v2c0 3-2 5-4.5 5-2 0-3-1.5-4.5-1.5s-2.5 1.5-4.5 1.5C5 16.5 3 14.5 3 11.5zM6.5 11c1 1 3 1 4 0M13.5 11c1 1 3 1 4 0"/>',
    "cough-syrup": '<rect x="5.5" y="3" width="6" height="4" rx="1"/><rect x="4" y="7" width="9" height="14" rx="2"/><path d="M4 12h9M18 11.5V21"/><ellipse cx="18" cy="7.5" rx="2.5" ry="3.5"/>',
    "glucose-meter": '<rect x="6" y="2.5" width="12" height="15" rx="2.5"/><rect x="8.5" y="5" width="7" height="5" rx="1"/><path d="M12 13.5h.01M10.5 17.5v4h3v-4"/>',
    "measuring-tape": '<circle cx="10" cy="11" r="7"/><circle cx="10" cy="11" r="2"/><path d="M10 18h11.5v-3M18 18v-1.5"/>',
    "walking-stick": '<path d="M13.5 21V7a3.5 3.5 0 0 0-7 0v1"/>',
    "nasal-spray": '<path d="M10.5 7V4l1.5-1.5L13.5 4v3M9 7h6"/><rect x="7" y="9.5" width="10" height="11.5" rx="2"/><path d="M9 7v2.5M15 7v2.5"/>',
    "blood-bag": '<path d="M9 2.5h6M12 2.5V5"/><rect x="5.5" y="5" width="13" height="12" rx="2.5"/><path d="M12 8.5' + "c-1.2 1.5-2 2.5-2 3.5a2 2 0 0 0 4 0c0-1-.8-2-2-3.5z" + 'M12 17v2.5a2 2 0 0 0 2 2h3"/>',
    "cotton-swab": rot(45, '<path d="M12 7v10"/><rect x="10" y="2" width="4" height="5" rx="2"/><rect x="10" y="17" width="4" height="5" rx="2"/>'),
}

import math


def _f(v):
    return f"{v:.1f}".rstrip("0").rstrip(".")


def _pt(cx, cy, r, deg):
    a = math.radians(deg)
    return _f(cx + r * math.cos(a)), _f(cy + r * math.sin(a))


def soccer():
    pts = [_pt(12, 12, 3.6, -90 + i * 72) for i in range(5)]
    d = "M" + "L".join(f"{x} {y}" for x, y in pts) + "z"
    for i in range(5):
        x1, y1 = pts[i]
        x2, y2 = _pt(12, 12, 9, -90 + i * 72)
        d += f"M{x1} {y1}L{x2} {y2}"
    return f'<circle cx="12" cy="12" r="9"/><path d="{d}"/>'


def star(cx, cy, ro, ri, n=5):
    pts = []
    for i in range(n * 2):
        r = ro if i % 2 == 0 else ri
        pts.append(" ".join(_pt(cx, cy, r, -90 + i * 180 / n)))
    return '<path d="M' + "L".join(pts) + 'z"/>'


BALL = '<circle cx="12" cy="12" r="9"/>'

SPORTS = {
    "soccer-ball": soccer(),
    "basketball": BALL + '<path d="M12 3v18M3 12h18M6 5c2 2 3 4.3 3 7s-1 5-3 7M18 5c-2 2-3 4.3-3 7s1 5 3 7"/>',
    "volleyball": BALL + '<path d="M12 12c0-4 1.5-7 4.5-8.5M12 12c-3.5 2-7 2.3-9 1M12 12c3.5 2 5.5 5 5.5 7.5"/>',
    "tennis-ball": BALL + '<path d="M4 7.5c3 1.5 4.5 3 4.5 4.5S7 15 4 16.5M20 7.5c-3 1.5-4.5 3-4.5 4.5s1.5 3 4.5 4.5"/>',
    "tennis-racket": rot(-45, '<ellipse cx="12" cy="7.5" rx="5" ry="6"/><path d="M9.5 13 12 16l2.5-3M12 16v5.5"/>') + '<circle cx="18.5" cy="18.5" r="2"/>',
    "shuttlecock": rot(35, '<path d="M9.5 16.5 7 3.5h10l-2.5 13M12 3.5v13M8.2 10h7.6M9.5 16.5h5v1a2.5 2.5 0 0 1-5 0z"/>'),
    "table-tennis": '<circle cx="11" cy="9" r="6.5"/><rect x="9.5" y="15.5" width="3" height="6" rx="1.5"/><circle cx="18.5" cy="18.5" r="2"/>',
    "golf": '<path d="M9 18.5V3l8 3.5-8 3.5"/><ellipse cx="12" cy="19" rx="8.5" ry="2.5"/><circle cx="16.5" cy="14" r="1.5"/>',
    "bowling": '<path d="M8 3c-1.2 0-2 1-2 2.3 0 1.5 1 2.5 1 3.7-1.5 2-2.5 4-2.5 6.5 0 2.5.5 4 1 5.5h5c.5-1.5 1-3 1-5.5 0-2.5-1-4.5-2.5-6.5 0-1.2 1-2.2 1-3.7C10 4 9.2 3 8 3zM6.5 9h3"/>'
               '<circle cx="17" cy="16.5" r="4.5"/><path d="M16 15h.01M18.5 14.5h.01"/>',
    "baseball": rot(-45, '<path d="M3 10.5v3M3 12h5l10.5-2.5a2.5 2.5 0 0 1 0 5L8 12"/>') + '<circle cx="6.5" cy="6.5" r="3"/>',
    "boxing-glove": '<path d="M7 21v-4c-2-1.5-3-3.5-3-6.5V8a5 5 0 0 1 5-5h4.5A5.5 5.5 0 0 1 19 8.5v5c0 1.5-.8 2.8-2 3.5v4zM7 17h10M4 10.5c2 0 3.5 1 4.5 2.5M11 9.5h5"/>',
    "kettlebell": '<path d="M9 9V6.5a3 3 0 0 1 6 0V9M8.5 9h7a6.5 6.5 0 0 1 2.5 5c0 3-1.5 5-2.5 6.5h-7C7.5 19 6 17 6 14a6.5 6.5 0 0 1 2.5-5z"/>',
    "barbell": '<rect x="4.5" y="5" width="3" height="14" rx="1"/><rect x="16.5" y="5" width="3" height="14" rx="1"/><path d="M2 12h2.5M7.5 12h9M19.5 12H22"/>',
    "treadmill": '<rect x="2.5" y="16.5" width="15.5" height="4" rx="2"/><path d="M16 16.5 18.5 4.5M15 4.5h6M18 9.5h-4"/>',
    "exercise-bike": '<circle cx="15.5" cy="14.5" r="3.5"/><path d="M5 5.5h4.5M7.5 5.5l3 9h5M17.5 11.5 19 5h2M4 20.5h16M10.5 14.5v6"/>',
    "swimming": '<circle cx="17.5" cy="8" r="2"/><path d="M3.5 12 8 8.5l4.5 3.5M3 16.5q2.25-2 4.5 0t4.5 0t4.5 0t4.5 0M3 21q2.25-2 4.5 0t4.5 0t4.5 0t4.5 0"/>',
    "running-shoe": '<path d="M3 18h17.5a1 1 0 0 0 1-1v-.5c0-1.5-1-2.5-3-3l-5-1.5L10.5 7H8l-1.5 2.5H4a1 1 0 0 0-1 1zM3 15h18.5M10 10.5l1.5-1M11.5 13l1.5-1"/>',
    "hiking-boot": '<path d="M5.5 3h6.5l.5 8 5.5 2.5c1.5.7 2.5 2 2.5 3.5v1H4V8l1.5-5zM4 21h17M12.5 6.5h-3M12.5 10h-3"/>',
    "jersey": '<path d="M8.5 3c0 2 1.5 3.5 3.5 3.5S15.5 5 15.5 3L19 4.5V9c-1.2.5-2 1.7-2 3v9H7v-9c0-1.3-.8-2.5-2-3V4.5zM7 15.5h10"/>',
    "whistle": '<circle cx="9" cy="14.5" r="5.5"/><path d="M9 9h12v4.5h-6.3M5 10.5 3 8.5"/><circle cx="9" cy="14.5" r="1.5"/>',
    "medal": '<path d="M7 2.5 10 9.5M17 2.5l-3 7"/><circle cx="12" cy="15" r="6"/>' + star(12, 15.3, 3, 1.3),
    "podium": '<path d="M2.5 21h19M4 21v-6.5h5V21M9 21V9h6v12M15 21v-4.5h5V21"/>' + star(12, 4.5, 2.5, 1.1),
    "scoreboard": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><rect x="5.5" y="7" width="4.5" height="6" rx="1"/><rect x="14" y="7" width="4.5" height="6" rx="1"/><path d="M12 8.5h.01M12 11.5h.01M7 16.5V21M17 16.5V21"/>',
    "goal": '<path d="M2.5 20V5h19v15M2.5 10h19M2.5 15h19M7.5 5v15M12 5v15M16.5 5v15M1.5 20h21"/>',
    "archery": '<circle cx="11" cy="13" r="8.5"/><circle cx="11" cy="13" r="4.5"/><path d="M11 13 20 4M17 4h3v3"/>',
    "fishing-rod": '<path d="M3.5 20.5C8 14 13 7 19.5 3v11.5M19.5 14.5v3a1.5 1.5 0 0 1-3 0"/><circle cx="7" cy="14" r="1.5"/>',
    "skateboard": '<path d="M2.5 11.5c0 1.5 1 2.5 2.5 2.5h14c1.5 0 2.5-1 2.5-2.5"/><circle cx="7" cy="18.5" r="1.8"/><circle cx="17" cy="18.5" r="1.8"/>',
    "chess-pawn": '<circle cx="12" cy="6" r="2.5"/><path d="M9 10.5h6M10.2 10.5 9.5 17M13.8 10.5l.7 6.5"/><rect x="6.5" y="17" width="11" height="3.5" rx="1"/>',
    "chess-rook": '<path d="M6.5 8.5V3.5h3V6h5V3.5h3v5zM8 8.5 7.5 17M16 8.5l.5 8.5"/><rect x="5.5" y="17" width="13" height="3.5" rx="1"/>',
    "dice": '<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 8h.01M16 8h.01M12 12h.01M8 16h.01M16 16h.01"/>',
    "jump-rope": '<rect x="3.5" y="2.5" width="3" height="7" rx="1.5"/><rect x="17.5" y="2.5" width="3" height="7" rx="1.5"/><path d="M5 9.5V13a7 7 0 0 0 14 0V9.5"/>',
    "punching-bag": '<path d="M12 2.5V5M8 7.5 12 5l4 2.5M7 11.5h10"/><rect x="7" y="7.5" width="10" height="13.5" rx="3"/>',
    "rugby-ball": rot(-45, '<ellipse cx="12" cy="12" rx="9.5" ry="6"/><path d="M7.5 12h9M10.5 10v4M13.5 10v4"/>'),
    "cricket": rot(-45, '<rect x="9.5" y="8.5" width="5" height="13" rx="1.5"/><path d="M12 8.5v-6"/>') + '<circle cx="18" cy="17.5" r="2.5"/>',
    "hockey": '<path d="M8.5 2.5 14 18.5a2 2 0 0 0 1.9 1.5h5.6"/><ellipse cx="6" cy="19" rx="3.5" ry="1.5"/>',
    "ice-skate": '<path d="M5.5 3h6v6.5L17 12c1.5.6 2.5 1.7 2.5 3.2V17h-14zM3.5 20.5h17M8 17v3.5M17 17v3.5M11.5 6.5h-3"/>',
    "water-bottle": '<rect x="9" y="5" width="6" height="3.5" rx="1"/><path d="M11 5V2.5h2M8 8.5h8v11a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2zM8 13h8"/>',
    "playing-cards": rot(-12, '<rect x="4" y="4" width="10" height="14" rx="2"/>', 9, 11) + '<rect x="9" y="6.5" width="11" height="15" rx="2"/><path d="M14.5 17s-2.5-1.5-2.5-3a1.3 1.3 0 0 1 2.5-.5 1.3 1.3 0 0 1 2.5.5c0 1.5-2.5 3-2.5 3z"/>',
    "kite": '<path d="M12 2.5 18 9l-6 8-6-8zM6 9h12M12 2.5V17M12 17c-1 1.5 1 2.5 0 4"/>',
    "gym-bag": '<rect x="2.5" y="9" width="19" height="11" rx="5.5"/><path d="M8.5 9V7a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v2M7 12.5h10"/>',
    "basketball-hoop": '<rect x="3.5" y="2.5" width="17" height="10" rx="1.5"/><path d="M9.5 9.5h5M8 12.5l1.5 8h5l1.5-8M10 16.5h4"/>',
    "cycling": '<circle cx="5.5" cy="17" r="3.5"/><circle cx="18.5" cy="17" r="3.5"/><circle cx="14.5" cy="3.5" r="1.5"/><path d="M5.5 17 9 11.5l3.5 1.5v4M9 11.5 13 7.5l2.5 3H18"/>',
    "weightlifting": '<path d="M3 4.5h18M5.5 2.5v4M18.5 2.5v4M8 4.5l1.5 5L12 11l2.5-1.5 1.5-5M12 11v5M8.5 21l3.5-5 3.5 5"/><circle cx="12" cy="7.5" r="1.5"/>',
    "surfing": '<circle cx="13" cy="4" r="2"/><path d="M12.5 7.5 11 12.5M11 12.5 8 16.5M11 12.5l4 4M12.2 9 8 8M12.2 9l4.3 2M3 19.5c3 1.5 15 1.5 18-1"/>',
    "soccer-field": '<rect x="2.5" y="4.5" width="19" height="15" rx="1.5"/><circle cx="12" cy="12" r="3"/><path d="M12 4.5v15M2.5 9h3v6h-3M21.5 9h-3v6h3"/>',
    "roller-skate": '<path d="M5.5 3h6v6.5L17 12c1.5.6 2.5 1.7 2.5 3.2V16.5h-14zM11.5 6.5h-3"/><circle cx="8" cy="19.5" r="1.8"/><circle cx="16.5" cy="19.5" r="1.8"/>',
    "running-track": '<rect x="2.5" y="5" width="19" height="14" rx="7"/><rect x="6" y="8.5" width="12" height="7" rx="3.5"/>',
    "hurdle": '<path d="M5 21V8.5M19 21V8.5M5 8.5h14M5 12.5h14M3 21h4M17 21h4"/>',
    "fishing-hook": '<path d="M14 4.5V14a4.5 4.5 0 0 1-9 0v-2l3 2.5"/><circle cx="14" cy="3.5" r="1"/>',
    "domino": '<rect x="6.5" y="2.5" width="11" height="19" rx="2"/><path d="M6.5 12h11M9.5 5.5h.01M14.5 8.5h.01M12 7h.01M9.5 15.5h.01M14.5 18.5h.01"/>',
    "golf-ball": '<circle cx="12" cy="9" r="6"/><path d="M10 7.5h.01M13.5 7h.01M12 10.5h.01M9.5 15h5l-1.5 2v4h-2v-4z"/>',
    "finish-flag": '<path d="M5 21V3.5M5 4h14v9H5M9.7 4v9M14.3 4v9M5 8.5h14"/>',
    "yoga": '<circle cx="12" cy="6" r="2"/><path d="M12 9.5v6.5M12 16v5M12 16l-3.5-1.5L12 13M12 10 8 8.5 10 3M12 10l4-1.5L14 3"/>',
    "martial-arts": '<circle cx="7" cy="5" r="2"/><path d="M7.5 8.5 9 14M9 14l-2 7M9 14l11-4M8 10.5 4.5 12M8 10.5 11.5 9"/>',
    "bow-and-arrow": '<path d="M8 3c5 3 7 6 7 9s-2 6-7 9M8 3v18M3 12h17M18 10l2.5 2-2.5 2"/>',
    "frisbee": '<ellipse cx="12" cy="12" rx="9.5" ry="4.5"/><ellipse cx="12" cy="11.5" rx="5" ry="2"/>',
}

FACE = '<circle cx="12" cy="12" r="9"/>'
EYES = "M9 9.5h.01M15 9.5h.01"
BUST = '<path d="M4.5 21a7.5 7.5 0 0 1 15 0"/>'
SMALL_HEART = "s-2.2-1.3-2.2-2.8a1.1 1.1 0 0 1 2.2-.4 1.1 1.1 0 0 1 2.2.4c0 1.5-2.2 2.8-2.2 2.8z"

PEOPLE = {
    "person-walking": '<circle cx="13" cy="4.5" r="2"/><path d="M12.5 8 11 14.5l-3 6.5M11 14.5l3 2.5.5 4M12.3 9.5 9 12.5M12.3 9.5l3 3"/>',
    "person-running": '<circle cx="15.5" cy="4.5" r="2"/><path d="M14.5 8.5 11.5 14l3.5 2.5-1 4.5M11.5 14l-2.5 3.5H5.5M14 9.5l3 2.5M14 9.5l-4-.5-2 2.5"/>',
    "person-waving": '<circle cx="11" cy="4.5" r="2"/><path d="M11 8v6.5M7.5 21l3.5-6.5 3.5 6.5M11 9.5 6.5 12.5M11 9.5l4.5-.5 2-5"/>',
    "family": '<circle cx="6" cy="5.5" r="2.5"/><circle cx="18" cy="5.5" r="2.5"/><circle cx="12" cy="12.5" r="2"/>'
              '<path d="M2.5 15.5V12a3.5 3.5 0 0 1 6.5-1.8M21.5 15.5V12a3.5 3.5 0 0 0-6.5-1.8M8.5 21v-1.5a3.5 3.5 0 0 1 7 0V21"/>',
    "couple": '<circle cx="7" cy="4.5" r="2"/><circle cx="17" cy="4.5" r="2"/><path d="M7 8v6.5M17 8v6.5M4.5 21 7 14.5 9.5 21M14.5 21l2.5-6.5 2.5 6.5M7 9 3.5 12.5M17 9l3.5 3.5M7 9l5 3.5 5-3.5"/>',
    "child": '<circle cx="9" cy="9" r="2.5"/><path d="M9 12.5v4M6.5 21 9 16.5l2.5 4.5M5.5 14.5 9 13l3.5 1.5L15 10.5"/><ellipse cx="17" cy="5.5" rx="3" ry="3.5"/>',
    "baby-stroller": '<path d="M3.5 10.5h15a6 6 0 0 1-6 6h-3a6 6 0 0 1-6-6zM11 10.5v-7a7.5 7.5 0 0 1 7.5 7.5M3.5 10.5 2 7"/><circle cx="7" cy="19.5" r="1.5"/><circle cx="15" cy="19.5" r="1.5"/>',
    "elderly": '<circle cx="9.5" cy="4.5" r="2"/><path d="M10 8c-.5 2-1.5 4-1.5 6.5L6.5 21M8.5 14.5l3 2.5v4M9.5 9.5l4.5 3.5M15 21v-9a1.5 1.5 0 0 0-3 0"/>',
    "person-sitting": '<circle cx="10" cy="4.5" r="2"/><path d="M10 8v6.5h5V21M10 10.5l3.5 2M6 9v12M6 16.5h4"/>',
    "student": '<path d="M12 3 3.5 6.5 12 10l8.5-3.5zM8 8.5V9a4 4 0 0 0 8 0v-.5M20.5 6.5V10"/>' + BUST,
    "teacher": '<rect x="10" y="3" width="11.5" height="9.5" rx="1.5"/><circle cx="5" cy="6" r="2"/><path d="M5 9.5v5.5M3 21l2-6 2 6M5 11l4.5-2.5"/>',
    "chef": '<path d="M8.5 9V7.3a2 2 0 0 1 1.2-3.6 2.5 2.5 0 0 1 4.6 0 2 2 0 0 1 1.2 3.6V9zM9 9v1a3 3 0 0 0 6 0V9"/>' + BUST,
    "doctor": '<circle cx="12" cy="7.5" r="4"/>' + BUST + '<path d="M9 14.5v2.5a3 3 0 0 0 6 0v-2.5"/>',
    "construction-worker": '<path d="M6.5 9a5.5 5.5 0 0 1 11 0M5 9h14M12 3.5V6M8.5 9a3.5 3.5 0 0 0 7 0"/>' + BUST,
    "driver": '<circle cx="12" cy="4.5" r="2"/><circle cx="12" cy="15" r="6.5"/><path d="M12 15v6.5M5.5 15h4M14.5 15h4"/><circle cx="12" cy="15" r=".5"/>',
    "hiker": '<circle cx="10" cy="4.5" r="2"/><path d="M10 8 9 14.5 6.5 21M9 14.5l3 2.5v4M9.7 10 7 13M16.5 10v11"/><rect x="11" y="8" width="4" height="6" rx="1.5"/>',
    "customer-service": '<circle cx="12" cy="8.5" r="3.5"/><path d="M6.5 10V9a5.5 5.5 0 0 1 11 0v1M17.5 10v1a3 3 0 0 1-3 3H13"/>' + BUST,
    "businessman": '<circle cx="12" cy="7.5" r="4"/>' + BUST + '<path d="m12 14-1 1.5 1 4 1-4z"/>',
    "courier": '<circle cx="8" cy="4.5" r="2"/><path d="M8 8v6.5M5 21l3-6.5 3 6.5M8 10.5h4.5"/><rect x="12.5" y="8" width="8" height="7" rx="1"/><path d="M16.5 8v2.5"/>',
    "queue": '<circle cx="4.5" cy="10" r="2"/><circle cx="12" cy="10" r="2"/><circle cx="19.5" cy="10" r="2"/><path d="M2.5 21v-4.5a2 2 0 0 1 4 0V21M10 21v-4.5a2 2 0 0 1 4 0V21M17.5 21v-4.5a2 2 0 0 1 4 0V21M8 4.5h8M14 2.5l2 2-2 2"/>',
    "crowd": '<circle cx="8.5" cy="5" r="2"/><circle cx="15.5" cy="5" r="2"/><circle cx="5" cy="12.5" r="2.2"/><circle cx="12" cy="12.5" r="2.2"/><circle cx="19" cy="12.5" r="2.2"/>'
             '<path d="M1.5 21a3.5 3.5 0 0 1 7 0M8.5 21a3.5 3.5 0 0 1 7 0M15.5 21a3.5 3.5 0 0 1 7 0"/>',
    "wedding-rings": '<circle cx="9" cy="14.5" r="5.5"/><circle cx="15" cy="14.5" r="5.5"/><path d="M7.5 6 9 4h1.5L12 6 9.5 8.5z"/>',
    "hand-heart": '<path d="M3 13.5h3l4 1.5h3a1.5 1.5 0 0 1 0 3h-3M6 20l3 1 9-3.5a1.5 1.5 0 0 0-1-3l-4 1.5M3 12.5v8M14 10.5' + SMALL_HEART.replace("2.2", "3.2").replace("1.1", "1.6") + '"/>',
    "face-surprised": FACE + f'<path d="{EYES}M8 7l2-.5M16 7l-2-.5"/><circle cx="12" cy="15.5" r="2"/>',
    "face-sleepy": FACE + '<path d="M7.5 10c.7 1 2.3 1 3 0M13.5 10c.7 1 2.3 1 3 0M10.5 15.5h3"/>',
    "face-love": FACE + f'<path d="M9 11.5{SMALL_HEART}M15 11.5{SMALL_HEART}M8.5 14.5a4.5 4.5 0 0 0 7 0"/>',
    "face-cool": FACE + '<path d="M5.5 9h13M6.5 9H11v1.5a2 2 0 0 1-2 2h-.5a2 2 0 0 1-2-2zM13 9h4.5v1.5a2 2 0 0 1-2 2H15a2 2 0 0 1-2-2zM9.5 16c1.5.7 3.5.7 5.5-.5"/>',
    "face-angry": FACE + '<path d="m7.5 8 3 1.5M16.5 8l-3 1.5M9 12h.01M15 12h.01M9 16.5a4 4 0 0 1 6 0"/>',
    "face-crying": FACE + '<path d="M9 9h.01M15 9h.01M9.5 17a3.5 3.5 0 0 1 5 0M7.5 11.5c-.7.9-1 1.4-1 2a1 1 0 0 0 2 0c0-.6-.3-1.1-1-2z"/>',
    "face-thinking": FACE + '<path d="M9 10h.01M15 10h.01M7.5 7.5l2.5-1M14 7l2.5.5M10 15.5l4.5-1"/>',
    "face-laughing": FACE + '<path d="m7.5 10 1.5-1.5 1.5 1.5M13.5 10l1.5-1.5 1.5 1.5M7.5 13.5h9a4.5 4.5 0 0 1-9 0z"/>',
    "face-tongue": FACE + f'<path d="{EYES}M8 13.5h8M10.5 13.5v2a1.5 1.5 0 0 0 3 0v-2"/>',
    "face-kiss": FACE + '<path d="M8 9.5h.01M14 9.5h2.5M11 13c1.5 0 2 .5 2 1.2s-.5 1.3-1.5 1.3c1 0 1.5.6 1.5 1.3S12.5 18 11 18"/>',
    "face-confused": FACE + f'<path d="{EYES}M8 15.5c1-1 2-1 3 0s2 1 3 0 1.5-.5 2-.3"/>',
    "face-sick": FACE + f'<path d="{EYES}M6.5 13h11v1.5a3.5 3.5 0 0 1-3.5 3.5h-4a3.5 3.5 0 0 1-3.5-3.5zM6.5 13.5 3.5 12M17.5 13.5l3-1.5"/>',
    "face-dizzy": FACE + '<path d="m7.5 8 3 3M10.5 8l-3 3M13.5 8l3 3M16.5 8l-3 3"/><circle cx="12" cy="15.5" r="1.5"/>',
    "nurse": '<path d="M7.5 8.5V5.5L12 3l4.5 2.5v3zM12 4.5v2.5M10.8 5.8h2.4M8 8.5v1a4 4 0 0 0 8 0v-1"/>' + BUST,
    "police": '<path d="M6.5 6.5 12 3.5l5.5 3V8h-11zM5.5 8h13M8.5 8v1.5a3.5 3.5 0 0 0 7 0V8"/>' + BUST + '<path d="M15.5 17.5h.01"/>',
    "farmer": '<path d="M3 9.5h18M7.5 9.5 9 4.5h6l1.5 5M9 9.5v.5a3 3 0 0 0 6 0v-.5"/>' + BUST,
    "presenter": '<circle cx="12" cy="4.5" r="2.5"/><path d="M6.5 13a5.5 5.5 0 0 1 11 0M5 13h14l-2 8H7zM12 13V9.5"/>',
    "remote-worker": '<circle cx="9" cy="5" r="2.5"/><path d="M3.5 15v-2.5a5 5 0 0 1 8-4M3 21h18M12 21l2-8h7.5l-2 8"/>',
    "footprints": '<path d="M7 13c-1.5 0-2.5-1.5-2.5-4S5.5 4 7 4s2.5 2 2.5 5-1 4-2.5 4zM5 16.5h4M17 18c-1.5 0-2.5-1-2.5-4s1-5 2.5-5 2.5 2 2.5 4.5S18.5 18 17 18zM15 21h4"/>',
    "teddy-bear": '<circle cx="12" cy="12.5" r="7.5"/><circle cx="6" cy="5.5" r="2.5"/><circle cx="18" cy="5.5" r="2.5"/><ellipse cx="12" cy="15" rx="3" ry="2.5"/><path d="M9 10.5h.01M15 10.5h.01M12 14.5h.01"/>',
    "face-blush": FACE + '<path d="M7.5 10c.7-1 2.3-1 3 0M13.5 10c.7-1 2.3-1 3 0M9 15a4 4 0 0 0 6 0M5.5 13h1.5M17 13h1.5"/>',
    "face-silent": FACE + f'<path d="{EYES}M8 15h8M10 13.5v3M14 13.5v3"/>',
    "face-smirk": FACE + f'<path d="{EYES}M9 15.5c2.5 1 5 .5 6.5-1.5"/>',
    "face-grin": FACE + f'<path d="{EYES}M7 13h10v1a3 3 0 0 1-3 3h-4a3 3 0 0 1-3-3zM7 15h10"/>',
    "face-expressionless": FACE + '<path d="M7.5 10h3M13.5 10h3M9 15h6"/>',
    "person-jumping": '<circle cx="12" cy="4" r="2"/><path d="M12 7.5V14M12 8.5 7.5 5M12 8.5l4.5-3.5M12 14l-4 2.5 1 4M12 14l4 2.5-1 4"/>',
    "artist": '<path d="M6.5 7.5c0-2.5 2.5-4 5.5-4s6 1 6 3c0 .8-.7 1-1.5 1zM12.5 3.5 13.5 2M8.5 8v1a3.5 3.5 0 0 0 7 0V8"/>' + BUST,
    "waiter": '<circle cx="8" cy="4.5" r="2"/><path d="M8 8v6.5M5 21l3-6.5 3 6.5M8 10l4 1.5 3.5-3M12.5 8.5h7M13.5 8.5a2.5 2.5 0 0 1 5 0"/>',
    "parent-and-child": '<circle cx="7" cy="4.5" r="2"/><path d="M7 8v6.5M4.5 21 7 14.5 9.5 21M7 9.5l5.5 4.5"/><circle cx="16.5" cy="10" r="1.8"/><path d="M16.5 13v4M14.5 21l2-4 2 4M16.5 14l-4 0"/>',
    "vip": '<path d="M8 7V3.5l2 1.5 2-2 2 2 2-1.5V7zM8.5 7v1.5a3.5 3.5 0 0 0 7 0V7"/>' + BUST,
    "face-worried": FACE + f'<path d="{EYES}M7.5 7.5l3-1M16.5 7.5l-3-1M9 16.5a4 4 0 0 1 6 0"/>',
    "person-speaking": '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 21a6.5 6.5 0 0 1 13 0M16.5 5.5a4 4 0 0 1 0 5M19.5 3a8 8 0 0 1 0 10"/>',
    "person-thinking": '<circle cx="9" cy="10" r="3.5"/><path d="M2.5 21a6.5 6.5 0 0 1 13 0"/><circle cx="18" cy="4.5" r="2.5"/><path d="M14.5 9h.01M16 7.5h.01"/>',
}

EDUCATION = {
    "protractor": '<path d="M3 18.5a9 9 0 0 1 18 0zM8 18.5a4 4 0 0 1 8 0M12 9.5v2M5.6 12l1.5 1.4M18.4 12l-1.5 1.4"/>',
    "drawing-compass": '<circle cx="12" cy="5" r="2"/><path d="M12 3V2M11 6.8 6 21M13 6.8 18 21M7.5 16.5c3 1.2 6 1.2 9 0"/>',
    "set-square": '<path d="M4 3.5v17h17zM8 11.5v5h5z"/>',
    "pencil-case": '<rect x="2.5" y="7" width="19" height="12" rx="3"/><path d="M2.5 11.5h19M16 11.5v3"/>',
    "crayon": rot(45, '<path d="M9.5 21V9l2.5-6 2.5 6v12zM9.5 9h5M9.5 16.5h5"/>'),
    "exam": '<rect x="4.5" y="3" width="15" height="18" rx="2"/><path d="m7.5 7.5 1.2 1.2 2.3-2.3M13.5 7.5h3M7.5 12.5l1.2 1.2 2.3-2.3M13.5 12.5h3M7.5 17.5h3.5M13.5 17.5h3"/>',
    "diploma": rot(-30, '<path d="M5 8h14a3 3 0 0 1 0 6H5a3 3 0 0 1 0-6zM5 8a3 3 0 0 1 0 6M11 14l-1 5 2-1 2 1-1-5"/>'),
    "abacus": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 8h18M3 12.5h18M3 17h18M7 6.5v3M10 6.5v3M16 6.5v3M7.5 11v3M14 11v3M17 11v3M10 15.5v3M13 15.5v3"/>',
    "desk-globe": '<circle cx="11" cy="10" r="6"/><path d="M5 10h12M11 4c1.5 1.7 2 3.7 2 6s-.5 4.3-2 6M18.5 5a8.5 8.5 0 0 1-12 12M11 18.5V21M8 21h6"/>',
    "books": '<rect x="3" y="16.5" width="17" height="4.5" rx="1"/><rect x="5" y="12" width="15" height="4.5" rx="1"/><rect x="4" y="7.5" width="14" height="4.5" rx="1"/><path d="M7 16.5V21M9 12v4.5M7.5 7.5V12"/>',
    "toy-blocks": '<rect x="2.5" y="13" width="8" height="8" rx="1"/><rect x="13.5" y="13" width="8" height="8" rx="1"/><rect x="8" y="3.5" width="8" height="8" rx="1"/><circle cx="12" cy="7.5" r="1.5"/><path d="M6.5 15.5v3M5 17h3M15.8 15.5h3.4v3.4h-3.4z"/>',
    "beaker": '<path d="M4.5 3h15M6 3v16a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V3M6 8h3.5M6 12h2.5M6 16h3.5"/>',
    "telescope": rot(-25, '<rect x="3" y="6.5" width="13" height="5" rx="1"/><rect x="16" y="7.5" width="4" height="3" rx=".5"/>', 12, 9) + '<path d="M11.5 13 8 21M11.5 13l3.5 8M11.5 13v8"/>',
    "molecule": '<circle cx="6.5" cy="6.5" r="2.5"/><circle cx="18" cy="9" r="2.5"/><circle cx="10" cy="17.5" r="3"/><path d="m8.5 8 1.4 6.5M15.5 9.5l-7-2.5M16.3 11l-4.3 4.2"/>',
    "math": '<path d="M7.5 4.5v6M4.5 7.5h6M13.5 7.5h6M5.5 14.5l4 4M9.5 14.5l-4 4M13.5 15h6M13.5 18.5h6"/>',
    "puzzle-piece": '<path d="M4 7.5h4.5V7a2.5 2.5 0 0 1 5 0v.5H18V12h.5a2.5 2.5 0 0 1 0 5H18v4H4z"/>',
    "school-bus": '<path d="M2.5 6h15l4 5.5V17a1 1 0 0 1-1 1h-17a1 1 0 0 1-1-1zM2.5 11.5h19M7 6v5.5M12 6v5.5"/><circle cx="7" cy="18" r="2"/><circle cx="16.5" cy="18" r="2"/>',
    "online-class": '<rect x="4" y="3.5" width="16" height="11.5" rx="1.5"/><path d="M2 19h20M12 6.5l-4.5 2 4.5 2 4.5-2zM9.5 9.5v1.5c0 .7 1.1 1.5 2.5 1.5s2.5-.8 2.5-1.5V9.5"/>',
    "school-bell": '<rect x="10.5" y="2.5" width="3" height="4.5" rx="1.5"/><path d="M7 17V12a5 5 0 0 1 10 0v5M5.5 17h13"/><circle cx="12" cy="19.5" r="1.5"/>',
    "reading": '<circle cx="12" cy="6" r="3.5"/><path d="M3.5 12.5l8.5 2 8.5-2v6.5l-8.5 2-8.5-2zM12 14.5v6.5"/>',
    "ink-bottle": '<rect x="4.5" y="11" width="13" height="10" rx="2"/><path d="M8 11V8h6v3M12.5 14 19.5 3M19.5 3c-3 .5-5.5 3-6.5 6.5"/>',
    "glue-stick": '<rect x="8" y="3" width="8" height="6" rx="1"/><rect x="8" y="9" width="8" height="12" rx="1"/><path d="M8 17h8"/>',
    "planet": '<circle cx="12" cy="12" r="6"/>' + rot(-20, '<path d="M6.3 10.3C3.4 11.3 2 12.4 2 13.2c0 1.6 4.5 2.8 10 2.8s10-1.2 10-2.8c0-.8-1.4-1.9-4.3-2.9"/>'),
    "quiz": '<path d="M4 4.5h16a1 1 0 0 1 1 1V16a1 1 0 0 1-1 1h-9l-4 3.5V17H4a1 1 0 0 1-1-1V5.5a1 1 0 0 1 1-1zM10 8.5a2 2 0 1 1 3 1.7c-.6.4-1 .8-1 1.3v.5M12 14.5h.01"/>',
    "flashcards": '<rect x="2.5" y="8" width="14" height="11" rx="1.5"/><path d="M6.5 8V6a1 1 0 0 1 1-1h13a1 1 0 0 1 1 1v8.5a1 1 0 0 1-1 1h-4M6 13.5h7"/>',
    "homework": '<path d="M13 21H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3M8 7.5h4M8 11h3"/>' + rot(45, '<path d="M14.5 4.5h3v12l-1.5 2.5-1.5-2.5z"/>', 16, 13),
}

SET = {
    "health": HEALTH,
    "sports": SPORTS,
    "people": PEOPLE,
    "education": EDUCATION,
}

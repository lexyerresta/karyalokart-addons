"""Business, office, retail and money icons for the Karyalokart library, drawn for this project on a 24 grid."""
import math


def _f(v):
    return f"{v:.1f}".rstrip("0").rstrip(".")


def _star(cx, cy, ro, ri, n=5, rot=-90):
    pts = []
    for i in range(n * 2):
        r = ro if i % 2 == 0 else ri
        a = math.radians(rot + i * 180 / n)
        pts.append(f"{_f(cx + r * math.cos(a))} {_f(cy + r * math.sin(a))}")
    return '<path d="M' + "L".join(pts) + 'z"/>'


DOC = "M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5"
CLIP = '<rect x="5" y="4" width="14" height="17" rx="2"/><rect x="8.5" y="2.5" width="7" height="3.5" rx="1"/>'

OFFICE = {
    "binder": '<rect x="6" y="2.5" width="12" height="19" rx="2"/><rect x="9" y="5.5" width="6" height="6" rx="1"/><circle cx="12" cy="16.5" r="2"/>',
    "binder-clip": '<path d="M5 21h14l-2.5-9h-9zM9 12 4.5 5l3-1.5L11 12M15 12l4.5-7-3-1.5L13 12"/>',
    "clipboard-list": CLIP + '<path d="M8.5 10.5h.01M11.5 10.5h4M8.5 14h.01M11.5 14h4M8.5 17.5h.01M11.5 17.5h4"/>',
    "clipboard-chart": CLIP + '<path d="M9 17.5v-3M12 17.5v-7M15 17.5V13"/>',
    "clipboard-user": CLIP + '<circle cx="12" cy="11" r="2"/><path d="M8.5 17.5a3.5 3.5 0 0 1 7 0"/>',
    "lanyard": '<path d="M7 2.5l3.5 8M17 2.5l-3.5 8"/><rect x="7" y="10.5" width="10" height="11" rx="2"/><circle cx="12" cy="14.5" r="1.5"/><path d="M10 18.5h4"/>',
    "business-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M6 9.5h6M6 13h4M15 15h3"/>',
    "team-meeting": '<circle cx="6" cy="7" r="2.5"/><circle cx="18" cy="7" r="2.5"/><path d="M2.5 14.5a3.5 3.5 0 0 1 7 0M14.5 14.5a3.5 3.5 0 0 1 7 0M2.5 14.5h19M6 14.5V21M18 14.5V21"/>',
    "flip-chart": '<rect x="4.5" y="4" width="15" height="11.5" rx="1.5"/><path d="M9 2.5V5M15 2.5V5M8 21l2-5.5M16 21l-2-5.5M8 9h8M8 12h4.5"/>',
    "whiteboard": '<rect x="2.5" y="3.5" width="19" height="12" rx="1.5"/><path d="M5 15.5V21M19 15.5V21M6.5 10.5c1-2 2.5-2 3.5 0s2.5 2 3.5 0M15.5 8.5h2.5"/>',
    "sticky-note": '<path d="M5.5 4h13a1.5 1.5 0 0 1 1.5 1.5V14l-6 6H5.5A1.5 1.5 0 0 1 4 18.5v-13A1.5 1.5 0 0 1 5.5 4z"/><path d="M20 14h-4.5a1.5 1.5 0 0 0-1.5 1.5V20M8 8.5h8M8 12h4"/>',
    "fountain-pen": '<g transform="rotate(45 12 12)"><path d="M9.5 2.5h5v7h-5z"/><path d="M8.5 9.5h7l-1 5.5L12 21.5 9.5 15zM12 15v-2"/></g>',
    "highlighter": '<g transform="rotate(45 12 12)"><rect x="9" y="1.5" width="6" height="11" rx="1.5"/><path d="M9.5 12.5v3l2 1.5h1l2-1.5v-3M11 17l-.5 3.5 3-1V17"/></g>',
    "pen-holder": '<path d="M6 11h12l-1.2 9a1.5 1.5 0 0 1-1.5 1.3H8.7a1.5 1.5 0 0 1-1.5-1.3zM9 11V3.5M12.5 11l2-7M15.5 11l3.5-4.5"/>',
    "desk-calendar": '<path d="M5 8h14l1.5 12.5h-17zM8.5 5v4.5M15.5 5v4.5"/><path d="M5.5 12h13M9.5 16h5"/>',
    "desk-phone": '<path d="M3 9.5a2 2 0 0 1 2-2h1.5v3H3zM3 9.5V19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9.5a2 2 0 0 0-2-2H9.5"/><path d="M6.5 7.5V4.5a1.5 1.5 0 0 1 3 0v3M6.5 10.5V21M12.5 11h5M12.5 14.5h.01M15 14.5h.01M17.5 14.5h.01M12.5 17.5h.01M15 17.5h.01M17.5 17.5h.01"/>',
    "filing-cabinet": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M5 9h14M5 15h14M10.5 6h3M10.5 12h3M10.5 18h3"/>',
    "shredder": '<path d="M7 9V3h10v6"/><rect x="3" y="9" width="18" height="6" rx="2"/><path d="M8 15v6M12 15v5M16 15v6M6.5 12h.01"/>',
    "bulletin-board": '<rect x="3" y="3.5" width="18" height="17" rx="2"/><rect x="6" y="7" width="5.5" height="5.5" rx=".5"/><rect x="13.5" y="10" width="4.5" height="7" rx=".5"/><path d="M6 16.5h4.5"/>',
    "service-bell": '<path d="M4 17a8 8 0 0 1 16 0zM2.5 20.5h19M12 9V6.5M10 5h4"/>',
    "reception": '<circle cx="12" cy="5.5" r="2.5"/><path d="M7.5 12a4.5 4.5 0 0 1 9 0M2.5 12h19M4 12v8.5h16V12M9 16h6"/>',
    "lectern": '<path d="M4.5 8h15l-1.5 4.5H6zM9 12.5v8M15 12.5v8M6.5 20.5h11M12 8V4l2.5-1.5"/>',
    "employee": '<circle cx="12" cy="7" r="3.5"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/><path d="M12 14.5l-1.2 3.7 1.2 1.3 1.2-1.3z"/>',
    "tie": '<path d="M9.5 2.5h5L13.5 6h-3zM10.5 6l-2.5 11 4 4.5 4-4.5L13.5 6"/>',
    "suit": '<path d="M8 3h8l4.5 3.5V21h-17V6.5zM8 3l4 8 4-8M12 11v10M8 3l-1.5 6 2 1-1.5 2"/><path d="M16 3l1.5 6-2 1 1.5 2"/>',
    "resume": '<rect x="4.5" y="2.5" width="15" height="19" rx="2"/><circle cx="12" cy="7.5" r="2.2"/><path d="M8 14.5a4 3.5 0 0 1 8 0M8.5 18h7"/>',
    "payslip": f'<path d="{DOC}"/><rect x="8" y="12" width="8" height="5.5" rx="1"/><path d="M12 14.75h.01"/>',
    "purchase-order": f'<path d="{DOC}"/><path d="M8 11h1.2l1.3 4.5h4.5l1-3.2h-6"/><path d="M11 18h.01M15 18h.01"/>',
    "report": f'<path d="{DOC}"/><path d="M12 11.5a3.5 3.5 0 1 0 3.5 3.5H12z"/>',
    "policy": f'<path d="{DOC}"/><path d="M12 10.5l3 1.2v2.5c0 2-1.3 3.3-3 4-1.7-.7-3-2-3-4v-2.5z"/>',
    "tax": f'<path d="{DOC}"/><path d="m9 17.5 6-6M9.5 12h.01M14.5 17h.01"/>',
    "org-chart": '<rect x="8.5" y="2.5" width="7" height="5" rx="1"/><rect x="2.5" y="16" width="7" height="5" rx="1"/><rect x="14.5" y="16" width="7" height="5" rx="1"/><path d="M12 7.5v4.5M6 16v-4h12v4"/>',
    "workflow": '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><path d="M10 6.5h5a2.5 2.5 0 0 1 2.5 2.5V14M15 11.5l2.5 2.5 2.5-2.5"/>',
    "mind-map": '<circle cx="12" cy="12" r="3"/><circle cx="4.5" cy="5" r="2"/><circle cx="19.5" cy="5" r="2"/><circle cx="4.5" cy="19" r="2"/><circle cx="19.5" cy="19" r="2"/><path d="M6 6.5l3.8 3.4M18 6.5l-3.8 3.4M6 17.5l3.8-3.4M18 17.5l-3.8-3.4"/>',
    "gantt-chart": '<path d="M3.5 3.5v17h17M7 7.5h6M10 11.5h7.5M8.5 15.5h5"/>',
    "handshake": '<path d="M2 11.5 5.5 8l3 1.5 3-2.5h3.5L18.5 8l3.5 3.5"/><path d="M15 7l-4.5 4a1.5 1.5 0 0 0 2 2.2L15 11l3.5 3.5a1.5 1.5 0 0 1-2 2l-1-1M15.5 15.5a1.5 1.5 0 0 1-2 2l-1-1M12.5 16.5a1.5 1.5 0 0 1-2 2L5 13.5M18.5 14.5 20 13"/>',
}

ROCKET = ('<path d="M12 3c2.5 1.7 3.8 4.6 3.8 8v4H8.2v-4c0-3.4 1.3-6.3 3.8-8z"/><circle cx="12" cy="9.5" r="1.5"/>'
          '<path d="M8.2 12.5 5.7 15v3l2.5-1.5M15.8 12.5l2.5 2.5v3l-2.5-1.5"/>')

GOALS = {
    "goal-flag": '<path d="M3 21l6.5-10 3 4.5 2-3L21 21z"/><path d="M9.5 11V3h5.5l-1.5 2 1.5 2H9.5"/>',
    "rocket-launch": f'<g transform="translate(1.5 -1.5) rotate(45 12 12)">{ROCKET}</g><path d="M3 15.5l2.5-2.5M8.5 21l2.5-2.5M3.5 20.5l3-3"/>',
    "idea": '<path d="M9.5 16.5c-.3-1.5-2.5-2.5-2.5-5.5a5 5 0 0 1 10 0c0 3-2.2 4-2.5 5.5zM10 19.5h4M12 2.5v1.5M3.5 11H5M19 11h1.5M5.8 4.8l1 1M18.2 4.8l-1 1"/>',
    "puzzle": '<path d="M3.5 7h5a2.5 2.5 0 1 1 4 0h5v5a2.5 2.5 0 1 1 0 4v5h-14z"/>',
    "chess-knight": '<path d="M6 21h12M7.5 17.5h9M9 17.5c0-3 3-4.5 3-7l-3.5 1.5L6.5 10 11 4.5V3l2 1.5c3 .5 4.5 3.5 4.5 7.5v5.5"/>',
    "strategy": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M6.5 6.5l3 3M9.5 6.5l-3 3M8 13c0 2.5 1.5 4 4 4M10 15l2 2-2 2"/><circle cx="16.5" cy="16.5" r="1.5"/><path d="M16.5 8h.01"/>',
    "bullseye": '<circle cx="11" cy="13" r="8"/><circle cx="11" cy="13" r="4"/><path d="M11 13l7-7M16.5 7.5v-3l3-3v3h3l-3 3z"/>',
    "career": '<path d="M3 20.5h4.5V16H12v-4.5h4.5V7H21M3.5 11 10 4.5M6.5 4.5H10V8"/>',
    "time-card": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><circle cx="12" cy="9.5" r="3.5"/><path d="M12 8v1.5l1 1M8.5 17h7"/>',
    "profit": '<rect x="3" y="17.5" width="9" height="3.5" rx="1.75"/><rect x="3" y="14" width="9" height="3.5" rx="1.75"/><rect x="3" y="10.5" width="9" height="3.5" rx="1.75"/><path d="M17.5 21V4.5M14 8l3.5-3.5L21 8"/>',
    "loss": '<rect x="3" y="17.5" width="9" height="3.5" rx="1.75"/><rect x="3" y="14" width="9" height="3.5" rx="1.75"/><path d="M17.5 3v16.5M14 16l3.5 3.5L21 16"/>',
    "gavel": '<g transform="rotate(-45 10 8)"><rect x="4.5" y="5.5" width="11" height="5" rx="1.5"/><path d="M10 10.5v10"/></g><path d="M13 20.5h8"/>',
    "remote-work": '<path d="M3.5 10.5 12 3.5l8.5 7M5.5 9v12h13V9"/><rect x="8.5" y="10.5" width="7" height="4.5" rx=".5"/><path d="M7.5 17.5h9"/>',
}

MARKETING = {
    "bullhorn": '<g transform="rotate(-15 12 12)"><path d="M3 9.5h3l12-5v14l-12-5H3zM8 13.5l1 5h3l-.5-4"/></g><path d="M20.5 9.5v4"/>',
    "flyer": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><rect x="8" y="5.5" width="8" height="6" rx="1"/><path d="M8 15h8M8 18.5h5"/>',
    "roll-up-banner": '<path d="M6.5 18V3.5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1V18"/><rect x="5" y="18" width="14" height="3" rx="1"/><path d="M9.5 7h5M9.5 10.5h5M9.5 14h3"/>',
    "target-audience": '<path d="M3 7.5V5a2 2 0 0 1 2-2h2.5M16.5 3H19a2 2 0 0 1 2 2v2.5M21 16.5V19a2 2 0 0 1-2 2h-2.5M7.5 21H5a2 2 0 0 1-2-2v-2.5"/><circle cx="12" cy="9.5" r="2.5"/><path d="M7.5 17a4.5 4.5 0 0 1 9 0"/>',
    "sales-funnel": '<path d="M3 4h18l-2.5 5h-13zM7 12.5h10l-2 4.5H9zM10.5 20.5h3"/>',
    "market-research": '<circle cx="10.5" cy="10.5" r="7.5"/><path d="M16 16l5 5M7 12.5l2.5-2.5 2 2 3-3"/>',
    "magnet": '<path d="M5 3.5h4.5V12a2.5 2.5 0 0 0 5 0V3.5H19V12a7 7 0 0 1-14 0zM5 8h4.5M14.5 8H19"/>',
    "customer": '<circle cx="9" cy="7" r="3.5"/><path d="M2.5 20.5a6.5 6.5 0 0 1 9.5-5.8"/><path d="M14.5 13h6.5l.5 8h-7.5zM16 13v-1a1.75 1.75 0 0 1 3.5 0v1"/>',
}

TAG = "M7 9 12 4.5 17 9v11a1.5 1.5 0 0 1-1.5 1.5h-7A1.5 1.5 0 0 1 7 20z"
STAR8 = "M12 2.5l2 1.8 2.6-.6.9 2.6 2.6.9-.6 2.6 1.8 2-1.8 2 .6 2.6-2.6.9-.9 2.6-2.6-.6-2 1.8-2-1.8-2.6.6-.9-2.6-2.6-.9.6-2.6-1.8-2 1.8-2-.6-2.6 2.6-.9.9-2.6 2.6.6z"

MONEY = {
    "coin": '<ellipse cx="10" cy="12" rx="6" ry="8.5"/><ellipse cx="10" cy="12" rx="2.5" ry="4.5"/><path d="M10 3.5h3c3.3 0 6 3.8 6 8.5s-2.7 8.5-6 8.5h-3"/>',
    "coin-stack": ''.join(f'<rect x="2.5" y="{y}" width="8.5" height="3.5" rx="1.75"/>' for y in (7, 10.5, 14, 17.5))
                  + ''.join(f'<rect x="13" y="{y}" width="8.5" height="3.5" rx="1.75"/>' for y in (14, 17.5)),
    "savings-jar": '<rect x="7" y="3" width="10" height="3" rx="1"/><path d="M8 6v1.5C6 8.5 5 10 5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7c0-2-1-3.5-3-4.5V6"/><circle cx="12" cy="15" r="2.5"/>',
    "atm": '<rect x="3.5" y="2.5" width="17" height="12.5" rx="2"/><rect x="7" y="5.5" width="10" height="3.5" rx="1"/><path d="M7.5 12h9M9 12v9h6v-9"/>',
    "cash-register": '<rect x="4" y="3" width="7" height="4" rx="1"/><path d="M7.5 7v3M4 10h16l1.5 6.5h-19zM13 13.25h.01M16.5 13.25h.01"/><rect x="2.5" y="16.5" width="19" height="4.5" rx="1"/><path d="M10 18.75h4"/>',
    "payment-terminal": '<rect x="6" y="2.5" width="12" height="19" rx="2"/><rect x="8.5" y="5" width="7" height="5" rx=".5"/><path d="M9 13.5h.01M12 13.5h.01M15 13.5h.01M9 17h.01M12 17h.01M15 17h.01"/>',
    "qr-payment": '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><circle cx="17.5" cy="17.5" r="3.5"/><path d="M6.5 6.5h.01M17.5 6.5h.01M6.5 17.5h.01"/>',
    "bank-transfer": '<path d="M2.5 9h11L8 5.5zM4.5 11.5v5M8 11.5v5M11.5 11.5v5M2.5 19h11M16 12h5.5M19 9.5l2.5 2.5-2.5 2.5"/>',
    "e-wallet": '<rect x="6" y="2.5" width="12" height="19" rx="2"/><circle cx="12" cy="11" r="3"/><path d="M10.5 18h3"/>',
    "installment": '<path d="M12 20.5H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4M3 10h16M7 3v4M15 3v4"/><circle cx="17.5" cy="17.5" r="4"/><path d="M17.5 16v3"/>',
    "price-tag": f'<path d="{TAG}"/><path d="M12 9h.01M12 9c0-3 1.5-5.5 4.5-6.5M10 14.5h4M10 17.5h4"/>',
    "sale-tag": f'<path d="{TAG}"/><path d="M12 9h.01M9.5 18.5l5-5M10 13.5h.01M14 18.5h.01"/>',
    "flash-sale": f'<path d="{TAG}"/><path d="M12 9h.01M12.5 12.5 10 16.5h4l-2.5 3.5"/>',
    "hot-deal": f'<path d="{TAG}"/><path d="M12 9h.01M12 19.5a2.5 2.5 0 0 1-2.5-2.5c0-2 2-2.5 2-4.5 1.5 1 3 2.5 3 4.5a2.5 2.5 0 0 1-2.5 2.5z"/>',
    "tags": '<path d="M3 8v5.7a1 1 0 0 0 .3.7l7 7a1.5 1.5 0 0 0 2 0l5-5a1.5 1.5 0 0 0 0-2l-7-7A1 1 0 0 0 9.6 7H4a1 1 0 0 0-1 1z"/><path d="M6.5 10.5h.01M8 3h5.6a1 1 0 0 1 .7.3l7 7a1.5 1.5 0 0 1 0 2l-3 3"/>',
    "price-drop": '<path d="M3 9.5 7.5 5 12 9.5v10a1.5 1.5 0 0 1-1.5 1.5h-6A1.5 1.5 0 0 1 3 19.5zM7.5 9.5h.01M17.5 4v15M14 15.5l3.5 3.5 3.5-3.5"/>',
    "price-increase": '<path d="M3 9.5 7.5 5 12 9.5v10a1.5 1.5 0 0 1-1.5 1.5h-6A1.5 1.5 0 0 1 3 19.5zM7.5 9.5h.01M17.5 20V5M14 8.5 17.5 5 21 8.5"/>',
    "receipt-long": '<path d="M6.5 2.5h11V21l-2.2-1.5-2.2 1.5-2.2-1.5L8.7 21l-2.2-1.5z"/><path d="M9.5 6.5h5M9.5 10h5M9.5 13.5h5M12.5 17h2"/>',
    "cashback": '<circle cx="12" cy="12" r="4"/><path d="M20.5 12A8.5 8.5 0 1 1 18 6M15 6h3V3"/>',
    "voucher": '<rect x="2.5" y="6" width="19" height="12" rx="2"/><path d="M15.5 8v1M15.5 11.5v1M15.5 15v1M6 10h5.5M6 13.5h3.5"/>',
    "loyalty-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/>' + '<path d="M14 10h4M14 14h3"/>',
    "currency-exchange": '<circle cx="7" cy="7" r="4"/><circle cx="17" cy="17" r="4"/><path d="M13.5 5.5H16a2.5 2.5 0 0 1 2.5 2.5v2.5M16.5 8.5l2 2 2-2M10.5 18.5H8A2.5 2.5 0 0 1 5.5 16v-2.5M7.5 15.5l-2-2-2 2"/>',
    "money-bag": '<path d="M9 7.5h6M9.5 7.5 8 3.5h8l-1.5 4M9 7.5C5.5 10 4 13 4 16a5 5 0 0 0 5 5h6a5 5 0 0 0 5-5c0-3-1.5-6-5-8.5"/><circle cx="12" cy="15" r="2.5"/>',
    "investment": '<path d="M12 14V8.5M12 10c0-3 2-5 5.5-5 0 3-2 5-5.5 5zM12 11c0-2.5-1.8-4-4.5-4 0 2.5 1.8 4 4.5 4z"/><rect x="6" y="14" width="12" height="3.5" rx="1.75"/><rect x="6" y="17.5" width="12" height="3.5" rx="1.75"/>',
    "cash": '<rect x="2.5" y="8" width="16" height="10.5" rx="1.5"/><path d="M5.5 5h14.5a1.5 1.5 0 0 1 1.5 1.5v9"/><circle cx="10.5" cy="13.25" r="2"/>',
    "contactless": '<rect x="2.5" y="7" width="12" height="10" rx="1.5"/><path d="M5.5 13.5h3M17.5 9.5a3.5 3.5 0 0 1 0 5M20 7a7 7 0 0 1 0 10"/>',
    "cheque": '<rect x="2.5" y="5.5" width="19" height="13" rx="1.5"/><path d="M6 9.5h7M6 15c1-1.5 1.5-2.5 2.2-2.5s.6 2 1.3 2 1-1 2-1h1.5M16 15h2.5"/>',
    "donation-box": '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M9 14h6M12 8.5S8.5 6.5 8.5 4.5a1.75 1.75 0 0 1 3.5-.5 1.75 1.75 0 0 1 3.5.5c0 2-3.5 4-3.5 4z"/>',
    "refund": '<rect x="2.5" y="9" width="14" height="10.5" rx="1.5"/><circle cx="9.5" cy="14.25" r="2"/><path d="M19.5 16V7a2 2 0 0 0-2-2H7.5M10 2.5 7.5 5 10 7.5"/>',
    "gold": '<path d="M3 21l1.5-5h6l1.5 5zM12 21l1.5-5h6l1.5 5zM7.5 16 9 11h6l1.5 5"/>',
    "money-envelope": '<path d="M6 9.5V4h12v5.5"/><path d="M3 9.5h18V19.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5zM3 10l9 5.5 9-5.5"/>',
    "coin-purse": '<path d="M4 13a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v5a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3zM6.5 11a5.5 5 0 0 1 11 0"/><path d="M10.5 5.3h.01M13.5 5.3h.01"/>',
    "subscription": '<rect x="7" y="9" width="10" height="7" rx="1"/><path d="M20 12a8 8 0 0 0-14-5.3M4 12a8 8 0 0 0 14 5.3M6 3.5v3.2h3.2M18 20.5v-3.2h-3.2"/>',
    "secure-payment": '<path d="M12 16H4.5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v2.5M2.5 9h15"/><path d="M17.5 11.5l4 1.5v3c0 2.5-1.6 4.2-4 5-2.4-.8-4-2.5-4-5v-3z"/>',
    "credit-cards": '<path d="M6 5h13.5a2 2 0 0 1 2 2v8"/><rect x="2.5" y="8.5" width="16" height="11" rx="2"/><path d="M2.5 12.5h16"/>',
}
MONEY["loyalty-card"] = '<rect x="2.5" y="5" width="19" height="14" rx="2"/>' + _star(8, 12.3, 3.6, 1.6) + '<path d="M14 10h4M14 14h3"/>'

BAG = '<path d="M6 7h12l1 14H5zM9 10V6.5a3 3 0 0 1 6 0V10"/>'

RETAIL = {
    "kiosk": '<path d="M3 8 5 3.5h14L21 8zM4.5 8v13M19.5 8v13M3 21h18M4.5 13h15M8.5 17h7"/>',
    "storefront": '<path d="M3.5 21V3.5h17V21M2 21h20M3.5 8.5h17M6.5 21v-8.5h4.5V21M14 12.5h3.5V16H14z"/>',
    "shopping-bags": '<path d="M10.5 8H4.5l-1 13h6M6 8V6.5a2.5 2.5 0 0 1 5 0"/><path d="M10 11h10.5l.5 10H9.5zM13 11V9.5a2.25 2.25 0 0 1 4.5 0V11"/>',
    "paper-bag": '<path d="M5 21V5l3.5 1.5L12 5l3.5 1.5L19 5v16zM5 10h14"/>',
    "barcode-scanner": '<path d="M4 4h10a2 2 0 0 1 2 2v2.5a2 2 0 0 1-2 2H9.5l-1.5 10H5l1-10H4a1.5 1.5 0 0 1-1.5-1.5v-3A1.5 1.5 0 0 1 4 4zM18.5 5h3M18.5 9.5h3"/>',
    "shop-scale": '<path d="M4 7.5h16M12 7.5v3.5"/><rect x="3.5" y="11" width="17" height="10" rx="2"/><rect x="7" y="14" width="6" height="3.5" rx=".5"/><path d="M16.5 15.75h.01"/>',
    "shelves": '<path d="M4 2.5v19M20 2.5v19M4 9.5h16M4 16h16"/><rect x="7" y="5" width="3.5" height="4.5" rx=".5"/><rect x="13" y="11.5" width="4" height="4.5" rx=".5"/>',
    "mannequin": '<path d="M8 3.5h8c0 2-1 3.5-1 5s2 3 2 6.5H7c0-3.5 2-5 2-6.5s-1-3-1-5zM12 15v6M8.5 21h7"/>',
    "cardboard-box": '<path d="M3.5 8.5 5.5 4h13l2 4.5M3.5 8.5h17V19a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 19zM10 8.5V12h4V8.5M12 4v4.5"/>',
    "return-box": '<path d="M3.5 8.5 5.5 4h13l2 4.5M3.5 8.5h17V19a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 19zM12 4v4.5"/><path d="M15.5 16.5h-5a2 2 0 0 1 0-4H15M12.5 10.5 10.5 12.5l2 2"/>',
    "pallet": '<rect x="4" y="10.5" width="7.5" height="7" rx="1"/><rect x="12.5" y="10.5" width="7.5" height="7" rx="1"/><rect x="8" y="3.5" width="8" height="7" rx="1"/><path d="M2.5 17.5h19M2.5 21h19M4 17.5V21M12 17.5V21M20 17.5V21"/>',
    "forklift": '<circle cx="6.5" cy="18.5" r="2.5"/><circle cx="14" cy="18.5" r="2.5"/><path d="M4 18.5V11h5l3 4.5M4 11V6h4.5L9 11M16.5 18.5h1M17.5 3v15.5h4"/>',
    "shipping-label": '<rect x="3.5" y="3" width="17" height="18" rx="2"/><path d="M7 7h6M7 10.5h10M7 15v2.5M10 15v2.5M13 15v2.5M16 15v2.5"/>',
    "wishlist": '<path d="M3.5 6h11M3.5 11.5h8M3.5 17h6"/><path d="M17 20.5s-4.5-2.6-4.5-5.8a2.4 2.4 0 0 1 4.5-1.2 2.4 2.4 0 0 1 4.5 1.2c0 3.2-4.5 5.8-4.5 5.8z"/>',
    "best-seller": '<circle cx="12" cy="9" r="6.5"/>' + _star(12, 9.3, 3.4, 1.5) + '<path d="M8.5 14.5 7 21.5l5-2.5 5 2.5-1.5-7"/>',
    "new-badge": f'<path d="{STAR8}"/><path d="M12 8c.4 2.4 1.6 3.6 4 4-2.4.4-3.6 1.6-4 4-.4-2.4-1.6-3.6-4-4 2.4-.4 3.6-1.6 4-4z"/>',
    "sale-badge": f'<path d="{STAR8}"/><path d="m9.5 14.5 5-5M9.5 9.5h.01M14.5 14.5h.01"/>',
    "online-shop": '<rect x="2.5" y="3" width="19" height="13.5" rx="2"/><path d="M12 16.5V21M8 21h8M9 8.5h6l.5 5h-7zM10.5 8.5V8a1.5 1.5 0 0 1 3 0v.5"/>',
    "mobile-shopping": '<rect x="5.5" y="2.5" width="13" height="19" rx="2.5"/><path d="M9 9.5h6l.5 6h-7zM10.5 9.5V9a1.5 1.5 0 0 1 3 0v.5"/>',
    "gift-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M8.5 5v14M2.5 12h19M8.5 12c-1-2.5-3.5-3-3.5-1.2S7 12 8.5 12zm0 0c1-2.5 3.5-3 3.5-1.2S10 12 8.5 12z"/>',
    "gift-bag": '<path d="M5.5 10h13l-1 11h-11zM12 10c-1.5-3-4.5-4-4.5-2s2.5 2 4.5 2zm0 0c1.5-3 4.5-4 4.5-2s-2.5 2-4.5 2z"/>',
    "shop-sign": '<path d="M3 2.5v19M3 4.5h17M7 4.5V8M17 4.5V8"/><rect x="5.5" y="8" width="13" height="8" rx="1.5"/><path d="M9 12h6"/>',
    "dress": '<path d="M9 2.5 9.5 6 7.5 9.5l2.5 2-5 10h14l-5-10 2.5-2-2-3.5.5-3.5M9.5 6c1.5 1 3.5 1 5 0M10 11.5h4"/>',
    "skirt": '<path d="M7.5 4h9l4 16.5h-17zM7.5 7.5h9"/>',
    "trousers": '<path d="M6 3h12l1 18h-5l-2-11-2 11H5zM6 6.5h12"/>',
    "sock": '<path d="M8 3h6.5v8.5l4.2 3.3a3 3 0 0 1-3.7 4.7l-7-5.5zM8 7h6.5"/>',
    "bow-tie": '<path d="M10.5 10.5 4 6.5v11l6.5-4zM13.5 10.5 20 6.5v11l-6.5-4z"/><rect x="10.5" y="10" width="3" height="4" rx="1"/>',
    "ring": '<circle cx="12" cy="15" r="6"/><path d="M9.5 6.5l1-2h3l1 2-2.5 2.5z"/>',
    "necklace": '<path d="M5 3c0 6 3 10 7 10s7-4 7-10M12 13v1M12 14l-2.5 3 2.5 3.5 2.5-3.5z"/>',
    "perfume": '<rect x="5" y="10" width="14" height="11" rx="3"/><path d="M10 10V7.5h4V10"/><rect x="9.5" y="3" width="5" height="4.5" rx="1"/><path d="M17.5 4.5h.01M20 3h.01M20 6h.01"/>',
    "boxes": '<rect x="3" y="12" width="8" height="8.5" rx="1"/><rect x="13" y="12" width="8" height="8.5" rx="1"/><rect x="8" y="3.5" width="8" height="8.5" rx="1"/><path d="M6 12v2.5M16 12v2.5M11 3.5V6"/>',
    "crate": '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 9.5h18M3 14.5h18M7.5 9.5v5M16.5 9.5v5"/>',
    "shipping-container": '<rect x="2.5" y="6" width="19" height="12" rx="1"/><path d="M6.5 9v6M10 9v6M14 9v6M17.5 9v6"/>',
    "hand-truck": '<path d="M4 3h2.5l3 14.5h11.5"/><circle cx="9.5" cy="19.5" r="2"/><rect x="11" y="9" width="8" height="8.5" rx="1"/>',
    "parcel-tracking": '<path d="M12 21.5s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z"/><path d="m12 6.5 3.5 2v4L12 14.5l-3.5-2v-4zM8.5 8.5 12 10.5l3.5-2M12 10.5v4"/>',
    "express-delivery": '<path d="M9 9.5 15 6l6 3.5v7L15 20l-6-3.5zM9 9.5l6 3.5 6-3.5M15 13v7M2.5 9h3.5M3.5 13h3M2.5 17h3.5"/>',
    "home-delivery": '<path d="M3 10.5 12 3.5l9 7M5 9v12h14V9"/><path d="M9 12.5h6v5.5H9zM12 12.5v2"/>',
    "vending-machine": '<rect x="4" y="2.5" width="16" height="19" rx="2"/><rect x="6.5" y="5" width="7" height="10.5" rx="1"/><path d="M16.5 6v3M16.5 12.5h.01M7 18.5h6"/>',
    "water-gallon": '<path d="M9.5 2.5h5M10 2.5v4.5M14 2.5v4.5M10 7l-3.5 1.5A2.5 2.5 0 0 0 5 11v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2.5 2.5 0 0 0-1.5-2.5L14 7M5 14h14"/>',
    "conveyor-belt": '<rect x="2.5" y="15" width="19" height="5" rx="2.5"/><path d="M5.5 17.5h.01M12 17.5h.01M18.5 17.5h.01"/><rect x="4" y="7.5" width="6.5" height="7.5" rx="1"/><rect x="13" y="10" width="6.5" height="5" rx="1"/>',
    "fragile": '<path d="M7 3h10v3.5a5 5 0 0 1-10 0zM12 11.5V20M8.5 20.5h7M11.5 3l1.5 2.5-2 1.5 1 2"/>',
    "this-side-up": '<path d="M7.5 18V5M4.5 8l3-3 3 3M16.5 18V5M13.5 8l3-3 3 3M3.5 21h17"/>',
    "weight": '<path d="M6.5 9h11l3 12h-17z"/><path d="M9.5 9a2.5 2.5 0 1 1 5 0"/>',
    "package-size": '<rect x="3.5" y="8.5" width="12" height="12" rx="1.5"/><path d="M3.5 4h12M3.5 2.5v3M15.5 2.5v3M20 8.5v12M18.5 8.5h3M18.5 20.5h3"/>',
    "parcel-locker": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 3v18M3 9h9M3 15h9M12 12h9M9.5 6h.01M9.5 12h.01M9.5 18h.01M18.5 7.5h.01M18.5 16.5h.01"/>',
}

HAND = '<path d="M2.5 14h3.5l4 1.5h3.5a1.5 1.5 0 0 1 0 3H10M13.5 18.5l5-2.2a1.6 1.6 0 0 1 1.7 2.6L14 22H7.5l-5-2.5"/>'

WORK = {
    "notepad": '<rect x="5" y="4.5" width="14" height="17" rx="2"/><path d="M8.5 2.5v4M12 2.5v4M15.5 2.5v4M8.5 11h7M8.5 14.5h7M8.5 18h4"/>',
    "paperwork": '<rect x="7" y="7" width="13" height="14.5" rx="1.5"/><path d="M4 17.5V5a1.5 1.5 0 0 1 1.5-1.5H16M10 11.5h7M10 15h7M10 18.5h4"/>',
    "balance-sheet": '<rect x="3.5" y="3" width="17" height="18" rx="2"/><path d="M3.5 8h17M12 8v13M6.5 12h3M14.5 12h3M6.5 16h3M14.5 16h3"/>',
    "audit": '<path d="M15.5 9V6a2 2 0 0 0-2-2h-8a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h5"/><rect x="6.5" y="2.5" width="6" height="3" rx="1"/><path d="M7 10h5M7 13.5h2.5M18.5 17.5l3 3"/><circle cx="16" cy="15" r="3.5"/>',
    "e-signature": '<rect x="4" y="2.5" width="16" height="19" rx="2"/><path d="M7.5 13c1-1.5 1.5-3 2.2-3s.5 2 1.3 2 1-1 2-1h3M7.5 17h9"/>',
    "mission": '<circle cx="11" cy="13" r="8"/><circle cx="11" cy="13" r="4"/><path d="M11 13V2.5h6.5L16 4.75l1.5 2.25H11"/>',
    "decision": '<path d="M12 21v-6.5L5 7.5M12 14.5l7-7M5 12V7.5h4.5M19 12V7.5h-4.5"/>',
    "pitch-deck": '<path d="M3.5 13.5V5A1.5 1.5 0 0 1 5 3.5h12"/><rect x="6.5" y="6.5" width="14.5" height="10" rx="1.5"/><path d="M13.75 16.5V21M10.5 21h6.5M9.5 13.5l2.5-2.5 2 1.5 3-3"/>',
    "consultation": '<circle cx="8" cy="9.5" r="3"/><path d="M2.5 20.5a5.5 5.5 0 0 1 11 0"/><path d="M15 3h5a1.5 1.5 0 0 1 1.5 1.5v4A1.5 1.5 0 0 1 20 10h-2.5L15 12v-2a1.5 1.5 0 0 1-1.5-1.5v-4A1.5 1.5 0 0 1 15 3z"/>',
    "training": '<circle cx="5.5" cy="9" r="2.5"/><path d="M2 20.5V17a3.5 3.5 0 0 1 7 0v3.5M8 14.5l4-2"/><path d="M10 3.5h11.5v10H13"/>',
    "webinar": '<rect x="2.5" y="3" width="19" height="13.5" rx="2"/><path d="M12 16.5V21M8 21h8"/><circle cx="12" cy="8.5" r="2"/><path d="M8.5 14a3.5 3.5 0 0 1 7 0"/>',
    "interest-rate": '<path d="M4 18.5 13 7.5"/><circle cx="5.5" cy="8.5" r="2"/><circle cx="11.5" cy="17.5" r="2"/><path d="M18.5 20.5V4M15.5 7l3-3 3 3"/>',
    "distribution": '<rect x="9" y="9" width="6" height="6" rx="1"/><path d="M12 9V3M9.5 5.5 12 3l2.5 2.5M15 15l5 5M20 16v4h-4M9 15l-5 5M4 16v4h4"/>',
}

SHOP2 = {
    "cart-full": '<path d="M2.5 3.5H5l2.2 11.3a1.5 1.5 0 0 0 1.5 1.2H18a1.5 1.5 0 0 0 1.5-1.1L21 8h-2.5"/><rect x="8" y="6" width="5" height="6.5" rx="1"/><rect x="14" y="8.5" width="4.5" height="4" rx="1"/><circle cx="9.5" cy="20" r="1.2"/><circle cx="17.5" cy="20" r="1.2"/>',
    "cashier": '<circle cx="8" cy="6" r="2.5"/><path d="M3.5 14a4.5 4.5 0 0 1 9 0M2.5 14h19M4 14v7M20 14v7"/><rect x="14" y="8.5" width="6" height="5.5" rx="1"/>',
    "receipt-printer": '<path d="M7 10V4l1.7-1.2L10.4 4 12 2.8 13.6 4l1.7-1.2L17 4v6"/><rect x="3.5" y="10" width="17" height="10.5" rx="2"/><path d="M7 15.25h6M16.5 15.25h.01"/>',
    "send-money": '<rect x="2.5" y="7" width="13" height="10" rx="1.5"/><circle cx="9" cy="12" r="2"/><path d="M17 12h4.5M19 9.5l2.5 2.5-2.5 2.5"/>',
    "receive-money": '<rect x="8.5" y="7" width="13" height="10" rx="1.5"/><circle cx="15" cy="12" r="2"/><path d="M2.5 12H7M4.5 9.5 7 12l-2.5 2.5"/>',
    "cash-payment": '<rect x="8" y="3" width="12" height="8" rx="1.5"/><circle cx="14" cy="7" r="1.5"/>' + HAND,
    "card-payment": '<rect x="8" y="3" width="12" height="8" rx="1.5"/><path d="M8 6.5h12"/>' + HAND,
    "cash-on-delivery": '<rect x="2.5" y="3" width="9.5" height="9.5" rx="1"/><path d="M7.25 3v3"/><rect x="9" y="14.5" width="12.5" height="7" rx="1.5"/><circle cx="15.25" cy="18" r="1.5"/>',
    "product-exchange": '<rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/><path d="M7 3v2.5M17 13v2.5M14 5.5h2a2.5 2.5 0 0 1 2.5 2.5v2.5M16.5 8.5l2 2 2-2M10 18.5H8A2.5 2.5 0 0 1 5.5 16v-2.5M7.5 15.5l-2-2-2 2"/>',
    "shopping-list": '<rect x="4.5" y="2.5" width="15" height="19" rx="2"/><path d="M7.5 8l1 1 2-2M13 8h3.5M7.5 13l1 1 2-2M13 13h3.5M8 18h.01M13 18h3.5"/>',
    "packing-tape": '<circle cx="10" cy="11" r="6.5"/><circle cx="10" cy="11" r="2.5"/><path d="M10 17.5h10l1.5-1.5"/>',
    "platform-trolley": '<path d="M3 16h15.5V5M16 5h4.5"/><rect x="5" y="9" width="8" height="7" rx="1"/><circle cx="6" cy="19.5" r="1.5"/><circle cx="15.5" cy="19.5" r="1.5"/>',
    "delivery-bag": '<rect x="4" y="6" width="16" height="15" rx="2"/><path d="M4 10.5h16M9 6V4h6v2M10 14.5h4"/>',
    "jacket": '<path d="M8.5 3 4 5.5 2.5 21h19L20 5.5 15.5 3l-3.5 4zM12 7v14M6 15h2.5M15.5 15H18"/>',
    "shorts": '<path d="M5 4h14l1.5 15h-6.5L12 11l-2 8H3.5zM5 7.5h14"/>',
    "high-heel": '<path d="M3 17.5c0-1.5 1-2.5 2.5-3l5-1.5L16 5l4 2-.5 3.5V21M3 17.5V19h8l4.5-6M19.5 10.5 15.5 13"/>',
    "reward-points": '<circle cx="12" cy="12" r="9"/>' + _star(12, 12.4, 4.8, 2.1),
    "street-cart": '<path d="M2 7h16M3 7l1.5-3.5h11L17 7M4 7v3M16 7v3M17 12h4.5M14 16v5"/><rect x="3" y="10" width="14" height="6" rx="1"/><circle cx="7.5" cy="18.5" r="2.5"/>',
    "insurance": '<path d="M3 10.5a9 7.5 0 0 1 18 0c-1.5-1-3-1-4.5 0-1.5-1-3-1-4.5 0-1.5-1-3-1-4.5 0-1.5-1-3-1-4.5 0z"/><circle cx="12" cy="17" r="3.5"/>',
    "chip-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><rect x="5.5" y="9" width="5" height="4" rx="1"/><path d="M14 15h4"/>',
    "price-sticker": '<path d="M21 12a9 9 0 1 0-9 9h3l6-6z"/><path d="M21 15h-3.5a2.5 2.5 0 0 0-2.5 2.5V21M9 15l6-6M9.5 9.5h.01M14.5 14.5h.01"/>',
    "membership-card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M6 13.5 5.5 9l2.5 2 2-2.5 2 2.5 2.5-2-.5 4.5zM15.5 15.5h3"/>',
    "seller": '<circle cx="8" cy="7" r="3.5"/><path d="M2 20.5a6 6 0 0 1 9.5-5"/><path d="M14 13.5l3.5-3 3.5 3v6.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1zM17.5 14h.01"/>',
    "pay-later": '<path d="M12 18.5H4.5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h15a2 2 0 0 1 2 2v4M2.5 9.5h19"/><circle cx="17.5" cy="17.5" r="4"/><path d="M17.5 15.5v2l1.2 1"/>',
    "sale-bag": BAG + '<path d="m9.5 18 5-5M10 13.5h.01M14 17.5h.01"/>',
    "online-payment": '<rect x="2.5" y="3" width="19" height="13.5" rx="2"/><path d="M12 16.5V21M8 21h8"/><rect x="7" y="6.5" width="10" height="6.5" rx="1"/><path d="M7 9h10"/>',
    "parcel-received": '<rect x="9" y="3" width="10" height="9" rx="1"/><path d="M14 3v3"/>' + HAND,
}

SET = {
    "business": {**OFFICE, **GOALS, **MARKETING, **WORK},
    "shopping": {**MONEY, **RETAIL, **SHOP2},
}

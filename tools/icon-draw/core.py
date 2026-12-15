"""Karyalokart icons, drawn from scratch on a 24 grid, 2px stroke, round caps and joins."""
import math

def star(cx, cy, ro, ri, n=5, rot=-90):
    pts = []
    for i in range(n * 2):
        r = ro if i % 2 == 0 else ri
        a = math.radians(rot + i * 180 / n)
        pts.append(f"{cx + r * math.cos(a):.1f} {cy + r * math.sin(a):.1f}")
    return '<path d="M' + "L".join(pts) + 'z"/>'

def wave(y):
    return f'<path d="M3 {y}q2.25-2 4.5 0t4.5 0t4.5 0t4.5 0"/>'

T = {
 "plane": '<g transform="rotate(45 12 12)"><path d="M12 2.5c1 0 1.5 1 1.5 2v5l7.5 4.5v2l-7.5-2.2v4.7l2 1.5v1.5L12 20.5l-3.5 1v-1.5l2-1.5v-4.7L3 16v-2l7.5-4.5v-5c0-1 .5-2 1.5-2z"/></g>',
 "suitcase": '<rect x="5" y="7" width="14" height="12" rx="2"/><path d="M10 7V4h4v3M9 7v12M15 7v12M8 19v2M16 19v2"/>',
 "ticket": '<path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1.5a2.5 2.5 0 0 0 0 5V16a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1.5a2.5 2.5 0 0 0 0-5z"/><path d="M14.5 6v1.5M14.5 11v2M14.5 16.5V18"/>',
 "passport": '<rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M9 10h6M9 16.5h6"/>',
 "map-pin": '<path d="M12 21s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
 "map": '<path d="M3 6.5 9 4l6 2.5L21 4v13.5L15 20l-6-2.5L3 20z"/><path d="M9 4v13.5M15 6.5V20"/>',
 "compass": '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
 "globe": '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3z"/>',
 "mountain": '<path d="M3 20 9.5 8.5l4 7 2.5-3.5L21 20z"/><circle cx="17" cy="5.5" r="1.5"/>',
 "volcano": '<path d="M3 20 8.5 10h7L21 20z"/><path d="m10.5 10 1.5 2 1.5-2M11 7c0-1.5 1-2 2-2s2-.7 2-2"/>',
 "beach": '<path d="M3.5 11a8.5 8.5 0 0 1 17 0z"/><path d="M12 2.5c-2 2-3 5-3 8.5M12 2.5c2 2 3 5 3 8.5M12 11v8M3 20.5h18"/>',
 "palm-tree": '<path d="M12.5 21c0-4.5.5-8.5 2-12"/><path d="M14.5 9C13 6.5 10 5.5 6.5 6.5M14.5 9c1.5-2.5 4-3.5 6.5-3M14.5 9c0-3 1.2-5 3.5-6M14.5 9c-2.5.2-5 2-6 5M7 21h11"/>',
 "wave": wave(7) + wave(12) + wave(17),
 "sun": '<circle cx="12" cy="12" r="4"/><path d="M12 3v1.5M12 19.5V21M3 12h1.5M19.5 12H21M5.6 5.6l1.1 1.1M17.3 17.3l1.1 1.1M5.6 18.4l1.1-1.1M17.3 6.7l1.1-1.1"/>',
 "boat": '<path d="M12 3v14M12 4 5.5 14H12M14.5 7l4 7h-4z"/><path d="M3 17h18l-2 3.5H5z"/>',
 "train": '<rect x="5" y="3" width="14" height="14" rx="3"/><path d="M5 10.5h14M8.5 14h.01M15.5 14h.01M8 17l-2 4M16 17l2 4"/>',
 "bus": '<rect x="4" y="3" width="16" height="15" rx="2"/><path d="M4 11h16M4 7h16M8 14.5h.01M16 14.5h.01M7 18v2.5M17 18v2.5"/>',
 "car": '<path d="M5.5 17H3.5v-4.5l2-5.5h13l2 5.5V17h-2M9.5 17h5M3.5 12.5h17"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/>',
 "scooter": '<circle cx="6" cy="17.5" r="2.5"/><circle cx="18" cy="17.5" r="2.5"/><path d="M8.5 17.5h7M18 17.5 15.5 5H13M4 14.5C4 12.5 5.5 11 7.5 11H11"/>',
 "hotel": '<path d="M4.5 21V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v16M2.5 21h19M10 21v-3.5h4V21"/><path d="M8.5 7h.01M12 7h.01M15.5 7h.01M8.5 10.5h.01M12 10.5h.01M15.5 10.5h.01M8.5 14h.01M12 14h.01M15.5 14h.01"/>',
 "camera": '<path d="M3 8.5a2 2 0 0 1 2-2h2.5L9 4h6l1.5 2.5H19a2 2 0 0 1 2 2V18a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3.5"/>',
 "backpack": '<path d="M6 10a6 6 0 0 1 12 0v9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2z"/><path d="M9.5 4.5v-1a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v1M9 21v-4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4M9 12h6"/>',
 "tent": '<path d="M2.5 20.5h19M4 20.5 12 5l8 15.5M9 20.5l3-6 3 6M12 5l-1.5-2.5M12 5l1.5-2.5"/>',
 "temple": '<path d="M12 2.5v2M8 7.5h8l-2-3h-4zM6 12h12l-2.5-4.5h-7zM4 16.5h16L17.5 12h-11zM6 16.5v4M18 16.5v4M4 20.5h16M10.5 20.5V18h3v2.5"/>',
 "rice-field": '<path d="M3 21c5-1.5 13-1.5 18 0M5 17.2c4-1.2 10-1.2 14 0M12 14V5M12 9C11.5 7 10 6 8 5.5M12 9c.5-2 2-3 4-3.5M12 12.2c-.8-1.5-2-2.3-3.5-2.5M12 12.2c.8-1.5 2-2.3 3.5-2.5"/>',
 "binoculars": '<circle cx="7" cy="16" r="3.5"/><circle cx="17" cy="16" r="3.5"/><path d="M3.5 16V7a2 2 0 0 1 2-2H7a2 2 0 0 1 2 2v5.5M20.5 16V7a2 2 0 0 0-2-2H17a2 2 0 0 0-2 2v5.5M9 10h6"/>',
}
B = {
 "message": '<path d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H9.5L5 20.5V17a2 2 0 0 1-2-2z"/><path d="M8 9h8M8 12.5h5"/>',
 "phone": '<path d="M8.5 3.5H6a2 2 0 0 0-2 2c0 8 6.5 14.5 14.5 14.5a2 2 0 0 0 2-2v-2.5l-4-1.5-2 2a11 11 0 0 1-5-5l2-2z"/>',
 "mail": '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/>',
 "calendar": '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>',
 "clock": '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
 "wallet": '<path d="M18.5 7V5.5A1.5 1.5 0 0 0 17 4H5.5a2.5 2.5 0 0 0 0 5H19a1 1 0 0 1 1 1v2.5M3 6.5V18a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1v-2.5"/><path d="M21 12.5h-3.5a2 2 0 0 0 0 4H21z"/>',
 "card": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6.5 15h4"/>',
 "discount": '<circle cx="12" cy="12" r="9"/><path d="m9 15 6-6M9.5 9.5h.01M14.5 14.5h.01"/>',
 "tag": '<path d="M3 4v7.2a1 1 0 0 0 .3.7l9.3 9.3a1.5 1.5 0 0 0 2 0l6.6-6.6a1.5 1.5 0 0 0 0-2L11.9 3.3a1 1 0 0 0-.7-.3H4a1 1 0 0 0-1 1z"/><path d="M7.5 7.5h.01"/>',
 "receipt": '<path d="M5 3v18l2.5-1.5L10 21l2-1.5 2 1.5 2.5-1.5L19 21V3l-2.5 1.5L14 3l-2 1.5L10 3 7.5 4.5z"/><path d="M9 9h6M9 12.5h6M9 16h3.5"/>',
 "chart-up": '<path d="M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5"/><path d="m7.5 15 4-4 3 3 5.5-5.5M16 8.5h4v4"/>',
 "truck": '<path d="M14 17V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h1M9 17h6M14 9h4l3 3.5V16a1 1 0 0 1-1 1h-1"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>',
 "store": '<path d="M3 9 4.5 4h15L21 9M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M5 11.5V20h14v-8.5M10 20v-4h4v4"/>',
 "shield-check": '<path d="m12 3 7.5 3v5.5c0 4.5-3 8-7.5 9.5-4.5-1.5-7.5-5-7.5-9.5V6z"/><path d="m9 12 2 2 4-4"/>',
 "check-circle": '<circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.5 2.5L16 9.5"/>',
 "star": star(12, 12.6, 9.5, 4.2),
 "heart": '<path d="M12 20s-8-4.6-8-10.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 8 2.5C20 15.4 12 20 12 20z"/>',
 "users": '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.6a3.5 3.5 0 0 1 0 6.8M18.5 14a6.5 6.5 0 0 1 3 6"/>',
 "headset": '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M20 19v.5a2.5 2.5 0 0 1-2.5 2.5H14"/>',
 "gift": '<rect x="3.5" y="8" width="17" height="4" rx="1"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7M12 8v13M12 8C11 5 8.5 3.6 7.3 4.6 6 5.6 7 8 12 8zM12 8c1-3 3.5-4.4 4.7-3.4C18 5.6 17 8 12 8z"/>',
 "megaphone": '<path d="M3 10v4a1 1 0 0 0 1 1h3l9 5V4L7 9H4a1 1 0 0 0-1 1zM7 9v6M8 15.5l1.5 5H12l-1.3-4.3M19.5 10a3 3 0 0 1 0 4"/>',
 "bolt": '<path d="M13 2.5 4.5 13.5H12l-1 8 8.5-11H12z"/>',
 "leaf": '<path d="M4.5 19.5c0-8.5 5.5-14.5 15.5-15.5-.5 10-6.5 15.5-15.5 15.5zM4.5 19.5 14 10"/>',
 "sparkle": '<path d="M10 4c.6 3.8 1.7 4.9 5.5 5.5-3.8.6-4.9 1.7-5.5 5.5-.6-3.8-1.7-4.9-5.5-5.5 3.8-.6 4.9-1.7 5.5-5.5zM18 15v4M16 17h4"/>',
}
I = {
 "check": '<path d="m4.5 12.5 5 5L19.5 7"/>',
 "x": '<path d="M6 6l12 12M18 6 6 18"/>',
 "plus": '<path d="M12 5v14M5 12h14"/>',
 "minus": '<path d="M5 12h14"/>',
 "arrow-right": '<path d="M5 12h14M13 6l6 6-6 6"/>',
 "arrow-left": '<path d="M19 12H5M11 6l-6 6 6 6"/>',
 "arrow-up-right": '<path d="M7 17 17 7M8 7h9v9"/>',
 "chevron-right": '<path d="m9.5 6 6 6-6 6"/>',
 "chevron-down": '<path d="m6 9.5 6 6 6-6"/>',
 "external-link": '<path d="M14 3.5h6.5V10M20.5 3.5 11 13M18 14v4.5a2 2 0 0 1-2 2H5.5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2H10"/>',
 "download": '<path d="M12 3.5v11M7 10l5 5 5-5M4 15.5V18a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2.5"/>',
 "search": '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>',
 "info": '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5M12 7.5h.01"/>',
 "alert": '<circle cx="12" cy="12" r="9"/><path d="M12 7.5v5M12 16.5h.01"/>',
 "menu": '<path d="M4 6.5h16M4 12h16M4 17.5h16"/>',
 "home": '<path d="M3.5 10.5 12 3.5l8.5 7M5.5 9v10a1.5 1.5 0 0 0 1.5 1.5h10a1.5 1.5 0 0 0 1.5-1.5V9M10 20.5V15h4v5.5"/>',
 "link": '<path d="M10 14a4 4 0 0 0 5.7 0l3.1-3.1a4 4 0 0 0-5.7-5.7l-1.5 1.5M14 10a4 4 0 0 0-5.7 0l-3.1 3.1a4 4 0 0 0 5.7 5.7l1.5-1.5"/>',
 "quote": '<path d="M4.5 12h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1v-6c0-2.5 1.5-4 4-4.5M14.5 12h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1v-6c0-2.5 1.5-4 4-4.5"/>',
 "play": '<circle cx="12" cy="12" r="9"/><path d="M10 8.5v7l5.5-3.5z"/>',
 "image": '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 15.5 16.5 11 6 20"/>',
}

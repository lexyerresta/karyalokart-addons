# Technology, code, media and interface icons, drawn for Karyalokart on a 24 grid with a 2px round stroke.
import math


def f(v):
    return f"{v:.1f}".rstrip("0").rstrip(".")


def pt(cx, cy, r, deg):
    a = math.radians(deg)
    return cx + r * math.cos(a), cy + r * math.sin(a)


def arc(cx, cy, r, a1, a2):
    """Arc path (no wrapper) from angle a1 to a2 in degrees, clockwise on screen when a2 > a1."""
    x1, y1 = pt(cx, cy, r, a1)
    x2, y2 = pt(cx, cy, r, a2)
    large = 1 if abs(a2 - a1) > 180 else 0
    sweep = 1 if a2 > a1 else 0
    return f"M{f(x1)} {f(y1)}A{f(r)} {f(r)} 0 {large} {sweep} {f(x2)} {f(y2)}"


def head(x, y, deg, s=2.5):
    """Open arrowhead at (x, y) pointing along deg."""
    ax, ay = pt(x, y, s, deg + 135)
    bx, by = pt(x, y, s, deg - 135)
    return f"M{f(ax)} {f(ay)}L{f(x)} {f(y)}L{f(bx)} {f(by)}"


def rot(deg, inner):
    return f'<g transform="rotate({deg} 12 12)">{inner}</g>'


SHIELD = "M12 3 19.5 6v5.5c0 4.5-3 8-7.5 9.5-4.5-1.5-7.5-5-7.5-9.5V6z"
FILE_OPEN = "M11.5 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v3.5M14 3v5h5"
FOLDER_OPEN = "M11 20H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h4l2 2.5h8a2 2 0 0 1 2 2v2"


def sync_badge(cx=17.5, cy=17.5, r=3.5):
    return (f'<path d="{arc(cx, cy, r, -160, -20)}{head(*pt(cx, cy, r, -20), 70, 1.8)}'
            f'{arc(cx, cy, r, 20, 160)}{head(*pt(cx, cy, r, 160), 250, 1.8)}"/>')


DEVICES = {
    "computer": '<rect x="2.5" y="4" width="12.5" height="10" rx="1.5"/><path d="M8.75 14v6M6 20h5.5"/>'
                '<rect x="17.5" y="4" width="4" height="16" rx="1"/><path d="M19.5 7.5h.01"/>',
    "server-rack": '<rect x="4.5" y="2.5" width="15" height="19" rx="2"/><path d="M4.5 9h15M4.5 15h15M8 5.75h.01'
                   'M8 12h.01M8 18.25h.01M12 5.75h4M12 12h4M12 18.25h4"/>',
    "modem": '<rect x="2.5" y="11" width="19" height="8" rx="2"/><path d="M6.5 11V5M17.5 11V5M7 15h.01M10.5 15h.01'
             'M14 15h.01M6 19v1.5M18 19v1.5"/>',
    "ssd": '<rect x="2.5" y="5.5" width="19" height="13" rx="2"/><rect x="6" y="9" width="6" height="6" rx="1"/>'
           '<path d="M15.5 9.5h2.5M15.5 14.5h2.5"/>',
    "usb-stick": '<path d="M9.5 9V3h5v6"/><rect x="7" y="9" width="10" height="12.5" rx="2"/><path d="M12 13.5v4"/>',
    "sd-card": '<path d="M8.5 2.5h9a2 2 0 0 1 2 2v15a2 2 0 0 1-2 2h-11a2 2 0 0 1-2-2V6.5z"/>'
               '<path d="M9 6.5v3M12.5 6.5v3M16 6.5v3"/>',
    "sim-card": '<path d="M9 2.5h8a2 2 0 0 1 2 2v15a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6.5z"/>'
                '<rect x="8.5" y="10.5" width="7" height="7.5" rx="1"/><path d="M8.5 14.25h7"/>',
    "ram": '<rect x="2" y="5.5" width="20" height="10" rx="1"/><path d="M6 9v3M10 9v3M14 9v3M18 9v3'
           'M5 15.5v3M8.5 15.5v3M15.5 15.5v3M19 15.5v3"/>',
    "graphics-card": '<path d="M3.5 5.5h17A1.5 1.5 0 0 1 22 7v8a1.5 1.5 0 0 1-1.5 1.5h-17M3.5 3v17.5"/>'
                     '<circle cx="15" cy="11" r="3"/><path d="M7 16.5v3h5v-3M7.5 9.5v3"/>',
    "trackpad": '<rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M3 15h18M12 15v5"/>',
    "earbuds": '<circle cx="7" cy="8" r="3.5"/><circle cx="17" cy="8" r="3.5"/><path d="M9.5 10.5v9M14.5 10.5v9"/>',
    "smartwatch": '<rect x="6" y="6" width="12" height="12" rx="3"/><path d="M9 6V2.5h6V6M9 18v3.5h6V18'
                  'M8.5 12h1.5l1-2 2 4 1-2h1.5"/>',
    "stylus": '<rect x="3" y="3" width="12.5" height="18" rx="2"/><path d="M8 17.5h2.5'
              'M18.5 4.5a1.5 1.5 0 0 1 3 0V17l-1.5 3-1.5-3z"/>',
    "e-reader": '<rect x="4.5" y="2.5" width="15" height="19" rx="2"/><path d="M8 7h8M8 10.5h8M8 14h5M10.5 18.5h3"/>',
    "projector": '<rect x="2.5" y="7.5" width="19" height="9.5" rx="2"/><circle cx="15.5" cy="12.25" r="2.5"/>'
                 '<path d="M6 12.25h3.5M5.5 17v2.5M18.5 17v2.5"/>',
    "smart-tv": '<rect x="2.5" y="4" width="19" height="13" rx="2"/><path d="M8 21h8M12 17v4'
                'M9 10.5a4.3 4.3 0 0 1 6 0M12 13.5h.01"/>',
    "remote-control": '<rect x="7" y="2.5" width="10" height="19" rx="2.5"/><circle cx="12" cy="8" r="2"/>'
                      '<path d="M10.5 13h.01M13.5 13h.01M10.5 16.5h.01M13.5 16.5h.01"/>',
    "game-console": '<rect x="2" y="6" width="20" height="12" rx="3.5"/><rect x="7.5" y="8.5" width="9" height="7" rx="1"/>'
                    '<path d="M4.75 12h.01M19.25 10.5h.01M19.25 13.5h.01"/>',
    "vr-headset": '<path d="M3 8.5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3.5l-2-2.5h-3l-2 2.5H5a2 2 0 0 1-2-2z"/>'
                  '<path d="M7.5 10.5h1M15.5 10.5h1"/>',
    "scanner": '<rect x="2.5" y="12" width="19" height="7.5" rx="2"/><path d="M3.5 9.5 19.5 4.5M6 15.75h6M17.5 15.75h.01"/>',
    "power-bank": '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="m12.5 7-3 5h5l-3 5"/>',
    "usb-cable": '<path d="M10 3.5h4V7h-4z"/><rect x="8" y="7" width="8" height="7" rx="1.5"/>'
                 '<path d="M12 14v2.5a4 4 0 0 0 4 4h4"/>',
    "antenna": f'<path d="{arc(12, 7.5, 4, 135, 225)}{arc(12, 7.5, 4, -45, 45)}{arc(12, 7.5, 7.5, 140, 220)}'
               f'{arc(12, 7.5, 7.5, -40, 40)}M9 21l3-11 3 11M12 7.5h.01"/>',
    "walkie-talkie": '<rect x="7" y="7" width="10" height="14.5" rx="2"/><path d="M9.5 7V2.5M10 11h4M10 14.5h4M12 18h.01"/>',
    "fax": '<rect x="2.5" y="9" width="19" height="11" rx="2"/><path d="M7 9V3.5h8l2 2V9"/>'
           '<rect x="5.5" y="12" width="4" height="5" rx="1"/><path d="M13.5 13h.01M17 13h.01M13.5 16.5h.01M17 16.5h.01"/>',
    "smart-home": '<path d="M4 10 12 3.5l8 6.5v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1z"/>'
                  '<path d="M8.5 13.5a5 5 0 0 1 7 0M12 17h.01"/>',
    "dual-monitor": '<path d="M7.5 7.5v-3A1.5 1.5 0 0 1 9 3h11a1.5 1.5 0 0 1 1.5 1.5V12a1.5 1.5 0 0 1-1.5 1.5h-4.5"/>'
                    '<rect x="2.5" y="7.5" width="13" height="10" rx="1.5"/><path d="M9 17.5V21M6.5 21h5"/>',
    "cctv": '<rect x="3" y="4.5" width="13" height="6.5" rx="1.5"/><path d="m16 6.5 4.5-1.5v6.5L16 10M9.5 11v4.5H4.5M4.5 13v7"/>',
    "joystick": '<rect x="4" y="16" width="16" height="5" rx="1.5"/><circle cx="12" cy="6" r="3"/><path d="M12 9v7M17 13v3"/>',
    "ethernet": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 7h10v7h-2v2.5H9V14H7z"/>',
    "smart-speaker": '<ellipse cx="12" cy="5.5" rx="6" ry="2.5"/><path d="M6 5.5v13c0 1.4 2.7 2.5 6 2.5s6-1.1 6-2.5v-13'
                     'M10 12h.01M14 12h.01M12 15h.01"/>',
    "wireless-charger": '<ellipse cx="12" cy="18.5" rx="9" ry="2.5"/><path d="m13 3-3.5 5h5L11 13"/>',
    "devices": '<path d="M12 15.5H5.5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v1M2 19h10"/>'
               '<rect x="14.5" y="9.5" width="7" height="11.5" rx="1.5"/>',
    "wifi-low": '<path d="M8.5 16a5 5 0 0 1 7 0M12 19.5h.01"/>',
    "wifi-medium": '<path d="M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0M12 19.5h.01"/>',
    "retro-tv": '<rect x="2.5" y="6.5" width="19" height="14" rx="2"/><rect x="5.5" y="9.5" width="9.5" height="8" rx="1.5"/><path d="m8 2.5 4 4 4-4M18.5 11h.01M18.5 15h.01"/>',
    "satellite": rot(-45, '<rect x="9.5" y="8.5" width="5" height="7" rx="1"/><rect x="2" y="9" width="5" height="6" rx="1"/><rect x="17" y="9" width="5" height="6" rx="1"/><path d="M7 12h2.5M14.5 12H17M12 15.5V19"/>'),
}

CODE = {
    "terminal": '<rect x="2.5" y="4" width="19" height="16" rx="2"/><path d="m6.5 9 3 3-3 3M12 15.5h5"/>',
    "api": '<path d="M10 7.5v9H8.5a4.5 4.5 0 0 1 0-9zM4 12H2.5M14 7.5v9h1.5a4.5 4.5 0 0 0 0-9zM20 12h1.5'
           'M14 10h-1.5M14 14h-1.5"/>',
    "cloud-server": '<path d="M8 10a3 3 0 0 1-.4-6 4.5 4.5 0 0 1 8.7 0A3 3 0 0 1 16 10z"/>'
                    '<rect x="4" y="13.5" width="16" height="7" rx="2"/><path d="M7.5 17h.01M12 10v3.5"/>',
    "git-branch": '<circle cx="6" cy="5.5" r="2.2"/><circle cx="6" cy="18.5" r="2.2"/><circle cx="18" cy="7" r="2.2"/>'
                  '<path d="M6 7.7v8.6M18 9.2v.8a5 5 0 0 1-5 5H6"/>',
    "git-merge": '<circle cx="6" cy="5.5" r="2.2"/><circle cx="6" cy="18.5" r="2.2"/><circle cx="18" cy="12" r="2.2"/>'
                 '<path d="M6 7.7v8.6M6 7.7c0 2.8 2.2 4.3 5 4.3h4.8"/>',
    "git-commit": '<circle cx="12" cy="12" r="3.5"/><path d="M2.5 12h6M15.5 12h6"/>',
    "git-pull-request": '<circle cx="6" cy="5.5" r="2.2"/><circle cx="6" cy="18.5" r="2.2"/><circle cx="18" cy="18.5" r="2.2"/>'
                        '<path d="M6 7.7v8.6M18 16.3V9.5a3 3 0 0 0-3-3h-4.5M13 4l-2.5 2.5L13 9"/>',
    "git-fork": '<circle cx="6" cy="5" r="2.2"/><circle cx="18" cy="5" r="2.2"/><circle cx="12" cy="19" r="2.2"/>'
                '<path d="M6 7.2v1.3a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V7.2M12 11.5v5.3"/>',
    "git-compare": '<circle cx="6" cy="6" r="2.2"/><circle cx="18" cy="18" r="2.2"/>'
                   '<path d="M18 15.8V9a3 3 0 0 0-3-3h-3.5M14 3.5 11.5 6 14 8.5M6 8.2V15a3 3 0 0 0 3 3h3.5'
                   'M10 15.5l2.5 2.5-2.5 2.5"/>',
    "repository": '<path d="M5 18.5V5a2 2 0 0 1 2-2h12v14.5H7a2 2 0 0 0 0 4h2.5M13.5 19.5V22l1.75-1.2L17 22v-2.5"/>',
    "deploy": rot(45, '<path d="M12 3c2.5 1.7 3.5 4.5 3.5 7.5V15h-7v-4.5C8.5 7.5 9.5 4.7 12 3z"/>'
                      '<path d="M8.5 12 6.5 14v3l2-1.5M15.5 12l2 2v3l-2-1.5"/><circle cx="12" cy="9" r="1.5"/>')
              + '<path d="M3.5 15.5 6 13M5 20l3.5-3.5M8.5 20.5 11 18"/>',
    "container": '<rect x="2.5" y="6" width="19" height="12" rx="1.5"/><path d="M7 9.5v5M10.5 9.5v5M14 9.5v5M17.5 9.5v5"/>',
    "webhook": '<circle cx="12" cy="5.5" r="2.5"/><circle cx="5.5" cy="17.5" r="2.5"/><circle cx="18.5" cy="17.5" r="2.5"/>'
               '<path d="M8 17.5h8M10.7 7.8 6.8 15.2M13.3 7.8l3.9 7.4"/>',
    "function": '<path d="M14.5 6H14a2 2 0 0 0-2 2v8a2 2 0 0 1-2 2h-.5M9.5 10.5H14M6 4.5c-3 3.5-3 11.5 0 15M18 4.5c3 3.5 3 11.5 0 15"/>',
    "variable": '<path d="M7 4c-2.5 2-3.5 5-3.5 8s1 6 3.5 8M17 4c2.5 2 3.5 5 3.5 8s-1 6-3.5 8M9 9l6 6M15 9l-6 6"/>',
    "curly-braces": '<path d="M8 3.5H7a2 2 0 0 0-2 2v4a2.5 2.5 0 0 1-2 2.5 2.5 2.5 0 0 1 2 2.5v4a2 2 0 0 0 2 2h1'
                    'M16 3.5h1a2 2 0 0 1 2 2v4a2.5 2.5 0 0 0 2 2.5 2.5 2.5 0 0 0-2 2.5v4a2 2 0 0 1-2 2h-1"/>',
    "brackets": '<path d="M8.5 3.5H5v17h3.5M15.5 3.5H19v17h-3.5"/>',
    "regex": '<path d="M17 3v7M14 4.75l6 3.5M20 4.75l-6 3.5"/><rect x="4" y="15" width="5" height="5" rx="1"/>',
    "plugin": '<path d="M4 7a1 1 0 0 1 1-1h3.5a2.5 2.5 0 0 1 5 0H17a1 1 0 0 1 1 1v3.5a2.5 2.5 0 0 1 0 5V19a1 1 0 0 1-1 1H5'
              'a1 1 0 0 1-1-1v-3.5a2.5 2.5 0 0 0 0-5z"/>',
    "firewall": '<rect x="3" y="11" width="18" height="10" rx="1"/><path d="M3 16h18M9 11v5M15 11v5M12 16v5'
                'M12 2.5c1.8 1.6 2.8 3 2.8 4.6a2.8 2.8 0 0 1-5.6 0c0-.8.3-1.5.8-2 .4.7.9 1 1.6 1-.3-1.3 0-2.5.4-3.6z"/>',
    "shield-code": f'<path d="{SHIELD}"/><path d="m10 9.5-2.5 2.5 2.5 2.5M14 9.5l2.5 2.5-2.5 2.5"/>',
    "sitemap": '<rect x="9.5" y="3" width="5" height="4.5" rx="1"/><rect x="2.5" y="16.5" width="5" height="4.5" rx="1"/>'
               '<rect x="9.5" y="16.5" width="5" height="4.5" rx="1"/><rect x="16.5" y="16.5" width="5" height="4.5" rx="1"/>'
               '<path d="M12 7.5v9M5 16.5V12h14v4.5"/>',
    "network-nodes": '<circle cx="12" cy="12" r="2.5"/><circle cx="5" cy="5" r="2"/><circle cx="19" cy="5" r="2"/>'
                     '<circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/>'
                     '<path d="m10.2 10.2-3.8-3.8M13.8 10.2l3.8-3.8M10.2 13.8l-3.8 3.8M13.8 13.8l3.8 3.8"/>',
    "load-balancer": '<rect x="6" y="2.5" width="12" height="5" rx="1.5"/><circle cx="5" cy="18.5" r="2.2"/>'
                     '<circle cx="12" cy="18.5" r="2.2"/><circle cx="19" cy="18.5" r="2.2"/>'
                     '<path d="M12 7.5v8.8M10 7.5l-4.2 8.9M14 7.5l4.2 8.9"/>',
    "cache": '<ellipse cx="12" cy="5.5" rx="7.5" ry="2.5"/><path d="M4.5 5.5v13c0 1.4 3.4 2.5 7.5 2.5s7.5-1.1 7.5-2.5v-13'
             'm-6 4.5-3 4h3.5l-3 4"/>',
    "cron": f'<circle cx="12" cy="12" r="5"/><path d="M12 9.5V12l1.5 1"/>'
            f'<path d="{arc(12, 12, 9, -160, -40)}{head(*pt(12, 12, 9, -40), 50)}'
            f'{arc(12, 12, 9, 20, 140)}{head(*pt(12, 12, 9, 140), 230)}"/>',
    "code-square": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="m10 9-3 3 3 3M14 9l3 3-3 3"/>',
    "flowchart": '<rect x="8" y="2.5" width="8" height="4" rx="1"/><path d="M12 9l3 3-3 3-3-3z"/>'
                 '<rect x="8" y="17.5" width="8" height="4" rx="1"/><path d="M12 6.5V9M12 15v2.5M15 12h3.5a1 1 0 0 1 1 1v6.5H16"/>',
    "robot": '<rect x="4" y="8" width="16" height="12" rx="3"/><path d="M12 8V5.5M12 3.5h.01M9 13h.01M15 13h.01'
             'M10 16.5h4M2 12.5v3M22 12.5v3"/>',
    "database-sync": '<ellipse cx="11" cy="5.5" rx="7.5" ry="2.5"/><path d="M3.5 5.5v13c0 1.4 3.4 2.5 7.5 2.5'
                     'M18.5 5.5v6M3.5 12c0 1.4 3.4 2.5 7.5 2.5"/>' + sync_badge(),
    "cloud-sync": '<path d="M7 18.5a4.5 4.5 0 0 1-.6-9A6 6 0 0 1 18 9a4.75 4.75 0 0 1-.5 9.5"/>'
                  + sync_badge(12, 15, 3.5),
    "laptop-code": '<path d="M4.5 15.5V6a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v9.5M2.5 19h19l-2-3.5h-15z"/><path d="m10 7.5-2 2 2 2M14 7.5l2 2-2 2"/>',
    "server-network": '<rect x="3" y="3" width="18" height="9" rx="2"/><circle cx="12" cy="18.5" r="2"/><path d="M7 7.5h.01M12 12v4.5M3 18.5h7M14 18.5h7"/>',
}

MSG = "M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H9.5L5 20.5V17a2 2 0 0 1-2-2z"
PHONE = ("M8.5 3.5H6a2 2 0 0 0-2 2c0 8 6.5 14.5 14.5 14.5a2 2 0 0 0 2-2v-2.5l-4-1.5-2 2a11 11 0 0 1-5-5l2-2z")
SPK = "M11 5 6.5 9H3.5v6h3l4.5 4z"


def aperture():
    d = ""
    for i in range(6):
        a = math.radians(60 * i + 15)
        b = math.radians(60 * (i + 1) + 15)
        vx, vy = 3.6 * math.cos(a), 3.6 * math.sin(a)
        dx, dy = 3.6 * math.cos(b) - vx, 3.6 * math.sin(b) - vy
        n = math.hypot(dx, dy)
        dx, dy = dx / n, dy / n
        pb = vx * dx + vy * dy
        t = -pb + math.sqrt(pb * pb - (vx * vx + vy * vy - 81))
        d += f"M{f(12 + vx)} {f(12 + vy)}L{f(12 + vx + t * dx)} {f(12 + vy + t * dy)}"
    return f'<circle cx="12" cy="12" r="9"/><path d="{d}"/>'


COMM = {
    "thread": '<rect x="3" y="3" width="13" height="7" rx="2"/><rect x="10" y="14" width="11" height="7" rx="2"/>'
              '<path d="M6.5 10v4.5a3 3 0 0 0 3 3h.5"/>',
    "message-question": f'<path d="{MSG}"/><path d="M10 8.5a2 2 0 1 1 2.8 1.8c-.5.3-.8.7-.8 1.2M12 14h.01"/>',
    "message-edit": '<path d="M21 9.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2v3.5L9.5 17H11"/>'
                    '<path d="m14 21 .8-3.3 5-5a1.6 1.6 0 0 1 2.3 2.3l-5 5z"/>',
    "message-reply": f'<path d="{MSG}"/><path d="M10.5 7.5 7.5 10.5l3 3M7.5 10.5h6a3 3 0 0 1 3 3"/>',
    "voice-message": f'<path d="{MSG}"/><path d="M8.5 9v3M12 7.5v6M15.5 9v3"/>',
    "outbox": '<path d="M3 13.5V18a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4.5h-5l-1.5 2.5h-5L8 13.5zM12 11V3M8.5 6.5 12 3l3.5 3.5"/>',
    "conference": '<rect x="2.5" y="3" width="19" height="13.5" rx="2"/><circle cx="8.5" cy="8.5" r="1.8"/>'
                  '<circle cx="15.5" cy="8.5" r="1.8"/><path d="M5.5 13.5a3 3 0 0 1 6 0M12.5 13.5a3 3 0 0 1 6 0M12 16.5V20M8.5 20.5h7"/>',
    "signal-low": '<path d="M4 20v-2M9 20v-6M14 20h.01M19 20h.01"/>',
    "signal-medium": '<path d="M4 20v-2M9 20v-6M14 20V10M19 20h.01"/>',
    "newsletter": '<path d="M6 12V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v8M9 6.5h6M9 9.5h4"/>'
                  '<path d="M3 10v9a1.5 1.5 0 0 0 1.5 1.5h15A1.5 1.5 0 0 0 21 19v-9M3 10l9 6 9-6"/>',
    "send-later": '<path d="M16.5 3.5 3 8.5l6.5 2.5 2.5 6.5zM16.5 3.5 9.5 11"/><circle cx="18" cy="18" r="3.5"/>'
                  '<path d="M18 16.5V18l1 .8"/>',
    "double-check": '<path d="m2 12.5 4.5 4.5L15 8.5M12.5 16l1 1 8.5-8.5"/>',
    "phone-incoming": f'<path d="{PHONE}"/><path d="M20.5 3.5 15 9M15 4.5V9h4.5"/>',
    "phone-outgoing": f'<path d="{PHONE}"/><path d="M15 9l5.5-5.5M16 3.5h4.5V8"/>',
    "phone-missed": f'<path d="{PHONE}"/><path d="m14 4 3.5 3.5L21 4M18.5 4H21v2.5"/>',
    "address-book": '<rect x="5" y="2.5" width="14" height="19" rx="2"/><circle cx="12" cy="9.5" r="2.5"/>'
                    '<path d="M8.5 16.5a3.5 3.5 0 0 1 7 0M3 7h2M3 12h2M3 17h2M19 6h1.5M19 10.5h1.5"/>',
    "phone-vibrate": '<rect x="8" y="3" width="8" height="18" rx="2"/><path d="M4.5 8v8M19.5 8v8M2 10v4M22 10v4"/>',
    "message-code": f'<path d="{MSG}"/><path d="m10 8.5-2 2 2 2M14 8.5l2 2-2 2"/>',
    "screen-share": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M8.5 21h7M12 16.5V21M12 13V7.5M9.5 10 12 7.5l2.5 2.5"/>',
    "phone-hang-up": '<path d="M3 14.5V13c0-2.5 4-4.5 9-4.5s9 2 9 4.5v1.5a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1v-2a12 12 0 0 0-8 0v2a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>',
    "message-image": f'<path d="{MSG}"/><path d="m7 13.5 3-3 3 3M15 9h.01"/>',
}

MEDIA = {
    "film-reel": '<circle cx="11.5" cy="11.5" r="8.5"/><circle cx="8.3" cy="8.3" r="1.5"/><circle cx="14.7" cy="8.3" r="1.5"/>'
                 '<circle cx="8.3" cy="14.7" r="1.5"/><circle cx="14.7" cy="14.7" r="1.5"/><path d="M11.5 20H21M11.5 11.5h.01"/>',
    "movie-camera": '<circle cx="6" cy="6" r="2.5"/><circle cx="12.5" cy="6" r="2.5"/><rect x="2.5" y="10.5" width="13" height="9" rx="2"/>'
                    '<path d="m15.5 13.5 6-2.5v8l-6-2.5"/>',
    "studio-microphone": '<rect x="8.5" y="2.5" width="7" height="11" rx="3.5"/><path d="M8.5 8h7M12 13.5V19M7.5 21.5a4.5 2.5 0 0 1 9 0z"/>',
    "repeat-one": '<path d="M17 2.5 20.5 6 17 9.5M3.5 11V9.5A3.5 3.5 0 0 1 7 6h13.5M7 21.5 3.5 18 7 14.5M20.5 13v1.5A3.5 3.5 0 0 1 17 18H3.5'
                  'M11 11l1.5-1v4"/>',
    "volume-plus": f'<path d="{SPK}M15.5 12h6M18.5 9v6"/>',
    "volume-minus": f'<path d="{SPK}M15.5 12h6"/>',
    "equalizer": '<path d="M4 20v-5M8 20V6M12 20v-8M16 20V4M20 20v-10"/>',
    "waveform": '<path d="M3 10.5v3M7 7v10M11 4v16M15 8v8M19 10v4"/>',
    "podcast": f'<circle cx="12" cy="10" r="2.5"/><path d="{arc(12, 10, 6, 135, 405)}{arc(12, 10, 9.5, 140, 400)}M12 15v6.5"/>',
    "turntable": '<rect x="2.5" y="3" width="19" height="18" rx="2"/><circle cx="10" cy="12" r="5"/>'
                 '<path d="M10 12h.01M18 6.5v7.5l-3 3"/>',
    "cassette": '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><circle cx="16" cy="11" r="2"/>'
                '<path d="M10 11h4M6 19l1.5-3.5h9L18 19"/>',
    "live": f'<circle cx="12" cy="12" r="2" fill="currentColor"/>'
            f'<path d="{arc(12, 12, 5.5, 135, 225)}{arc(12, 12, 5.5, -45, 45)}{arc(12, 12, 9.5, 140, 220)}{arc(12, 12, 9.5, -40, 40)}"/>',
    "subtitles": '<rect x="2.5" y="4.5" width="19" height="15" rx="2"/><path d="M6.5 12.5h4M14 12.5h3.5M6.5 16h7M17 16h.5"/>',
    "picture-in-picture": '<rect x="2.5" y="4" width="19" height="16" rx="2"/><rect x="12" y="11.5" width="6.5" height="5.5" rx="1"/>',
    "gallery": '<path d="M7 3.5h12a2 2 0 0 1 2 2v11"/><rect x="3" y="7" width="14.5" height="13.5" rx="2"/>'
               '<path d="m3 17.5 4-4 5.5 5.5M12.5 11h.01"/>',
    "crop": '<path d="M6 2.5V16a2 2 0 0 0 2 2h13.5M2.5 6H16a2 2 0 0 1 2 2v13.5"/>',
    "brightness": '<circle cx="12" cy="12" r="4"/><path d="M12 3.5h.01M12 20.5h.01M3.5 12h.01M20.5 12h.01'
                  'M6 6h.01M18 6h.01M6 18h.01M18 18h.01"/>',
    "layers": '<path d="M12 2.5l9 5-9 5-9-5zM3 12l9 5 9-5M3 16.5l9 5 9-5"/>',
    "paintbrush": '<path d="M20.5 3.5c-2.5 1-7 5.5-8.5 8l1.5 1.5c2.5-1.5 7-6 8-8.5z"/>'
                  '<path d="M10.5 13.5c-2 0-3.5 1.5-3.5 3.5 0 1.5-1 2.5-3 3 3 1.5 8 1 8.5-3.5z"/>',
    "pen-tool": '<path d="M12 3 7 12l2 5h6l2-5zM12 3v6.5M9 17v3.5h6V17"/><circle cx="12" cy="11" r="1.5"/>',
    "swatches": '<path d="M3.5 3h6v15.5a3 3 0 0 1-6 0zM9.5 8l3.5-3.5 4.2 4.2-7.7 7.7M6.5 21.5H19a1.5 1.5 0 0 0 1.5-1.5v-5H14M6.5 18.5h.01"/>',
    "eyedropper": '<path d="M19.5 4.5a2.1 2.1 0 0 0-3 0L14 7l-1-1-1.5 1.5 5 5L18 11l-1-1 2.5-2.5a2.1 2.1 0 0 0 0-3z'
                  'M13 9l-7.5 7.5L5 19l2.5-.5L15 11"/>',
    "aperture": aperture(),
    "music-note": '<circle cx="8" cy="17.5" r="3"/><path d="M11 17.5v-14l6.5 3.5"/>',
    "replay": f'<path d="{arc(12, 12, 8.5, -200, 90)}{head(*pt(12, 12, 8.5, -200), -110)}M10.5 9.5v5l4-2.5z"/>',
    "flip-horizontal": '<path d="M12 3v2.5M12 9v2.5M12 15v2.5M12 21v.01M9 6.5 3 18h6zM15 6.5 21 18h-6z"/>',
    "flip-vertical": rot(90, '<path d="M12 3v2.5M12 9v2.5M12 15v2.5M12 21v.01M9 6.5 3 18h6zM15 6.5 21 18h-6z"/>'),
    "paint-bucket": '<path d="M10.5 4 18 11.5l-7 7a1.5 1.5 0 0 1-2 0L3.5 13a1.5 1.5 0 0 1 0-2zM10.5 4 8 1.5M3.5 11.5H17'
                    'M20.5 15c.8 1.2 1.5 2.3 1.5 3.2a1.5 1.5 0 0 1-3 0c0-.9.7-2 1.5-3.2z"/>',
    "slideshow": '<rect x="2.5" y="3" width="19" height="14" rx="2"/><path d="M10.5 7.5v5l4-2.5zM9 20.5h.01M12 20.5h.01M15 20.5h.01"/>',
    "focus": '<path d="M3.5 8V5.5a2 2 0 0 1 2-2H8M16 3.5h2.5a2 2 0 0 1 2 2V8M20.5 16v2.5a2 2 0 0 1-2 2H16M8 20.5H5.5a2 2 0 0 1-2-2V16"/>'
             '<circle cx="12" cy="12" r="3.5"/>',
    "screen-record": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M8.5 21h7M12 16.5V21"/><circle cx="12" cy="10" r="3.5"/><circle cx="12" cy="10" r="1.2" fill="currentColor"/>',
    "bezier-curve": '<rect x="2.5" y="16.5" width="5" height="5" rx="1"/><rect x="16.5" y="2.5" width="5" height="5" rx="1"/><path d="M5 16.5C5 10 9.5 5 16.5 5"/>',
    "volume": '<path d="M16 5l-4.5 4h-3v6h3l4.5 4z"/>',
    "video-player": '<rect x="2.5" y="4" width="19" height="16" rx="2"/><path d="M10.5 7.5v5l4-2.5zM6 16.5h12"/>',
}

FILE_FULL = "M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5"
FOLDER_FULL = "M3 7a2 2 0 0 1 2-2h4l2 2.5h8a2 2 0 0 1 2 2V18a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"


def gear_badge(cx=17.5, cy=17.5):
    d = ""
    for i in range(6):
        x1, y1 = pt(cx, cy, 2, 60 * i + 30)
        x2, y2 = pt(cx, cy, 4, 60 * i + 30)
        d += f"M{f(x1)} {f(y1)}L{f(x2)} {f(y2)}"
    return f'<circle cx="{f(cx)}" cy="{f(cy)}" r="2"/><path d="{d}"/>'


USER_BADGE = '<circle cx="17.5" cy="15" r="2.2"/><path d="M13.5 21.5a4 4 0 0 1 8 0"/>'
CLOUD_BADGE = '<path d="M14.5 21.5a2.5 2.5 0 0 1-.2-5 3.2 3.2 0 0 1 6 .3 2.4 2.4 0 0 1-.3 4.7z"/>'


def star_pts(cx, cy, ro, ri):
    pts = []
    for i in range(10):
        r = ro if i % 2 == 0 else ri
        pts.append(pt(cx, cy, r, -90 + i * 36))
    return pts


def star_half():
    p = star_pts(12, 12.6, 9.5, 4.2)
    seq = [p[5], p[6], p[7], p[8], p[9], p[0]]
    left = "M" + "L".join(f"{f(x)} {f(y)}" for x, y in seq) + "z"
    right = "M" + "L".join(f"{f(x)} {f(y)}" for x, y in [p[0], p[1], p[2], p[3], p[4], p[5]])
    return f'<path d="{left}" fill="currentColor"/><path d="{right}"/>'


def radar():
    outer = [pt(12, 12.5, 9, -90 + 72 * i) for i in range(5)]
    inner = [pt(12, 12.5, r, -90 + 72 * i) for i, r in enumerate((6, 4, 6.5, 3, 4.5))]
    o = "M" + "L".join(f"{f(x)} {f(y)}" for x, y in outer) + "z"
    n = "M" + "L".join(f"{f(x)} {f(y)}" for x, y in inner) + "z"
    return f'<path d="{o}"/><path d="{n}"/>'


FILES = {
    "file-edit": f'<path d="{FILE_OPEN}"/><path d="m13 21.5.7-3 5-5a1.6 1.6 0 0 1 2.3 2.3l-5 5z"/>',
    "file-settings": f'<path d="{FILE_OPEN}"/>' + gear_badge(),
    "file-chart": f'<path d="{FILE_FULL}"/><path d="M9 17.5v-3M12 17.5v-6M15 17.5v-2"/>',
    "file-user": f'<path d="{FILE_OPEN}"/>' + USER_BADGE,
    "file-json": f'<path d="{FILE_FULL}"/><path d="M10 10.5h-.5a1 1 0 0 0-1 1V13l-1 1 1 1v1.5a1 1 0 0 0 1 1h.5'
                 'M14 10.5h.5a1 1 0 0 1 1 1V13l1 1-1 1v1.5a1 1 0 0 1-1 1H14"/>',
    "file-diff": f'<path d="{FILE_FULL}"/><path d="M12 9.5v5M9.5 12h5M9.5 17h5"/>',
    "file-question": f'<path d="{FILE_FULL}"/><path d="M10 12a2 2 0 1 1 2.8 1.8c-.5.3-.8.7-.8 1.2M12 18h.01"/>',
    "file-signature": f'<path d="{FILE_FULL}"/><path d="M8 17.5c1.5-2 2.5-4 3.5-4s-.5 3.5.5 3.5 1.5-1.5 2.5-1.5.8 1 1.5 1"/>',
    "file-cloud": f'<path d="{FILE_OPEN}"/>' + CLOUD_BADGE,
    "file-log": f'<path d="{FILE_FULL}"/><path d="M8.5 13h.01M11.5 13h4M8.5 16.5h.01M11.5 16.5h4"/>',
    "file-terminal": f'<path d="{FILE_FULL}"/><path d="m8.5 12 2.5 2-2.5 2M13 17h3"/>',
    "folder-tree": '<path d="M4 3v12.5a2.5 2.5 0 0 0 2.5 2.5H11M4 8h7"/>'
                   '<path d="M11 6a1 1 0 0 1 1-1h3l1.5 1.5H20a1 1 0 0 1 1 1V10a1 1 0 0 1-1 1h-8a1 1 0 0 1-1-1z'
                   'M11 16a1 1 0 0 1 1-1h3l1.5 1.5H20a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1h-8a1 1 0 0 1-1-1z"/>',
    "folder-code": f'<path d="{FOLDER_FULL}"/><path d="m10 11-2 2 2 2M14 11l2 2-2 2"/>',
    "folder-settings": f'<path d="{FOLDER_OPEN}"/>' + gear_badge(),
    "folder-user": f'<path d="{FOLDER_OPEN}"/>' + USER_BADGE,
    "folder-cloud": f'<path d="{FOLDER_OPEN}"/>' + CLOUD_BADGE,
    "folder-sync": f'<path d="{FOLDER_OPEN}"/>' + sync_badge(),
}

UI = {
    "toast-message": '<rect x="2.5" y="3.5" width="19" height="17" rx="2"/><rect x="5.5" y="13" width="13" height="4.5" rx="1.5"/>',
    "modal": '<rect x="2.5" y="3.5" width="19" height="17" rx="2"/><rect x="6" y="7.5" width="12" height="9" rx="1.5"/>'
             '<path d="M6 11h12"/>',
    "slider": '<path d="M3 12h3M12 12h9"/><circle cx="9" cy="12" r="3"/>',
    "radio-button": '<circle cx="7.5" cy="12" r="4.5"/><circle cx="7.5" cy="12" r="1.5" fill="currentColor"/><path d="M15 12h6"/>',
    "checkbox": '<rect x="2.5" y="7" width="10" height="10" rx="2"/><path d="m5.5 12 1.5 1.5 3-3M16 12h5.5"/>',
    "dropdown": '<rect x="2.5" y="7" width="19" height="10" rx="2"/><path d="M6 12h5M15 11l2 2 2-2"/>',
    "tabs": '<path d="M2.5 5.5A1.5 1.5 0 0 1 4 4h5.5A1.5 1.5 0 0 1 11 5.5v3h9a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H4A1.5 1.5 0 0 1 2.5 19z'
            'M14 8.5v-3A1.5 1.5 0 0 1 15.5 4H20a1.5 1.5 0 0 1 1.5 1.5v3"/>',
    "breadcrumb": '<path d="M2.5 8h5l3 4-3 4h-5zM11 8h2.5l3 4-3 4H11l3-4zM18 8h1l3 4-3 4h-1l3-4z"/>',
    "pagination": '<path d="m6 9-3 3 3 3M18 9l3 3-3 3M9 12h.01M12 12h.01M15 12h.01"/>',
    "spinner": f'<path d="{arc(12, 12, 8.5, -90, 180)}"/>',
    "skeleton": '<circle cx="6.5" cy="7" r="3"/><path d="M12.5 5.5h8M12.5 9h5M3.5 14.5h17M3.5 19h12"/>',
    "notification": '<path d="M11.5 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5.5"/><circle cx="18" cy="6" r="2.5"/>',
    "universal-access": '<circle cx="12" cy="12" r="9"/><path d="M12 7.5h.01M7.5 10l4.5 1 4.5-1M12 11v3l-2.5 3.5M12 14l2.5 3.5"/>',
    "command": '<path d="M9 9V6.5A2.5 2.5 0 1 0 6.5 9h11A2.5 2.5 0 1 0 15 6.5v11a2.5 2.5 0 1 0 2.5-2.5h-11A2.5 2.5 0 1 0 9 17.5z"/>',
    "keyboard-shortcut": '<rect x="2" y="7.5" width="7.5" height="9" rx="2"/><rect x="14.5" y="7.5" width="7.5" height="9" rx="2"/>'
                         '<path d="M12 10.5v3M10.5 12h3"/>',
    "dark-mode": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M8.5 21h7M12 16.5V21'
                 'M13.5 6.5a3.5 3.5 0 1 0 2.5 5 3 3 0 0 1-2.5-5z"/>',
    "text-field": '<rect x="2.5" y="7" width="19" height="10" rx="2"/><path d="M7 9.5v5"/>',
    "button": '<rect x="2.5" y="7.5" width="19" height="9" rx="4.5"/><path d="M8.5 12h7"/>',
    "form": '<rect x="3" y="3" width="18" height="5" rx="1.5"/><rect x="3" y="11" width="18" height="5" rx="1.5"/>'
            '<path d="M14 20.5h7"/>',
    "progress-bar": '<rect x="2" y="8.5" width="20" height="7" rx="3.5"/><path d="M5.5 12h7"/>',
    "image-carousel": '<rect x="6" y="4" width="12" height="16" rx="1.5"/><path d="M2.5 7v10M21.5 7v10"/>',
    "tooltip": '<path d="M5 3.5h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-5l-2 3-2-3H5a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2zM7.5 9.5h9"/>',
    "cursor-click": '<path d="m9.5 9.5 11 4.5-5 1.5-1.5 5zM9 2.5V5M4 4l1.8 1.8M2.5 9H5"/>',
    "hand-pointer": '<path d="M10 12V4.5a1.5 1.5 0 0 1 3 0V11l4.2.8a2 2 0 0 1 1.6 2.3L18 19.5a2 2 0 0 1-2 1.5h-4.5a2 2 0 0 1-1.6-.8l-3.6-4.6'
                    'a1.5 1.5 0 0 1 2.3-1.9z"/>',
    "unlock": '<rect x="4.5" y="10.5" width="15" height="10.5" rx="2"/><path d="M8 10.5V7a4 4 0 0 1 7.8-1.3M12 15v2"/>',
    "password": '<rect x="2" y="7" width="20" height="10" rx="2"/><path d="M6.5 12h.01M10.5 12h.01M14.5 12h.01M18 9.5v5"/>',
    "paste": '<path d="M16 7V5.5A1.5 1.5 0 0 0 14.5 4h-9A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H9"/>'
             '<rect x="7" y="2.5" width="6" height="3" rx="1"/><rect x="11.5" y="10" width="9" height="11.5" rx="1.5"/>',
    "widgets": '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/>'
               '<rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/><path d="M17 2.5 21.5 7 17 11.5 12.5 7z"/>',
    "apps": ''.join(f'<rect x="{x}" y="{y}" width="4" height="4" rx="1"/>' for y in (3, 10, 17) for x in (3, 10, 17)),
    "resize": '<path d="M20 4 4 20M20 10.5 10.5 20M20 16.5 16.5 20"/>',
    "sync": f'<path d="{arc(12, 12, 8, -165, -20)}{head(*pt(12, 12, 8, -20), 70)}{arc(12, 12, 8, 15, 160)}{head(*pt(12, 12, 8, 160), 250)}"/>',
    "star-half": star_half(),
    "sliders": '<path d="M6 3v5M6 12v9M12 3v10M12 17v4M18 3v2M18 9v12"/><circle cx="6" cy="10" r="2"/>'
               '<circle cx="12" cy="15" r="2"/><circle cx="18" cy="7" r="2"/>',
    "infinity": '<path d="M12 12c-2-2.7-3.6-4-5.5-4a4 4 0 0 0 0 8c1.9 0 3.5-1.3 5.5-4s3.6-4 5.5-4a4 4 0 0 1 0 8c-1.9 0-3.5-1.3-5.5-4z"/>',
    "light-mode": '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M8.5 21h7M12 16.5V21M12 5.5h.01M12 14.5h.01M7.5 10h.01M16.5 10h.01"/><circle cx="12" cy="10" r="2.2"/>',
    "search-bar": '<rect x="2" y="7" width="20" height="10" rx="5"/><circle cx="7.5" cy="11.5" r="2"/><path d="m9 13 1.5 1.5M13.5 12H18"/>',
    "stepper": '<rect x="2" y="7" width="20" height="10" rx="2"/><path d="M5.5 12h3M15.5 12h3M17 10.5v3"/>',
}

LAYOUT2 = {
    "masonry": '<rect x="2.5" y="3" width="5" height="8" rx="1"/><rect x="2.5" y="14" width="5" height="7" rx="1"/>'
               '<rect x="9.5" y="3" width="5" height="5" rx="1"/><rect x="9.5" y="11" width="5" height="10" rx="1"/>'
               '<rect x="16.5" y="3" width="5" height="11" rx="1"/><rect x="16.5" y="17" width="5" height="4" rx="1"/>',
    "hero-section": '<rect x="2.5" y="3.5" width="19" height="17" rx="2"/><path d="M2.5 13.5h19M7 7.5h10M9 10.5h6M6.5 17h4M13.5 17h4"/>',
    "cards": '<rect x="2.5" y="5" width="5" height="14" rx="1"/><rect x="9.5" y="5" width="5" height="14" rx="1"/>'
             '<rect x="16.5" y="5" width="5" height="14" rx="1"/>',
    "padding": '<rect x="3" y="3" width="18" height="18" rx="2"/><rect x="8" y="8" width="8" height="8" rx="1"/>',
    "margin": '<rect x="7.5" y="7.5" width="9" height="9" rx="1"/><path d="M3 6V3h3M18 3h3v3M21 18v3h-3M6 21H3v-3"/>',
    "spacer": '<path d="M4 3.5h16M4 20.5h16M12 7v10M9.5 9.5 12 7l2.5 2.5M9.5 14.5 12 17l2.5-2.5"/>',
    "divider": '<rect x="4" y="3" width="16" height="5" rx="1.5"/><path d="M3 12h18"/><rect x="4" y="16" width="16" height="5" rx="1.5"/>',
    "distribute-horizontal": '<path d="M3.5 3v18M20.5 3v18"/><rect x="9" y="6" width="6" height="12" rx="1"/>',
    "distribute-vertical": '<path d="M3 3.5h18M3 20.5h18"/><rect x="6" y="9" width="12" height="6" rx="1"/>',
    "aspect-ratio": '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M6.5 11V8.5H9M17.5 13v2.5H15"/>',
    "columns-4": '<rect x="3.5" y="3.5" width="17" height="17" rx="2"/><path d="M7.75 3.5v17M12 3.5v17M16.25 3.5v17"/>',
    "layout-sidebar": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 8h18M9 8v13"/>',
    "bring-to-front": '<rect x="6.5" y="6.5" width="11" height="11" rx="1.5"/><path d="M3 9V4.5A1.5 1.5 0 0 1 4.5 3H9'
                      'M21 15v4.5a1.5 1.5 0 0 1-1.5 1.5H15"/>',
    "table": '<rect x="3" y="3.5" width="18" height="17" rx="2"/><path d="M3 9h18M3 14.75h18M9.5 9v11.5"/>',
}

AXIS = "M3.5 3.5V18a2.5 2.5 0 0 0 2.5 2.5h14.5"
CHARTS2 = {
    "chart-funnel": '<path d="M3 5h18M6 10h12M9 15h6M11 20h2"/>',
    "timeline": '<circle cx="6" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="18" cy="12" r="2"/>'
                '<path d="M2.5 12H4M8 12h2M14 12h2M20 12h1.5M6 8.5V5M12 15.5V19M18 8.5V5"/>',
    "chart-radar": radar(),
    "chart-bubble": f'<path d="{AXIS}"/><circle cx="9" cy="14.5" r="2"/><circle cx="15.5" cy="8.5" r="3"/><circle cx="16.5" cy="16" r="1.5"/>',
    "chart-histogram": '<path d="M3 20.5h18M4.5 20.5V14h4v6.5M8.5 20.5V6h4v14.5M12.5 20.5V10h4v10.5M16.5 20.5V15h3.5v5.5"/>',
    "chart-candlestick": '<rect x="4" y="8" width="4" height="8" rx="1"/><rect x="10" y="5" width="4" height="7" rx="1"/>'
                         '<rect x="16" y="10" width="4" height="7" rx="1"/><path d="M6 4v4M6 16v4M12 2.5V5M12 12v4.5M18 6v4M18 17v3.5"/>',
    "chart-stacked": f'<path d="{AXIS}"/><rect x="8" y="10" width="4" height="10.5" rx="1"/><rect x="15" y="5" width="4" height="15.5" rx="1"/>'
                     '<path d="M8 15h4M15 12h4"/>',
    "chart-treemap": '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 3v18M12 11h9M16.5 11v10M3 14h9"/>',
    "chart-radial": f'<path d="{arc(12, 12, 9, -90, 180)}{arc(12, 12, 4.5, -90, 90)}"/>',
    "venn-diagram": '<circle cx="9" cy="12" r="6"/><circle cx="15" cy="12" r="6"/>',
    "chart-waterfall": f'<path d="{AXIS}M8 17v-5M12 12V7.5M16 7.5V11M20 11v4"/>',
    "chart-pyramid": '<path d="M12 3 21 20H3zM7.8 11h8.4M5.4 15.5h13.2"/>',
}

TEXT2 = {
    "text-cursor": '<path d="M9 4h1.5A1.5 1.5 0 0 1 12 5.5v13a1.5 1.5 0 0 1-1.5 1.5H9M15 4h-1.5A1.5 1.5 0 0 0 12 5.5'
                   'M15 20h-1.5a1.5 1.5 0 0 1-1.5-1.5M10 12h4"/>',
    "font": '<path d="M5 20 12 4l7 16M7.5 14.5h9"/>',
    "text-color": '<path d="M6.5 15.5 12 3.5l5.5 12M8.5 11.5h7M4 20.5h16"/>',
    "text-size": '<path d="M3 6.5V4.5h11v2M8.5 4.5V19M14 11.5V10h7v1.5M17.5 10v9"/>',
    "superscript": '<path d="m4 8 8 11M12 8 4 19M16 5.5a1.75 1.75 0 0 1 3.5 0c0 1.5-3.5 2.5-3.5 4.5h3.5"/>',
    "subscript": '<path d="m4 5 8 11M12 5 4 16M16 15.5a1.75 1.75 0 0 1 3.5 0c0 1.5-3.5 2.5-3.5 4.5h3.5"/>',
    "line-height": '<path d="M10 6h10M10 12h10M10 18h10M5 4v16M3 6.5 5 4l2 2.5M3 17.5 5 20l2-2.5"/>',
    "letter-spacing": '<path d="M7.5 14 12 3.5l4.5 10.5M9 10.5h6M3 19h18M5.5 16.5 3 19l2.5 2.5M18.5 16.5 21 19l-2.5 2.5"/>',
    "spell-check": '<path d="M3 15 7.5 4l4.5 11M4.5 11.5h6M13 17l3 3 5.5-6.5"/>',
    "clear-formatting": '<path d="M4 7V4.5h11V7M9.5 4.5V20M7 20h5M15 14l6 6M21 14l-6 6"/>',
    "text-columns": '<path d="M3 5h7.5M3 9h7.5M3 13h7.5M3 17h5M13.5 5H21M13.5 9H21M13.5 13H21M13.5 17h5"/>',
    "text-search": '<path d="M3 5h18M3 10h7M3 15h5"/><circle cx="16" cy="14.5" r="3.5"/><path d="m18.5 17 2.5 2.5"/>',
    "list-nested": '<path d="M4 5h.01M8 5h12M8 10.5h.01M12 10.5h8M8 16h.01M12 16h8M4 21h.01M8 21h12"/>',
}

SET = {
    "devices": DEVICES,
    "code": CODE,
    "communication": COMM,
    "media": MEDIA,
    "files": FILES,
    "interface": UI,
    "layout": LAYOUT2,
    "charts": CHARTS2,
    "text": TEXT2,
}

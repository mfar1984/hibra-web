# Builds the Partner Locator maps in public/maps from public-domain and open map data:
#   world:  world-atlas countries-50m.json (Natural Earth, public domain; ISC package)
#   states: geoBoundaries ADM1 GeoJSON per country (OpenStreetMap, ODbL: the page credits
#           "© OpenStreetMap contributors")
# Run: php -r 'echo json_encode(require "config/countries.php");' > countries.json, then
#   python -I tools/build-maps.py countries-50m.json countries.json iso2.json MY=MYS-ADM1.geojson
# iso2.json is {code: English name} (PHP intl's region names). Countries keep the names of
# config/countries.php, so they match what partners chose in the portal.
import json, os, sys

world_path, names_path, iso_path, *state_args = sys.argv[1:]
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'public', 'maps')

NAMES = json.load(open(names_path, encoding='utf-8'))
ISO = json.load(open(iso_path, encoding='utf-8'))
CODE = {v: k for k, v in ISO.items()}
CODE.update({'Antigua and Barbuda': 'AG', 'Bonaire, Sint Eustatius and Saba': 'BQ', 'Bosnia and Herzegovina': 'BA', 'Cabo Verde': 'CV', 'Congo': 'CG',
    'Congo, Democratic Republic of the': 'CD', "Côte d'Ivoire": 'CI', 'Heard Island and McDonald Islands': 'HM', 'Holy See': 'VA', 'Hong Kong': 'HK',
    'Korea, North': 'KP', 'Korea, South': 'KR', 'Macao': 'MO', 'Myanmar': 'MM', 'Palestine': 'PS', 'Pitcairn': 'PN', 'Saint Barthélemy': 'BL',
    'Saint Helena, Ascension and Tristan da Cunha': 'SH', 'Saint Kitts and Nevis': 'KN', 'Saint Lucia': 'LC', 'Saint Martin': 'MF',
    'Saint Pierre and Miquelon': 'PM', 'Saint Vincent and the Grenadines': 'VC', 'Sao Tome and Principe': 'ST',
    'South Georgia and the South Sandwich Islands': 'GS', 'Svalbard and Jan Mayen': 'SJ', 'Trinidad and Tobago': 'TT', 'Turks and Caicos Islands': 'TC',
    'United States Minor Outlying Islands': 'UM', 'Viet Nam': 'VN', 'Virgin Islands, British': 'VG', 'Virgin Islands, U.S.': 'VI', 'Wallis and Futuna': 'WF'})
missing = [n for n in NAMES if n not in CODE]
assert not missing, missing

# Map names that differ from config/countries.php; None leaves the shape as plain land.
ATLAS = {'Antigua and Barb.': 'Antigua and Barbuda', 'Bosnia and Herz.': 'Bosnia and Herzegovina', 'Cayman Is.': 'Cayman Islands',
    'Central African Rep.': 'Central African Republic', 'Dem. Rep. Congo': 'Congo, Democratic Republic of the', 'Cook Is.': 'Cook Islands',
    'Dominican Rep.': 'Dominican Republic', 'Eq. Guinea': 'Equatorial Guinea', 'eSwatini': 'Eswatini', 'Falkland Is.': 'Falkland Islands',
    'Faeroe Is.': 'Faroe Islands', 'Fr. Polynesia': 'French Polynesia', 'Fr. S. Antarctic Lands': None, 'Heard I. and McDonald Is.': None,
    'Vatican': 'Holy See', 'North Korea': 'Korea, North', 'South Korea': 'Korea, South', 'Marshall Is.': 'Marshall Islands', 'Macedonia': 'North Macedonia',
    'N. Mariana Is.': 'Northern Mariana Islands', 'Pitcairn Is.': 'Pitcairn', 'St-Barthélemy': 'Saint Barthélemy', 'Saint Helena': 'Saint Helena, Ascension and Tristan da Cunha',
    'St. Kitts and Nevis': 'Saint Kitts and Nevis', 'St-Martin': 'Saint Martin', 'St. Pierre and Miquelon': 'Saint Pierre and Miquelon',
    'St. Vin. and Gren.': 'Saint Vincent and the Grenadines', 'São Tomé and Principe': 'Sao Tome and Principe', 'Solomon Is.': 'Solomon Islands',
    'S. Geo. and the Is.': None, 'S. Sudan': 'South Sudan', 'Turkey': 'Türkiye', 'Turks and Caicos Is.': 'Turks and Caicos Islands',
    'United States of America': 'United States', 'Vietnam': 'Viet Nam', 'British Virgin Is.': 'Virgin Islands, British', 'U.S. Virgin Is.': 'Virgin Islands, U.S.',
    'Wallis and Futuna Is.': 'Wallis and Futuna', 'W. Sahara': 'Western Sahara', 'Åland': 'Åland Islands', 'N. Cyprus': 'Cyprus', 'Somaliland': 'Somalia',
    'Br. Indian Ocean Ter.': 'British Indian Ocean Territory', 'Indian Ocean Ter.': None, 'Ashmore and Cartier Is.': None, 'Siachen Glacier': None,
    'Antarctica': None, 'Kosovo': None, 'Sint Maarten': 'Sint Maarten', 'Curaçao': 'Curaçao'}
# Shorter words in the Country list; the value saved stays the config name.
LABEL = {'Korea, North': 'North Korea', 'Korea, South': 'South Korea', 'Congo, Democratic Republic of the': 'DR Congo',
    'Virgin Islands, British': 'British Virgin Islands', 'Virgin Islands, U.S.': 'US Virgin Islands',
    'Saint Helena, Ascension and Tristan da Cunha': 'Saint Helena', 'Bonaire, Sint Eustatius and Saba': 'Caribbean Netherlands'}

REGIONS = ['North America', 'Latin America', 'Europe', 'Middle East', 'Africa', 'Asia Pacific']
NORTHAM = {'Canada', 'United States', 'Greenland', 'Bermuda', 'Saint Pierre and Miquelon'}
MIDEAST = {'Türkiye', 'Cyprus', 'Israel', 'Palestine', 'Lebanon', 'Syrian Arab Republic', 'Syria', 'Jordan', 'Iraq', 'Iran', 'Iran, Islamic Republic of', 'Kuwait',
    'Saudi Arabia', 'Bahrain', 'Qatar', 'United Arab Emirates', 'Oman', 'Yemen', 'Egypt', 'Pakistan', 'Afghanistan'}
EUROPE = {'Russia', 'Russian Federation', 'Georgia', 'Armenia', 'Azerbaijan'}
AFRICA = {'Mauritius', 'Seychelles', 'Saint Helena, Ascension and Tristan da Cunha', 'Mayotte', 'Réunion', 'Cabo Verde', 'Comoros'}
# Regions and boxes for countries too small for the 1:50m map (they get a pin spot only).
SMALL = {'Gibraltar': [-5.35, 36.14], 'Holy See': [12.45, 41.9], 'Monaco': [7.42, 43.74], 'Tuvalu': [179.2, -8.5], 'Tokelau': [-171.8, -9.2],
    'Martinique': [-61.0, 14.64], 'Guadeloupe': [-61.55, 16.25], 'Réunion': [55.53, -21.11], 'Mayotte': [45.15, -12.82], 'French Guiana': [-53.1, 3.9],
    'Christmas Island': [105.69, -10.45], 'Cocos (Keeling) Islands': [96.87, -12.16], 'Bouvet Island': [3.4, -54.43], 'Svalbard and Jan Mayen': [15.6, 78.2],
    'United States Minor Outlying Islands': [-162.0, 5.9], 'Bonaire, Sint Eustatius and Saba': [-68.26, 12.18], 'Kosovo': [20.9, 42.6], 'French Southern Territories': [69.2, -49.3], 'Heard Island and McDonald Islands': [73.5, -53.1], 'South Georgia and the South Sandwich Islands': [-36.6, -54.4]}

def thin(ring, step):
    res, last = [], None
    for x, y in ring:
        p = (round(x / step) * step, round(y / step) * step)
        if p != last:
            res.append(p); last = p
    if len(res) > 1 and res[0] == res[-1]:
        res.pop()
    return res if len(res) >= 3 else None

def flat(rings, nd):
    return [[round(v, nd) for pt in r for v in pt] for r in rings if r]

# A ring is kept as whole steps from the one before (the first point from 0,0), which
# makes the file about half the size; public/js/locator.js turns them back into degrees.
def pack(rings, step):
    out = []
    for r in rings:
        q = [round(v / step) for v in r]; d = q[:2]
        for i in range(2, len(q)): d.append(q[i] - q[i - 2])
        out.append(d)
    return out

def bounds(rings):
    xs = [r[i] for r in rings for i in range(0, len(r), 2)]; ys = [r[i] for r in rings for i in range(1, len(r), 2)]
    return [min(xs), min(ys), max(xs), max(ys)]

def region(name, rings=None, spot=None):
    if name in NORTHAM: return 'North America'
    if name in MIDEAST: return 'Middle East'
    if name in EUROPE: return 'Europe'
    if name in AFRICA: return 'Africa'
    if rings:
        main = max(rings, key=len); a, b, c, d = bounds([main]); lon, lat = (a + c) / 2, (b + d) / 2
        if c - a > 180 or lon <= -140: return 'Asia Pacific'
    else:
        lon, lat = spot
    if lon < -25: return 'Latin America'
    if lat > 35 and lon < 45: return 'Europe'
    if -26 <= lon < 52 and lat <= 37: return 'Africa'
    return 'Asia Pacific'

# The main land of a country, so far islands do not shrink its map.
MAINBOX = {'United States': [-125, 24, -66, 50], 'France': [-5, 41.3, 9.6, 51.2], 'Netherlands': [3.3, 50.7, 7.3, 53.6], 'Norway': [4.5, 57.9, 31.2, 71.2],
    'Portugal': [-9.6, 36.9, -6.1, 42.2], 'Spain': [-9.4, 35.9, 3.4, 43.8], 'New Zealand': [166.3, -47.3, 178.6, -34.3], 'Chile': [-75.8, -56, -66.4, -17.4],
    'Ecuador': [-81.1, -5.1, -75.1, 1.5], 'Russia': [27, 41, 180, 78], 'Denmark': [8, 54.5, 15.3, 57.8], 'United Kingdom': [-8.7, 49.8, 1.9, 60.9],
    'Canada': [-141, 41.6, -52.6, 72], 'Australia': [112.9, -43.7, 153.7, -10.6], 'Fiji': [176.8, -19.3, 181.5, -16]}

def mainbox(name, rings):
    if name in MAINBOX: return MAINBOX[name]
    big = max(rings, key=len); a, b, c, d = bounds([big]); w = max(c - a, d - b)
    near = [r for r in rings if (lambda e: e[2] > a - w and e[0] < c + w and e[3] > b - w and e[1] < d + w)(bounds([r]))]
    return [round(v, 2) for v in bounds(near)]

# The world map.
t = json.load(open(world_path, encoding='utf-8'))
sx, sy = t['transform']['scale']; tx, ty = t['transform']['translate']
arcs = []
for a in t['arcs']:
    x = y = 0; pts = []
    for dx, dy in a:
        x += dx; y += dy; pts.append((x * sx + tx, y * sy + ty))
    arcs.append(pts)
def ring(ids):
    pts = []
    for i in ids:
        seg = arcs[i] if i >= 0 else arcs[~i][::-1]
        pts.extend(seg[1:] if pts else seg)
    # A ring that crosses the date line (Russia, Fiji) carries on past 180 instead of
    # jumping back, so it does not draw a band across the whole map.
    for k in range(1, len(pts)):
        x, y = pts[k]; px = pts[k - 1][0]
        while x - px > 180: x -= 360
        while x - px < -180: x += 360
        pts[k] = (x, y)
    return pts

WSTEP, SSTEP = 0.05, 0.015
shapes, land = {}, []
for g in t['objects']['countries']['geometries']:
    atlas = g.get('properties', {}).get('name')
    polys = [g['arcs']] if g['type'] == 'Polygon' else g['arcs'] if g['type'] == 'MultiPolygon' else []
    rings = flat([thin(ring(p[0]), WSTEP) for p in polys], 3)
    rings = [r for r in rings if len(r) >= 6]
    if not rings: continue
    name = ATLAS.get(atlas, atlas)
    if atlas == 'Antarctica': continue
    if name is None or name not in CODE:
        if name not in (None,): print('plain land:', atlas)
        land += rings
        continue
    shapes.setdefault(name, []).extend(rings)

countries = {}
for name in NAMES:
    if name == 'Antarctica': continue
    rings = shapes.get(name)
    c = {'code': CODE[name], 'label': LABEL.get(name, name)}
    if rings:
        c['region'] = region(name, rings); c['box'] = mainbox(name, rings); c['rings'] = pack(rings, WSTEP)
    elif name in SMALL:
        lon, lat = SMALL[name]; c['region'] = region(name, spot=(lon, lat)); c['box'] = [lon - 1.5, lat - 1, lon + 1.5, lat + 1]
    else:
        print('no shape or spot:', name); continue
    countries[name] = c

states = {}
for arg in state_args:
    code, path = arg.split('=', 1)
    g = json.load(open(path, encoding='utf-8'))
    st = {}
    for f in g['features']:
        geom = f['geometry']
        polys = [geom['coordinates']] if geom['type'] == 'Polygon' else geom['coordinates']
        st[f['properties']['shapeName']] = pack(flat([thin(p[0], SSTEP) for p in polys], 3), SSTEP)
    st = {{'Penang': 'Pulau Pinang', 'Malacca': 'Melaka'}.get(k, k): v for k, v in st.items()}
    json.dump({'step': SSTEP, 'states': st}, open(os.path.join(OUT, 'states', code + '.json'), 'w', encoding='utf-8'), separators=(',', ':'), ensure_ascii=False)
    states[code] = sorted(st)

out = {'step': WSTEP, 'regions': REGIONS, 'states': states, 'countries': countries, 'land': pack(land, WSTEP)}
json.dump(out, open(os.path.join(OUT, 'world.json'), 'w', encoding='utf-8'), separators=(',', ':'), ensure_ascii=False)
print(len(countries), 'countries,', os.path.getsize(os.path.join(OUT, 'world.json')) // 1024, 'KB; states:', {k: len(v) for k, v in states.items()})

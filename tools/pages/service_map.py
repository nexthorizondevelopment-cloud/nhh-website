"""Service Areas map section: a Leaflet map fed by an editable list of links."""
import json, math
from blocks import E, h, lead, eyebrow, band

# Coordinates: town centres from OpenStreetMap (Nominatim); neighborhoods from their
# clubhouse, golf club or main street in OpenStreetMap. Checked 2026-12-07.
TOWNS = [
    ('denver-nc', 'Denver', 35.5312, -81.0298, 'Lincoln County · west shore of Lake Norman'),
    ('sherrills-ford-nc', 'Sherrills Ford', 35.6204, -80.9865, 'Catawba County · Lake Norman'),
    ('iron-station-nc', 'Iron Station', 35.4415, -81.1562, 'Lincoln County'),
    ('lincolnton-nc', 'Lincolnton', 35.4737, -81.2545, 'Lincoln County seat'),
    ('maiden-nc', 'Maiden', 35.5766, -81.2139, 'Catawba County'),
    ('statesville-nc', 'Statesville', 35.7826, -80.8873, 'Iredell County seat · I-40 and I-77'),
    ('troutman-nc', 'Troutman', 35.7006, -80.8882, 'Iredell County · north of Lake Norman'),
    ('newton-nc', 'Newton', 35.6631, -81.2219, 'Catawba County seat'),
    ('conover-nc', 'Conover', 35.7065, -81.2184, 'Catawba County · on I-40'),
    ('hickory-nc', 'Hickory', 35.7333, -81.3443, 'Catawba County'),
    ('lake-hickory', 'Lake Hickory', 35.7944, -81.3439, 'Catawba County · north of Hickory'),
    ('mooresville-nc', 'Mooresville', 35.5849, -80.8101, 'Iredell County · east of Lake Norman'),
    ('davidsonnc', 'Davidson', 35.4993, -80.8485, 'Mecklenburg County'),
    ('cornelius-nc', 'Cornelius', 35.4817, -80.8590, 'Mecklenburg County · east shore of Lake Norman'),
    ('huntersville-nc', 'Huntersville', 35.4108, -80.8429, 'Mecklenburg County'),
]
# (name shown, [(slug, link text)], lat, lng, note)
HOODS = [
    ('Sailview', [('sailview', 'Sailview')], 35.5248, -80.9713, 'Denver · Lake Norman'),
    ('Harbor Oaks', [('sailview-east-harbor-oaks', 'Harbor Oaks')], 35.5369, -80.9992, 'Denver · Lake Norman'),
    ('Westport', [('westport', 'Westport')], 35.5040, -80.9875, 'Denver · Lake Norman'),
    ('Verdict Ridge', [('verdict-ridge', 'Verdict Ridge')], 35.4814, -81.0320, 'Denver · golf community'),
    ('Pebble Bay', [('pebble-bay', 'Pebble Bay')], 35.5630, -81.0205, 'Denver address · Catawba County'),
    ('The Peninsula', [('the-peninsula', 'The Peninsula')], 35.4693, -80.9160, 'Cornelius · Lake Norman'),
    ('The Point', [('the-point', 'The Point')], 35.5332, -80.9201, 'Mooresville · Brawley School Rd peninsula'),
    ('The Farms', [('the-farms', 'The Farms')], 35.5650, -80.9300, 'Mooresville · Brawley School Rd peninsula'),
    # Batch 3 (published by Matt 2026-12-09); coordinates from Google Places.
    ('Trilogy Lake Norman', [('trilogy-lake-norman', 'Trilogy Lake Norman')], 35.4440, -81.0199, 'Denver · 55+ community'),
    ('Lakeview Shores', [('lakeview-shores', 'Lakeview Shores')], 35.5734, -80.9464, 'Mooresville · Lake Norman'),
    ('The Harbour at the Pointe', [('the-harbour-at-the-pointe', 'The Harbour at the Pointe')], 35.5457, -80.9284, 'Mooresville · Brawley School Rd peninsula'),
    ('Birkdale', [('birkdale', 'Birkdale')], 35.4411, -80.8820, 'Huntersville · golf community'),
]
LEFT = {'Cornelius', 'Denver', 'Lincolnton', 'Huntersville', 'Westport', 'The Peninsula', 'Hickory', 'Conover', 'Lakeview Shores', 'The Harbour at the Pointe', 'Trilogy Lake Norman'}
OFFICE = (35.4586, -80.9958)


def area_polygon(km=5.5):
    pts = []
    for _, _, la, lo, _ in TOWNS:
        for a in range(0, 360, 20):
            r = math.radians(a)
            pts.append((la + km / 111 * math.sin(r), lo + km / (111 * math.cos(math.radians(la))) * math.cos(r)))
    pts = sorted(set(pts))
    def cross(o, a, b): return (a[0]-o[0])*(b[1]-o[1]) - (a[1]-o[1])*(b[0]-o[0])
    lo_, up = [], []
    for p in pts:
        while len(lo_) >= 2 and cross(lo_[-2], lo_[-1], p) <= 0: lo_.pop()
        lo_.append(p)
    for p in reversed(pts):
        while len(up) >= 2 and cross(up[-2], up[-1], p) <= 0: up.pop()
        up.append(p)
    hull = lo_[:-1] + up[:-1]
    return [[round(a, 4), round(b, 4)] for a, b in hull]


def li(kind, name, links, lat, lng, note):
    a = ' · '.join(f'<a href="/{s}/">{E(t)}</a>' for s, t in links)
    side = ' data-label="left"' if name in LEFT else ''
    return (f'<li class="nhh-map__item" data-kind="{kind}" data-name="{E(name)}" data-lat="{lat}" data-lng="{lng}"{side}>'
            f'<button type="button" class="nhh-map__locate" aria-label="Show {E(name)} on the map"></button>'
            f'<span class="nhh-map__text">{a}<span class="nhh-map__note">{E(note)}</span></span></li>')


def map_html():
    towns = '\n'.join(li('town', n, [(s, n)], la, lo, note) for s, n, la, lo, note in TOWNS)
    hoods = '\n'.join(li('hood', n, links, la, lo, note) for n, links, la, lo, note in HOODS)
    office = (f'<li class="nhh-map__item nhh-map__item--office" data-kind="office" data-name="Our office" data-lat="{OFFICE[0]}" data-lng="{OFFICE[1]}">'
              '<span class="nhh-map__text"><strong>Our office</strong><span class="nhh-map__note">7680 Townsend Dr., Denver, NC 28037</span></span></li>')
    area = json.dumps(area_polygon(), separators=(',', ':'))
    return (
        '<!-- wp:html -->\n'
        f'<div class="nhh-map" data-area="{E(area)}">\n'
        '<div class="nhh-map__canvas" role="region" aria-label="Map of the towns and neighborhoods we serve from Lake Norman to Lake Hickory"></div>\n'
        '<div class="nhh-map__panel">\n'
        '<div class="nhh-map__filters" role="group" aria-label="Show on map" hidden>'
        '<button type="button" data-filter="all" aria-pressed="true">All</button>'
        '<button type="button" data-filter="town" aria-pressed="false">Towns</button>'
        '<button type="button" data-filter="hood" aria-pressed="false">Neighborhoods</button>'
        '<button type="button" class="nhh-map__reset" hidden>Reset map</button></div>\n'
        f'<div data-group="town"><h3 class="nhh-map__heading">Towns</h3>\n<ul class="nhh-map__list">\n{towns}\n</ul></div>\n'
        f'<div data-group="hood"><h3 class="nhh-map__heading">Lake Norman neighborhoods</h3>\n<ul class="nhh-map__list">\n{hoods}\n</ul></div>\n'
        f'<ul class="nhh-map__list nhh-map__list--office">{office}</ul>\n'
        '</div>\n</div>\n<!-- /wp:html -->')


def map_section():
    return band([
        eyebrow('Lake Norman to Lake Hickory'),
        h(2, 'Where we build'),
        lead('Click a town or neighborhood to see where it sits and open its page. The shaded area is our regular service area. Not sure if your lot is in it? Ask us.'),
        map_html(),
    ], anchor='map')


def hood_map_html():
    hoods = '\n'.join(li('hood', n, links, la, lo, note) for n, links, la, lo, note in HOODS)
    office = (f'<li class="nhh-map__item nhh-map__item--office" data-kind="office" data-name="Our office" data-lat="{OFFICE[0]}" data-lng="{OFFICE[1]}">'
              '<span class="nhh-map__text"><strong>Our office</strong><span class="nhh-map__note">7680 Townsend Dr., Denver, NC 28037</span></span></li>')
    return (
        '<!-- wp:html -->\n'
        '<div class="nhh-map nhh-map--hoods" data-labels="hood">\n'
        '<div class="nhh-map__canvas" role="region" aria-label="Map of the Lake Norman neighborhoods we build and renovate in"></div>\n'
        '<div class="nhh-map__panel">\n'
        '<div class="nhh-map__filters" hidden><button type="button" class="nhh-map__reset" hidden>Reset map</button></div>\n'
        f'<div data-group="hood"><h3 class="nhh-map__heading">Lake Norman neighborhoods</h3>\n<ul class="nhh-map__list">\n{hoods}\n</ul></div>\n'
        f'<ul class="nhh-map__list nhh-map__list--office">{office}</ul>\n'
        '</div>\n</div>\n<!-- /wp:html -->')


def hood_map_section():
    return band([
        eyebrow('Around Lake Norman'),
        h(2, 'Find your neighborhood'),
        lead('Click a neighborhood on the map or in the list to open its page.'),
        hood_map_html(),
    ], anchor='map')

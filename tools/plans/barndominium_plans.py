"""Ten barndominium plans from The House Designers (THD), picked Dec 16, 2026 from THD's
barndominium collection in its default "Popular" order and approved by Matt.

Writes source/plans/plans-barndominium.json (for Tools > Import Plans) and appends the images
to source/plans/image-list.csv (for Download Plan Images). Descriptions are written in our own
words from THD's spec sheets. Images named as screenshots or as AI-generated files
(gemini_generated, chatgpt_image) are left out, as with the earlier plans; floor plan drawings
are always kept.

Run: python3 tools/plans/barndominium_plans.py
"""
import csv
import json
import pathlib
import re

ROOT = pathlib.Path(__file__).resolve().parents[2]
SRC = ROOT / "source/plans"
B = "https://www.thehousedesigners.com/images/plans/01/"
P = "https://www.thehousedesigners.com/plan/"

PLANS = [
    dict(number="10111", title="Aldergrove", slug="aldergrove-barndominium-plan-10111",
         url=P + "2-story-barndominium-3450-square-feet-4-bed-vaulted-loft-10111/",
         summary="A two-story barndominium with a vaulted great room, a home office and a vaulted loft.",
         description="Aldergrove pairs the simple barn form with a vaulted great room and 10-foot main-floor ceilings. The main floor holds the kitchen with an island, eating bar and walk-in pantry, a dining room, a home office, a mudroom and the laundry, and the primary suite is upstairs with a vaulted ceiling, walk-in closet and separate tub and shower. A vaulted loft overlooks the living space, covered front and rear porches add outdoor living, and the two-car garage enters from the rear.",
         features=["Vaulted great room", "Home office", "Loft", "Kitchen island and eating bar", "Walk-in pantry", "Primary suite upstairs", "Mudroom", "Covered front and rear porches", "Rear-entry garage"],
         sq_ft=3450, beds=4, baths=3.5, garage=2, stories=2, width="52' 0\"", depth="68' 0\"",
         gallery=["SCA/bulk/10111/galloway-front.webp", "SCA/bulk/10111/galloway-back.webp", "SCA/bulk/10111/galloway-back-2.webp", "SCA/bulk/10111/galloway-back-3.webp"],
         floor=["SCA/bulk/10111/screen-shot-2024-11-29-at-4.56.24-pm.webp", "SCA/bulk/10111/screen-shot-2024-11-29-at-4.57.03-pm.webp"]),
    dict(number="8039", title="Killeen", slug="killeen-barndominium-plan-8039",
         url=P + "2-story-barndominium-3465-square-feet-3-bedrooms-vaulted-living-room-8039/",
         summary="A rustic two-story barndominium with a vaulted great room and a two-sided fireplace.",
         description="Killeen is the classic barndominium shape: one long gable over a wide, shallow footprint. A vaulted great room with a two-sided fireplace opens to a country kitchen with an island and walk-in pantry, with a formal living room, dining room, mudroom and laundry on the main floor. Upstairs, the primary suite has a five-piece bath and walk-in closet, two more bedrooms share a Jack-and-Jill bath, and a loft and library look over the great room. The two-car garage enters from the side.",
         features=["Vaulted great room", "Two-sided fireplace", "Country kitchen with island", "Walk-in pantry", "Loft and library", "Primary suite upstairs", "Mudroom", "Covered front and rear porches", "Side-entry garage"],
         sq_ft=3465, beds=3, baths=2.5, garage=2, stories=2, width="92' 0\"", depth="52' 0\"",
         gallery=["SCA/bulk/8039/main-rendering-edit-1.webp", "SCA/bulk/8039/aberdeen-front-p.webp", "SCA/bulk/8039/aberdeen-rear.webp", "SCA/bulk/8039/aberbeen-rear-p.webp", "SCA/bulk/8039/aberdeen-right.webp", "SCA/bulk/8039/aberdeen-left.webp", "SCA/bulk/8039/aberdeen-interior.webp"],
         floor=["SCA/bulk/8039/screen-shot-2024-03-01-at-2.08.19-pm_1.webp", "SCA/bulk/8039/screen-shot-2024-03-01-at-2.08.webp"]),
    dict(number="13372", title="Lilliput Lane", slug="lilliput-lane-barndominium-plan-13372",
         url=P + "1.5-story-barndominium-2405-square-foot-3-beds-2.5-baths-with-attached-garage-13372/",
         summary="A barndominium with a main-floor primary suite, a loft and a garage with a workshop.",
         description="Lilliput Lane keeps living on one main floor with a loft above. The kitchen has an island, eating bar and walk-in pantry, beside a dining room and a formal living room with a fireplace, and the primary suite is on the main floor with a double vanity, separate tub and shower and walk-in closet. The side-entry garage of about 950 square feet includes a workshop, and a wraparound porch, covered rear porch and deck wrap the outdoor living.",
         features=["Workshop", "Main-floor primary suite", "Loft", "Kitchen island and eating bar", "Walk-in pantry", "Fireplace", "Wraparound porch", "Deck", "Side-entry garage"],
         sq_ft=2405, beds=3, baths=2.5, garage=2, stories=1.5, width="95' 0\"", depth="56' 0\"",
         gallery=["CHD/uploads/26210-1-front.webp", "CHD/bulk/13372/26210-2-front.webp", "CHD/bulk/13372/26210-5-rear.webp", "CHD/bulk/13372/26210-6-left.webp", "CHD/bulk/13372/26210-3-right.webp", "CHD/bulk/13372/26210-living.webp", "CHD/bulk/13372/26210-living-2.webp", "CHD/bulk/13372/26210-kitchen.webp", "CHD/bulk/13372/26210-dining.webp", "CHD/bulk/13372/26210-mbed.webp", "CHD/bulk/13372/26210-mbath.webp"],
         floor=["CHD/uploads/26210-1st.webp", "CHD/bulk/13372/26210-2nd.webp"]),
    dict(number="13409", title="Ethelred Close", slug="ethelred-close-barndominium-plan-13409",
         url=P + "2-story-barndominium-3180-square-foot-3-beds-3.5-baths-with-attached-garage-workshop-13409/",
         summary="A two-story barndominium with an oversized five-car garage, a workshop and two primary suites.",
         description="Ethelred Close is built around the garage: an oversized, front-entry five-car garage with a workshop, making the total structure about 6,900 square feet around 3,180 square feet of living space. The house has two primary suites, one on each floor, an L-shaped kitchen with an island, eating bar and walk-in pantry, a dining room and a family room, with laundry on both floors. Covered front and rear porches and a deck add outdoor living.",
         features=["Oversized five-car garage", "Workshop", "Two primary suites", "Kitchen island and eating bar", "Walk-in pantry", "Laundry on both floors", "Covered front and rear porches", "Deck"],
         sq_ft=3180, beds=3, baths=3.5, garage=5, stories=2, width="90' 0\"", depth="65' 0\"",
         gallery=["CHD/uploads/26318-front.webp", "CHD/bulk/13409/26318-rear.webp", "CHD/bulk/13409/26318-right.webp", "CHD/bulk/13409/26318-left.webp", "CHD/bulk/13409/26318-living.webp", "CHD/bulk/13409/26318-living-2.webp", "CHD/bulk/13409/26318-kitchen.webp", "CHD/bulk/13409/26318-kitchen-2.webp", "CHD/bulk/13409/26318-dining.webp", "CHD/bulk/13409/26318-mbed.webp", "CHD/bulk/13409/26318-mbath.webp", "CHD/bulk/13409/26318-other.webp"],
         floor=["CHD/uploads/26318-1st.webp", "CHD/bulk/13409/26318-2nd.webp"]),
    dict(number="10060", title="Alderwood", slug="alderwood-barndominium-plan-10060",
         url=P + "2-story-barndominium-2577-square-feet-3-bedroom-unfinished-loft-10060/",
         summary="A barndominium with a two-story vaulted great room, a wraparound porch and a three-car garage.",
         description="Alderwood centers on a two-story vaulted great room with a fireplace, open to an L-shaped kitchen with an island and walk-in pantry and a dining area. The primary suite is on the main floor with a walk-in closet and double vanity. Upstairs, a loft overlooks the great room, and unfinished space can become a fourth bedroom and bath later. A wraparound porch wraps the front, and the three-car garage enters from the front.",
         features=["Two-story vaulted great room", "Main-floor primary suite", "Loft", "Room to finish a fourth bedroom", "Kitchen island", "Walk-in pantry", "Wraparound porch", "Three-car garage"],
         sq_ft=2214, beds=3, baths=2.5, garage=3, stories=2, width="81' 0\"", depth="69' 6\"",
         gallery=["GBJ/bulk/10060/front-day-1.webp", "GBJ/bulk/10060/front-dusk-1.webp", "GBJ/bulk/10060/front-left-day-1.webp", "GBJ/bulk/10060/front-right-day-1.webp", "GBJ/bulk/10060/rear-left-day-1.webp", "GBJ/bulk/10060/great-room-1.webp", "GBJ/bulk/10060/kitchen-1.webp", "GBJ/bulk/10060/dining-1.webp", "GBJ/bulk/10060/owners-bedroom-1.webp", "GBJ/bulk/10060/owners-bathroom.webp", "GBJ/bulk/10060/loft.webp"],
         floor=["GBJ/bulk/10060/24057_whistlewood-ff.webp", "GBJ/bulk/10060/24057_whistlewood_sf.webp"]),
    dict(number="9315", title="Provost Lane", slug="provost-lane-barndominium-plan-9315",
         url=P + "one-story-barndominium-2500-square-feet-wraparound-porch-9315/",
         summary="A one-story barndominium with 12-foot ceilings, a wraparound porch and a large rear garage.",
         description="Provost Lane puts everything on one floor under 12-foot ceilings. A vaulted great room with a fireplace opens to an L-shaped kitchen with an island and walk-in pantry, and the vaulted primary suite has a double vanity, separate tub and shower and walk-in closet. A wraparound porch runs along the front and side, and a large side-entry garage of about 1,260 square feet sits at the rear, with storage above the main living area.",
         features=["One-story living", "12-foot ceilings", "Vaulted great room", "Main-floor primary suite", "Kitchen island", "Walk-in pantry", "Wraparound porch", "Large rear garage", "Storage space"],
         sq_ft=2500, beds=4, baths=3, garage=3, stories=1, width="56' 0\"", depth="108' 0\"",
         gallery=["JBZ/bulk/9315/2500-3-day-render-white.webp", "JBZ/bulk/9315/2500-3-dusk-render-white.webp", "JBZ/bulk/9315/2500-3-day-render-dark.webp", "JBZ/bulk/9315/2500-3-supplemental-exterior.webp", "JBZ/bulk/9315/2500-3-interior-still-image-1.webp", "JBZ/bulk/9315/2500-3-interior-still-image-4.webp", "JBZ/bulk/9315/2500-3-interior-still-image-2.webp"],
         floor=["JBZ/bulk/9315/2500-3-floorplan.webp"]),
    dict(number="9378", title="Midway", slug="midway-barndominium-plan-9378",
         url=P + "2-story-barndominium-2782-square-feet-volume-living-9378/",
         summary="A two-story barndominium with a 20-foot great room and an oversized four-car tandem garage.",
         description="Midway opens with a great room more than 20 feet tall, a loft above and an L-shaped kitchen with an island and walk-in pantry. The primary suite and a second bedroom are on the main floor, the primary with his-and-hers closets, and two more bedrooms share a bath upstairs. A mudroom and laundry connect to an oversized, four-car tandem garage, and an L-shaped wraparound porch wraps the front.",
         features=["20-foot great room", "Loft", "Main-floor primary suite", "His-and-hers closets", "Kitchen island", "Walk-in pantry", "Mudroom", "Wraparound porch", "Oversized four-car tandem garage"],
         sq_ft=1760, beds=4, baths=3, garage=4, stories=2, width="84' 0\"", depth="50' 0\"",
         gallery=["JBZ/bulk/9378/2782-s-dusk-render.webp", "JBZ/bulk/9378/2782-s-day-render.webp", "JBZ/bulk/9378/2782-s-snow-1.webp", "JBZ/bulk/9378/2782-s-interior-images-1.webp", "JBZ/bulk/9378/2782-s-interior-images-2.webp", "JBZ/bulk/9378/2782-s-interior-images-3.webp", "JBZ/bulk/9378/2782-s-interior-images-4.webp"],
         floor=["JBZ/bulk/9378/2782-s-first-floor-plan.webp", "JBZ/bulk/9378/2782-s-second-floor-plan.webp"]),
    dict(number="13206", title="Lonsdale Way", slug="lonsdale-way-barndominium-plan-13206",
         url=P + "2-story-barndominium-2085-square-foot-3-beds-3-baths-with-3-car-garage-13206/",
         summary="A barndominium with a vaulted great room, a bonus room and a three-car garage off a breezeway.",
         description="Lonsdale Way has a vaulted great room with a fireplace, a U-shaped country kitchen with an island, eating bar and walk-in pantry, and a main-floor primary suite with his-and-hers closets and a separate tub and shower. Upstairs, a bonus room and loft add flexible space. A breezeway links the house to a three-car garage, and covered front and rear porches add outdoor living.",
         features=["Vaulted great room", "Country kitchen with island", "Walk-in pantry", "Main-floor primary suite", "Bonus room and loft", "Breezeway", "Covered front and rear porches", "Three-car garage"],
         sq_ft=1734, beds=3, baths=3, garage=3, stories=1.5, width="106' 0\"", depth="52' 0\"",
         gallery=["BMX/bulk/13206/2085_side_cleaned-raw.webp", "BMX/bulk/13206/2085_rear_cleaned-raw.webp", "BMX/bulk/13206/2085_living_room_enhanced_cleaned.webp", "BMX/bulk/13206/2085_kitchen_enhanced_cleaned.webp", "BMX/bulk/13206/2085_master_bedroom_2_enhanced_cleaned.webp", "BMX/bulk/13206/2085_master_bathroom_enhanced_cleaned.webp", "BMX/bulk/13206/2085_bonus_room_enhanced_cleaned.webp"],
         floor=["BMX/bulk/13206/208.webp", "BMX/bulk/13206/2082.webp"]),
    dict(number="13263", title="Rossington Way", slug="rossington-way-barndominium-plan-13263",
         url=P + "2-story-barndominium-3122-square-foot-4-beds-3.5-baths-with-attached-garage-13263/",
         summary="A barndominium with a two-story great room, a wraparound porch and an oversized garage.",
         description="Rossington Way rises to a two-story vaulted great room with a fireplace, open to a country kitchen with an island, eating bar and walk-in pantry. The primary suite is on the main floor with his-and-hers closets and a separate tub and shower, the bedrooms are split for privacy, and a loft looks over the great room. A wraparound porch wraps the front, and an oversized side-entry garage of about 1,180 square feet sits at the rear.",
         features=["Two-story great room", "Main-floor primary suite", "His-and-hers closets", "Loft", "Country kitchen with island", "Walk-in pantry", "Wraparound porch", "Oversized garage"],
         sq_ft=1941, beds=4, baths=3.5, garage=2, stories=2, width="91' 0\"", depth="61' 0\"",
         gallery=["BMX/bulk/13263/3151-g-rear-clean-082026.webp", "BMX/bulk/13263/3151-g-right-side-clean-082026.webp", "BMX/bulk/13263/3151-gb-kitchen-1.webp", "BMX/bulk/13263/3151gb-master-1.webp", "BMX/bulk/13263/3151gb-breezeway-1.webp", "BMX/bulk/13263/3151gb-loft-1.webp"],
         floor=["BMX/uploads/3151-g-first-floor-.webp", "BMX/bulk/13263/3151-g-2nd-floor-cleaned.webp"]),
    dict(number="13238", title="Perceval Drive", slug="perceval-drive-barndominium-plan-13238",
         url=P + "1-story-barndominium-2334-square-foot-4-beds-2.5-baths-3-car-garage-13238/",
         summary="A one-story barndominium with a vaulted great room and a three-car garage off a breezeway.",
         description="Perceval Drive is one-story living under vaulted ceilings in the foyer, kitchen and great room. A U-shaped country kitchen with an island and pantry opens to the great room and dining room, and the main-floor primary suite has a double vanity, separate tub and shower and walk-in closet, with the other bedrooms split for privacy. A breezeway leads to a three-car garage of about 980 square feet, and covered front and rear porches add outdoor living.",
         features=["One-story living", "Vaulted great room and kitchen", "Main-floor primary suite", "Split bedrooms", "Country kitchen with island", "Mudroom", "Breezeway", "Covered front and rear porches", "Three-car garage"],
         sq_ft=2334, beds=4, baths=2.5, garage=3, stories=1, width="121' 0\"", depth="58' 0\"",
         gallery=["BMX/bulk/13238/2334-g-b-rear-cleaned.webp", "BMX/bulk/13238/great-room.webp", "BMX/bulk/13238/kitchen.webp", "BMX/bulk/13238/dining-room.webp", "BMX/bulk/13238/master-bed.webp", "BMX/bulk/13238/master-bath-1.webp"],
         floor=["BMX/bulk/13238/2334-gb-1st-floor.webp"]),
]

SKIP = re.compile(r"gemini_generated|chatgpt_image", re.I)


def main():
    out, rows = [], []
    for p in PLANS:
        entry = {
            "number": p["number"], "post_type": "property", "collections": ["barndominium"],
            "slug": p["slug"], "title": p["title"], "summary": p["summary"], "description": p["description"],
            "features": p["features"], "sq_ft": p["sq_ft"], "beds": p["beds"], "baths": p["baths"],
            "garage": p["garage"], "stories": p["stories"], "width": p["width"], "depth": p["depth"],
            "video": "", "source_url": p["url"], "designer": "The House Designers", "gallery": [], "floor_plans": [],
        }
        for kind, key, items in (("photo", "gallery", p["gallery"]), ("floor-plan", "floor_plans", p["floor"])):
            n = 0
            for rel in items:
                if kind == "photo" and (SKIP.search(rel) or "screen-shot" in rel):
                    continue
                n += 1
                f = f"{p['number']}/{kind}-{n:02d}.webp"
                entry[key].append({"url": B + rel, "file": f})
                rows.append([p["number"], "floor plan" if kind == "floor-plan" else "photo", f, B + rel])
        out.append(entry)
    (SRC / "plans-barndominium.json").write_text(json.dumps(out, indent=1, ensure_ascii=False) + "\n")
    existing = list(csv.reader(open(SRC / "image-list.csv", encoding="utf-8-sig")))
    have = {r[2] for r in existing[1:]}
    with open(SRC / "image-list.csv", "a", newline="", encoding="utf-8") as fh:
        w = csv.writer(fh)
        for r in rows:
            if r[2] not in have:
                w.writerow(r)
    print(len(out), "plans,", len(rows), "images")


if __name__ == "__main__":
    main()

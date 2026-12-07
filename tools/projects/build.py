import json, os, shutil, zipfile
from PIL import Image
L='/mnt/user-data/uploads/Next Horizon Homes - Next Horizon Homes--NHH Website/source/assets/projects/'
H='/mnt/user-data/uploads/House/'
OUT='/home/claude/nhh/projects/out'
J=L+'5563 NC-27 CUSTOM/'; B=L+'7103 Wateredge Dr CUSTOM/'; M=H+'7438 Whitewash Trail CUSTOM/'
K=L+'800-lakeview-shores-loop-mooresville-nc-28117 RENO/images-for-printing/'; KW=H+'800-lakeview-shores-loop-mooresville-nc-28117 RENO/images-for-web-or-mls/'
W=H+'8161 Waterford Drive RENO/'; C=L+'119-cider-mill-pl-mooresville-nc-28117 RENO/images-for-printing/'
projects=[
 dict(slug='nc-27',title='NC-27',type='custom-home',location='Iron Station',staged=True,featured=False,order=4,
  summary='A custom Iron Station home built around the kitchen and living room',
  story=['We built this custom Iron Station home around a kitchen with a generous pantry and a living room with a fireplace. The floor plan was tailored to give the bedrooms and closets more room.'],
  images=[(J+'001_dsc06233_print_76.jpg','Front of a white board-and-batten custom farmhouse with a covered front porch','crop_wm'),
   (J+'009_dsc06048_print_271.jpg','Living room with a fireplace, built-in shelving and exposed wood beams',None),
   (J+'015_dsc06023_print_344.jpg','Kitchen with a dark island, white cabinetry and exposed wood beams',None),
   (J+'016_dsc06019_print_114.jpg','Open kitchen and living area under exposed wood beams',None),
   (J+'020_dsc06093_print_392.jpg','Farmhouse sink with white shaker cabinets and subway tile',None),
   (J+'026_dsc06165_print_414.jpg','Bedroom with a ceiling fan and two windows',None),
   (J+'031_dsc06177_print_767.jpg','Bathroom with a tiled walk-in shower and a double vanity',None)]),
 dict(slug='water-edge',title='Water Edge',type='custom-home',location='Sherrills Ford',staged=False,featured=True,order=2,
  summary='A custom Lake Norman home with a finished lower level',
  story=['We built this custom Lake Norman home on Wateredge Drive in Sherrills Ford. The main house includes a finished lower level that adds living space beyond the main floor.'],
  images=[(B+'02_7103_Wateredge_Dr-Exterior-1438.jpg','Dark green custom lake home with a three-car garage and Lake Norman beyond',None),
   (B+'01_7103_Wateredge_Dr-Exterior-1441.jpg','Custom lake home with board-and-batten siding and a metal-roofed porch',None),
   (B+'03_7103_Wateredge_Dr-Living_room-1480.jpg','Living room with a dark accent wall and a ceiling fan',None),
   (B+'05_7103_Wateredge_Dr-Living_room-1474.jpg','Living room with lake views through corner windows',None),
   (B+'07_7103_Wateredge_Dr-Kitchen-1465.jpg','Kitchen with sage green cabinets and a wood island',None),
   (B+'08_7103_Wateredge_Dr-Kitchen-1462.jpg','Kitchen island with pendant lights and built-in ovens',None),
   (H+'7103 Wateredge Dr CUSTOM/14_7103_Wateredge_Dr-Others-1444.jpg','Open living space with a black stair railing and a beamed ceiling',None),
   (B+'09_7103_Wateredge_Dr-Bedroom-1495.jpg','Bedroom with a vaulted ceiling and double closet doors',None),
   (B+'11_7103_Wateredge_Dr-Bathroom-1483.jpg','Bathroom with a freestanding tub and a black-framed window',None)]),
 dict(slug='whitewash-trail',title='Whitewash Trail',type='custom-home',location='Sherrills Ford',staged=False,featured=True,order=1,
  summary='A custom home built for multigenerational living',
  story=['We built this custom home for multigenerational living, with a separate in-law suite and its own kitchenette. A stone fireplace and a dedicated sewing room with built-in cabinetry reflect how the homeowners use the space.'],
  images=[(M+'1-print-7438 Whitewash Trail EX 002.jpg','White board-and-batten custom home with a two-car garage and a covered front porch',None),
   (M+'30-print-7438 Whitewash Trail HDR 023.jpg','Stone fireplace with a blue surround and built-in shelving',None),
   (M+'31-print-7438 Whitewash Trail HDR 026.jpg','White kitchen with a navy island and pendant lights',None),
   (M+'32-print-7438 Whitewash Trail HDR 029.jpg','Kitchen with a navy island, stainless appliances and white cabinetry',None),
   (M+'35-print-7438 Whitewash Trail HDR 038.jpg','Walk-in pantry with floor-to-ceiling shelving',None),
   (M+'41-print-7438 Whitewash Trail HDR 056.jpg','In-law suite kitchenette with white cabinets and a refrigerator',None),
   (M+'46-print-7438 Whitewash Trail HDR 071.jpg','Room with dark built-in cabinetry, a sink and a counter',None),
   (M+'52-print-7438 Whitewash Trail HDR 089.jpg','Screened porch with a stained wood ceiling and ceiling fans',None),
   (M+'50-print-7438 Whitewash Trail HDR 083.jpg','Bathroom with a freestanding tub and a tiled shower',None)]),
 dict(slug='lakeview-shores',title='Lakeview Shores',type='renovation',location='Mooresville',staged=False,featured=True,order=3,
  summary='An interior renovation with a new kitchen, flooring and powder room',
  story=['We renovated the interior of this Mooresville home, updating the kitchen with new cabinetry and quartz countertops. The work also included new flooring and updates to the powder room.'],
  images=[(K+'1-print-800 Lakeview Shores Loop HDR 020.jpg','Two-story great room with arched windows and a horizontal-rail staircase',None),
   (KW+'10-web-or-mls-800 Lakeview Shores Loop HDR 029.jpg','Kitchen with a black island, white quartz countertops and globe pendants',None),
   (KW+'11-web-or-mls-800 Lakeview Shores Loop HDR 032.jpg','Kitchen island with seating and white cabinetry',None),
   (KW+'12-web-or-mls-800 Lakeview Shores Loop HDR 035.jpg','Kitchen range with a black hood and white cabinets',None),
   (K+'7-print-800 Lakeview Shores Loop HDR 017-Edit-Edited.jpg','Living room with arched windows and a black fireplace wall',None),
   (K+'4-print-800 Lakeview Shores Loop HDR 008-Edited.jpg','Dining room with navy walls, wainscoting and arched windows',None),
   (KW+'9-web-or-mls-800 Lakeview Shores Loop HDR 026.jpg','Powder room with a black vanity and brass fixtures',None)]),
 dict(slug='waterford',title='Waterford',type='renovation',location='Stanley',staged=False,featured=False,order=5,
  summary='A renovated kitchen and two bathrooms, with skylights and new flooring',
  story=['We renovated the kitchen and two bathrooms in this Waterford Drive home. The project also included interior framing changes, skylights, and new finish flooring.'],
  images=[(W+'004_dsc05829_91.jpg','White farmhouse with a long front porch on a wide lawn',None),
   (W+'016_dsc05930_magic_magic_520.jpeg','Open kitchen and living area with a skylight and two islands',None),
   (W+'015_dsc05919_magic_248.jpeg','Kitchen with a brass-trimmed range hood and double wall ovens',None),
   (W+'017_dsc05933_magic_874.jpeg','Kitchen with a sage island and pendant lights',None),
   (W+'014_dsc05909_magic_277.jpeg','Beverage bar with wine fridges and gray-blue cabinets',None),
   (W+'021_dsc05954_magic_magic_313.jpeg','Living room with a skylight, a fireplace and French doors',None),
   (W+'022_dsc05945_590.jpg','Powder room with botanical wallpaper and a brass mirror',None),
   (W+'028_dsc05963_magic_magic_152.jpeg','Walk-in shower with patterned tile and multiple shower heads',None),
   (W+'032_dsc05987_870.jpg','Glass shower with large gray tile and patterned floor tile',None)]),
 dict(slug='cider-mill',title='Cider Mill',type='renovation',location='Mooresville',staged=False,featured=False,order=6,
  summary='An upstairs bathroom update with new tile',
  story=['We updated the upstairs bathroom in this Mooresville home, including new tile around the tub and shower.'],
  images=[(C+'1-print-119 Cider Mill Pl HDR 002.jpg','Bathroom with a long vanity, lit mirrors and a glass shower',None),
   (C+'9-print-119 Cider Mill Pl HDR 026-Edited.jpg','Tiled shower with a brass handheld shower head and a niche',None),
   (C+'6-print-119 Cider Mill Pl HDR 017-Edited.jpg','Glass shower with brass fixtures and white tile',None),
   (C+'14-print-119 Cider Mill Pl HDR 041.jpg','Built-in linen shelves beside a patterned tile shower',None)]),
]
shutil.rmtree(OUT,ignore_errors=True); os.makedirs(OUT+'/images')
data=[]; report=[]
for p in projects:
    d=OUT+'/images/'+p['slug']; os.makedirs(d); imgs=[]
    for n,(src,alt,op) in enumerate(p['images'],1):
        im=Image.open(src).convert('RGB'); w,h=im.size
        if op=='crop_wm': im=im.crop((0,0,w,int(h*0.86))); w,h=im.size
        target=2880 if n==1 else 2000
        if w>target: im=im.resize((target,round(h*target/w)),Image.LANCZOS)
        fn=f'{n:02d}.jpg'; im.save(d+'/'+fn,'JPEG',quality=82,optimize=True,progressive=True)
        imgs.append({'file':fn,'alt':alt}); report.append((p['slug'],fn,im.size,os.path.getsize(d+'/'+fn)//1000,os.path.basename(src)))
    q={k:v for k,v in p.items() if k!='images'}; q['images']=imgs; data.append(q)
json.dump(data,open(OUT+'/projects.json','w'),indent=1,ensure_ascii=False)
for r in report: print(*r)
z='/home/claude/nhh/projects/projects.zip'
with zipfile.ZipFile(z,'w',zipfile.ZIP_STORED) as zf:
    zf.write(OUT+'/projects.json','projects.json')
    for root,_,files in os.walk(OUT+'/images'):
        for f in files: zf.write(os.path.join(root,f),os.path.relpath(os.path.join(root,f),OUT))
print(os.path.getsize(z)//1000000,'MB')

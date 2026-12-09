import sys, io
from PIL import Image, ImageCms
src = Image.open(sys.argv[1]); pos = float(sys.argv[2]) if len(sys.argv) > 2 else 0.5
out = sys.argv[3] if len(sys.argv) > 3 else 'cover.jpg'
icc = src.info.get('icc_profile'); im = src.convert('RGB')
if icc:
    im = ImageCms.profileToProfile(im, ImageCms.ImageCmsProfile(io.BytesIO(icc)), ImageCms.createProfile('sRGB'), outputMode='RGB')
W, H = im.size; ratio = 8.5 / 3.3
if W / H > ratio:
    cw = round(H * ratio); x = (W - cw) // 2; im = im.crop((x, 0, x + cw, H))
else:
    ch = round(W / ratio); y = round((H - ch) * pos); im = im.crop((0, y, W, y + ch))
w, h = im.size
mask = Image.linear_gradient('L').resize((w, h)).point(lambda v: 0 if v < 115 else round((v - 115) * 255 / 140))
Image.composite(Image.new('RGB', (w, h), 'white'), im, mask).save(out, quality=88)
print(f'{out} {w}x{h}px from {W}x{H}px source')

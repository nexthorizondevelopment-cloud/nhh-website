#!/usr/bin/env python3
"""Crops a photo to the 8.5 x 11 cover and bakes the dark top/bottom shading into the pixels
(no transparent overlay in the PDF, which some viewers tint pink). Usage: bake_cover.py src out [x-center 0-1]"""
import sys
import numpy as np
from PIL import Image

src, out = sys.argv[1], sys.argv[2]
cx = float(sys.argv[3]) if len(sys.argv) > 3 else 0.5
im = Image.open(src).convert('RGB')
w, h = im.size
tw = round(h * 8.5 / 11)
if tw <= w:
    left = min(max(0, round(cx * w - tw / 2)), w - tw)
    im = im.crop((left, 0, left + tw, h))
a = np.asarray(im).astype(np.float32)
H = a.shape[0]
y = np.linspace(0, 1, H)[:, None, None]
navy = np.array([10, 30, 45], np.float32)
# darkness: 0.55 at top fading to 0 by 26%, clear to 52%, then up to 0.78 at the bottom
top = np.clip(0.55 * (1 - y / 0.26), 0, None)
bot = np.clip(0.78 * (y - 0.52) / 0.48, 0, None)
k = np.maximum(top, bot)
a = a * (1 - k) + navy * k
Image.fromarray(np.clip(a, 0, 255).astype(np.uint8)).save(out, quality=88, subsampling=0)
print(out, Image.open(out).size)

#!/usr/bin/env python3
"""Generate the placeholder images used by database/seeds/DemoSeeder.php.

Everything here is drawn from the Python standard library (zlib + struct), so
the images can be regenerated on any machine without Pillow, ImageMagick or a
network connection:

    python3 scripts/generate-seed-images.py

The script writes a fixed, deterministic set of PNGs into database/seed-assets/.
The seeder copies them into the directories the application actually reads
(public/upload/itm_image, public/upload/itm_thumb, public/upload/user_img,
public/upload/user_thumb, public/upload/cover_img) using the same filename
prefixes as the 2016 upload code.

Sizes match the thumbnail dimensions in HomeController::insertProduct().
"""

import os
import struct
import zlib

ASSET_ROOT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'database', 'seed-assets')

PRODUCT_VARIANTS = 60
USER_VARIANTS = 44
COVER_VARIANTS = 6

# 16 muted colours, one per product variant group. Deliberately flat so the
# files stay small and read as "placeholder" rather than as artwork.
PALETTE = [
    (0x3F, 0x51, 0x6B), (0x6B, 0x4E, 0x3F), (0x4E, 0x6B, 0x5A), (0x6B, 0x3F, 0x4E),
    (0x4A, 0x5D, 0x8C), (0x8C, 0x7A, 0x4A), (0x4A, 0x8C, 0x7A), (0x8C, 0x4A, 0x5D),
    (0x2F, 0x3A, 0x4A), (0x4A, 0x3A, 0x2F), (0x2F, 0x4A, 0x3A), (0x4A, 0x2F, 0x3A),
    (0x5E, 0x6E, 0x7E), (0x7E, 0x6E, 0x5E), (0x5E, 0x7E, 0x6E), (0x7E, 0x5E, 0x6E),
]


def _lighten(rgb, amount):
    return tuple(min(255, c + amount) for c in rgb)


def _darken(rgb, amount):
    return tuple(max(0, c - amount) for c in rgb)


def _png(width, height, rows):
    """Encode 8-bit RGB rows (each a bytes object of width*3 bytes) as PNG."""
    raw = b''.join(b'\x00' + row for row in rows)

    def chunk(tag, payload):
        return (struct.pack('>I', len(payload)) + tag + payload +
                struct.pack('>I', zlib.crc32(tag + payload) & 0xFFFFFFFF))

    header = struct.pack('>IIBBBBB', width, height, 8, 2, 0, 0, 0)
    return (b'\x89PNG\r\n\x1a\n' +
            chunk(b'IHDR', header) +
            chunk(b'IDAT', zlib.compress(raw, 9)) +
            chunk(b'IEND', b''))


def _swatch(width, height, base, accent):
    """Three horizontal bands with a centred panel, built from row patterns."""
    band_top = _lighten(base, 24)
    band_mid = base
    band_bottom = _darken(base, 24)

    x0 = int(width * 0.22)
    x1 = int(width * 0.78)
    y0 = int(height * 0.28)
    y1 = int(height * 0.72)

    accent_bytes = bytes(accent)

    def row(background, include_panel):
        background_bytes = bytes(background)
        if include_panel:
            return (background_bytes * x0 +
                    accent_bytes * (x1 - x0) +
                    background_bytes * (width - x1))
        return background_bytes * width

    rows = []
    for y in range(height):
        if y < height // 3:
            background = band_top
        elif y < (2 * height) // 3:
            background = band_mid
        else:
            background = band_bottom
        rows.append(row(background, y0 <= y < y1))
    return _png(width, height, rows)


def _write(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'wb') as handle:
        handle.write(data)


def main():
    product_sizes = {
        'original': (600, 450),
        'list': (250, 188),
        'detail': (300, 300),
        'carousel': (100, 100),
    }
    user_sizes = {
        'original': (270, 270),
        'thumb': (100, 100),
    }
    cover_size = (870, 270)

    written = 0
    total = 0

    for index in range(1, PRODUCT_VARIANTS + 1):
        base = PALETTE[(index - 1) % len(PALETTE)]
        accent = _lighten(PALETTE[(index + 5) % len(PALETTE)], 40)
        for folder, (width, height) in product_sizes.items():
            data = _swatch(width, height, base, accent)
            _write(os.path.join(ASSET_ROOT, 'product', folder, 'demo-product-%02d.png' % index), data)
            written += 1
            total += len(data)

    for index in range(1, USER_VARIANTS + 1):
        base = PALETTE[(index * 3) % len(PALETTE)]
        accent = _lighten(PALETTE[(index * 7) % len(PALETTE)], 60)
        for folder, (width, height) in user_sizes.items():
            data = _swatch(width, height, base, accent)
            _write(os.path.join(ASSET_ROOT, 'user', folder, 'demo-user-%02d.png' % index), data)
            written += 1
            total += len(data)

    for index in range(1, COVER_VARIANTS + 1):
        base = PALETTE[(index * 5) % len(PALETTE)]
        accent = _darken(PALETTE[(index * 11) % len(PALETTE)], 10)
        width, height = cover_size
        data = _swatch(width, height, base, accent)
        _write(os.path.join(ASSET_ROOT, 'cover', 'demo-cover-%d.png' % index), data)
        written += 1
        total += len(data)

    print('%d placeholder images written to %s' % (written, ASSET_ROOT))
    print('total size: %.1f KB' % (total / 1024.0))


if __name__ == '__main__':
    main()

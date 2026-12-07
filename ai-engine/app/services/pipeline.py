"""Pipeline científico (seção 6.4): aquisição → normalização → recorte → tiles →
inferência → pós-processamento → vetorização → validação espacial → PostGIS.

TODO (fases 2/3): implementar com rasterio/GDAL e PyTorch.
"""


def _coords(geojson: dict):
    t = geojson["type"]
    c = geojson["coordinates"]
    if t == "Polygon":
        c = [c]
    for poly in c:
        for ring in poly:
            yield from ring


def grid_features(region_geojson: dict, n: int = 10):
    pts = list(_coords(region_geojson))
    xs, ys = [p[0] for p in pts], [p[1] for p in pts]
    x0, x1, y0, y1 = min(xs), max(xs), min(ys), max(ys)
    dx, dy = (x1 - x0) / n, (y1 - y0) / n
    for i in range(n):
        for j in range(n):
            a, b = x0 + i * dx, y0 + j * dy
            yield {"type": "Polygon", "coordinates": [[[a, b], [a + dx, b], [a + dx, b + dy], [a, b + dy], [a, b]]]}

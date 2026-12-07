from app.services.pipeline import grid_features


def test_grid():
    g = {"type": "Polygon", "coordinates": [[[0, 0], [1, 0], [1, 1], [0, 1], [0, 0]]]}
    assert len(list(grid_features(g, 4))) == 16

"""Tarefas científicas.

classify_region é um MOCK para o protótipo: gera uma grade de polígonos com classes
simuladas. Substitua por app.services.pipeline.run_classification (U-Net/DeepLabV3 + rasterio).
"""
import hashlib
import json
import random
import time
import logging


import httpx

from app.core.security import sign
from app.services.pipeline import grid_features
from .celery_app import celery

CLASSES = ["native_vegetation", "agriculture", "pasture", "bare_soil", "urban", "water"]
WEIGHTS = [38, 20, 25, 9, 5, 3]


@celery.task(name="app.workers.tasks.classify_region", bind=True)
def classify_region(self, run_id: str, region_geojson: dict, callback_url: str, **_):
    rng = random.Random(int(hashlib.sha256(run_id.encode()).hexdigest(), 16))
    try:
        time.sleep(6)  # simula aquisição + inferência
        feats = []
        for geom in grid_features(region_geojson, n=12):
            feats.append({
                "type": "Feature", "geometry": geom,
                "properties": {"class": rng.choices(CLASSES, WEIGHTS)[0], "confidence": round(rng.uniform(0.62, 0.97), 2)},
            })
        payload = {"status": "completed", "features": feats,
                   "metrics": {"model": "mock-unet", "version": "0.0.1", "note": "dados simulados"}}
    except Exception as exc:  # noqa: BLE001
        payload = {"status": "failed", "error": str(exc)}

    body = json.dumps(payload).encode()

    logger = logging.getLogger(__name__)
    logger.info("Callback URL: %s", callback_url)
    httpx.post(callback_url, content=body, timeout=60,
               headers={"Content-Type": "application/json", "X-CarVision-Signature": sign(body)}).raise_for_status()
    return {"run_id": run_id, "status": payload["status"]}

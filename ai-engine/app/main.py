from fastapi import Depends, FastAPI, HTTPException

from app.core.security import verify_signature
from app.schemas.jobs import ClassificationRequest
from app.workers.celery_app import celery
from app.workers.tasks import classify_region

app = FastAPI(title="CAR Vision AI Engine", version="0.1.0")


@app.get("/health")
def health():
    return {"status": "ok"}


@app.post("/api/v1/classifications", status_code=202)
async def classifications(body: bytes = Depends(verify_signature)):
    req = ClassificationRequest.model_validate_json(body)
    # task_id = run_id → reenvios do mesmo UUID não duplicam a execução (idempotência)
    classify_region.apply_async(kwargs=req.model_dump(), task_id=req.run_id, queue="classification")
    return {"job_id": req.run_id, "status": "queued"}


@app.post("/api/v1/change-detections", status_code=501)
def change_detections():
    raise HTTPException(501, "Fase 3: Siamese Network")


@app.post("/api/v1/segmentations", status_code=501)
def segmentations():
    raise HTTPException(501, "Fase 3: U-Net / DeepLabV3")


@app.get("/api/v1/jobs/{job_id}")
def job(job_id: str):
    r = celery.AsyncResult(job_id)
    return {"job_id": job_id, "state": r.state}


@app.post("/api/v1/jobs/{job_id}/cancel")
def cancel(job_id: str):
    celery.control.revoke(job_id, terminate=True)
    return {"job_id": job_id, "state": "cancelled"}


@app.get("/api/v1/models")
def models():
    return [{"name": "mock-unet", "task": "classification", "version": "0.0.1"}]

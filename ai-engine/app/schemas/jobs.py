from typing import Any, Optional

from pydantic import BaseModel


class ClassificationRequest(BaseModel):
    run_id: str                 # UUID gerado pelo Laravel (idempotência)
    region_geojson: dict[str, Any]
    period_start: Optional[str] = None
    period_end: Optional[str] = None
    callback_url: str

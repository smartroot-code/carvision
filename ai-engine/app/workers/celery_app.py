from celery import Celery

from app.core.config import BROKER_URL, RESULT_BACKEND

celery = Celery("ai_engine", broker=BROKER_URL, backend=RESULT_BACKEND, include=["app.workers.tasks"])
celery.conf.task_routes = {"app.workers.tasks.classify_region": {"queue": "classification"}}
celery.conf.task_track_started = True

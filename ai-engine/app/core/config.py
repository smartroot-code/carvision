import os

BROKER_URL = os.getenv("BROKER_URL", "amqp://guest:guest@rabbitmq:5672//")
RESULT_BACKEND = os.getenv("RESULT_BACKEND", "redis://redis:6379/1")
SHARED_SECRET = os.getenv("CARVISION_SHARED_SECRET", "troque-este-segredo")

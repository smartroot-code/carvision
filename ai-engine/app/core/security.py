import hashlib
import hmac

from fastapi import HTTPException, Request

from .config import SHARED_SECRET


def sign(body: bytes) -> str:
    return hmac.new(SHARED_SECRET.encode(), body, hashlib.sha256).hexdigest()


async def verify_signature(request: Request) -> bytes:
    body = await request.body()
    if not hmac.compare_digest(sign(body), request.headers.get("X-CarVision-Signature", "")):
        raise HTTPException(status_code=401, detail="Assinatura inválida")
    return body

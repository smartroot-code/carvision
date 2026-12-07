#!/usr/bin/env bash
set -euo pipefail
REG=${REGISTRY:-registry.example.com/carvision}
docker build -t $REG/ai-engine-api:latest    -f ai-engine/Dockerfile.api ai-engine
docker build -t $REG/ai-engine-worker:latest -f ai-engine/Dockerfile.worker ai-engine
# docker build -t $REG/laravel:latest laravel   # requer Dockerfile de produção do Laravel
docker push $REG/ai-engine-api:latest && docker push $REG/ai-engine-worker:latest

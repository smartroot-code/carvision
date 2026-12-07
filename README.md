# CAR Vision — Template do projeto (protótipo)

Esqueleto executável da proposta técnica **CAR Vision**: monólito modular Laravel + serviços Python (FastAPI/Celery),
PostgreSQL/PostGIS, Redis, RabbitMQ, MinIO e Docker Swarm.

> **Atenção:** a classificação do protótipo é um **MOCK** (grade de polígonos com classes simuladas) para demonstrar o fluxo
> integrado. Os modelos reais (U-Net, DeepLabV3, Siamese) entram na Fase 3. As metas de F1/acurácia são experimentais.

## Conteúdo
```
laravel-overlay/   Camada CAR Vision (Domain/*, Jobs, API, migrations PostGIS, seeder, tela de mapa MapLibre)
ai-engine/         FastAPI + Celery (endpoints do doc. §7.2) com worker mock e pipeline stub
docker-compose.dev.yml   Ambiente local de demonstração
swarm/stack.yml    Stack Docker Swarm (réplicas iniciais da seção 9.1)
deploy/            build.sh · deploy.sh · migrate.sh
docs/              Roteiro do vídeo de 3 minutos
```

## Subir o protótipo (local)
Requisitos: Docker, Docker Compose, PHP 8.3+ e Composer (somente para gerar o esqueleto Laravel).

```bash
# 1) Gera o Laravel e aplica a camada CAR Vision em ./laravel
./laravel-overlay/install.sh ./laravel

# 2) Sobe a infraestrutura e os serviços
docker compose -f docker-compose.dev.yml up -d --build

# 3) Banco: extensão PostGIS, tabelas, classes e região piloto
docker compose -f docker-compose.dev.yml exec laravel composer install
docker compose -f docker-compose.dev.yml exec laravel php artisan key:generate
docker compose -f docker-compose.dev.yml exec laravel php artisan migrate --seed --seeder=CarVisionSeeder

# 4) Abra http://localhost:8000  → Processar região → clique nos polígonos para validar
```
RabbitMQ: http://localhost:15672 (guest/guest) · MinIO: http://localhost:9001 · AI Engine: http://localhost:8000/docs

## Fluxo implementado (doc. §7.3)
Laravel cria `ProcessingRun` → job `SubmitAIClassification` → FastAPI (assinatura HMAC) → RabbitMQ/Celery →
worker processa → callback autenticado → `ImportClassificationResults` grava no PostGIS → mapa exibe classes →
validação humana grava `cv_validation_decisions`.

## Próximos passos
1. Aquisição Sentinel-2 e COG no MinIO (`AcquireSatelliteImages`, `PrepareSatelliteImages`).
2. Substituir `workers/tasks.py` (mock) por inferência PyTorch em `services/pipeline.py`.
3. Autenticação (Fortify/Sanctum), permissões por instituição, AdminLTE 4.
4. Change detection, importação do CAR (`cv_rural_properties`), GeoServer, CesiumJS.
5. Trocar `CARVISION_SHARED_SECRET` e usar Docker secrets em produção.
# carvision

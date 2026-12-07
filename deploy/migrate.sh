#!/usr/bin/env bash
set -euo pipefail
docker exec -it "$(docker ps -qf name=carvision_laravel-web | head -1)" php artisan migrate --force

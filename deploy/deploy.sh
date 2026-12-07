#!/usr/bin/env bash
set -euo pipefail
docker stack deploy -c swarm/stack.yml carvision

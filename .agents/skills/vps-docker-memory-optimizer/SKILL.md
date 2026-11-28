---
name: vps-docker-memory-optimizer
description: Inspects and compresses Docker + Laravel runtime memory for low-RAM VPS deployments (2 vCPU, 4 GB RAM, 60 GB SSD running 4 concurrent Laravel containers + shared MariaDB). Use when auditing RAM usage, OOM kills, slow containers, or deploying new Laravel projects to the shared VPS.
---

# VPS Docker Memory Optimizer Agent Skill

## Target Hardware Budget (Hard Constraints)
- **VPS Specs**: 2 vCPU, 4 GB RAM (4,096 MB), 60 GB SSD
- **Workload**: 4 concurrent Laravel Docker containers + 1 shared MariaDB (`mariadb_docker`) + 1 reverse proxy on `optima` network.
- **Per-App Container Budget**:
  - Idle RSS target: **25–45 MB**
  - Active RSS target: **80–180 MB**
  - Hard `mem_limit`: **320 MB** (`memswap_limit: 512m`, `cpus: 0.50`, `pids_limit: 64`)
  - Shared image: `laravel-php83-compressed:latest` (Alpine `php:8.3-fpm-alpine` + Nginx)

## Mandatory Inspection Workflow

When asked to inspect, audit, or optimize memory on this project or the VPS:

1. **Run Runtime Introspection**
   - Inside project / container:
     ```bash
     php artisan app:inspect-memory --json
     ```
   - On VPS host (audits all running containers + host RAM/Swap/Disk):
     ```bash
     ./scripts/vps-docker-inspector.sh
     ```
2. **Check Critical Anti-Patterns (Fail Immediately if Found)**
   - `CMD ["php", "artisan", "serve", ...]` in `docker/Dockerfile` -> **MUST** use `php:8.3-fpm-alpine` + `nginx` with `pm = ondemand`.
   - `memory_limit = -1` on web SAPI or missing `Zend OPcache` -> **MUST** cap `memory_limit = 128M` and enable `opcache` (`memory_consumption = 64`, `jit = off`).
   - Missing `mem_limit`, `cpus`, `pids_limit`, or `logging.options.max-size` in `docker-compose.yml`.
   - `APP_DEBUG=true` or `APP_ENV=local` or `LOG_LEVEL=debug` in production `.env`.
   - Uncached Laravel config/routes (`bootstrap/cache/config.php` missing) or `require-dev` packages installed in `vendor/`.
   - Unbounded Eloquent/Query Builder `->get()` in report/export endpoints or uncached DB queries inside global middleware (e.g., `CheckRole`).
3. **Apply Safe Compression**
   - Host-wide safe cleanup & optimization:
     ```bash
     ./scripts/vps-docker-inspector.sh --compress
     ```
   - Per-project production vendor & cache compression:
     ```bash
     composer install --no-dev --optimize-autoloader --classmap-authoritative
     php artisan optimize
     ```
4. **Verify Before Finishing**
   - Confirm `docker compose config` parses cleanly.
   - Confirm `php artisan app:inspect-memory` reports `0 critical` in production.
   - Confirm total `mem_limit` across all 4 app containers + MariaDB stays under **2.5 GB**, leaving >= 1.5 GB for OS, kernel page cache, and burst headroom.

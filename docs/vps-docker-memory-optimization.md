# Desain & Implementasi Kompresi Memori Docker VPS (2 vCPU / 4 GB RAM / 60 GB SSD)

Dokumen ini berisi hasil introspeksi project `cms-keuriq` serta arsitektur kompresi memori untuk menjalankan **4 project Laravel secara bersamaan** pada 1 VPS berspesifikasi **2 vCPU, 4 GB RAM, 60 GB SSD** bersama 1 container `mariadb_docker`.

---

## 1. Hasil Introspeksi: Mengapa Project Ini Boros Memori di VPS?

| # | Temuan di Project | Dampak ke RAM / CPU / Disk (x4 Project) |
|---|---|---|
| 1 | **`CMD ["php", "artisan", "serve"]` pada `php:8.3-cli`** | PHP CLI memiliki `memory_limit = -1` (tanpa batas!). Menjaga 2 proses per container (parent `artisan` ~40 MB + server child ~60-150 MB). Jika `PHP_CLI_SERVER_WORKERS=4` aktif -> **20 proses PHP** tanpa berbagi OPcache! |
| 2 | **OPcache tidak terpasang** | `docker/Dockerfile` tidak menginstall ekstensi `opcache`. Setiap request HTTP membaca & mengkompilasi ulang ratusan file `vendor/` (87 MB) dari disk ke RAM baru. |
| 3 | **Aset statis (`public/assets` = 23 MB) dilayani oleh PHP** | Setiap request CSS/JS/font/gambar membangunkan proses PHP, memakan RAM & memblokir worker. |
| 4 | **Base image Debian (`php:8.3-cli`) + dev libraries + tanpa `.dockerignore`** | Ukuran image ~500-550 MB. Jika 4 project mem-build image sendiri-sendiri -> >2 GB SSD terpakai dan kernel Linux gagal berbagi page cache memori antar container. |
| 5 | **Tidak ada resource limit di `docker-compose.yml`** | Tanpa `mem_limit`, `cpus`, `pids_limit`, dan rotasi log `max-size`, 1 container yang spike akan memicu OOM Killer (sering mematikan `mariadb_docker`). |
| 6 | **Konfigurasi Laravel masih mode dev (`.env`)** | `APP_ENV=local`, `APP_DEBUG=true`, `LOG_LEVEL=debug`, `bootstrap/cache` tidak punya `config.php` & `routes`, dan `vendor/` masih berisi `require-dev` (`phpunit`, `faker`, `pint`, dll). |
| 7 | **Beban DB & Query di Kode** | `SESSION_DRIVER=database` + `CACHE_STORE=database` di 4 project sekaligus menekan `mariadb_docker`. Middleware `CheckRole` meng-query tabel `menu` & `role_menu` di setiap request, dan `ArusKasController::loadData` mengambil semua baris (`->get()`) ke memori tanpa paginasi. |

---

## 2. Arsitektur Kompresi & Anggaran Memori (4 GB RAM)

### Pergantian Stack Runtime
- **Sebelum**: `php:8.3-cli` (Debian ~520 MB) + `php artisan serve` (no OPcache, `memory_limit=-1`, PHP melayani static files).
- **Sesudah**: `php:8.3-fpm-alpine` + `nginx` (~130 MB shared image) dengan **`pm = ondemand`**:
  - Saat idle, **0 worker PHP-FPM** berada di RAM (hanya master PHP-FPM + 1 worker Nginx = **~25–40 MB RSS/container**).
  - Saat ada traffic, PHP-FPM spawn hingga `max_children = 4` worker dengan **shared OPcache (64 MB)**, `memory_limit = 128M`, `opcache.jit = off`, `pm.process_idle_timeout = 15s`, dan `pm.max_requests = 300`.
  - Nginx melayani seluruh `public/assets` (23 MB) langsung dengan gzip + browser cache tanpa menyentuh PHP.
  - Endpoint `/healthz` dilayani langsung oleh Nginx tanpa membangunkan PHP-FPM atau menyentuh MariaDB.

### Proyeksi Alokasi RAM (Total 4.096 MB)

| Komponen | Sebelum (Estimasi) | Sesudah (Idle) | Sesudah (Beban Aktif) | Hard Limit |
|---|---|---|---|---|
| OS Linux + Docker Daemon | ~500 MB | ~480 MB | ~520 MB | — |
| Shared MariaDB (`mariadb_docker`) | ~800–1.500 MB | ~450 MB | ~600 MB | `768m` |
| Reverse Proxy (Nginx/Caddy) | ~80 MB | ~50 MB | ~80 MB | `128m` |
| **4× Laravel Containers** | **~1.200–2.400 MB** | **~120–160 MB** | **~400–720 MB** | **4 × `320m` = `1.280m`** |
| **Total Terpakai** | **~2.580–4.480 MB (OOM!)** | **~1.100 MB** | **~1.600–1.920 MB** | **Max ~2.7 GB** |
| **Sisa Headroom / Page Cache** | **0 MB (Swap Thrashing)** | **~2.990 MB** | **~2.170 MB** | **Aman dari OOM** |

---

## 3. Komponen Implementasi di Repo Ini

1. **Docker Compressed Stack**:
   - `docker/Dockerfile` — Multi-clean Alpine (`php:8.3-fpm-alpine` + Nginx + OPcache).
   - `docker/php/php.ini` — Pembatasan `memory_limit=128M`, OPcache 64 MB, `jit=off`.
   - `docker/php/www.conf` — PHP-FPM `pm = ondemand`, `max_children = 4`, `idle_timeout = 15s`.
   - `docker/nginx/nginx.conf` & `docker/nginx/default.conf` — Port `8000` (100% drop-in compatible), static asset caching, gzip, `/healthz`.
   - `docker/entrypoint.sh` — Entrypoint POSIX `sh` ringan tanpa Supervisor/Python (hemat ~30 MB/container), auto `php artisan optimize` di production.
   - `docker-compose.yml` & `.dockerignore` — Hard limits (`320m` RAM, `0.50` CPU, `64` PIDs), log rotation (`10m × 3`), shared image tag `laravel-php83-compressed:latest`.
2. **Inspection & Compression Toolkit**:
   - `scripts/vps-docker-inspector.sh` — Script inspeksi & kompresi level VPS host (`--compress`, `--json`).
   - `app/Console/Commands/InspectMemoryCommand.php` — Perintah `php artisan app:inspect-memory` (`--json`, `--fix`).
3. **AI Agent Skill**:
   - `.agents/skills/vps-docker-memory-optimizer/SKILL.md` — Skill otomatis untuk AI agent agar selalu menjaga anggaran memori VPS saat memodifikasi atau mendeploy ke-4 project.

---

## 4. Panduan Rollout ke 4 Project di VPS

### A. Build 1 Shared Image (Cukup Sekali di VPS!)
Karena keempat project memakai Dockerfile yang sama, gunakan nama image yang sama (`laravel-php83-compressed:latest`):
```bash
# Di project pertama (mis. cms-keuriq):
docker compose build
docker compose up -d

# Di project ke-2, ke-3, dan ke-4 (salin folder docker/, .dockerignore, dan docker-compose.yml):
docker compose up -d --no-build
```

### B. Wajib Ubah `.env` Production di VPS (Ke-4 Project)
```env
APP_ENV=production
APP_DEBUG=false
LOG_CHANNEL=stderr
LOG_LEVEL=warning
SESSION_DRIVER=file
CACHE_STORE=file
```
> Mengganti `SESSION_DRIVER=file` & `CACHE_STORE=file` (atau Redis ringan 64 MB) mengurangi ribuan query/menit ke `mariadb_docker`.

### C. Bersihkan `vendor/` dari Dev Dependencies di VPS
```bash
docker exec <container_name> composer install --no-dev --optimize-autoloader --classmap-authoritative
docker exec <container_name> php artisan optimize
```

### D. Tuning Host VPS & MariaDB (Direkomendasikan)
1. **Aktifkan 2 GB Swap / ZRAM** (pengaman terakhir agar Linux tidak OOM-kill):
   ```bash
   sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile
   sudo mkswap /swapfile && sudo swapon /swapfile
   echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
   sudo sysctl vm.swappiness=20
   ```
2. **Tuning MariaDB (`mariadb_docker`)** agar RAM tidak membengkak:
   ```ini
   [mysqld]
   innodb_buffer_pool_size = 384M
   max_connections = 60
   table_open_cache = 400
   tmp_table_size = 32M
   max_heap_table_size = 32M
   performance_schema = OFF
   ```
3. **Jadwalkan Inspeksi Otomatis (Cron di VPS)**:
   ```cron
   0 3 * * * /path/to/cms-keuriq/scripts/vps-docker-inspector.sh --compress >> /var/log/vps-docker-inspector.log 2>&1
   ```

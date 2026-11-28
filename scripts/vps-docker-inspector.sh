#!/usr/bin/env bash
# =============================================================================
# VPS Docker Memory Inspector & Compressor
# Designed for: 2 vCPU / 4 GB RAM / 60 GB SSD running 4 Laravel containers
# Usage:
#   ./scripts/vps-docker-inspector.sh             # Full inspection report
#   ./scripts/vps-docker-inspector.sh --compress  # Inspect + safe compression
#   ./scripts/vps-docker-inspector.sh --json      # JSON summary for agents/cron
# =============================================================================
set -euo pipefail

MODE="inspect"
for arg in "$@"; do
    case "$arg" in
        --compress) MODE="compress" ;;
        --json)     MODE="json" ;;
        -h|--help)
            echo "Usage: $0 [--compress | --json]"
            echo "  (default)   Run full VPS & Docker memory inspection"
            echo "  --compress  Run safe compression (artisan optimize, log trim, docker prune)"
            echo "  --json      Output machine-readable JSON summary"
            exit 0
            ;;
    esac
done

RED='\033[0;31m'
YELLOW='\033[1;33m'
GREEN='\033[0;32m'
CYAN='\033[0;36m'
BOLD='\033[1m'
NC='\033[0m'

ISSUES=0
WARNINGS=0
FINDINGS=()

add_issue() {
    ISSUES=$((ISSUES + 1))
    FINDINGS+=("CRITICAL: $1")
    if [ "$MODE" != "json" ]; then
        printf "${RED}[CRITICAL]${NC} %s\n" "$1"
    fi
}

add_warn() {
    WARNINGS=$((WARNINGS + 1))
    FINDINGS+=("WARNING: $1")
    if [ "$MODE" != "json" ]; then
        printf "${YELLOW}[WARNING] ${NC} %s\n" "$1"
    fi
}

add_ok() {
    if [ "$MODE" != "json" ]; then
        printf "${GREEN}[OK]      ${NC} %s\n" "$1"
    fi
}

section() {
    if [ "$MODE" != "json" ]; then
        printf "\n${BOLD}${CYAN}=== %s ===${NC}\n" "$1"
    fi
}

# -----------------------------------------------------------------------------
# 1. Host Resource Check (Linux & macOS compatible)
# -----------------------------------------------------------------------------
section "1. Host System Resources"
HOST_OS="$(uname -s)"
HOST_RAM_MB=0
HOST_RAM_USED_MB=0
HOST_SWAP_MB=0

if [ "$HOST_OS" = "Linux" ] && command -v free >/dev/null 2>&1; then
    HOST_RAM_MB=$(free -m | awk '/^Mem:/ {print $2}')
    HOST_RAM_USED_MB=$(free -m | awk '/^Mem:/ {print $3}')
    HOST_SWAP_MB=$(free -m | awk '/^Swap:/ {print $2}')
    if [ "$MODE" != "json" ]; then
        free -h
        echo ""
        df -h / | awk 'NR==1 || NR==2 {print}'
    fi
    if [ "$HOST_SWAP_MB" -lt 1024 ]; then
        add_warn "Swap/ZRAM hanya ${HOST_SWAP_MB} MB. Untuk VPS 4 GB RAM + 4 container, aktifkan 2 GB ZRAM/Swap sebagai pengaman OOM."
    else
        add_ok "Swap/ZRAM aktif: ${HOST_SWAP_MB} MB."
    fi
elif [ "$HOST_OS" = "Darwin" ]; then
    HOST_RAM_MB=$(( $(sysctl -n hw.memsize) / 1024 / 1024 ))
    if [ "$MODE" != "json" ]; then
        echo "OS: macOS (dev environment) | Total RAM: ${HOST_RAM_MB} MB"
    fi
fi

# -----------------------------------------------------------------------------
# 2. Docker Containers Overview & Limits Check
# -----------------------------------------------------------------------------
section "2. Docker Containers Memory & Resource Limits"
if ! command -v docker >/dev/null 2>&1; then
    add_issue "Docker CLI tidak ditemukan."
    exit 1
fi

if ! docker info >/dev/null 2>&1; then
    add_issue "Docker daemon tidak berjalan atau tidak dapat diakses."
    exit 1
fi

CONTAINERS=$(docker ps --format '{{.Names}}')
CONTAINER_COUNT=0
if [ -z "$CONTAINERS" ]; then
    add_warn "Tidak ada container yang sedang berjalan."
else
    if [ "$MODE" != "json" ]; then
        docker stats --no-stream --format "table {{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}\t{{.MemPerc}}\t{{.PIDs}}"
        echo ""
    fi

    for c in $CONTAINERS; do
        CONTAINER_COUNT=$((CONTAINER_COUNT + 1))
        MEM_LIMIT=$(docker inspect --format '{{.HostConfig.Memory}}' "$c")
        OOM_KILLED=$(docker inspect --format '{{.State.OOMKilled}}' "$c")
        RESTARTS=$(docker inspect --format '{{.RestartCount}}' "$c")
        LOG_MAX=$(docker inspect --format '{{index .HostConfig.LogConfig.Config "max-size"}}' "$c" 2>/dev/null || echo "")

        if [ "$MEM_LIMIT" = "0" ]; then
            add_issue "Container '$c' TIDAK punya mem_limit (unlimited). Risiko OOM Killer mematikan MariaDB/container lain!"
        else
            MEM_LIMIT_MB=$(( MEM_LIMIT / 1024 / 1024 ))
            add_ok "Container '$c' mem_limit: ${MEM_LIMIT_MB} MB"
        fi

        if [ "$OOM_KILLED" = "true" ]; then
            add_issue "Container '$c' pernah terkena OOMKilled! (RestartCount=${RESTARTS})"
        fi

        if [ -z "$LOG_MAX" ]; then
            add_warn "Container '$c' tidak punya batas rotasi log (logging.options.max-size)."
        fi
    done
fi

# -----------------------------------------------------------------------------
# 3. Deep PHP / Laravel Runtime Introspection
# -----------------------------------------------------------------------------
section "3. Deep PHP / Laravel Container Audit"
for c in $CONTAINERS; do
    # Cek apakah container menjalankan PHP
    if docker exec "$c" sh -c 'command -v php >/dev/null 2>&1' 2>/dev/null; then
        if [ "$MODE" != "json" ]; then
            printf "\n${BOLD}--- Container: %s ---${NC}\n" "$c"
        fi

        # 3a. Cek apakah masih menggunakan php artisan serve
        PROC_LIST=$(docker exec "$c" sh -c 'ps aux 2>/dev/null || ps -ef 2>/dev/null' 2>/dev/null || true)
        if echo "$PROC_LIST" | grep -q "artisan serve"; then
            add_issue "[$c] Masih menggunakan 'php artisan serve' (dev server)! Ganti ke php:8.3-fpm-alpine + nginx (pm=ondemand)."
        else
            add_ok "[$c] Tidak menggunakan 'php artisan serve'."
        fi

        # 3b. Cek PHP memory_limit & OPcache
        PHP_INFO=$(docker exec "$c" php -r '
            echo "MEM=" . ini_get("memory_limit") . "\n";
            echo "OPCACHE=" . (extension_loaded("Zend OPcache") ? "loaded" : "missing") . "\n";
            echo "OPCACHE_ON=" . (ini_get("opcache.enable") ? "1" : "0") . "\n";
        ' 2>/dev/null || true)

        PHP_MEM=$(echo "$PHP_INFO" | awk -F= '/^MEM=/{print $2}')
        PHP_OPCACHE=$(echo "$PHP_INFO" | awk -F= '/^OPCACHE=/{print $2}')

        if [ "$PHP_MEM" = "-1" ]; then
            add_warn "[$c] PHP CLI memory_limit=-1 (normal untuk CLI, pastikan php-fpm membatasi 128M)."
        else
            add_ok "[$c] PHP memory_limit=${PHP_MEM}"
        fi

        if [ "$PHP_OPCACHE" != "loaded" ]; then
            add_issue "[$c] Ekstensi OPcache TIDAK terpasang! Setiap request mengkompilasi ulang vendor PHP ke RAM."
        else
            add_ok "[$c] Ekstensi OPcache terpasang."
        fi

        # 3c. Cek konfigurasi Laravel jika /app/artisan ada
        if docker exec "$c" sh -c '[ -f /app/artisan ]' 2>/dev/null; then
            LARAVEL_ENV=$(docker exec "$c" sh -c '
                APP_ENV_VAL=$(grep -E "^APP_ENV=" /app/.env 2>/dev/null | cut -d= -f2 || echo "")
                APP_DEBUG_VAL=$(grep -E "^APP_DEBUG=" /app/.env 2>/dev/null | cut -d= -f2 || echo "")
                CFG_CACHE=$([ -f /app/bootstrap/cache/config.php ] && echo "yes" || echo "no")
                RTE_CACHE=$(ls /app/bootstrap/cache/routes-*.php >/dev/null 2>&1 && echo "yes" || echo "no")
                LOG_KB=$(du -k /app/storage/logs/laravel.log 2>/dev/null | awk "{print \$1}" || echo "0")
                DEV_VENDOR=$([ -d /app/vendor/phpunit ] && echo "yes" || echo "no")
                echo "ENV=$APP_ENV_VAL"
                echo "DEBUG=$APP_DEBUG_VAL"
                echo "CFG_CACHE=$CFG_CACHE"
                echo "RTE_CACHE=$RTE_CACHE"
                echo "LOG_KB=${LOG_KB:-0}"
                echo "DEV_VENDOR=$DEV_VENDOR"
            ' 2>/dev/null || true)

            L_ENV=$(echo "$LARAVEL_ENV" | awk -F= '/^ENV=/{print $2}')
            L_DEBUG=$(echo "$LARAVEL_ENV" | awk -F= '/^DEBUG=/{print $2}')
            L_CFG=$(echo "$LARAVEL_ENV" | awk -F= '/^CFG_CACHE=/{print $2}')
            L_RTE=$(echo "$LARAVEL_ENV" | awk -F= '/^RTE_CACHE=/{print $2}')
            L_LOG=$(echo "$LARAVEL_ENV" | awk -F= '/^LOG_KB=/{print $2}')
            L_DEV=$(echo "$LARAVEL_ENV" | awk -F= '/^DEV_VENDOR=/{print $2}')

            if [ "$L_DEBUG" = "true" ]; then
                add_issue "[$c] APP_DEBUG=true di .env! Matikan (APP_DEBUG=false) di VPS production."
            fi
            if [ "$L_ENV" != "production" ]; then
                add_warn "[$c] APP_ENV=${L_ENV:-unset} (seharusnya production di VPS)."
            fi
            if [ "$L_CFG" = "no" ] || [ "$L_RTE" = "no" ]; then
                add_warn "[$c] Laravel config/route cache belum aktif (bootstrap/cache). Jalankan 'php artisan optimize'."
            else
                add_ok "[$c] Laravel config & route cache aktif."
            fi
            if [ "${L_LOG:-0}" -gt 10240 ]; then
                add_warn "[$c] storage/logs/laravel.log berukuran $(( L_LOG / 1024 )) MB."
            fi
            if [ "$L_DEV" = "yes" ]; then
                add_warn "[$c] Dev dependencies (phpunit, dll) terpasang di vendor/. Gunakan 'composer install --no-dev --optimize-autoloader'."
            fi

            # Mode --compress: optimasi aman langsung di container
            if [ "$MODE" = "compress" ]; then
                printf "${CYAN}[COMPRESS]${NC} Menjalankan optimasi aman pada '%s'...\n" "$c"
                if [ "$L_ENV" = "production" ]; then
                    docker exec "$c" php /app/artisan optimize --no-interaction >/dev/null 2>&1 || true
                    add_ok "[$c] php artisan optimize selesai."
                fi
                if [ "${L_LOG:-0}" -gt 10240 ]; then
                    docker exec "$c" sh -c ': > /app/storage/logs/laravel.log' 2>/dev/null || true
                    add_ok "[$c] laravel.log (>10 MB) telah dikosongkan."
                fi
            fi
        fi
    fi
done

# -----------------------------------------------------------------------------
# 4. Docker Disk & Shared Image Efficiency
# -----------------------------------------------------------------------------
section "4. Docker Disk Usage (60 GB SSD Check)"
if [ "$MODE" != "json" ]; then
    docker system df
fi

if [ "$MODE" = "compress" ]; then
    printf "\n${CYAN}[COMPRESS]${NC} Membersihkan dangling images & build cache...\n"
    docker image prune -f >/dev/null 2>&1 || true
    docker builder prune -f --keep-storage=500MB >/dev/null 2>&1 || true
    add_ok "Docker image & build cache pruning selesai."
fi

# -----------------------------------------------------------------------------
# 5. Summary Output
# -----------------------------------------------------------------------------
if [ "$MODE" = "json" ]; then
    printf '{"host_os":"%s","host_ram_mb":%d,"host_swap_mb":%d,"running_containers":%d,"critical_issues":%d,"warnings":%d}\n' \
        "$HOST_OS" "$HOST_RAM_MB" "$HOST_SWAP_MB" "$CONTAINER_COUNT" "$ISSUES" "$WARNINGS"
else
    section "5. Ringkasan Inspeksi"
    echo "Running Containers : $CONTAINER_COUNT"
    echo "Critical Issues    : $ISSUES"
    echo "Warnings           : $WARNINGS"
    if [ "$ISSUES" -gt 0 ]; then
        printf "\n${YELLOW}Tips:${NC} Jalankan ulang dengan flag ${BOLD}--compress${NC} untuk optimasi aman otomatis.\n"
    fi
fi

#!/usr/bin/env bash
#
# Deploy script — Yayasan Peduli Lingkungan Hidup Indonesia (Laravel)
#
# Pemakaian:
#   ./deploy.sh                 Deploy biasa (pull, composer, migrate, cache)
#   ./deploy.sh --seed          Deploy + isi data awal (HANYA untuk instalasi pertama)
#   ./deploy.sh --with-dev      Pasang juga dependensi dev (untuk server development)
#   ./deploy.sh --no-pull       Lewati git pull (pakai kode yang sudah ada)
#
# Variabel opsional:
#   BRANCH=main        Branch yang di-deploy (default: main)
#   PHP_BIN=php        Binary PHP (mis. PHP_BIN=php8.4)
#   COMPOSER_BIN=composer

set -Eeuo pipefail

BRANCH="${BRANCH:-main}"
PHP_BIN="${PHP_BIN:-php}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"

RUN_SEED=false
WITH_DEV=false
DO_PULL=true

for arg in "$@"; do
    case "$arg" in
        --seed) RUN_SEED=true ;;
        --with-dev) WITH_DEV=true ;;
        --no-pull) DO_PULL=false ;;
        -h|--help) sed -n '3,14p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) echo "Argumen tidak dikenal: $arg (lihat ./deploy.sh --help)"; exit 1 ;;
    esac
done

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

GIT=(git -c "safe.directory=$APP_DIR")
ARTISAN=("$PHP_BIN" artisan)
MAINTENANCE_ON=false

step() { printf '\n\033[1;32m==>\033[0m \033[1m%s\033[0m\n' "$*"; }
warn() { printf '\033[1;33m[!]\033[0m %s\n' "$*"; }
fail() { printf '\033[1;31m[x]\033[0m %s\n' "$*"; exit 1; }

on_error() {
    local line="$1"
    printf '\n\033[1;31m[x] Deploy GAGAL di baris %s.\033[0m\n' "$line"
    if [[ "$MAINTENANCE_ON" == true ]]; then
        warn "Mengaktifkan kembali website (keluar dari maintenance mode)..."
        "${ARTISAN[@]}" up || true
    fi
}
trap 'on_error $LINENO' ERR

# ---------------------------------------------------------------------------
step "Pemeriksaan awal"

command -v "$PHP_BIN" >/dev/null || fail "PHP tidak ditemukan ($PHP_BIN)."
command -v "$COMPOSER_BIN" >/dev/null || fail "Composer tidak ditemukan ($COMPOSER_BIN)."
command -v git >/dev/null || fail "git tidak ditemukan."

[[ -f .env ]] || fail "File .env belum ada. Salin dari .env.example lalu isi (APP_KEY, APP_URL, dll)."
grep -qE '^APP_KEY=.+' .env || fail "APP_KEY kosong. Jalankan: $PHP_BIN artisan key:generate"

if grep -qE '^APP_DEBUG=true' .env && grep -qE '^APP_ENV=production' .env; then
    warn "APP_DEBUG=true di production — sebaiknya ubah menjadi false."
fi

for dir in storage bootstrap/cache; do
    [[ -w "$dir" ]] || fail "Folder '$dir' tidak bisa ditulis oleh user $(whoami)."
done

echo "Direktori : $APP_DIR"
echo "PHP       : $("$PHP_BIN" -r 'echo PHP_VERSION;')"
echo "Branch    : $BRANCH"

# ---------------------------------------------------------------------------
if [[ "$DO_PULL" == true ]]; then
    step "Mengambil kode terbaru dari origin/$BRANCH"

    if [[ -n "$("${GIT[@]}" status --porcelain --untracked-files=no)" ]]; then
        "${GIT[@]}" status --short --untracked-files=no
        fail "Ada perubahan lokal yang belum di-commit. Commit/stash dulu agar pull tidak bentrok."
    fi

    "${GIT[@]}" fetch --prune origin
    "${GIT[@]}" checkout "$BRANCH"
    "${GIT[@]}" pull --ff-only origin "$BRANCH"
    echo "Commit aktif: $("${GIT[@]}" log -1 --format='%h %s')"
fi

# ---------------------------------------------------------------------------
step "Mengaktifkan maintenance mode"
"${ARTISAN[@]}" down --retry=15 || warn "Gagal masuk maintenance mode, lanjut."
MAINTENANCE_ON=true

# ---------------------------------------------------------------------------
step "Memasang dependensi Composer"
COMPOSER_FLAGS=(install --no-interaction --prefer-dist --optimize-autoloader)
if [[ "$WITH_DEV" == false ]]; then
    COMPOSER_FLAGS+=(--no-dev)
fi
"$COMPOSER_BIN" "${COMPOSER_FLAGS[@]}"

# ---------------------------------------------------------------------------
step "Menjalankan migrasi database"
"${ARTISAN[@]}" migrate --force

if [[ "$RUN_SEED" == true ]]; then
    step "Mengisi data awal (db:seed)"
    warn "Seeder akan mengembalikan teks pengaturan ke isi awal dari folder bahan/."
    "${ARTISAN[@]}" db:seed --force
fi

# ---------------------------------------------------------------------------
step "Menautkan storage publik"
if [[ -L public/storage ]]; then
    echo "public/storage sudah ada."
else
    "${ARTISAN[@]}" storage:link
fi

# ---------------------------------------------------------------------------
step "Membangun ulang cache aplikasi"
"${ARTISAN[@]}" optimize:clear
"${ARTISAN[@]}" optimize
"${ARTISAN[@]}" queue:restart || true

# ---------------------------------------------------------------------------
step "Menonaktifkan maintenance mode"
"${ARTISAN[@]}" up
MAINTENANCE_ON=false

step "Deploy selesai ✅"

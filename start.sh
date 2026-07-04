#!/usr/bin/env bash
set -e

export PATH="/opt/homebrew/opt/php@8.3/bin:/opt/homebrew/opt/php@8.3/sbin:$PATH"

ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$ROOT"

echo "Starting Classifieds Marketplace..."

# Backend
cd backend
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi
php artisan migrate --force --no-interaction 2>/dev/null || php artisan migrate:fresh --seed --force
php artisan serve --host=127.0.0.1 --port=8000 &
BACKEND_PID=$!

# Frontend
cd ../frontend
export NUXT_PUBLIC_API_BASE=http://127.0.0.1:8000/api/v1
export NUXT_PUBLIC_APP_URL=http://127.0.0.1:3000
export TMPDIR=/tmp

if [ ! -d .output/server ]; then
  echo "Building frontend (first run)..."
  npm run build
fi

node .output/server/index.mjs &
FRONTEND_PID=$!

echo ""
echo "✓ Backend API:  http://127.0.0.1:8000/api/v1"
echo "✓ Livewire app: http://127.0.0.1:8000/app/login"
echo "✓ Admin panel:  http://127.0.0.1:8000/admin"
echo "✓ Public site:  http://127.0.0.1:3000/en"
echo ""
echo "Admin: admin@classifieds.test / password"
echo "Press Ctrl+C to stop"

trap "kill $BACKEND_PID $FRONTEND_PID 2>/dev/null" EXIT
wait

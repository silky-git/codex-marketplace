#!/bin/sh
set -e

ENV_FILE="/usr/share/nginx/html/env.js"

# Collect only the keys we care about; keep old key for compat
cat > "$ENV_FILE" <<EOF
// generated at container start
window.__ENV = {
  BASE_URL: "${BASE_URL:-}",
  VUE_APP_BASE_URL: "${VUE_APP_BASE_URL:-}",
  NUXT_HOST: "${NUXT_HOST:-0.0.0.0}"
};
EOF

# (Optional) sanity log
echo "[entrypoint] wrote $(wc -c < "$ENV_FILE") bytes to $ENV_FILE"
exec "$@"

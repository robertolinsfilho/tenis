#!/bin/bash
# Renova o certificado Let's Encrypt de villasimportados.com.br
# e recarrega o nginx do Docker Compose.
#
# Uso (no servidor, como root):
#   bash /var/www/vsimports/deploy/renew-ssl.sh
#   bash /var/www/vsimports/deploy/renew-ssl.sh --force   # força renovação mesmo se ainda válido
set -euo pipefail

DOMAIN="villasimportados.com.br"
APP_DIR="${APP_DIR:-/var/www/vsimports}"
WEBROOT="${WEBROOT:-$APP_DIR/public}"
COMPOSE_FILE="${COMPOSE_FILE:-$APP_DIR/docker-compose.prod.yml}"
EMAIL="${CERTBOT_EMAIL:-sac@villasimportados.com.br}"

FORCE=0
for arg in "$@"; do
  case "$arg" in
    --force|-f) FORCE=1 ;;
    -h|--help)
      echo "Usage: $0 [--force]"
      exit 0
      ;;
  esac
done

if [[ "$(id -u)" -ne 0 ]]; then
  echo "Execute como root (sudo)." >&2
  exit 1
fi

if ! command -v certbot >/dev/null 2>&1; then
  echo "Instalando certbot..."
  if command -v apt-get >/dev/null 2>&1; then
    export DEBIAN_FRONTEND=noninteractive
    apt-get update -qq
    apt-get install -y -qq certbot
  else
    echo "certbot não encontrado e apt-get indisponível." >&2
    exit 1
  fi
fi

mkdir -p "$WEBROOT/.well-known/acme-challenge"
chmod -R a+rX "$WEBROOT/.well-known" || true

CERTBOT_ARGS=(
  certonly
  --webroot
  -w "$WEBROOT"
  -d "$DOMAIN"
  -d "www.$DOMAIN"
  --email "$EMAIL"
  --agree-tos
  --non-interactive
  --keep-until-expiring
)

if [[ "$FORCE" -eq 1 ]]; then
  CERTBOT_ARGS+=(--force-renewal)
fi

echo "==> Renovando certificado de $DOMAIN (webroot: $WEBROOT)"
certbot "${CERTBOT_ARGS[@]}"

LIVE_DIR="/etc/letsencrypt/live/$DOMAIN"
if [[ ! -f "$LIVE_DIR/fullchain.pem" || ! -f "$LIVE_DIR/privkey.pem" ]]; then
  echo "Certificado não encontrado em $LIVE_DIR" >&2
  exit 1
fi

echo "==> Datas do certificado:"
openssl x509 -in "$LIVE_DIR/fullchain.pem" -noout -dates -subject

reload_nginx() {
  if [[ -f "$COMPOSE_FILE" ]] && command -v docker >/dev/null 2>&1; then
    if docker compose -f "$COMPOSE_FILE" ps --status running 2>/dev/null | grep -q nginx; then
      echo "==> Recarregando nginx (docker compose)"
      docker compose -f "$COMPOSE_FILE" exec -T nginx nginx -s reload
      return 0
    fi
    if docker ps --format '{{.Names}}' | grep -qx 'vsimports-nginx'; then
      echo "==> Recarregando container vsimports-nginx"
      docker exec vsimports-nginx nginx -s reload
      return 0
    fi
  fi
  echo "Aviso: nginx Docker não encontrado; reinicie o nginx manualmente." >&2
  return 1
}

reload_nginx || true

echo "==> Pronto. Verifique: https://$DOMAIN"

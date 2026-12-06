#!/bin/bash
# Instala renovação automática diária do certificado SSL via cron.
# Uso (no servidor, como root):
#   bash /var/www/vsimports/deploy/install-ssl-renewal.sh
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/vsimports}"
RENEW_SCRIPT="$APP_DIR/deploy/renew-ssl.sh"
CRON_FILE="/etc/cron.d/vsimports-ssl-renewal"
LOG_FILE="/var/log/vsimports-ssl-renewal.log"

if [[ "$(id -u)" -ne 0 ]]; then
  echo "Execute como root (sudo)." >&2
  exit 1
fi

if [[ ! -f "$RENEW_SCRIPT" ]]; then
  echo "Script não encontrado: $RENEW_SCRIPT" >&2
  exit 1
fi

chmod +x "$RENEW_SCRIPT"

# Renova diariamente às 03:17; certbot só renova se faltar < 30 dias.
cat > "$CRON_FILE" <<EOF
# Renovação automática Let's Encrypt — VS IMPORTS / villasimportados.com.br
SHELL=/bin/bash
PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin
17 3 * * * root "$RENEW_SCRIPT" >> "$LOG_FILE" 2>&1
EOF

chmod 644 "$CRON_FILE"
touch "$LOG_FILE"
chmod 640 "$LOG_FILE"

echo "Cron instalado em $CRON_FILE"
echo "Log: $LOG_FILE"
echo "Teste agora: bash $RENEW_SCRIPT --force"

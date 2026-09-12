#!/bin/bash
curl -sS -o /tmp/ip-probe.json -w "http=%{http_code}\n" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"handle":"villasimportados","order_nsu":"probe-1","items":[{"quantity":1,"price":100,"description":"Teste VS IMPORTS"}]}' \
  https://api.checkout.infinitepay.io/links
python3 - <<'PY'
import json
from pathlib import Path
raw = Path("/tmp/ip-probe.json").read_text(encoding="utf-8", errors="replace")
print(raw[:400])
try:
    data = json.loads(raw)
except Exception:
    print("not_json")
else:
    url = data.get("checkout_url") or data.get("url") or data.get("link")
    print("has_url=" + ("yes" if url else "no"))
PY
docker exec vsimports-app php artisan tinker --execute="echo app(App\Services\InfinitePayClient::class)->configured() ? 'configured' : 'not_configured';"

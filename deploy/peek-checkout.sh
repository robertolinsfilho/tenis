#!/bin/bash
URL=$(curl -sS -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"handle":"villasimportados","order_nsu":"peek-mode","items":[{"quantity":1,"price":100,"description":"Peek"}]}' \
  https://api.checkout.infinitepay.io/links | python3 -c "import sys,json; print(json.load(sys.stdin).get('url',''))")
echo "url_host=$(python3 - <<PY
from urllib.parse import urlparse
print(urlparse('$URL').netloc)
PY
)"
curl -sL -A "Mozilla/5.0" "$URL" | tr '\n' ' ' | python3 - <<'PY'
import sys,re
html=sys.stdin.read()
for word in ['teste','Teste','TESTE','sandbox','Sandbox','produção','producao','demo']:
    if word.lower() in html.lower():
        print('found', word)
# print title-ish
m=re.search(r'<title[^>]*>(.*?)</title>', html, re.I)
print('title', m.group(1)[:80] if m else 'none')
print('len', len(html))
PY

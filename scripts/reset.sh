#!/usr/bin/env bash
set -euo pipefail

echo "[*] Stopping containers and removing volumes..."
docker compose down -v

echo "[*] Rebuilding and starting clean CTF environment..."
docker compose up -d --build

echo "[*] Waiting for web service on http://127.0.0.1:8080 ..."
for i in $(seq 1 30); do
  if curl -fsS http://127.0.0.1:8080/login.html >/dev/null 2>&1; then
    echo "[+] Environment is up and ready at http://127.0.0.1:8080"
    exit 0
  fi
  sleep 1
done

echo "[-] Web service did not respond in time."
exit 1

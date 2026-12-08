#!/usr/bin/env bash
# AzinaNet — khoi dong nhanh (web may chu) tren may Mint.
# Chay:  ./khoi-dong.sh
# An toan khi chay lai: web dang chay roi thi bo qua, khong mo trung.
set -u
cd "$(dirname "$0")"

PHP=/home/billy/tools-portable/php
CONG_WEB=8764
LOG_WEB=/tmp/azinanet-web.log

echo "=== AzinaNet khoi dong ==="

# --- Web may chu (nhan du lieu do + trang bao cao) ---
if ss -tln 2>/dev/null | grep -q ":$CONG_WEB "; then
  echo "Web: da chay san o cong $CONG_WEB, bo qua."
else
  setsid nohup "$PHP" artisan serve --host=0.0.0.0 --port=$CONG_WEB >"$LOG_WEB" 2>&1 < /dev/null &
  sleep 4
  if ss -tln 2>/dev/null | grep -q ":$CONG_WEB "; then
    echo "Web: da khoi dong (http://192.168.0.49:$CONG_WEB) — log: $LOG_WEB"
  else
    echo "Web: KHOI DONG THAT BAI — xem log: $LOG_WEB"
  fi
fi

# --- Kiem tra song: trang dang nhap + API health ---
MA_LOGIN=$(curl -s -o /dev/null -w "%{http_code}" "http://127.0.0.1:$CONG_WEB/login" || echo "000")
HEALTH=$(curl -s "http://127.0.0.1:$CONG_WEB/api/v1/ping-health" || echo "")
if [ "$MA_LOGIN" = "200" ] && echo "$HEALTH" | grep -q '"ok":true'; then
  echo "Kiem tra: dang nhap tra 200, API health ok."
else
  echo "Kiem tra: CHUA ON (login=$MA_LOGIN, health=$HEALTH) — xem log: $LOG_WEB"
fi

echo "=== Xong. Mo web: http://192.168.0.49:$CONG_WEB ==="

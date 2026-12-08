#!/usr/bin/env bash
# AzinaNet — cap nhat ban app Android (APK) de tai tren web + luu tren GitHub.
# Chay:  ./cap-nhat-apk.sh
# Chep APK debug moi nhat tu ban build Android (thu muc mobile/) toi 2 noi:
#   1. storage/app/azinanet/AzinaNet.apk — de web cho tai (khong commit, da gitignore)
#   2. mobile/dist/AzinaNet.apk          — ban luu an toan, COMMIT len GitHub
#      (bai hoc mat du lieu khi o SSD chet: khong de APK chi nam 1 noi tren Mint)
set -u
cd "$(dirname "$0")"

NGUON="mobile/app/build/outputs/apk/debug/app-debug.apk"
DICH_WEB="storage/app/azinanet/AzinaNet.apk"
DICH_GIT="mobile/dist/AzinaNet.apk"

echo "=== AzinaNet cap nhat app Android ==="

if [ ! -f "$NGUON" ]; then
  echo "Chua co ban build Android: khong thay $NGUON"
  echo "Hay build app truoc: cd mobile && ./gradlew assembleDebug"
  exit 1
fi

mkdir -p "$(dirname "$DICH_WEB")" "$(dirname "$DICH_GIT")"
cp "$NGUON" "$DICH_WEB"
cp "$NGUON" "$DICH_GIT"

DUNG_LUONG=$(du -h "$DICH_WEB" | cut -f1)
SO_BYTE=$(stat -c %s "$DICH_WEB")
THOI_GIAN=$(date -r "$DICH_WEB" "+%H:%M %d/%m/%Y")
echo "Da cap nhat ban web: $DICH_WEB"
echo "Da cap nhat ban GitHub: $DICH_GIT (nho commit + push file nay)"
echo "Dung luong: $DUNG_LUONG ($SO_BYTE byte) — thoi gian ban: $THOI_GIAN"
echo "Tai ve: mo web AzinaNet tren dien thoai -> dang nhap -> trang Tong quan -> nut Tai app Android."

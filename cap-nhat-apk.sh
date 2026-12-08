#!/usr/bin/env bash
# AzinaNet — cap nhat ban app Android (APK) de tai tren web.
# Chay:  ./cap-nhat-apk.sh
# Chep APK debug moi nhat tu ban build Android (thu muc mobile/) sang
# storage/app/azinanet/AzinaNet.apk — file APK khong commit vao git (da gitignore).
set -u
cd "$(dirname "$0")"

NGUON="mobile/app/build/outputs/apk/debug/app-debug.apk"
DICH="storage/app/azinanet/AzinaNet.apk"

echo "=== AzinaNet cap nhat app Android ==="

if [ ! -f "$NGUON" ]; then
  echo "Chua co ban build Android: khong thay $NGUON"
  echo "Hay build app truoc: cd mobile && ./gradlew assembleDebug"
  exit 1
fi

mkdir -p "$(dirname "$DICH")"
cp "$NGUON" "$DICH"

DUNG_LUONG=$(du -h "$DICH" | cut -f1)
SO_BYTE=$(stat -c %s "$DICH")
THOI_GIAN=$(date -r "$DICH" "+%H:%M %d/%m/%Y")
echo "Da cap nhat: $DICH"
echo "Dung luong: $DUNG_LUONG ($SO_BYTE byte) — thoi gian ban: $THOI_GIAN"
echo "Tai ve: mo web AzinaNet tren dien thoai -> dang nhap -> trang Tong quan -> nut Tai app Android."

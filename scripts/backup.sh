#!/usr/bin/env bash
# One checksummed, encrypted archive per run — see ~/Dashboard/TradingBackups/BACKUP-RULES.md
# Contains the app code, public media and database dumps (real user PII), so it is encrypted.
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT_DIR="$HOME/Dashboard/TradingBackups/Ishto"
KEYCHAIN_SERVICE="ishto-backup"
TS="$(date +%Y%m%d-%H%M%S)"
NAME="Ishto-backup-${TS}-private-data"
TMP_ZIP="$OUT_DIR/${NAME}.zip"
ENC="$TMP_ZIP.enc"

mkdir -p "$OUT_DIR"

# Passphrase: reuse the one in Keychain, else create it.
PASS="$(security find-generic-password -s "$KEYCHAIN_SERVICE" -w 2>/dev/null || true)"
if [ -z "$PASS" ]; then
  PASS="$(openssl rand -base64 32 | tr -d '/+=' | cut -c1-32)"
  security add-generic-password -a "$USER" -s "$KEYCHAIN_SERVICE" -w "$PASS" -U >/dev/null
  echo "New backup passphrase stored in macOS Keychain (service: $KEYCHAIN_SERVICE)."
fi

echo "Archiving $PROJECT_DIR -> $TMP_ZIP"
cd "$PROJECT_DIR"
zip -r -1 -q "$TMP_ZIP" . \
  -x '.env' '.env.*' '.git/config' \
     'incoming/*' 'vendor/*' 'node_modules/*' 'tools/.pull-creds' \
     '*.pem' '*.ppk' 'credentials*.csv' '*Login-pass*' \
     'storage/logs/*' 'storage/framework/cache/*' 'storage/framework/sessions/*' 'storage/framework/views/*' \
     '*.tar.gz' '.DS_Store' '*/.DS_Store'

echo "Verifying zip integrity"
unzip -t -q "$TMP_ZIP" >/dev/null

echo "Encrypting"
openssl enc -aes-256-cbc -pbkdf2 -iter 200000 -salt -in "$TMP_ZIP" -out "$ENC" -pass "pass:$PASS"
rm -f "$TMP_ZIP"

SIZE="$(stat -f %z "$ENC")"
SUM="$(shasum -a 256 "$ENC" | awk '{print $1}')"
echo "$SUM  $(basename "$ENC")" >> "$OUT_DIR/SHA256SUMS"

# Keep the 10 newest archives.
ls -1t "$OUT_DIR"/*.zip.enc 2>/dev/null | tail -n +11 | while read -r old; do
  base="$(basename "$old")"
  echo "Removing old archive $base"
  rm -f "$old"
  grep -v "  $base\$" "$OUT_DIR/SHA256SUMS" > "$OUT_DIR/SHA256SUMS.tmp" || true
  mv "$OUT_DIR/SHA256SUMS.tmp" "$OUT_DIR/SHA256SUMS"
done

echo "Done: $ENC ($((SIZE/1024/1024)) MB)"
echo "sha256: $SUM"

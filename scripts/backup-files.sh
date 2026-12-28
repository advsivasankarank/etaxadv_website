#!/usr/bin/env bash
# Create a secure file backup of the website root (outside public_html).
# Usage: bash scripts/backup-files.sh /path/to/public_html /path/to/backup_dir
set -euo pipefail

SRC="${1:-}"
DEST="${2:-}"

if [ -z "$SRC" ] || [ -z "$DEST" ]; then
  echo "Usage: bash scripts/backup-files.sh <source_web_root> <backup_dir>" >&2
  exit 2
fi
if [ ! -d "$SRC" ]; then
  echo "Source directory not found: $SRC" >&2
  exit 2
fi

umask 077
STAMP="$(date -u +%Y%m%dT%H%M%SZ)"
SRC="$(cd "$SRC" && pwd -P)"
mkdir -p "$DEST"
DEST="$(cd "$DEST" && pwd -P)"
case "$DEST/" in
  "$SRC/"*) echo "Backup destination must be outside the source web root." >&2; exit 2 ;;
esac
ARCHIVE="$DEST/etaxadv-files-$STAMP.tar.gz"
CHECKSUM="$DEST/etaxadv-files-$STAMP.sha256"

# Preserve hidden files (.htaccess); exclude VCS metadata.
(set -o noclobber; tar --exclude='./.git' -czf - -C "$SRC" . > "$ARCHIVE")
chmod 600 "$ARCHIVE"
(cd "$DEST" && sha256sum "$(basename "$ARCHIVE")") > "$CHECKSUM"
chmod 600 "$CHECKSUM"

echo "Archive: $ARCHIVE"
echo "Checksum: $CHECKSUM"

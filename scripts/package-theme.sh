#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
THEME_NAME="wp-theme-starter"
RELEASE_DIR="$ROOT_DIR/release"
THEME_DIR="$RELEASE_DIR/$THEME_NAME"

if [[ ! -f "$ROOT_DIR/assets/build/.vite/manifest.json" ]]; then
  echo "Error: Vite manifest was not generated." >&2
  exit 1
fi

mkdir -p "$RELEASE_DIR"
rm -rf "$THEME_DIR"
rm -f "$RELEASE_DIR/$THEME_NAME.zip"
mkdir -p "$THEME_DIR"

for directory in acf-json assets/build inc template-parts templates; do
  mkdir -p "$THEME_DIR/$(dirname "$directory")"
  cp -R "$ROOT_DIR/$directory" "$THEME_DIR/$directory"
done

for file in 404.php archive.php footer.php functions.php header.php index.php page.php screenshot.png single.php style.css; do
  cp "$ROOT_DIR/$file" "$THEME_DIR/$file"
done

find "$THEME_DIR" -name '.DS_Store' -delete
find "$THEME_DIR" -name '.gitkeep' -delete

printf '\n\033[1;32mProduction build is ready\033[0m\n\n'
printf '\033[1;33mReady theme:\033[0m %s\n' "$THEME_DIR"
printf '\033[90mWorking source files remain in the project root.\033[0m\n\n'

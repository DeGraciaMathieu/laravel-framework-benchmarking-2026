#!/bin/sh
set -eu

cd "$(dirname "$0")"
runtime=public/runtime/.private
mkdir -p "$runtime/bin"
archive=$(mktemp)
trap 'rm -f "$archive"' EXIT

release=https://github.com/grafana/k6/releases/download/v2.3.0
asset=k6-v2.3.0-linux-arm64
sha=5ca3433e8201da72a284aaa241a1bb5fb47f4abb4e384d39410ddd8062f49b90
curl -fsSL "$release/$asset.tar.gz" -o "$archive"
printf '%s  %s\n' "$sha" "$archive" | sha256sum -c -
tar -xzf "$archive" -C "$runtime/bin" --strip-components=1 "$asset/k6"

cp benchmark.js run.sh "$runtime/"
printf '%s\n' 'k6 generator' > public/index.html

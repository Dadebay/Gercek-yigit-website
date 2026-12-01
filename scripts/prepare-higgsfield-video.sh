#!/usr/bin/env bash
set -euo pipefail

if [[ $# -ne 2 || ! -f "$1" || ( "$2" != textile && "$2" != tractor ) ]]; then
  printf 'Kullanım: %s /indirilen/video.mp4 textile|tractor\n' "$0" >&2
  exit 1
fi

project_dir="$(cd "$(dirname "$0")/.." && pwd)"
output_file="$project_dir/media/hero-$2.mp4"
if [[ -e "$output_file" ]]; then
  printf 'Dosya zaten var: %s\n' "$output_file" >&2
  exit 1
fi

ffmpeg -hide_banner -loglevel error -i "$1" -map 0:v:0 -an \
  -vf 'scale=1280:-2:flags=lanczos,fps=24' \
  -c:v libx264 -preset medium -crf 22 -maxrate 2500k -bufsize 5000k \
  -pix_fmt yuv420p -movflags +faststart "$output_file"
printf 'Hazır: %s\n' "$output_file"

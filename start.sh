#!/usr/bin/env bash
# ─────────────────────────────────────────────────────────────
#  Q-Library server start script
#  Runs PHP built-in server on port 9000, always in background.
#  Usage:  ./start.sh
# ─────────────────────────────────────────────────────────────

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PORT=9000
PID_FILE="$SCRIPT_DIR/.qlibrary.pid"
LOG_FILE="$SCRIPT_DIR/.qlibrary.log"

start_server() {
  echo "🚀 Starting Q-Library on http://localhost:${PORT}"
  php -S "0.0.0.0:${PORT}" -t "$SCRIPT_DIR" \
      "$SCRIPT_DIR/router.php" \
      >> "$LOG_FILE" 2>&1 &
  echo $! > "$PID_FILE"
  echo "✅  PID $(cat $PID_FILE) — opening browser…"
  sleep 1
  xdg-open "http://localhost:${PORT}" 2>/dev/null || \
    echo "   Open http://localhost:${PORT} in your browser."
}

stop_server() {
  if [ -f "$PID_FILE" ]; then
    kill "$(cat $PID_FILE)" 2>/dev/null
    rm -f "$PID_FILE"
    echo "🛑  Q-Library stopped."
  fi
}

# Kill any existing instance on same port
if [ -f "$PID_FILE" ]; then
  OLD_PID="$(cat $PID_FILE)"
  if kill -0 "$OLD_PID" 2>/dev/null; then
    echo "⚡  Restarting existing instance (PID $OLD_PID)…"
    stop_server
    sleep .5
  else
    rm -f "$PID_FILE"
  fi
fi

# Also kill any stale process on the port
fuser -k "${PORT}/tcp" 2>/dev/null || true

start_server

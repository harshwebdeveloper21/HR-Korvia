#!/bin/bash
DIR="$(cd "$(dirname "$0")" && pwd)"
LOG="$DIR/wa-bridge.log"
PIDFILE="$DIR/wa-bridge.pid"
PORT="${WHATSAPP_SESSION_PORT:-3004}"
SOCK="${WHATSAPP_SESSION_SOCKET:-/tmp/korvia_hr_wa_session.sock}"

# Read optional port/socket overrides from parent .env
if [ -f "$DIR/../.env" ]; then
    ENV_PORT="$(grep -E '^WHATSAPP_SESSION_PORT=' "$DIR/../.env" | tail -n 1 | cut -d'=' -f2- | tr -d ' "\r')"
    ENV_SOCK="$(grep -E '^WHATSAPP_SESSION_SOCKET=' "$DIR/../.env" | tail -n 1 | cut -d'=' -f2- | tr -d ' "\r')"
    [ -n "$ENV_PORT" ] && PORT="$ENV_PORT"
    [ -n "$ENV_SOCK" ] && SOCK="$ENV_SOCK"
fi

# Exit immediately if bridge is already running (Unix socket or TCP port)
if curl -sf --max-time 2 --unix-socket "$SOCK" http://localhost/health >/dev/null 2>&1 \
   || curl -sf --max-time 2 "http://127.0.0.1:${PORT}/health" >/dev/null 2>&1; then
    echo "OK: WhatsApp bridge is already running."
    exit 0
fi

# Find Node.js binary (cron uses a minimal PATH on Hostinger/cPanel)
NODE="$(command -v node 2>/dev/null || ls -1 /opt/alt/alt-nodejs*/root/usr/bin/node "$HOME"/.nvm/versions/node/*/bin/node /usr/local/bin/node 2>/dev/null | sort -V | tail -n 1)"
if [ -z "$NODE" ]; then
    echo "ERROR: Node.js not found. Install/enable Node.js on the server." | tee -a "$LOG"
    exit 1
fi

# Check server.js and node_modules
if [ ! -f "$DIR/server.js" ]; then
    echo "ERROR: server.js missing in $DIR" | tee -a "$LOG"
    exit 1
fi
if [ ! -d "$DIR/node_modules/@whiskeysockets/baileys" ]; then
    echo "ERROR: node_modules missing. Run 'cd $DIR && npm install --omit=dev' in SSH first." | tee -a "$LOG"
    exit 1
fi

cd "$DIR" || exit 1
nohup "$NODE" "$DIR/server.js" >> "$LOG" 2>&1 < /dev/null &
echo $! > "$PIDFILE"
sleep 2

if curl -sf --max-time 2 --unix-socket "$SOCK" http://localhost/health >/dev/null 2>&1 \
   || curl -sf --max-time 2 "http://127.0.0.1:${PORT}/health" >/dev/null 2>&1; then
    echo "STARTED: WhatsApp bridge is now online (PID $(cat "$PIDFILE"))."
else
    echo "ERROR: Bridge failed to start. Last log lines:"
    tail -n 20 "$LOG"
    exit 1
fi

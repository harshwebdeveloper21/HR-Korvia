'use strict';

const http = require('http');
const crypto = require('crypto');
const fs = require('fs');
const path = require('path');

function loadEnvFile(envPath) {
    const vars = {};
    if (!fs.existsSync(envPath)) return vars;
    const raw = fs.readFileSync(envPath, 'utf8');
    for (const line of raw.split(/\r?\n/)) {
        const trimmed = line.trim();
        if (!trimmed || trimmed.startsWith('#')) continue;
        const eq = trimmed.indexOf('=');
        if (eq <= 0) continue;
        const key = trimmed.slice(0, eq).trim();
        let val = trimmed.slice(eq + 1).trim();
        if ((val.startsWith('"') && val.endsWith('"')) || (val.startsWith("'") && val.endsWith("'"))) {
            val = val.slice(1, -1);
        }
        vars[key] = val;
    }
    return vars;
}

const envVars = loadEnvFile(path.join(__dirname, '..', '.env'));
const PORT = parseInt(process.env.CHAT_WS_PORT || envVars.CHAT_WS_PORT || '3001', 10);
const HOST = process.env.CHAT_WS_HOST || envVars.CHAT_WS_HOST || '0.0.0.0';
const DEFAULT_JWT_SECRET = 'YourSecureJWTSecretKeyForHRSystem2024!';
const rawJwt = (process.env.JWT_SECRET || envVars.JWT_SECRET || '').trim();
const JWT_SECRET = rawJwt.length >= 32 ? rawJwt : DEFAULT_JWT_SECRET;
const INTERNAL_SECRET = (process.env.CHAT_WS_SECRET || envVars.CHAT_WS_SECRET || 'korvia-chat-internal-2026').trim();

function base64UrlDecode(str) {
    const pad = str.length % 4;
    const padded = str.replace(/-/g, '+').replace(/_/g, '/') + (pad ? '='.repeat(4 - pad) : '');
    return Buffer.from(padded, 'base64');
}

function verifyJwt(token) {
    if (!token || typeof token !== 'string') return null;
    const parts = token.split('.');
    if (parts.length !== 3) return null;
    try {
        const data = parts[0] + '.' + parts[1];
        const expected = crypto.createHmac('sha256', JWT_SECRET).update(data).digest();
        const actual = base64UrlDecode(parts[2]);
        if (expected.length !== actual.length || !crypto.timingSafeEqual(expected, actual)) {
            return null;
        }
        const payload = JSON.parse(base64UrlDecode(parts[1]).toString('utf8'));
        const now = Math.floor(Date.now() / 1000);
        if (payload.exp && payload.exp < now) return null;
        if (!payload.sub) return null;
        return payload;
    } catch (_) {
        return null;
    }
}

// Map<number, Set<socket>>
const socketsByUser = new Map();

function encodeFrame(opcode, payloadBuf) {
    const len = payloadBuf.length;
    let header;
    if (len < 126) {
        header = Buffer.allocUnsafe(2);
        header[0] = 0x80 | opcode;
        header[1] = len;
    } else if (len < 65536) {
        header = Buffer.allocUnsafe(4);
        header[0] = 0x80 | opcode;
        header[1] = 126;
        header.writeUInt16BE(len, 2);
    } else {
        header = Buffer.allocUnsafe(10);
        header[0] = 0x80 | opcode;
        header[1] = 127;
        header.writeBigUInt64BE(BigInt(len), 2);
    }
    return Buffer.concat([header, payloadBuf]);
}

function sendJson(socket, obj) {
    if (!socket || socket.destroyed || !socket.writable) return;
    try {
        const frame = encodeFrame(0x1, Buffer.from(JSON.stringify(obj), 'utf8'));
        socket.write(frame);
    } catch (_) {}
}

function sendToUsers(userIds, payloadObj, excludeSocket = null) {
    if (Array.isArray(userIds) && userIds.length > 0) {
        const sent = new Set();
        for (const rawId of userIds) {
            const uid = parseInt(rawId, 10);
            if (!uid || sent.has(uid)) continue;
            sent.add(uid);
            const set = socketsByUser.get(uid);
            if (!set) continue;
            for (const sock of set) {
                if (sock !== excludeSocket) sendJson(sock, payloadObj);
            }
        }
    }
}

function broadcastAll(payloadObj, excludeSocket = null) {
    for (const set of socketsByUser.values()) {
        for (const sock of set) {
            if (sock !== excludeSocket) sendJson(sock, payloadObj);
        }
    }
}

function formatNow() {
    const d = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
}

const server = http.createServer((req, res) => {
    const parsedUrl = new URL(req.url, `http://${req.headers.host || 'localhost'}`);

    if (req.method === 'GET' && parsedUrl.pathname === '/health') {
        let totalConn = 0;
        for (const set of socketsByUser.values()) totalConn += set.size;
        res.writeHead(200, { 'Content-Type': 'application/json', 'Access-Control-Allow-Origin': '*' });
        res.end(JSON.stringify({
            status: 'ok',
            online_users: Array.from(socketsByUser.keys()),
            connections: totalConn,
        }));
        return;
    }

    if (req.method === 'POST' && parsedUrl.pathname === '/internal/broadcast') {
        const authSecret = (req.headers['x-chat-secret'] || '').trim();
        if (authSecret !== INTERNAL_SECRET) {
            res.writeHead(403, { 'Content-Type': 'application/json' });
            res.end(JSON.stringify({ status: 'error', message: 'Forbidden' }));
            return;
        }

        const chunks = [];
        req.on('data', (c) => chunks.push(c));
        req.on('end', () => {
            try {
                const body = JSON.parse(Buffer.concat(chunks).toString('utf8'));
                const eventPayload = {
                    type: body.event || 'message.new',
                    conversation_id: body.conversation_id || null,
                    payload: body.payload || {},
                };

                if (Array.isArray(body.target_user_ids) && body.target_user_ids.length > 0) {
                    sendToUsers(body.target_user_ids, eventPayload);
                } else {
                    broadcastAll(eventPayload);
                }

                res.writeHead(200, { 'Content-Type': 'application/json' });
                res.end(JSON.stringify({ status: 'ok' }));
            } catch (err) {
                res.writeHead(400, { 'Content-Type': 'application/json' });
                res.end(JSON.stringify({ status: 'error', message: err.message }));
            }
        });
        return;
    }

    res.writeHead(404, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ status: 'error', message: 'Not found' }));
});

server.on('upgrade', (req, socket) => {
    const parsedUrl = new URL(req.url, `http://${req.headers.host || 'localhost'}`);
    const token = parsedUrl.searchParams.get('token') || '';
    const jwtUser = verifyJwt(token);

    const key = req.headers['sec-websocket-key'];
    if (!key || !jwtUser) {
        socket.write('HTTP/1.1 401 Unauthorized\r\nConnection: close\r\n\r\n');
        socket.destroy();
        return;
    }

    const acceptKey = crypto
        .createHash('sha1')
        .update(key + '258EAFA5-E914-47DA-95CA-C5AB0DC85B11')
        .digest('base64');

    socket.write([
        'HTTP/1.1 101 Switching Protocols',
        'Upgrade: websocket',
        'Connection: Upgrade',
        `Sec-WebSocket-Accept: ${acceptKey}`,
        '',
        '',
    ].join('\r\n'));

    const userId = parseInt(jwtUser.sub, 10);
    socket._userId = userId;
    socket._isAlive = true;

    let userSockets = socketsByUser.get(userId);
    const firstConnection = !userSockets || userSockets.size === 0;
    if (!userSockets) {
        userSockets = new Set();
        socketsByUser.set(userId, userSockets);
    }
    userSockets.add(socket);

    sendJson(socket, {
        type: 'connected',
        user_id: userId,
        online_user_ids: Array.from(socketsByUser.keys()),
    });

    if (firstConnection) {
        broadcastAll({
            type: 'presence',
            payload: { user_id: userId, is_online: true, last_seen: formatNow() },
        }, socket);
    }

    let buffer = Buffer.alloc(0);

    function handleClientMessage(text) {
        let data;
        try {
            data = JSON.parse(text);
        } catch (_) {
            return;
        }
        if (!data || typeof data !== 'object') return;

        if (data.type === 'ping') {
            sendJson(socket, { type: 'pong' });
            return;
        }

        if (data.type === 'typing.start' || data.type === 'typing.stop') {
            const convId = parseInt(data.conversation_id, 10);
            const targets = Array.isArray(data.target_user_ids) ? data.target_user_ids : [];
            if (!convId || !targets.length) return;
            sendToUsers(targets, {
                type: 'typing',
                conversation_id: convId,
                payload: {
                    conversation_id: convId,
                    user_id: userId,
                    user_name: String(data.user_name || 'Someone').slice(0, 60),
                    is_typing: data.type === 'typing.start',
                },
            }, socket);
        }
    }

    socket.on('data', (chunk) => {
        buffer = Buffer.concat([buffer, chunk]);
        while (buffer.length >= 2) {
            const b1 = buffer[0];
            const b2 = buffer[1];
            const opcode = b1 & 0x0f;
            const masked = (b2 & 0x80) !== 0;
            let payloadLen = b2 & 0x7f;
            let offset = 2;

            if (payloadLen === 126) {
                if (buffer.length < 4) return;
                payloadLen = buffer.readUInt16BE(2);
                offset = 4;
            } else if (payloadLen === 127) {
                if (buffer.length < 10) return;
                const bigLen = buffer.readBigUInt64BE(2);
                if (bigLen > 2097152n) {
                    socket.destroy();
                    return;
                }
                payloadLen = Number(bigLen);
                offset = 10;
            }

            const maskOffset = offset;
            if (masked) offset += 4;
            if (buffer.length < offset + payloadLen) return;

            const payload = Buffer.allocUnsafe(payloadLen);
            if (masked) {
                const mask = buffer.subarray(maskOffset, maskOffset + 4);
                for (let i = 0; i < payloadLen; i++) {
                    payload[i] = buffer[offset + i] ^ mask[i % 4];
                }
            } else {
                buffer.copy(payload, 0, offset, offset + payloadLen);
            }

            buffer = buffer.subarray(offset + payloadLen);
            socket._isAlive = true;

            if (opcode === 0x8) {
                try { socket.end(encodeFrame(0x8, Buffer.alloc(0))); } catch (_) {}
                socket.destroy();
                return;
            }
            if (opcode === 0x9) {
                try { socket.write(encodeFrame(0xA, payload)); } catch (_) {}
                continue;
            }
            if (opcode === 0xA) {
                continue;
            }
            if (opcode === 0x1) {
                handleClientMessage(payload.toString('utf8'));
            }
        }
    });

    function cleanup() {
        const set = socketsByUser.get(userId);
        if (set) {
            set.delete(socket);
            if (set.size === 0) {
                socketsByUser.delete(userId);
                broadcastAll({
                    type: 'presence',
                    payload: { user_id: userId, is_online: false, last_seen: formatNow() },
                });
            }
        }
    }

    socket.on('close', cleanup);
    socket.on('error', cleanup);
});

// Keepalive ping every 25s
setInterval(() => {
    for (const set of socketsByUser.values()) {
        for (const sock of set) {
            if (!sock._isAlive) {
                sock.destroy();
                continue;
            }
            sock._isAlive = false;
            try { sock.write(encodeFrame(0x9, Buffer.alloc(0))); } catch (_) {}
        }
    }
}, 25000);

server.listen(PORT, HOST, () => {
    console.log(`[Korvia Chat WS] Listening on ws://${HOST}:${PORT}`);
});

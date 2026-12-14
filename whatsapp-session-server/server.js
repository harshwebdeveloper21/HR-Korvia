const express = require('express');
const http = require('http');
const cors = require('cors');
const qrcode = require('qrcode');
const path = require('path');
const fs = require('fs');
const pino = require('pino');
const {
    default: makeWASocket,
    DisconnectReason,
    useMultiFileAuthState,
    fetchLatestBaileysVersion
} = require('@whiskeysockets/baileys');

/**
 * Load simple key=value pairs from parent HR Portal .env if not already in process.env
 */
function readRootEnv() {
    const out = {};
    try {
        const envPath = path.join(__dirname, '..', '.env');
        if (!fs.existsSync(envPath)) return out;
        const lines = fs.readFileSync(envPath, 'utf8').split(/\r?\n/);
        for (const line of lines) {
            const trimmed = line.trim();
            if (!trimmed || trimmed.startsWith('#')) continue;
            const eq = trimmed.indexOf('=');
            if (eq === -1) continue;
            const k = trimmed.slice(0, eq).trim();
            let v = trimmed.slice(eq + 1).trim();
            if ((v.startsWith('"') && v.endsWith('"')) || (v.startsWith("'") && v.endsWith("'"))) {
                v = v.slice(1, -1);
            }
            out[k] = v;
        }
    } catch (e) {}
    return out;
}

function resolvePort() {
    const rootEnv = readRootEnv();
    return Number(process.env.WHATSAPP_SESSION_PORT || rootEnv.WHATSAPP_SESSION_PORT || 3004);
}

function resolveSecret() {
    const rootEnv = readRootEnv();
    return String(process.env.WHATSAPP_SESSION_SECRET ?? rootEnv.WHATSAPP_SESSION_SECRET ?? '').trim();
}

const app = express();
const PORT = resolvePort();
const SESSIONS_DIR = path.join(__dirname, 'auth_sessions');
if (!fs.existsSync(SESSIONS_DIR)) {
    fs.mkdirSync(SESSIONS_DIR, { recursive: true });
}

process.on('uncaughtException', (err) => {
    console.error('[Bridge] Uncaught Exception:', err.message || err);
});
process.on('unhandledRejection', (reason) => {
    console.error('[Bridge] Unhandled Rejection:', reason?.message || reason);
});

app.use(cors());
app.use(express.json({ limit: '10mb' }));
app.use(express.urlencoded({ extended: true, limit: '10mb' }));

// In-memory sessions store
const sessions = new Map();

// Health check endpoint (open for monitoring)
app.get('/health', (req, res) => {
    res.json({
        status: 'ok',
        uptime: process.uptime(),
        active_sessions: sessions.size,
        secret_configured: resolveSecret() !== '',
        timestamp: new Date().toISOString()
    });
});

// Shared-secret authentication middleware (optional: enforces secret only when WHATSAPP_SESSION_SECRET is set in .env)
app.use((req, res, next) => {
    const secret = resolveSecret();
    if (secret) {
        const clientSecret = req.headers['x-session-secret'] || req.query.secret;
        if (clientSecret !== secret) {
            return res.status(401).json({ status: false, message: 'Unauthorized session request' });
        }
    }
    next();
});

async function startSession(sessionId) {
    const safeId = String(sessionId).replace(/[^a-zA-Z0-9_-]/g, '');
    if (!safeId) {
        throw new Error('Invalid session_id');
    }

    if (sessions.has(safeId)) {
        const existing = sessions.get(safeId);
        if (existing.status === 'connected' && existing.sock) {
            return existing;
        }
    }

    const sessionAuthDir = path.join(SESSIONS_DIR, safeId);
    if (!fs.existsSync(sessionAuthDir)) {
        fs.mkdirSync(sessionAuthDir, { recursive: true });
    }

    const { state, saveCreds } = await useMultiFileAuthState(sessionAuthDir);
    const { version } = await fetchLatestBaileysVersion();

    const sessionData = {
        sock: null,
        status: 'initializing',
        qr: null,
        qrRaw: null,
        phone: null,
        name: null,
        lastActive: new Date(),
        authDir: sessionAuthDir
    };
    sessions.set(safeId, sessionData);

    const sock = makeWASocket({
        version,
        auth: state,
        printQRInTerminal: false,
        logger: pino({ level: 'silent' }),
        browser: ['Korvia HR Portal', 'Chrome', '120.0.0'],
        syncFullHistory: false
    });

    sessionData.sock = sock;
    sock.ev.on('creds.update', saveCreds);

    sock.ev.on('connection.update', async (update) => {
        const { connection, lastDisconnect, qr } = update;

        if (qr) {
            sessionData.status = 'qr_ready';
            sessionData.qrRaw = qr;
            try {
                sessionData.qr = await qrcode.toDataURL(qr, { margin: 2, scale: 6 });
            } catch (err) {
                console.error(`QR generation error for ${safeId}:`, err);
            }
        }

        if (connection === 'open') {
            sessionData.status = 'connected';
            sessionData.qr = null;
            sessionData.qrRaw = null;
            const userJid = sock.user?.id || '';
            sessionData.phone = userJid.split(':')[0] || userJid.split('@')[0];
            sessionData.name = sock.user?.name || 'WhatsApp User';
            sessionData.lastActive = new Date();
            console.log(`[WhatsApp Session] ${safeId} connected (${sessionData.phone})`);
        }

        if (connection === 'close') {
            const statusCode = lastDisconnect?.error?.output?.statusCode;
            const shouldReconnect = statusCode !== DisconnectReason.loggedOut;
            console.log(`[WhatsApp Session] ${safeId} closed. Reconnect: ${shouldReconnect}, Code: ${statusCode}`);

            if (statusCode === DisconnectReason.loggedOut) {
                sessionData.status = 'disconnected';
                sessionData.qr = null;
                sessionData.sock = null;
                try {
                    fs.rmSync(sessionAuthDir, { recursive: true, force: true });
                } catch (e) {}
            } else if (shouldReconnect) {
                sessionData.status = 'reconnecting';
                setTimeout(() => startSession(safeId), 3000);
            } else {
                sessionData.status = 'disconnected';
                sessionData.sock = null;
            }
        }
    });

    return sessionData;
}

// 1. Initialize or connect session
app.post('/sessions/init', async (req, res) => {
    try {
        const { session_id } = req.body;
        if (!session_id) {
            return res.status(400).json({ status: false, message: 'session_id is required' });
        }

        const session = await startSession(session_id);

        if (session.status === 'initializing' && !session.qr) {
            await new Promise((resolve) => {
                let checks = 0;
                const interval = setInterval(() => {
                    checks++;
                    if (session.qr || session.status === 'connected' || checks >= 24) {
                        clearInterval(interval);
                        resolve();
                    }
                }, 250);
            });
        }

        res.json({
            status: session.status,
            session_id: String(session_id).replace(/[^a-zA-Z0-9_-]/g, ''),
            qr: session.qr,
            qr_raw: session.qrRaw,
            phone: session.phone,
            name: session.name
        });
    } catch (error) {
        console.error('Error in /sessions/init:', error);
        res.status(500).json({ status: 'error', message: error.message });
    }
});

// 2. Get session status & QR
app.get('/sessions/:sessionId/status', async (req, res) => {
    const safeId = String(req.params.sessionId || '').replace(/[^a-zA-Z0-9_-]/g, '');
    let session = sessions.get(safeId);

    if (!session) {
        const sessionAuthDir = path.join(SESSIONS_DIR, safeId);
        if (fs.existsSync(sessionAuthDir) && fs.existsSync(path.join(sessionAuthDir, 'creds.json'))) {
            try {
                session = await startSession(safeId);
            } catch (e) {
                return res.json({ status: 'disconnected', is_connected: false });
            }
        } else {
            return res.json({ status: 'disconnected', is_connected: false });
        }
    }

    res.json({
        status: session.status,
        session_id: safeId,
        phone: session.phone,
        name: session.name,
        qr: session.qr,
        qr_raw: session.qrRaw,
        is_connected: session.status === 'connected'
    });
});

// 3. Disconnect & delete session
app.delete('/sessions/:sessionId', async (req, res) => {
    const safeId = String(req.params.sessionId || '').replace(/[^a-zA-Z0-9_-]/g, '');
    const session = sessions.get(safeId);

    if (session && session.sock) {
        try {
            await session.sock.logout();
        } catch (e) {}
    }

    const sessionAuthDir = path.join(SESSIONS_DIR, safeId);
    try {
        fs.rmSync(sessionAuthDir, { recursive: true, force: true });
    } catch (e) {}

    sessions.delete(safeId);
    res.json({ status: true, message: 'Session disconnected and deleted' });
});

// 4. Send text message via connected session
app.post('/sessions/:sessionId/send-message', async (req, res) => {
    const safeId = String(req.params.sessionId || '').replace(/[^a-zA-Z0-9_-]/g, '');
    let session = sessions.get(safeId);

    if (!session) {
        const sessionAuthDir = path.join(SESSIONS_DIR, safeId);
        if (fs.existsSync(sessionAuthDir) && fs.existsSync(path.join(sessionAuthDir, 'creds.json'))) {
            try {
                session = await startSession(safeId);
            } catch (e) {
                return res.status(400).json({ status: false, message: 'Session could not be restored: ' + e.message });
            }
        } else {
            return res.status(400).json({ status: false, message: 'WhatsApp session not found. Please scan QR in Settings.' });
        }
    }

    if (!session || session.status !== 'connected' || !session.sock) {
        return res.status(400).json({
            status: false,
            message: 'WhatsApp session is not connected. Current status: ' + (session ? session.status : 'not_found')
        });
    }

    const to = req.body.to || req.body.phone || req.body.number || req.body.recipient;
    const text = req.body.text || req.body.message || req.body.body;

    if (!to) {
        return res.status(400).json({ status: false, message: 'Recipient phone number ("to") is required.' });
    }
    if (!text) {
        return res.status(400).json({ status: false, message: 'Message text ("text") is required.' });
    }

    let cleanTo = String(to).replace(/\D/g, '');
    if (cleanTo.length === 10 && /^[6-9]/.test(cleanTo)) {
        cleanTo = '91' + cleanTo;
    }

    let targetJid = `${cleanTo}@s.whatsapp.net`;
    try {
        if (typeof session.sock.onWhatsApp === 'function') {
            const checkRes = await session.sock.onWhatsApp(cleanTo);
            if (Array.isArray(checkRes) && checkRes.length > 0) {
                const found = checkRes.find(c => c && c.exists) || checkRes[0];
                if (found && found.jid) {
                    targetJid = found.jid;
                }
            }
        }
    } catch (checkErr) {
        console.warn(`[Bridge] onWhatsApp check warning for ${cleanTo}:`, checkErr.message);
    }

    try {
        if (typeof session.sock.sendPresenceUpdate === 'function') {
            await session.sock.sendPresenceUpdate('composing', targetJid).catch(() => {});
        }
    } catch (e) {}

    try {
        const sentMsg = await session.sock.sendMessage(targetJid, { text: String(text) });
        return res.json({
            status: true,
            success: true,
            message_id: sentMsg?.key?.id || null,
            to: cleanTo,
            jid: targetJid,
            from: session.phone || null,
            timestamp: new Date().toISOString()
        });
    } catch (err) {
        console.error(`[Bridge] Error sending message on session ${safeId} to ${cleanTo}:`, err.message);
        return res.status(500).json({
            status: false,
            message: 'Failed to send WhatsApp message: ' + (err.message || String(err))
        });
    }
});

// 5. Graceful restart
app.post('/restart', (req, res) => {
    res.json({ status: true, message: 'WhatsApp session bridge restarting...' });
    setTimeout(() => process.exit(0), 400);
});

app.use((req, res) => {
    res.status(404).json({
        status: false,
        message: `Endpoint not found on WhatsApp session bridge: ${req.method} ${req.originalUrl || req.url}`
    });
});

app.use((err, req, res, next) => {
    console.error('[Bridge] Express error:', err);
    res.status(500).json({ status: false, message: err?.message || 'Internal bridge error' });
});

async function restoreSavedSessions() {
    try {
        if (!fs.existsSync(SESSIONS_DIR)) return;
        const subdirs = fs.readdirSync(SESSIONS_DIR, { withFileTypes: true });
        for (const dirent of subdirs) {
            if (dirent.isDirectory()) {
                const credsFile = path.join(SESSIONS_DIR, dirent.name, 'creds.json');
                if (fs.existsSync(credsFile)) {
                    console.log(`[WhatsApp Session] Restoring saved session: ${dirent.name}`);
                    await startSession(dirent.name).catch(err => {
                        console.error(`Failed to restore ${dirent.name}:`, err.message);
                    });
                }
            }
        }
    } catch (err) {
        console.error('Error restoring sessions:', err);
    }
}

try {
    const tcpServer = app.listen(PORT, '127.0.0.1', () => {
        console.log(`WhatsApp Personal QR Bridge running on http://127.0.0.1:${PORT}`);
    });
    tcpServer.on('error', (e) => {
        console.error('TCP Port Listen Notice:', e.message);
    });
} catch (e) {
    console.error('TCP Port Listen Error:', e.message);
}

if (process.platform !== 'win32') {
    const defaultSocket = fs.existsSync('/tmp') ? '/tmp/korvia_hr_wa_session.sock' : path.join(__dirname, 'whatsapp.sock');
    const SOCKET_PATH = process.env.WHATSAPP_SESSION_SOCKET || defaultSocket;
    if (fs.existsSync(SOCKET_PATH)) {
        try { fs.unlinkSync(SOCKET_PATH); } catch (e) {}
    }
    const unixServer = http.createServer(app);
    unixServer.on('error', (err) => {
        console.error('UNIX Socket Error:', err.message);
    });
    unixServer.listen(SOCKET_PATH, () => {
        try { fs.chmodSync(SOCKET_PATH, 0o777); } catch (e) {}
        console.log(`WhatsApp Personal QR Bridge running on socket ${SOCKET_PATH}`);
    });
}

restoreSavedSessions();

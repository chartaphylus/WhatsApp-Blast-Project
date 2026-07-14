const { Client, LocalAuth } = require('whatsapp-web.js');
const express = require('express');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

const WEBHOOK_URL = 'http://127.0.0.1:8000/api/webhook/whatsapp';
const MAX_SESSIONS = 10;

// Menyimpan semua instance Client dan datanya
const sessions = {}; 

function createSession(sessionId) {
    if (Object.keys(sessions).length >= MAX_SESSIONS) {
        return { success: false, message: 'Max sessions reached' };
    }
    
    if (sessions[sessionId]) {
        return { success: false, message: 'Session already exists' };
    }

    console.log(`[Session] Starting new session: ${sessionId}`);
    sessions[sessionId] = { client: null, status: 'initializing', qr: null, phone: null };

    const client = new Client({
        authStrategy: new LocalAuth({ clientId: sessionId }),
        puppeteer: {
            executablePath: 'C:\\Users\\USER\\.cache\\puppeteer\\chrome\\win64-146.0.7680.31\\chrome-win64\\chrome.exe',
            args: [
                '--no-sandbox', 
                '--disable-setuid-sandbox', 
                '--disable-dev-shm-usage', 
                '--disable-accelerated-2d-canvas', 
                '--disable-gpu'
            ]
        },
        userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36'
    });

    sessions[sessionId].client = client;

    client.on('qr', (qr) => {
        console.log(`[Session ${sessionId}] QR Code Generated`);
        sessions[sessionId].status = 'qr';
        sessions[sessionId].qr = qr;
    });

    client.on('ready', () => {
        console.log(`[Session ${sessionId}] Client is ready!`);
        sessions[sessionId].status = 'ready';
        sessions[sessionId].qr = null;
        sessions[sessionId].phone = client.info.wid.user; 
    });

    client.on('authenticated', () => {
        console.log(`[Session ${sessionId}] Authenticated successfully`);
    });

    client.on('auth_failure', msg => {
        console.error(`[Session ${sessionId}] Auth failure`, msg);
        sessions[sessionId].status = 'error';
    });
    
    client.on('disconnected', (reason) => {
        console.log(`[Session ${sessionId}] Disconnected:`, reason);
        delete sessions[sessionId];
    });

    client.on('message_create', async msg => {
        if (msg.fromMe && !msg.body.startsWith('!')) return;

        let senderId = msg.from;
        if (senderId.includes('@lid')) {
            try {
                const contact = await msg.getContact();
                if (contact && contact.id && contact.id._serialized && !contact.id._serialized.includes('@lid')) {
                    senderId = contact.id._serialized;
                } else if (contact && contact.number) {
                    senderId = `${contact.number}@c.us`;
                }
            } catch (e) {
                console.error(`[Session ${sessionId}] Failed to get real number for @lid`, e);
            }
        }

        const payload = {
            session_id: sessionId,
            sender: senderId,
            message: msg.body,
            name: msg._data?.notifyName || 'User'
        };

        try {
            const res = await fetch(WEBHOOK_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            });
            if (!res.ok) console.error(`[Webhook Error ${sessionId}]:`, await res.text());
        } catch (error) {
            console.error(`[Webhook Failed ${sessionId}]`, error.message);
        }
    });

    client.initialize().catch(err => {
        console.error(`[Session ${sessionId}] Initialization failed`, err);
        delete sessions[sessionId];
    });

    return { success: true, message: 'Session initialization started' };
}

// API Routes
app.get('/api/status', (req, res) => {
    res.json({ status: 'ok', sessions: Object.keys(sessions).length });
});

app.post('/api/sessions/start', (req, res) => {
    const { session_id } = req.body;
    if (!session_id) return res.status(400).json({ error: 'session_id required' });
    const result = createSession(session_id);
    res.json(result);
});

app.get('/api/sessions/:id/status', (req, res) => {
    const session = sessions[req.params.id];
    if (!session) return res.json({ status: 'not_found' });
    res.json({
        status: session.status,
        qr: session.qr,
        phone: session.phone
    });
});

app.delete('/api/sessions/:id', async (req, res) => {
    const session = sessions[req.params.id];
    if (session && session.client) {
        try {
            await session.client.destroy();
        } catch(e) {}
        delete sessions[req.params.id];
    }
    res.json({ success: true, message: 'Session deleted' });
});

app.post('/api/send', async (req, res) => {
    const { session_id, target, message } = req.body;
    if (!session_id || !target || !message) {
        return res.status(400).json({ status: false, error: 'session_id, target, and message required' });
    }

    const session = sessions[session_id];
    if (!session || session.status !== 'ready') {
        return res.status(400).json({ status: false, error: 'Session not ready or not found' });
    }

    try {
        const chatId = target.includes('@') ? target : `${target}@c.us`;
        await session.client.sendMessage(chatId, message);
        console.log(`[Session ${session_id}] Message sent to ${chatId}`);
        res.json({ status: true, message: 'Message sent successfully' });
    } catch (error) {
        console.error(`[Session ${session_id}] Send Error:`, error);
        res.status(500).json({ status: false, error: error.message });
    }
});

app.listen(3000, () => {
    console.log('==============================================');
    console.log('WhatsApp Engine (Multi-Device) running on port 3000');
    console.log('Maximum sessions allowed:', MAX_SESSIONS);
    console.log('==============================================');
});

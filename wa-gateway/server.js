const express = require('express');
const qrcode = require('qrcode');
const { Client, LocalAuth } = require('whatsapp-web.js');
const bodyParser = require('body-parser');
const cors = require('cors');

const PORT = process.env.WA_GATEWAY_PORT || 3001;
const TOKEN = process.env.WA_GATEWAY_TOKEN || 'change-me';

const app = express();
app.use(cors());
app.use(bodyParser.json());

const client = new Client({ authStrategy: new LocalAuth({ clientId: 'mikhmon' }) });
let lastQR = null;
let status = 'initializing';

client.on('qr', qr => {
  qrcode.toDataURL(qr).then(url => {
    lastQR = url;
    status = 'qr';
    console.log('[WA] QR generated');
  }).catch(err => console.error('[WA] QR gen err', err));
});

client.on('ready', () => {
  console.log('[WA] Client ready');
  lastQR = null;
  status = 'ready';
});

client.on('auth_failure', () => {
  console.error('[WA] Auth failure');
  status = 'auth_failure';
});

client.on('disconnected', () => {
  console.log('[WA] Disconnected');
  status = 'disconnected';
});

client.initialize();

// simple token middleware
function requireToken(req, res, next) {
  const token = (req.get('x-gw-token') || req.query.token || req.get('authorization')) || '';
  if (!token || token !== TOKEN) {
    return res.status(401).json({ ok: false, message: 'Unauthorized' });
  }
  next();
}

app.get('/status', requireToken, (req, res) => {
  res.json({ ok: true, status });
});

app.get('/qr', requireToken, (req, res) => {
  if (status === 'qr' && lastQR) return res.json({ ok: true, status, qr: lastQR });
  return res.json({ ok: false, status, message: 'QR not available' });
});

app.post('/send', requireToken, async (req, res) => {
  const { to, text } = req.body;
  if (!to || !text) return res.status(400).json({ ok: false, message: 'missing to or text' });
  try {
    // ensure phone id format e.g. 628123456789@c.us
    const id = to.includes('@') ? to : `${to}@c.us`;
    const msg = await client.sendMessage(id, text);
    res.json({ ok: true, id: msg.id._serialized });
  } catch (err) {
    console.error('[WA] send err', err);
    res.status(500).json({ ok: false, message: err.message });
  }
});

app.post('/logout', requireToken, async (req, res) => {
  try {
    await client.logout();
    res.json({ ok: true, message: 'logged out' });
  } catch (err) {
    res.status(500).json({ ok: false, message: err.message });
  }
});

app.listen(PORT, () => console.log(`WA gateway listening on ${PORT}`));

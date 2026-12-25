// Fake kanban / CRM / product hub / alert channel. Prints every call and stores full untruncated JSON in .runtime/outputs.jsonl.
const http = require('http');
const fs = require('fs');
const path = require('path');
const outFile = path.join(__dirname, '..', '.runtime', 'outputs.jsonl');
const send = (res, code, obj) => { res.writeHead(code, { 'content-type': 'application/json' }); res.end(JSON.stringify(obj)); };
http.createServer((req, res) => {
  let body = '';
  req.on('data', c => body += c);
  req.on('end', () => {
    console.log(`\n[${new Date().toISOString()}] ${req.method} ${req.url}\n${body.slice(0, 1500)}`);
    if (req.method === 'POST' && body.trim().startsWith('{')) {
      try {
        const parsed = JSON.parse(body);
        fs.appendFileSync(outFile, JSON.stringify({ ts: new Date().toISOString(), url: req.url, data: parsed }) + '\n');
      } catch (e) {}
    }
    if (req.method === 'GET' && req.url.startsWith('/api/products')) {
      return send(res, 200, { model: 'TY-100 (sample)', category: 'Mini Excavator',
        specs: { operating_weight_kg: 1800, engine_power_hp: 25, bucket_capacity_m3: 0.04 },
        shipping: 'Ships from warehouse after payment clears. Quote on request.' });
    }
    send(res, 200, { ok: true });
  });
}).listen(3000, () => console.log('mock API listening on :3000'));

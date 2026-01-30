<?php
// Simple admin page to view WA QR and send test messages
// NOTE: Set your gateway token and URL below
$WA_GATEWAY_URL = 'http://127.0.0.1:3001';
$WA_GATEWAY_TOKEN = 'change-me';

function gw_fetch($path) {
    global $WA_GATEWAY_URL, $WA_GATEWAY_TOKEN;
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "x-gw-token: $WA_GATEWAY_TOKEN\r\nUser-Agent: Mikhmon-WA-Gateway\r\n"
        ]
    ];
    $ctx = stream_context_create($opts);
    return @file_get_contents($WA_GATEWAY_URL . $path, false, $ctx);
}

$qrResp = gw_fetch('/qr');
$qrData = json_decode($qrResp, true);
?>
<div class="card">
  <div class="card-header"><h3><i class="fa fa-whatsapp"></i> WhatsApp Gateway (QR)</h3></div>
  <div class="card-body">
    <?php if (!empty($qrData) && !empty($qrData['ok']) && !empty($qrData['qr'])): ?>
      <div style="text-align:center;">
        <img src="<?= htmlspecialchars($qrData['qr']); ?>" alt="Scan QR" style="max-width:320px;border:1px solid #ddd;padding:8px;background:#fff;">
        <p>Scan QR with WhatsApp → Settings → Linked Devices → Link a Device</p>
      </div>
    <?php else: ?>
      <p>Status: <?= htmlspecialchars($qrData['status'] ?? 'not available'); ?></p>
      <p>If QR is not available, ensure the Node gateway is running and token is configured.</p>
    <?php endif; ?>

    <hr>
    <h4>Send test message</h4>
    <div>
      <label>Phone (e.g. 628123456789):</label>
      <input type="text" id="wa_to" class="form-control" placeholder="628...">
      <label>Message:</label>
      <textarea id="wa_text" class="form-control">Test message from Mikhmon</textarea>
      <button id="wa_send_btn" class="btn btn-primary" style="margin-top:8px;">Send</button>
      <div id="wa_result" style="margin-top:8px;"></div>
    </div>
  </div>
</div>

<script>
document.getElementById('wa_send_btn').addEventListener('click', async function(){
  const to = document.getElementById('wa_to').value.trim();
  const text = document.getElementById('wa_text').value.trim();
  const resultEl = document.getElementById('wa_result');
  resultEl.textContent = 'Sending...';
  try {
    const res = await fetch('<?= $WA_GATEWAY_URL; ?>/send', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'x-gw-token': '<?= $WA_GATEWAY_TOKEN; ?>'
      },
      body: JSON.stringify({ to, text })
    });
    const j = await res.json();
    if (j.ok) resultEl.innerHTML = '<span style="color:green">Message sent, id: '+ j.id +'</span>';
    else resultEl.innerHTML = '<span style="color:red">Error: '+ (j.message||'unknown') +'</span>';
  } catch (err) {
    resultEl.innerHTML = '<span style="color:red">'+ err.message +'</span>';
  }
});
</script>

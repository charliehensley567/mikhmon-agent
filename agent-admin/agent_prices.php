<?php
/*
 * Admin Panel - Kelola Harga Agent
 */

// No session_start() needed - already started in index.php
// No auth check needed - already checked in index.php

// Use project root relative includes so this file can be called directly
$ROOT = realpath(__DIR__ . '/../');
include_once($ROOT . '/include/db_config.php');
include_once($ROOT . '/include/config.php');
include_once($ROOT . '/lib/Agent.class.php');
include_once($ROOT . '/lib/routeros_api.class.php');

$agent = new Agent();
$agents = $agent->getAllAgents('active');

// Get MikroTik profiles
$sessions = array_keys($data);
$session_name = null;
foreach ($sessions as $s) {
    if ($s != 'mikhmon') {
        $session_name = $s;
        break;
    }
}

$profiles = [];
if ($session_name) {
    $iphost = explode('!', $data[$session_name][1])[1];
    $userhost = explode('@|@', $data[$session_name][2])[1];
    $passwdhost = explode('#|#', $data[$session_name][3])[1];
    
    $API = new RouterosAPI();
    $API->debug = false;
    if ($API->connect($iphost, $userhost, decrypt($passwdhost))) {
        $profiles = $API->comm("/ip/hotspot/user/profile/print");
        $API->disconnect();
    }
}

$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete'])) {
    $priceId = $_GET['delete'];
    $result = $agent->deleteAgentPrice($priceId);
    if ($result['success']) {
        $success = 'Harga berhasil dihapus!';
    } else {
        $error = $result['message'];
    }
}

// Handle set/update price (both regular POST and AJAX)
if (isset($_POST['set_price']) || (isset($_POST['action']) && $_POST['action'] == 'create')) {
    $agentId = $_POST['agent_id'];
    $profileName = $_POST['profile_name'];
    $buyPrice = floatval($_POST['buy_price']);
    $sellPrice = floatval($_POST['sell_price']);
    // Debug log incoming AJAX/post data and headers to help track empty-response issues
    $dbg = [
        'time' => date('c'),
        'remote_addr' => $_SERVER['REMOTE_ADDR'] ?? 'cli',
        'request_uri' => $_SERVER['REQUEST_URI'] ?? '',
        'post_keys' => array_keys($_POST),
        'post' => $_POST,
        'headers' => [
            'X-Requested-With' => $_SERVER['HTTP_X_REQUESTED_WITH'] ?? null,
            'Content-Type' => $_SERVER['CONTENT_TYPE'] ?? null
        ]
    ];
    @file_put_contents('/tmp/agent_prices_debug.log', json_encode($dbg) . PHP_EOL, FILE_APPEND | LOCK_EX);
    
    $result = $agent->setAgentPrice($agentId, $profileName, $buyPrice, $sellPrice);
    // Log the result for debugging
    @file_put_contents('/tmp/agent_prices_debug.log', "RESULT: " . json_encode($result) . PHP_EOL, FILE_APPEND | LOCK_EX);
    
    // Check if this is an AJAX request
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    
    if ($result['success']) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Harga berhasil diset!']);
            exit;
        } else {
            $success = 'Harga berhasil diset!';
        }
    } else {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $result['message']]);
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

// Get session from URL or global
$session = $_GET['session'] ?? (isset($session) ? $session : '');
?>

<style>
/* Minimal custom styles - using MikhMon classes */
.form-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 15px;
    align-items: end;
    margin-bottom: 15px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

/* Modal styles */
#priceAddModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 10000 !important;
}

#priceAddModal > div {
    background: white;
    width: 80%;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    border-radius: 10px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    z-index: 10001 !important;
}
</style>

<div class="row">
<div class="col-12">
<div class="card">
<div class="card-header">
    <h3><i class="fa fa-tags"></i> Kelola Harga Agent</h3>
    <div class="btn-group" style="margin-left: auto;">
        <button type="button" class="btn btn-sm btn-primary" onclick="showAddPriceModal()" title="Tambah harga baru">
            <i class="fa fa-plus"></i> Tambah Harga
        </button>
    </div>
</div>
<div class="card-body">
    <?php if ($error): ?>
    <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $success; ?></div>
    <?php endif; ?>
</div>
</div>
</div>
</div>

<!-- Modal Tambah Harga -->
<div id="priceAddModal">
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0;"><i class="fa fa-plus-circle"></i> Set Harga Baru</h3>
            <button type="button" onclick="hideAddPriceModal()" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <form data-api-form data-api-endpoint="./agent-admin/agent_prices.php" data-success-reload="true">
            <input type="hidden" name="action" value="create">
            <div class="form-row">
                <div class="form-group">
                    <label>Pilih Agent</label>
                    <select name="agent_id" class="form-control" required>
                        <option value="">-- Pilih Agent --</option>
                        <?php foreach ($agents as $agt): ?>
                        <option value="<?= $agt['id']; ?>"><?= $agt['agent_name']; ?> (<?= $agt['agent_code']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Profile</label>
                    <select name="profile_name" class="form-control" required>
                        <option value="">-- Pilih Profile --</option>
                        <?php foreach ($profiles as $prof): ?>
                        <?php if ($prof['name'] != 'default' && $prof['name'] != 'default-encryption'): ?>
                        <option value="<?= $prof['name']; ?>"><?= $prof['name']; ?></option>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="buy_price" class="form-control" placeholder="5000" required>
                </div>
                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="sell_price" class="form-control" placeholder="7000" required>
                </div>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="hideAddPriceModal()">Batal</button>
                <button type="submit" name="set_price" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Harga
                </button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($agents as $agt): ?>
<?php $agentPrices = $agent->getAllAgentPrices($agt['id']); ?>
<?php if (!empty($agentPrices)): ?>
<div class="card">
    <div class="card-header">
        <h3><i class="fa fa-user"></i> <?= htmlspecialchars($agt['agent_name']); ?> (<?= htmlspecialchars($agt['agent_code']); ?>)</h3>
    </div>
    <div class="card-body">
    <div class="table-responsive">
    <table class="table table-bordered table-hover text-nowrap">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Profit</th>
                <th>Update</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($agentPrices as $price): ?>
            <tr>
                <td><strong><?= $price['profile_name']; ?></strong></td>
                <td>Rp <?= number_format($price['buy_price'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($price['sell_price'], 0, ',', '.'); ?></td>
                <td style="color: #10b981; font-weight: bold;">Rp <?= number_format($price['sell_price'] - $price['buy_price'], 0, ',', '.'); ?></td>
                <td><?= date('d M Y', strtotime($price['updated_at'])); ?></td>
                <td>
                        <button 
                            class="btn btn-sm btn-warning edit-price-btn" 
                            title="Edit"
                            data-agent-id="<?= htmlspecialchars($agt['id'], ENT_QUOTES); ?>"
                            data-profile-name="<?= htmlspecialchars($price['profile_name'], ENT_QUOTES); ?>"
                            data-buy-price="<?= htmlspecialchars($price['buy_price'], ENT_QUOTES); ?>"
                            data-sell-price="<?= htmlspecialchars($price['sell_price'], ENT_QUOTES); ?>"
                        >
                            <i class="fa fa-edit"></i>
                        </button>
                    <a href="?hotspot=agent-prices&delete=<?= $price['id']; ?>&session=<?= $session; ?>" 
                       onclick="return confirm('Yakin ingin menghapus harga untuk profile <?= $price['profile_name']; ?>?')"
                       class="btn btn-sm btn-danger" title="Hapus">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    </div>
</div>
<?php endif; ?>
<?php endforeach; ?>

<script src="./js/billing_forms.js?v=3"></script>
<script src="./js/agent_prices_inline.js?v=1"></script>
</body>
</html>
function showAddPriceModal() {
    // Show modal
    var modal = document.getElementById('priceAddModal');
    if (modal) {
        modal.style.display = 'block';
    }
    
    // Clear form
    var agentSelect = document.querySelector('select[name="agent_id"]');
    var profileSelect = document.querySelector('select[name="profile_name"]');
    var buyPriceInput = document.querySelector('input[name="buy_price"]');
    var sellPriceInput = document.querySelector('input[name="sell_price"]');
    
    if (agentSelect) agentSelect.value = '';
    if (profileSelect) profileSelect.value = '';
    if (buyPriceInput) buyPriceInput.value = '';
    if (sellPriceInput) sellPriceInput.value = '';
    
    // Focus on agent
    if (agentSelect) agentSelect.focus();
    
    // Change button text
    var btn = document.querySelector('button[type="submit"]');
    if (btn) {
        btn.innerHTML = '<i class="fa fa-save"></i> Simpan Harga';
        btn.classList.remove('btn-warning');
        btn.classList.add('btn-primary');
    }
}

function hideAddPriceModal() {
    var modal = document.getElementById('priceAddModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function editPrice(agentId, profileName, buyPrice, sellPrice) {
    // Scroll to form
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    // Fill form
    const agentEl = document.querySelector('select[name="agent_id"]');
    const profileEl = document.querySelector('select[name="profile_name"]');
    const buyEl = document.querySelector('input[name="buy_price"]');
    const sellEl = document.querySelector('input[name="sell_price"]');

    if (agentEl) agentEl.value = agentId;
    if (profileEl) profileEl.value = profileName;
    if (buyEl) buyEl.value = buyPrice;
    if (sellEl) sellEl.value = sellPrice;

    // Focus on buy price if available
    if (buyEl) buyEl.focus();

    // Change button text
    const btn = document.querySelector('button[name="set_price"]');
    if (btn) {
        btn.innerHTML = '<i class="fa fa-save"></i> Update Harga';
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-warning');
    }
}

// Delegated handler for edit buttons using data- attributes
document.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest('.edit-price-btn');
    if (!btn) return;
    e.preventDefault();
    var agentId = btn.getAttribute('data-agent-id');
    var profileName = btn.getAttribute('data-profile-name');
    var buyPrice = btn.getAttribute('data-buy-price');
    var sellPrice = btn.getAttribute('data-sell-price');
    // Use the same logic as editPrice to populate the form
    try {
        // Scroll to top/form
        window.scrollTo({ top: 0, behavior: 'smooth' });
        const agentEl = document.querySelector('select[name="agent_id"]');
        const profileEl = document.querySelector('select[name="profile_name"]');
        const buyEl = document.querySelector('input[name="buy_price"]');
        const sellEl = document.querySelector('input[name="sell_price"]');

        if (agentEl) agentEl.value = agentId;
        if (profileEl) profileEl.value = profileName;
        if (buyEl) buyEl.value = buyPrice;
        if (sellEl) sellEl.value = sellPrice;

        if (buyEl) buyEl.focus();

        const btnSave = document.querySelector('button[name="set_price"]');
        if (btnSave) {
            btnSave.innerHTML = '<i class="fa fa-save"></i> Update Harga';
            btnSave.classList.remove('btn-primary');
            btnSave.classList.add('btn-warning');
        }
    } catch (err) {
        console.error('edit-price handler error', err);
    }
});

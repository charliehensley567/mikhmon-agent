document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-api-form]').forEach(form => {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            await handleFormSubmit(form);
        });
    });
});

async function handleFormSubmit(form) {
    const endpoint = form.dataset.apiEndpoint;
    if (!endpoint) {
        console.warn('Missing data-api-endpoint on form', form);
        return;
    }

    const submitBtn = form.querySelector('[type="submit"]');
    const originalText = submitBtn ? submitBtn.innerHTML : '';
    const feedback = ensureFeedbackElement(form);

    const payload = collectFormPayload(form);

    try {
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
        }

        // Send as form-data so PHP $_POST is populated correctly
        // and include X-Requested-With so server recognizes AJAX
        const formData = new FormData(form);
        // Ensure action and any computed payload entries are included
        Object.keys(payload).forEach(k => {
            if (typeof payload[k] === 'object') {
                // arrays -> append multiple
                payload[k].forEach(v => formData.append(k, v));
            } else {
                formData.set(k, payload[k]);
            }
        });

        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });

        // Safely parse JSON only when server returns JSON. If not JSON, capture text for a clearer error.
        const contentType = response.headers.get('Content-Type') || '';
        let data = null;
        if (contentType.indexOf('application/json') !== -1) {
            data = await response.json();
        } else {
            // Try to get text response (might be an HTML error page)
            const text = await response.text();
            throw new Error(text || 'Server tidak mengembalikan JSON.');
        }

        if (!response.ok || data.success === false) {
            throw new Error(data.message || 'Terjadi kesalahan saat memproses permintaan.');
        }

        feedback.classList.remove('alert-danger');
        feedback.classList.add('alert', 'alert-success');
        feedback.textContent = data.message || 'Berhasil disimpan.';

        const reloadAfter = form.dataset.successReload === 'true';
        if (reloadAfter) {
            setTimeout(() => window.location.reload(), 1200);
        } else {
            form.reset();
        }
    } catch (error) {
        feedback.classList.remove('alert-success');
        feedback.classList.add('alert', 'alert-danger');
        feedback.textContent = error.message;
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
}

function collectFormPayload(form) {
    const payload = {};
    const actionEl = form.querySelector('[name="action"]');
    payload.action = form.dataset.apiAction || (actionEl ? actionEl.value : 'create');

    new FormData(form).forEach((value, key) => {
        if (key === 'action') {
            return;
        }
        if (payload.hasOwnProperty(key)) {
            if (!Array.isArray(payload[key])) {
                payload[key] = [payload[key]];
            }
            payload[key].push(value);
        } else {
            payload[key] = value;
        }
    });

    return payload;
}

function ensureFeedbackElement(form) {
    let feedback = form.querySelector('.form-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'form-feedback';
        feedback.style.marginTop = '10px';
        form.prepend(feedback);
    }
    feedback.classList.remove('alert', 'alert-success', 'alert-danger');
    feedback.textContent = '';
    return feedback;
}

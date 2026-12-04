(() => {
    const config = window.studentGameSyncConfig;
    const key = config.key;
    let local = null;
    try { local = JSON.parse(localStorage.getItem(key) || 'null'); } catch (_) {}
    let dirty = false;
    try { dirty = localStorage.getItem(key + ':unsynced') === '1'; } catch (_) {}
    let current = dirty && local ? local : (config.state || local);
    let pending = dirty && local ? local : null;
    let sending = false;
    let timer;
    const notice = document.createElement('p');
    notice.setAttribute('role', 'status');
    notice.style.cssText = 'position:fixed;bottom:12px;right:12px;z-index:9999;padding:8px 12px;border-radius:8px;background:#fff4d6;color:#633d00;box-shadow:0 2px 8px #0003';
    notice.hidden = true;
    document.body.appendChild(notice);
    function error(message) { notice.textContent = message; notice.hidden = false; }
    async function flush() {
        if (sending || !pending) return;
        const state = pending;
        pending = null;
        sending = true;
        try {
            const response = await fetch(config.url, { method: 'POST', credentials: 'same-origin', keepalive: true, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': config.csrf }, body: JSON.stringify({ state }) });
            if (!response.ok) throw new Error('save failed');
            notice.hidden = true;
            if (!pending) { try { localStorage.removeItem(key + ':unsynced'); } catch (_) {} }
        } catch (_) {
            pending = pending || state;
            error('Progres belum tersimpan ke akun. Periksa koneksi; penyimpanan akan dicoba lagi.');
            timer = setTimeout(flush, 5000);
        } finally {
            sending = false;
            if (pending && notice.hidden) flush();
        }
    }
    window.studentGameProgress = {
        read: () => current,
        save(state) {
            current = state;
            try { localStorage.setItem(key, JSON.stringify(state)); localStorage.setItem(key + ':unsynced', '1'); } catch (_) {}
            pending = state;
            clearTimeout(timer);
            flush();
        }
    };
    if (pending) flush();
})();

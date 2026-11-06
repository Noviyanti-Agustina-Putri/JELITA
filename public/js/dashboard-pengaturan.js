(function () {
    const storageKey = 'jelita-guru-preferences';
    const sizeControl = document.getElementById('dashboard-text-size');
    const status = document.getElementById('settings-status');

    let preferences = {};
    try {
        preferences = JSON.parse(localStorage.getItem(storageKey) || '{}');
    } catch (error) {
        preferences = {};
    }

    const applyTextSize = (size) => {
        const normalizedSize = size === 'large' ? 'large' : 'normal';
        document.body.dataset.dashboardTextSize = normalizedSize;
        if (sizeControl) sizeControl.value = normalizedSize;
    };

    applyTextSize(preferences.textSize);

    if (!sizeControl) return;

    sizeControl.addEventListener('change', () => {
        preferences.textSize = sizeControl.value;
        applyTextSize(preferences.textSize);
        try {
            localStorage.setItem(storageKey, JSON.stringify(preferences));
            status.textContent = `Ukuran teks ${sizeControl.value === 'large' ? 'besar' : 'normal'} tersimpan di browser ini.`;
        } catch (error) {
            status.textContent = 'Pilihan berlaku selama halaman ini dibuka.';
        }
    });
})();

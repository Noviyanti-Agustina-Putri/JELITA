(function () {
    const storageKey = 'jelita-guru-preferences';
    const sizeControl = document.getElementById('dashboard-text-size');
    const status = document.getElementById('settings-status');
    const classControl = document.getElementById('dashboard-default-class');
    const classStatus = document.getElementById('class-settings-status');
    const dashboardClassFilter = document.getElementById('dashboard-kelas');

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

    if (classControl) classControl.value = preferences.defaultClassId || '';

    if (dashboardClassFilter) {
        const query = new URLSearchParams(window.location.search);
        const defaultClassExists = Array.from(dashboardClassFilter.options)
            .some((option) => option.value === String(preferences.defaultClassId));
        if (!query.has('kelas_id') && preferences.defaultClassId && defaultClassExists) {
            query.set('kelas_id', preferences.defaultClassId);
            window.location.replace(`${window.location.pathname}?${query.toString()}${window.location.hash}`);
        }
    }

    if (classControl) {
        classControl.addEventListener('change', () => {
            preferences.defaultClassId = classControl.value;
            try {
                localStorage.setItem(storageKey, JSON.stringify(preferences));
                classStatus.textContent = classControl.value
                    ? 'Kelas default tersimpan di browser ini.'
                    : 'Dashboard akan membuka kelas pertama dalam daftar.';
            } catch (error) {
                classStatus.textContent = 'Pilihan berlaku selama halaman ini dibuka.';
            }
        });
    }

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

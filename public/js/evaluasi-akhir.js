(() => {
    const form = document.querySelector('#assessment-form');
    if (!form) return;
    const panels = [...form.querySelectorAll('.question')];
    const navButtons = [...form.querySelectorAll('[data-jump]')];
    const progressLabel = document.querySelector('#progress-label');
    const answeredCount = document.querySelector('#answered-count');
    const progressBar = document.querySelector('#progress-bar');
    const previous = document.querySelector('#previous');
    const next = document.querySelector('#next');
    const submit = document.querySelector('#submit');
    const status = document.querySelector('#question-status');
    const error = document.querySelector('#form-error');
    const dialog = document.querySelector('#confirm-dialog');
    let current = 0;
    let confirmed = false;

    function complete(panel) {
        const id = Number(panel.dataset.question);
        const value = name => form.querySelector(`[name="${name}"]`);
        const selected = name => [...form.querySelectorAll(`[name="${name}"]:checked`)].length;
        if (id === 1) return [...panel.querySelectorAll('select')].every(el => el.value !== '');
        if (id === 2) return [...panel.querySelectorAll('select')].every(el => el.value !== '');
        if (id === 3) return [...panel.querySelectorAll('select')].every(el => el.value !== '') && selected('answers[q3][design][]') >= 2;
        if (id === 4) return Boolean(value('answers[q4][a]')?.checked) && selected('answers[q4][b][]') >= 2;
        return Boolean(value('answers[q5][a]')?.checked) && Boolean(value('answers[q5][b]')?.checked) && selected('answers[q5][c][]') === 2;
    }
    function refresh() {
        const completed = panels.filter(complete).length;
        progressLabel.textContent = `Soal ${current + 1} dari 5`;
        answeredCount.textContent = `${completed} dari 5 terisi`;
        progressBar.style.width = `${completed * 20}%`;
        panels.forEach((panel, index) => panel.classList.toggle('active', index === current));
        navButtons.forEach((button, index) => {
            button.classList.toggle('current', index === current);
            button.classList.toggle('done', complete(panels[index]));
            if (complete(panels[index])) button.setAttribute('aria-label', `Soal ${index + 1}, terisi`);
            else button.setAttribute('aria-label', `Soal ${index + 1}, belum lengkap`);
        });
        previous.disabled = current === 0;
        next.hidden = false;
        next.disabled = current === panels.length - 1;
        submit.hidden = false;
        status.textContent = complete(panels[current]) ? 'Jawaban pada soal ini sudah terisi.' : 'Lengkapi semua bagian pada soal ini.';
    }
    function go(index) {
        current = Math.max(0, Math.min(panels.length - 1, index));
        error.hidden = true;
        refresh();
        panels[current].querySelector('h2').focus?.();
        panels[current].scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    navButtons.forEach((button, index) => button.addEventListener('click', () => go(index)));
    previous.addEventListener('click', () => go(current - 1));
    next.addEventListener('click', () => {
        if (!complete(panels[current])) { error.textContent = 'Lengkapi semua jawaban pada soal ini sebelum melanjutkan.'; error.hidden = false; return; }
        go(current + 1);
    });
    form.addEventListener('submit', event => {
        if (confirmed) return;
        event.preventDefault();
        const missing = panels.findIndex(panel => !complete(panel));
        if (missing >= 0) {
            go(missing);
            error.textContent = `Soal ${missing + 1} belum lengkap. Lengkapi semua bagian sebelum mengirim.`;
            error.hidden = false;
            return;
        }
        dialog.showModal();
    });
    document.querySelector('#cancel-submit').addEventListener('click', () => dialog.close());
    document.querySelector('#confirm-submit').addEventListener('click', () => { confirmed = true; dialog.close(); form.requestSubmit(); });
    refresh();
})();

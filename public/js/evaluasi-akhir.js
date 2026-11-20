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
    const status = document.querySelector('#question-status');
    const error = document.querySelector('#form-error');
    let current = 0;

    const complete = panel => Boolean(panel.querySelector('input[type="radio"]:checked'));
    function refresh() {
        const answered = panels.filter(complete).length;
        progressLabel.textContent = `Soal ${current + 1} dari ${panels.length}`;
        answeredCount.textContent = `${answered} dari ${panels.length} terjawab`;
        progressBar.style.width = `${answered / panels.length * 100}%`;
        panels.forEach((panel, index) => panel.classList.toggle('active', index === current));
        navButtons.forEach((button, index) => {
            button.classList.toggle('current', index === current);
            button.classList.toggle('done', complete(panels[index]));
            button.setAttribute('aria-label', `Soal ${index + 1}${complete(panels[index]) ? ', sudah dijawab' : ', belum dijawab'}`);
        });
        previous.disabled = current === 0;
        next.disabled = current === panels.length - 1;
        status.textContent = complete(panels[current]) ? 'Jawaban tersimpan pada soal ini.' : 'Pilih satu jawaban untuk melanjutkan.';
    }
    function go(index) {
        current = Math.max(0, Math.min(panels.length - 1, index));
        error.hidden = true;
        refresh();
        panels[current].querySelector('h2').focus();
        panels[current].scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    navButtons.forEach((button, index) => button.addEventListener('click', () => go(index)));
    previous.addEventListener('click', () => go(current - 1));
    next.addEventListener('click', () => {
        if (!complete(panels[current])) {
            error.textContent = 'Pilih satu jawaban untuk soal ini sebelum melanjutkan.';
            error.hidden = false;
            return;
        }
        go(current + 1);
    });
    form.addEventListener('submit', event => {
        const missing = panels.findIndex(panel => !complete(panel));
        if (missing < 0) return;
        event.preventDefault();
        go(missing);
        error.textContent = `Soal ${missing + 1} belum dijawab. Lengkapi semua soal sebelum mengumpulkan kuis.`;
        error.hidden = false;
    });
    refresh();
})();

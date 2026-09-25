(() => {
    const stages = ['materi', 'eksplorasi', 'rangkuman', 'kuis'];
    const stageNames = { materi: 'Materi', eksplorasi: 'Eksplorasi', rangkuman: 'Rangkuman', kuis: 'Kuis' };
    const body = document.body;
    const content = document.getElementById('lessonContent');
    const title = document.getElementById('contentTitle');
    const eyebrow = document.getElementById('contentEyebrow');
    const pageCount = document.getElementById('pageCount');
    const previousButton = document.getElementById('previousButton');
    const nextButton = document.getElementById('nextButton');
    const navigationHint = document.getElementById('navigationHint');
    const breadcrumbActivity = document.getElementById('breadcrumbActivity');
    const sidebar = document.getElementById('learningSidebar');
    const scrim = document.getElementById('drawerScrim');
    const menuToggle = document.getElementById('menuToggle');
    let renderedStage = null;
    const state = {
        stage: stages.includes(body.dataset.initialActivity) ? body.dataset.initialActivity : 'materi',
        breathingIn: false,
        evalIndex: 0,
        evalScore: 0,
        evalChoice: null,
        evalChecked: false,
        finished: false,
    };

    function renderMaterial() {
        title.textContent = 'Organ Pernapasan Manusia';
        eyebrow.textContent = 'MATERI PEMBELAJARAN';
        pageCount.textContent = 'Gulir ke bawah';
        content.innerHTML = `<div class="material-stream"><article class="material-reading"><p>Manusia bernapas dengan bantuan beberapa organ yang bekerja bersama. Udara masuk melalui <strong>hidung</strong>, tempat debu disaring oleh rambut halus dan lendir. Setelah itu, udara melewati <strong>faring</strong> di belakang hidung dan mulut.</p><p>Dari faring, udara bergerak melalui <strong>tenggorokan</strong> menuju dua cabang yang disebut <strong>bronkus</strong>. Bronkus membawa udara ke paru-paru kanan dan kiri. Di dalam paru-paru, salurannya bercabang menjadi bagian-bagian yang lebih kecil.</p><p>Di ujung saluran kecil itu terdapat <strong>alveolus</strong>, kantung udara tempat oksigen masuk ke darah dan karbon dioksida berpindah dari darah untuk dikeluarkan.</p><p>Di bawah paru-paru terdapat <strong>diafragma</strong>, otot yang membantu proses bernapas. Saat menarik napas, diafragma bergerak turun dan paru-paru mengembang. Saat membuang napas, diafragma bergerak naik dan paru-paru mengempis.</p></article><section class="inline-animation" aria-labelledby="animationHeading"><div class="inline-animation-copy"><span class="section-eyebrow">ANIMASI SEDERHANA</span><h3 id="animationHeading">Lihat paru-paru bergerak</h3><p id="breathCaption">Saat menarik napas, paru-paru mengembang. Saat membuang napas, paru-paru mengempis kembali.</p><button class="breath-toggle" id="inlineBreathToggle" type="button">Coba tarik napas</button></div><div class="inline-animation-visual"><svg class="breathing-figure ${state.breathingIn ? 'inhaling' : ''}" id="inlineLungs" viewBox="0 0 180 200" role="img" aria-label="Animasi sederhana paru-paru"><path d="M90 20v55m0-31-25 27m25-27 25 27" fill="none" stroke="#6FA8DC" stroke-width="9" stroke-linecap="round"/><path d="M82 69C53 45 28 70 29 119c1 39 22 57 43 43 17-11 20-37 22-61m4-32c29-24 54 1 53 50-1 39-22 57-43 43-17-11-20-37-22-61" fill="#fff" stroke="#6FA8DC" stroke-width="6" stroke-linejoin="round"/><path d="M41 156q49 18 98 0" fill="none" stroke="#243B5A" stroke-width="5" stroke-linecap="round"/><circle cx="90" cy="18" r="7" fill="#F9D77E"/></svg></div></section></div>`;
        navigationHint.textContent = 'Selesai membaca materi dan mencoba animasinya? Lanjutkan ke eksplorasi.';
        nextButton.innerHTML = 'Selanjutnya: Eksplorasi';
        document.getElementById('inlineBreathToggle').addEventListener('click', () => {
            state.breathingIn = !state.breathingIn;
            document.getElementById('inlineLungs').classList.toggle('inhaling', state.breathingIn);
            document.getElementById('breathCaption').textContent = state.breathingIn ? 'Tarik napas: paru-paru mengembang dan rongga dada membesar.' : 'Buang napas: paru-paru mengempis kembali secara perlahan.';
            document.getElementById('inlineBreathToggle').textContent = state.breathingIn ? 'Coba buang napas' : 'Coba tarik napas';
        });
    }

    function renderExplore() {
        title.textContent = 'Ayo, Jelajahi Cara Bernapas!';
        eyebrow.textContent = 'ANIMASI / EKSPLORASI';
        pageCount.textContent = '2 dari 4';
        content.innerHTML = `<div class="explore-layout"><div class="explore-panel"><svg class="breathing-figure ${state.breathingIn ? 'inhaling' : ''}" viewBox="0 0 180 200" role="img" aria-label="Ilustrasi paru-paru saat ${state.breathingIn ? 'menarik' : 'membuang'} napas"><path d="M90 20v55m0-31-25 27m25-27 25 27" fill="none" stroke="#6FA8DC" stroke-width="9" stroke-linecap="round"/><path d="M82 69C53 45 28 70 29 119c1 39 22 57 43 43 17-11 20-37 22-61m4-32c29-24 54 1 53 50-1 39-22 57-43 43-17-11-20-37-22-61" fill="#fff" stroke="#6FA8DC" stroke-width="6" stroke-linejoin="round"/><path d="M41 156q49 18 98 0" fill="none" stroke="#243B5A" stroke-width="5" stroke-linecap="round"/><circle cx="90" cy="18" r="7" fill="#F9D77E"/></svg></div><div class="breathing-copy"><h3>${state.breathingIn ? 'Tarik napas…' : 'Buang napas…'}</h3><p>${state.breathingIn ? 'Rongga dada membesar dan paru-paru mengembang saat udara masuk.' : 'Udara bergerak keluar dan paru-paru kembali mengecil secara perlahan.'}</p><p class="activity-description">Amati perubahan ilustrasi paru-paru, lalu tekan tombol untuk mencoba gerakan berikutnya.</p><button class="breath-toggle" id="breathToggle" type="button">${state.breathingIn ? 'Coba buang napas' : 'Coba tarik napas'}</button></div></div>`;
        navigationHint.textContent = 'Eksplorasi selesai? Baca rangkuman sebelum kuis.';
        nextButton.innerHTML = 'Selanjutnya: Rangkuman';
        document.getElementById('breathToggle').addEventListener('click', () => { state.breathingIn = !state.breathingIn; render(); });
    }

    function renderSummary() {
        title.textContent = 'Rangkuman Sistem Pernapasan';
        eyebrow.textContent = 'RANGKUMAN';
        pageCount.textContent = '3 dari 4';
        content.innerHTML = `<div class="summary-card"><div class="summary-banner"><span class="section-eyebrow">SUBTOPIK 1</span><h3>Organ Pernapasan Manusia</h3></div><ul class="summary-points"><li><strong>Hidung</strong> menyaring dan menghangatkan udara yang masuk.</li><li><strong>Faring dan tenggorokan</strong> menjadi jalur udara menuju bronkus.</li><li><strong>Bronkus</strong> membawa udara ke paru-paru kanan dan kiri.</li><li>Di <strong>alveolus</strong>, oksigen berpindah ke darah dan karbon dioksida keluar dari darah.</li><li><strong>Diafragma</strong> membantu paru-paru mengembang saat menarik napas dan mengempis saat membuang napas.</li></ul></div>`;
        navigationHint.textContent = 'Selesai membaca rangkuman? Lanjutkan ke kuis.';
        nextButton.innerHTML = 'Selanjutnya: Kuis';
    }

    const questions = [
        { question: 'Organ apakah yang pertama kali dilewati udara saat kita bernapas?', options: ['Hidung', 'Paru-paru', 'Diafragma'], correct: 'Hidung' },
        { question: 'Di bagian manakah oksigen dan karbon dioksida bertukar?', options: ['Faring', 'Alveolus', 'Tenggorokan'], correct: 'Alveolus' },
        { question: 'Apa nama otot yang membantu paru-paru bergerak saat bernapas?', options: ['Bronkus', 'Diafragma', 'Hidung'], correct: 'Diafragma' },
    ];

    function renderQuiz() {
        eyebrow.textContent = 'KUIS';
        if (state.finished) {
            title.textContent = 'Hebat, Kuis Selesai!';
            pageCount.textContent = 'Selesai';
            const wrongAnswers = questions.length - state.evalScore;
            const score = Math.round((state.evalScore / questions.length) * 100);
            const passed = state.evalScore >= Math.ceil(questions.length * 0.6);
            content.innerHTML = `<div class="result-panel"><span class="result-mark" aria-hidden="true">✓</span><h3>Kuis sudah selesai</h3><p>Nilaimu <strong>${score}</strong></p><p>Jawaban benar: <strong>${state.evalScore}</strong> · Jawaban salah: <strong>${wrongAnswers}</strong></p></div>`;
            navigationHint.textContent = 'Hasil kuis sudah siap.';
            nextButton.innerHTML = 'Lihat Materi Lagi';
            document.body.insertAdjacentHTML('beforeend', `<div class="quiz-completion-overlay"><section class="quiz-completion-dialog" role="dialog" aria-modal="true" aria-labelledby="quizCompletionTitle"><div class="completion-check" aria-hidden="true"><span>✓</span></div><h2 id="quizCompletionTitle">Kuis Selesai!</h2><div class="completion-score"><p>Nilai <strong>${score}</strong></p><p>Jawaban Benar: <strong>${state.evalScore}</strong></p><p>Jawaban Salah: <strong>${wrongAnswers}</strong></p><div class="completion-message ${passed ? 'is-success' : 'is-encouragement'}">${passed ? 'Hebat! Kamu bisa melanjutkan belajar ke materi berikutnya.' : 'Tetap semangat! Kamu bisa mengulang materi dan mencoba kuis lagi.'}</div></div><button class="completion-continue" id="completionContinue" type="button">${passed ? 'Lanjut Belajar' : 'Ulangi Materi'}</button></section></div>`);
            document.getElementById('completionContinue').addEventListener('click', () => {
                document.querySelector('.quiz-completion-overlay')?.remove();
                state.stage = passed ? 'materi' : 'rangkuman';
                if (!passed) { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; }
                render();
            });
            return;
        }
        const item = questions[state.evalIndex];
        title.textContent = 'Periksa Pemahamanmu';
        pageCount.textContent = `${state.evalIndex + 1} dari ${questions.length}`;
        content.innerHTML = `<div class="quiz-layout"><p class="activity-description">Pilih jawaban yang paling tepat.</p><h3 class="quiz-question">${item.question}</h3><div class="quiz-options" role="group" aria-label="Pilihan jawaban kuis">${item.options.map((answer) => `<button class="quiz-option ${state.evalChoice === answer ? 'selected' : ''} ${state.evalChecked && answer === item.correct ? 'correct' : ''} ${state.evalChecked && state.evalChoice === answer && answer !== item.correct ? 'wrong' : ''}" type="button" data-eval-answer="${answer}">${answer}</button>`).join('')}</div><div class="quiz-feedback" id="evalFeedback" aria-live="polite">${state.evalChecked ? (state.evalChoice === item.correct ? 'Benar! Bagus sekali.' : `Jawaban yang tepat adalah ${item.correct}.`): 'Pilih jawaban sebelum melanjutkan.'}</div><button class="breath-toggle" id="checkEval" type="button" ${state.evalChoice ? '' : 'disabled'}>${state.evalChecked ? 'Jawaban diperiksa' : 'Periksa Jawaban'}</button></div>`;
        navigationHint.textContent = state.evalChecked ? 'Lanjut ke pertanyaan berikutnya.' : 'Jawab pertanyaan ini untuk melanjutkan.';
        nextButton.disabled = !state.evalChecked;
        nextButton.innerHTML = state.evalIndex === questions.length - 1 ? 'Selesaikan Kuis' : 'Selanjutnya';
        content.querySelectorAll('[data-eval-answer]').forEach((option) => option.addEventListener('click', () => { if (!state.evalChecked) { state.evalChoice = option.dataset.evalAnswer; render(); } }));
        document.getElementById('checkEval').addEventListener('click', () => { if (state.evalChoice && !state.evalChecked) { state.evalChecked = true; if (state.evalChoice === item.correct) state.evalScore += 1; render(); } });
    }

    function render() {
        document.querySelector('.quiz-completion-overlay')?.remove();
        const stageChanged = renderedStage !== null && renderedStage !== state.stage;
        breadcrumbActivity.textContent = stageNames[state.stage].toUpperCase();
        document.querySelectorAll('.activity-link').forEach((link) => link.classList.toggle('active', link.dataset.activity === state.stage));
        document.querySelectorAll('.activity-step').forEach((step, index) => {
            step.classList.toggle('active', step.dataset.step === state.stage);
            step.classList.toggle('done', stages.indexOf(state.stage) > index || state.finished);
        });
        previousButton.disabled = state.stage === 'materi';
        nextButton.disabled = false;
        if (state.stage === 'materi') renderMaterial();
        if (state.stage === 'eksplorasi') renderExplore();
        if (state.stage === 'rangkuman') renderSummary();
        if (state.stage === 'kuis') renderQuiz();
        updateUrl();
        if (stageChanged) document.querySelector('.lesson-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
        renderedStage = state.stage;
    }

    function updateUrl() {
        const basePath = new URL(body.dataset.baseUrl, window.location.href).pathname.replace(/\/$/, '');
        history.replaceState({}, '', `${basePath}/1/${state.stage}`);
    }

    function goNext() {
        if (state.stage === 'materi') {
            state.stage = 'eksplorasi';
        } else if (state.stage === 'eksplorasi') {
            state.stage = 'rangkuman';
        } else if (state.stage === 'rangkuman') {
            state.stage = 'kuis'; state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false;
        }
        else if (state.stage === 'kuis') {
            if (state.finished) state.stage = 'materi';
            else if (state.evalIndex < questions.length - 1) { state.evalIndex += 1; state.evalChoice = null; state.evalChecked = false; }
            else state.finished = true;
        }
        render();
    }

    function goPrevious() {
        if (state.stage === 'eksplorasi') state.stage = 'materi';
        else if (state.stage === 'rangkuman') state.stage = 'eksplorasi';
        else if (state.stage === 'kuis') { if (state.finished) state.finished = false; else state.stage = 'rangkuman'; }
        render();
    }

    previousButton.addEventListener('click', goPrevious);
    nextButton.addEventListener('click', goNext);
    document.querySelectorAll('.activity-link').forEach((link) => link.addEventListener('click', () => {
        state.stage = link.dataset.activity;
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; }
        closeDrawer();
        render();
    }));

    function closeDrawer() { sidebar.classList.remove('open'); scrim.classList.remove('open'); menuToggle.setAttribute('aria-expanded', 'false'); }
    menuToggle.addEventListener('click', () => { const open = !sidebar.classList.contains('open'); sidebar.classList.toggle('open', open); scrim.classList.toggle('open', open); menuToggle.setAttribute('aria-expanded', String(open)); });
    scrim.addEventListener('click', closeDrawer);
    window.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeDrawer(); });

    render();
})();

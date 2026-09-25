(() => {
    const materials = [
        { title: 'Organ Pernapasan Manusia', body: 'Manusia bernapas menggunakan beberapa organ yang bekerja bersama untuk mengambil oksigen dan mengeluarkan karbon dioksida.', fact: 'Udara yang kita hirup membawa oksigen yang dibutuhkan tubuh untuk menghasilkan energi.', chips: ['Hidung', 'Faring', 'Tenggorokan', 'Bronkus', 'Paru-paru', 'Alveolus', 'Diafragma'] },
        { title: '1. Hidung', body: 'Hidung adalah pintu masuk udara. Rambut halus dan lendir di dalam hidung membantu menyaring debu, sementara udara juga dihangatkan dan dilembapkan.', fact: 'Bernapas melalui hidung membantu menyaring kotoran sebelum udara masuk lebih jauh.', chips: ['Menyaring udara', 'Menghangatkan udara'] },
        { title: '2. Faring', body: 'Faring adalah saluran di belakang hidung dan mulut. Bagian ini meneruskan udara dari hidung menuju laring dan tenggorokan.', fact: 'Faring menjadi jalur penghubung sebelum udara masuk ke saluran pernapasan berikutnya.', chips: ['Jalur udara', 'Penghubung'] },
        { title: '3. Tenggorokan dan bronkus', body: 'Udara melewati tenggorokan, lalu masuk ke dua cabang saluran yang disebut bronkus. Bronkus membawa udara menuju paru-paru kanan dan kiri.', fact: 'Bronkus bercabang menjadi saluran yang lebih kecil di dalam paru-paru.', chips: ['Tenggorokan', 'Bronkus kanan', 'Bronkus kiri'] },
        { title: '4. Paru-paru', body: 'Paru-paru adalah sepasang organ utama pernapasan di dalam rongga dada. Di dalamnya, udara bergerak melalui cabang saluran yang semakin kecil.', fact: 'Paru-paru kanan dan kiri dilindungi oleh tulang rusuk.', chips: ['Paru-paru kanan', 'Paru-paru kiri'] },
        { title: '5. Alveolus', body: 'Di ujung saluran kecil dalam paru-paru terdapat alveolus, yaitu kantung udara berukuran sangat kecil. Di sinilah oksigen masuk ke darah dan karbon dioksida berpindah dari darah.', fact: 'Alveolus membantu pertukaran oksigen dan karbon dioksida.', chips: ['Oksigen masuk', 'Karbon dioksida keluar'] },
        { title: '6. Diafragma', body: 'Diafragma adalah otot berbentuk lengkung yang berada di bawah paru-paru. Gerakannya membantu mengubah ruang di rongga dada saat kita menarik dan membuang napas.', fact: 'Saat menarik napas, diafragma bergerak turun sehingga rongga dada menjadi lebih luas.', chips: ['Otot pernapasan', 'Bergerak saat bernapas'] },
    ];
    const stages = ['materi', 'eksplorasi', 'mini-game', 'evaluasi'];
    const stageNames = { materi: 'Materi', eksplorasi: 'Eksplorasi', 'mini-game': 'Mini Game', evaluasi: 'Evaluasi' };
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
        gameChoice: null,
        gameChecked: false,
        evalIndex: 0,
        evalScore: 0,
        evalChoice: null,
        evalChecked: false,
        finished: false,
        inlineAnswers: {},
    };

    const diagram = () => `
        <div class="diagram-card">
            <svg class="respiratory-diagram" viewBox="0 0 320 245" role="img" aria-label="Diagram sederhana jalur udara dan paru-paru">
                <path d="M157 26v49m0-25-31 30m31-30 31 30" fill="none" stroke="#6FA8DC" stroke-width="8" stroke-linecap="round"/>
                <path d="M146 29h22" stroke="#6FA8DC" stroke-width="5" stroke-linecap="round"/>
                <path d="M154 69c-37-25-70 6-70 64 0 45 24 70 52 58 22-10 30-46 35-86m-5-36c37-25 70 6 70 64 0 45-24 70-52 58-22-10-30-46-35-86" fill="#fff" stroke="#6FA8DC" stroke-width="6" stroke-linejoin="round"/>
                <path d="M160 78v70m0-47-25 24m25-24 25 24" fill="none" stroke="#6FA8DC" stroke-width="5" stroke-linecap="round"/>
                <path d="M94 193q66 28 132 0" fill="none" stroke="#243B5A" stroke-width="5" stroke-linecap="round"/>
                <circle cx="158" cy="24" r="7" fill="#F4A6B8"/><circle cx="115" cy="110" r="4" fill="#F9D77E"/><circle cx="202" cy="130" r="4" fill="#F9D77E"/>
                <text x="12" y="61" fill="#243B5A" font-size="11" font-family="Nunito, sans-serif" font-weight="800">Saluran udara</text><path d="M83 64h39" stroke="#a8c9e6" stroke-width="1.5"/>
                <text x="13" y="226" fill="#243B5A" font-size="11" font-family="Nunito, sans-serif" font-weight="800">Diafragma</text><path d="M84 221h48" stroke="#a8c9e6" stroke-width="1.5"/>
                <text x="231" y="113" fill="#243B5A" font-size="11" font-family="Nunito, sans-serif" font-weight="800">Paru-paru</text><path d="M219 117h8" stroke="#a8c9e6" stroke-width="1.5"/>
            </svg>
            <p class="diagram-caption">Jalur udara menuju paru-paru</p>
        </div>`;

    function renderMaterial() {
        title.textContent = 'Organ Pernapasan Manusia';
        eyebrow.textContent = 'MATERI · ANIMASI · LATIHAN';
        pageCount.textContent = 'Gulir ke bawah';
        const organItems = materials.slice(1).map((item, index) => {
            const organName = item.title.replace(/^\d+\.\s*/, '');
            return `<article class="organ-item"><span class="organ-index">${String(index + 1).padStart(2, '0')}</span><div><h3>${organName}</h3><p>${item.body}</p></div></article>`;
        }).join('');
        const inlineQuestions = questions.map((item, index) => {
            const selected = state.inlineAnswers[index];
            const feedback = selected ? (selected === item.correct ? 'Benar! Bagus sekali.' : `Belum tepat. Jawaban yang benar: ${item.correct}.`) : 'Pilih satu jawaban.';
            return `<article class="inline-question" data-inline-question="${index}"><p class="question-number">SOAL ${index + 1}</p><h4>${item.question}</h4><div class="inline-options">${item.options.map((answer) => `<button class="inline-option ${selected === answer ? 'selected' : ''}" type="button" data-inline-answer="${answer}" ${selected ? 'disabled' : ''}>${answer}</button>`).join('')}</div><p class="inline-feedback" aria-live="polite">${feedback}</p></article>`;
        }).join('');
        content.innerHTML = `<div class="material-stream"><p class="material-intro">Manusia bernapas menggunakan beberapa organ yang bekerja bersama untuk mengambil oksigen dan mengeluarkan karbon dioksida.</p><div class="organ-list">${organItems}</div><section class="inline-animation" aria-labelledby="animationHeading"><div class="inline-animation-copy"><span class="section-eyebrow">ANIMASI SEDERHANA</span><h3 id="animationHeading">Lihat paru-paru bergerak</h3><p id="breathCaption">Saat menarik napas, paru-paru mengembang. Saat membuang napas, paru-paru mengempis kembali.</p><button class="breath-toggle" id="inlineBreathToggle" type="button">Coba tarik napas</button></div><div class="inline-animation-visual"><svg class="breathing-figure ${state.breathingIn ? 'inhaling' : ''}" id="inlineLungs" viewBox="0 0 180 200" role="img" aria-label="Animasi sederhana paru-paru"><path d="M90 20v55m0-31-25 27m25-27 25 27" fill="none" stroke="#6FA8DC" stroke-width="9" stroke-linecap="round"/><path d="M82 69C53 45 28 70 29 119c1 39 22 57 43 43 17-11 20-37 22-61m4-32c29-24 54 1 53 50-1 39-22 57-43 43-17-11-20-37-22-61" fill="#fff" stroke="#6FA8DC" stroke-width="6" stroke-linejoin="round"/><path d="M41 156q49 18 98 0" fill="none" stroke="#243B5A" stroke-width="5" stroke-linecap="round"/><circle cx="90" cy="18" r="7" fill="#F9D77E"/></svg></div></section><section class="inline-quiz" aria-labelledby="inlineQuizHeading"><span class="section-eyebrow">CEK PEMAHAMANMU</span><h3 id="inlineQuizHeading">Yuk, coba jawab!</h3><p class="quiz-intro">Jawab pertanyaan singkat berikut setelah membaca materi.</p><div class="inline-questions">${inlineQuestions}</div></section></div>`;
        navigationHint.textContent = 'Setelah membaca, mencoba animasi, dan menjawab soal, lanjutkan ke eksplorasi.';
        nextButton.innerHTML = 'Selanjutnya: Eksplorasi <span aria-hidden="true">→</span>';
        content.querySelectorAll('[data-inline-answer]').forEach((option) => option.addEventListener('click', () => {
            const questionElement = option.closest('[data-inline-question]');
            const questionIndex = Number(questionElement.dataset.inlineQuestion);
            state.inlineAnswers[questionIndex] = option.dataset.inlineAnswer;
            const question = questions[questionIndex];
            questionElement.querySelectorAll('.inline-option').forEach((answerButton) => {
                answerButton.disabled = true;
                if (answerButton.dataset.inlineAnswer === option.dataset.inlineAnswer) answerButton.classList.add('selected');
            });
            questionElement.querySelector('.inline-feedback').textContent = option.dataset.inlineAnswer === question.correct ? 'Benar! Bagus sekali.' : `Belum tepat. Jawaban yang benar: ${question.correct}.`;
        }));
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
        navigationHint.textContent = 'Eksplorasi selesai? Lanjutkan ke mini game.';
        nextButton.innerHTML = 'Selanjutnya: Mini Game <span aria-hidden="true">→</span>';
        document.getElementById('breathToggle').addEventListener('click', () => { state.breathingIn = !state.breathingIn; render(); });
    }

    function renderGame() {
        title.textContent = 'Cocokkan Organ dan Fungsinya';
        eyebrow.textContent = 'MINI GAME';
        pageCount.textContent = '3 dari 4';
        content.innerHTML = `<div class="quiz-layout"><p class="activity-description">Pilih organ yang berfungsi sebagai tempat pertukaran oksigen dan karbon dioksida.</p><h3 class="quiz-question">Organ apakah yang dimaksud?</h3><div class="quiz-options" role="group" aria-label="Pilihan jawaban mini game">${['Hidung', 'Faring', 'Alveolus', 'Diafragma'].map((answer) => `<button class="quiz-option ${state.gameChoice === answer ? 'selected' : ''} ${state.gameChecked && answer === 'Alveolus' ? 'correct' : ''}" type="button" data-answer="${answer}">${answer}</button>`).join('')}</div><div class="quiz-feedback" id="quizFeedback" aria-live="polite">${state.gameChecked ? (state.gameChoice === 'Alveolus' ? 'Tepat! Alveolus adalah tempat pertukaran gas.' : 'Belum tepat. Coba ingat kembali bagian tempat pertukaran gas.') : 'Pilih satu jawaban, lalu periksa jawabanmu.'}</div><button class="breath-toggle" id="checkGame" type="button" ${state.gameChoice ? '' : 'disabled'}>${state.gameChecked ? 'Coba lagi' : 'Periksa Jawaban'}</button></div>`;
        navigationHint.textContent = 'Setelah mencoba mini game, lanjutkan ke evaluasi.';
        nextButton.innerHTML = 'Selanjutnya: Evaluasi <span aria-hidden="true">→</span>';
        content.querySelectorAll('[data-answer]').forEach((option) => option.addEventListener('click', () => { state.gameChoice = option.dataset.answer; state.gameChecked = false; render(); }));
        document.getElementById('checkGame').addEventListener('click', () => { if (state.gameChecked) { state.gameChoice = null; state.gameChecked = false; } else { state.gameChecked = true; } render(); });
    }

    const questions = [
        { question: 'Organ apakah yang pertama kali dilewati udara saat kita bernapas?', options: ['Hidung', 'Paru-paru', 'Diafragma'], correct: 'Hidung' },
        { question: 'Di bagian manakah oksigen dan karbon dioksida bertukar?', options: ['Faring', 'Alveolus', 'Tenggorokan'], correct: 'Alveolus' },
        { question: 'Apa nama otot yang membantu paru-paru bergerak saat bernapas?', options: ['Bronkus', 'Diafragma', 'Hidung'], correct: 'Diafragma' },
    ];

    function renderEvaluation() {
        eyebrow.textContent = 'EVALUASI';
        if (state.finished) {
            title.textContent = 'Hebat, Materi Selesai!';
            pageCount.textContent = 'Selesai';
            content.innerHTML = `<div class="result-panel"><span class="result-mark" aria-hidden="true">✓</span><h3>Kamu sudah menyelesaikan Subtopik 1</h3><p>Jawaban benar: ${state.evalScore} dari ${questions.length}. Kamu siap mengulang materi atau beristirahat sejenak.</p><p class="result-xp">⚡ XP tersimpan di akun belajar kamu.</p></div>`;
            navigationHint.textContent = 'Subtopik berikutnya akan terbuka setelah tahap belajar ini selesai.';
            nextButton.innerHTML = 'Kembali ke Materi <span aria-hidden="true">↺</span>';
            return;
        }
        const item = questions[state.evalIndex];
        title.textContent = 'Periksa Pemahamanmu';
        pageCount.textContent = `${state.evalIndex + 1} dari ${questions.length}`;
        content.innerHTML = `<div class="quiz-layout"><p class="activity-description">Pilih jawaban yang paling tepat.</p><h3 class="quiz-question">${item.question}</h3><div class="quiz-options" role="group" aria-label="Pilihan jawaban evaluasi">${item.options.map((answer) => `<button class="quiz-option ${state.evalChoice === answer ? 'selected' : ''} ${state.evalChecked && answer === item.correct ? 'correct' : ''}" type="button" data-eval-answer="${answer}">${answer}</button>`).join('')}</div><div class="quiz-feedback" id="evalFeedback" aria-live="polite">${state.evalChecked ? (state.evalChoice === item.correct ? 'Benar! Bagus sekali.' : `Jawaban yang tepat adalah ${item.correct}.`): 'Pilih jawaban sebelum melanjutkan.'}</div><button class="breath-toggle" id="checkEval" type="button" ${state.evalChoice ? '' : 'disabled'}>${state.evalChecked ? 'Jawaban diperiksa' : 'Periksa Jawaban'}</button></div>`;
        navigationHint.textContent = state.evalChecked ? 'Lanjut ke pertanyaan berikutnya.' : 'Jawab pertanyaan ini untuk melanjutkan.';
        nextButton.disabled = !state.evalChecked;
        nextButton.innerHTML = state.evalIndex === questions.length - 1 ? 'Selesaikan Evaluasi <span aria-hidden="true">✓</span>' : 'Selanjutnya <span aria-hidden="true">→</span>';
        content.querySelectorAll('[data-eval-answer]').forEach((option) => option.addEventListener('click', () => { if (!state.evalChecked) { state.evalChoice = option.dataset.evalAnswer; render(); } }));
        document.getElementById('checkEval').addEventListener('click', () => { if (state.evalChoice && !state.evalChecked) { state.evalChecked = true; if (state.evalChoice === item.correct) state.evalScore += 1; render(); } });
    }

    function render() {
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
        if (state.stage === 'mini-game') renderGame();
        if (state.stage === 'evaluasi') renderEvaluation();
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
        } else if (state.stage === 'eksplorasi') state.stage = 'mini-game';
        else if (state.stage === 'mini-game') { state.stage = 'evaluasi'; state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; }
        else if (state.stage === 'evaluasi') {
            if (state.finished) state.stage = 'materi';
            else if (state.evalIndex < questions.length - 1) { state.evalIndex += 1; state.evalChoice = null; state.evalChecked = false; }
            else state.finished = true;
        }
        render();
    }

    function goPrevious() {
        if (state.stage === 'eksplorasi') state.stage = 'materi';
        else if (state.stage === 'mini-game') state.stage = 'eksplorasi';
        else if (state.stage === 'evaluasi') { if (state.finished) state.finished = false; else state.stage = 'mini-game'; }
        render();
    }

    previousButton.addEventListener('click', goPrevious);
    nextButton.addEventListener('click', goNext);
    document.querySelectorAll('.activity-link').forEach((link) => link.addEventListener('click', () => {
        state.stage = link.dataset.activity;
        if (state.stage === 'evaluasi') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; }
        closeDrawer();
        render();
    }));

    function closeDrawer() { sidebar.classList.remove('open'); scrim.classList.remove('open'); menuToggle.setAttribute('aria-expanded', 'false'); }
    menuToggle.addEventListener('click', () => { const open = !sidebar.classList.contains('open'); sidebar.classList.toggle('open', open); scrim.classList.toggle('open', open); menuToggle.setAttribute('aria-expanded', String(open)); });
    scrim.addEventListener('click', closeDrawer);
    window.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeDrawer(); });

    render();
})();

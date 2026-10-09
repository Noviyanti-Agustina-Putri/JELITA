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
        explorationIndex: 0,
    };
    let unlockedThrough = stages.indexOf(state.stage);
    const earnedStages = new Set();
    const explorationParts = [
        { name: 'Trakea', position: '0 0.83 0.19', normal: '0 0 1' },
        { name: 'Paru-paru kanan', position: '-0.27 0.37 0.16', normal: '0 0 1' },
        { name: 'Paru-paru kiri', position: '0.27 0.37 0.16', normal: '0 0 1' },
        { name: 'Lobus paru-paru', position: '-0.34 0.55 0.16', normal: '0 0 1' },
    ];

    let breathingTimer = null;

    async function awardXp(activity) {
        if (earnedStages.has(activity)) return;
        earnedStages.add(activity);
        try {
            const response = await fetch(body.dataset.xpUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ subtopik: body.dataset.initialSubtopic, aktivitas: activity }),
            });
            if (!response.ok) throw new Error('Gagal menyimpan XP.');
            const result = await response.json();
            document.getElementById('totalXp').textContent = `${Number(result.total_xp).toLocaleString('id-ID')} XP`;
            if (result.awarded) showXpToast(result.message);
        } catch (error) {
            earnedStages.delete(activity);
            showXpToast('XP belum tersimpan. Coba lagi setelah koneksi kembali.');
        }
    }

    function showXpToast(message) {
        document.querySelector('.xp-toast')?.remove();
        const toast = document.createElement('div');
        toast.className = 'xp-toast';
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        document.body.append(toast);
        window.setTimeout(() => toast.remove(), 3200);
    }

    function setBreathingPhase(phase) {
        const viewer = document.getElementById('lungViewerStage');
        const status = document.getElementById('breathingStatus');
        if (!viewer || !status) return;
        viewer.classList.toggle('is-inhaling', phase === 'inhaling');
        viewer.classList.toggle('is-exhaling', phase === 'exhaling');
        status.textContent = phase === 'inhaling' ? 'Menarik Napas' : phase === 'exhaling' ? 'Menghembuskan Napas' : 'Normal';
    }

    function stopAutomaticBreathing(reset = true) {
        if (breathingTimer !== null) window.clearTimeout(breathingTimer);
        breathingTimer = null;
        const toggle = document.getElementById('automaticBreathingToggle');
        if (toggle) toggle.textContent = '▶ Mulai Bernapas';
        if (reset) setBreathingPhase('normal');
    }

    function renderMaterial() {
        title.textContent = 'Organ Pernapasan Manusia';
        eyebrow.textContent = 'MATERI PEMBELAJARAN';
        pageCount.textContent = 'Gulir ke bawah';
        content.innerHTML = `<div class="material-stream"><article class="material-reading"><p>Manusia bernapas dengan bantuan beberapa organ yang bekerja bersama. Udara masuk melalui <strong>hidung</strong>, tempat debu disaring oleh rambut halus dan lendir. Setelah itu, udara melewati <strong>faring</strong> di belakang hidung dan mulut.</p><p>Dari faring, udara bergerak melalui <strong>tenggorokan</strong> menuju dua cabang yang disebut <strong>bronkus</strong>. Bronkus membawa udara ke paru-paru kanan dan kiri. Di dalam paru-paru, salurannya bercabang menjadi bagian-bagian yang lebih kecil.</p><p>Di ujung saluran kecil itu terdapat <strong>alveolus</strong>, kantung udara tempat oksigen masuk ke darah dan karbon dioksida berpindah dari darah untuk dikeluarkan.</p><p>Di bawah paru-paru terdapat <strong>diafragma</strong>, otot yang membantu proses bernapas. Saat menarik napas, diafragma bergerak turun dan paru-paru mengembang. Saat membuang napas, diafragma bergerak naik dan paru-paru mengempis.</p></article><section class="inline-animation interactive-lungs" aria-labelledby="animationHeading"><div class="interactive-lungs-copy"><span class="section-eyebrow">MODEL 3D INTERAKTIF</span><h3 id="animationHeading">Jelajahi Paru-Paru</h3><p>Putar paru-paru untuk melihat bentuknya dari berbagai sisi dan amati bagaimana paru-paru mengembang saat menarik napas.</p></div><div class="lung-viewer-shell"><div class="lung-viewer-stage" id="lungViewerStage"><model-viewer src="${body.dataset.modelUrl}" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D interaktif paru-paru"></model-viewer></div><span class="viewer-hint" aria-hidden="true">↻ Dapat diputar 360°</span></div><div class="breathing-controls"><div class="breathing-status" aria-live="polite"><span>Status Pernapasan</span><strong id="breathingStatus">Normal</strong></div><div class="breathing-buttons"><button class="breath-toggle" id="inhaleButton" type="button">Tarik Napas</button><button class="breath-toggle breath-secondary" id="exhaleButton" type="button">Hembuskan Napas</button><button class="breath-toggle breath-automatic" id="automaticBreathingToggle" type="button">▶ Mulai Bernapas</button></div></div></section></div>`;
        navigationHint.textContent = 'Selesai membaca materi dan mencoba animasinya? Lanjutkan ke eksplorasi.';
        nextButton.innerHTML = 'Selanjutnya: Eksplorasi';
        document.getElementById('inhaleButton').addEventListener('click', () => { stopAutomaticBreathing(false); setBreathingPhase('inhaling'); });
        document.getElementById('exhaleButton').addEventListener('click', () => { stopAutomaticBreathing(false); setBreathingPhase('exhaling'); });
        document.getElementById('automaticBreathingToggle').addEventListener('click', (event) => {
            if (breathingTimer !== null) { stopAutomaticBreathing(); return; }
            const toggle = event.currentTarget;
            toggle.textContent = '■ Berhenti Bernapas';
            const cycle = () => {
                if (!document.getElementById('lungViewerStage')) { stopAutomaticBreathing(false); return; }
                setBreathingPhase('inhaling');
                breathingTimer = window.setTimeout(() => {
                    setBreathingPhase('exhaling');
                    breathingTimer = window.setTimeout(cycle, 3000);
                }, 3000);
            };
            cycle();
        });
    }

    function renderExplore() {
        title.textContent = 'Kenali Bagian Paru-Paru';
        eyebrow.textContent = 'ANIMASI / EKSPLORASI';
        pageCount.textContent = '2 dari 4';
        const hotspotMarkup = explorationParts.map((part, index) => `<button class="anatomy-hotspot ${index === state.explorationIndex ? 'is-active' : 'is-inactive'}" id="anatomyHotspot${index}" slot="hotspot-${index}" data-position="${part.position}" data-normal="${part.normal}" aria-label="${part.name}"><span class="anatomy-callout-label">${part.name}</span><span class="anatomy-callout-stem" aria-hidden="true"></span><span class="anatomy-callout-arrow" aria-hidden="true"></span><span class="anatomy-highlight" aria-hidden="true"></span></button>`).join('');
        content.innerHTML = `<div class="exploration-discovery"><div class="exploration-model-column"><p class="exploration-subtitle">Amati petunjuk pada model untuk mengenali bagian-bagian paru-paru.</p><div class="lung-viewer-shell exploration-viewer-shell"><model-viewer id="explorationModel" src="${body.dataset.modelUrl}" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D paru-paru dengan petunjuk anatomi">${hotspotMarkup}</model-viewer></div><div class="exploration-hints"><span>Geser model untuk melihat dari berbagai sisi.</span><span>Gunakan scroll atau pinch untuk memperbesar.</span></div><div class="exploration-camera-controls"><button class="exploration-camera-button" id="frontViewButton" type="button">Tampilan Depan</button><button class="exploration-camera-button" id="resetViewButton" type="button">Reset Tampilan</button></div></div><aside class="exploration-activity" id="explorationActivityPanel" aria-labelledby="explorationActivityTitle"></aside></div>`;
        navigationHint.textContent = 'Eksplorasi selesai? Baca rangkuman sebelum kuis.';
        nextButton.innerHTML = 'Selanjutnya: Rangkuman';
        document.getElementById('frontViewButton').addEventListener('click', () => {
            const model = document.getElementById('explorationModel');
            model.cameraOrbit = '0deg 75deg auto';
            model.cameraTarget = 'auto';
            model.jumpCameraToGoal();
        });
        document.getElementById('resetViewButton').addEventListener('click', () => {
            const model = document.getElementById('explorationModel');
            model.cameraOrbit = '0deg 75deg auto';
            model.cameraTarget = 'auto';
            model.fieldOfView = 'auto';
            model.jumpCameraToGoal();
        });
        updateExplorationStep();
    }

    function updateExplorationStep() {
        const parts = explorationParts;
        const panel = document.getElementById('explorationActivityPanel');
        const completed = state.explorationIndex >= parts.length;
        nextButton.disabled = !completed;
        if (completed) {
            document.querySelectorAll('.anatomy-hotspot').forEach((hotspot) => hotspot.classList.replace('is-active', 'is-inactive'));
            panel.innerHTML = `<h3 id="explorationActivityTitle">Hebat!</h3><p class="exploration-complete-copy">Kamu sudah mengenal bagian-bagian utama paru-paru.</p><button class="breath-toggle exploration-confirm" id="exploreAgainButton" type="button">Jelajahi Lagi</button><div class="exploration-progress-dots" aria-label="${parts.length} dari ${parts.length} bagian dipelajari">${parts.map(() => '<span class="is-complete"></span>').join('')}</div>`;
            document.getElementById('exploreAgainButton').addEventListener('click', () => {
                state.explorationIndex = 0;
                const model = document.getElementById('explorationModel');
                model.cameraOrbit = '0deg 75deg auto';
                model.cameraTarget = 'auto';
                model.fieldOfView = 'auto';
                model.jumpCameraToGoal();
                updateExplorationStep();
            });
            return;
        }
        const part = parts[state.explorationIndex];
        document.querySelectorAll('.anatomy-hotspot').forEach((hotspot, index) => {
            hotspot.classList.toggle('is-active', index === state.explorationIndex);
            hotspot.classList.toggle('is-inactive', index !== state.explorationIndex);
        });
        panel.innerHTML = `<h3 id="explorationActivityTitle">Kenali Bagian Paru-Paru</h3><p class="exploration-step-count">Bagian ${state.explorationIndex + 1} dari ${parts.length}</p><strong class="exploration-part-name">${part.name}</strong><p class="exploration-prompt">Perhatikan panah pada model untuk mengetahui letaknya.</p><button class="breath-toggle exploration-confirm" id="explorationConfirm" type="button">Sudah Tahu</button><div class="exploration-progress-dots" aria-label="Bagian ${state.explorationIndex + 1} dari ${parts.length}">${parts.map((item, index) => `<span class="${index <= state.explorationIndex ? 'is-complete' : ''}"></span>`).join('')}</div>`;
        document.getElementById('explorationConfirm').addEventListener('click', () => { state.explorationIndex += 1; updateExplorationStep(); });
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
        content.innerHTML = `<div class="quiz-layout"><p class="activity-description">Pilih jawaban yang paling tepat.</p><h3 class="quiz-question">${item.question}</h3><div class="quiz-options" role="group" aria-label="Pilihan jawaban kuis">${item.options.map((answer) => `<button class="quiz-option ${state.evalChecked && answer === item.correct ? 'correct' : ''} ${state.evalChecked && state.evalChoice === answer && answer !== item.correct ? 'wrong' : ''}" type="button" data-eval-answer="${answer}" ${state.evalChecked ? 'disabled' : ''}>${answer}</button>`).join('')}</div><div class="quiz-feedback" id="evalFeedback" aria-live="polite">${state.evalChecked ? (state.evalChoice === item.correct ? 'Benar! Bagus sekali.' : `Jawaban yang tepat adalah ${item.correct}.`): 'Pilih jawaban untuk melihat hasilnya.'}</div></div>`;
        navigationHint.textContent = state.evalChecked ? 'Lanjut ke pertanyaan berikutnya.' : 'Pilih jawaban untuk melanjutkan.';
        nextButton.disabled = !state.evalChecked;
        nextButton.innerHTML = state.evalIndex === questions.length - 1 ? 'Selesaikan Kuis' : 'Selanjutnya';
        content.querySelectorAll('[data-eval-answer]').forEach((option) => option.addEventListener('click', () => {
            if (state.evalChecked) return;
            state.evalChoice = option.dataset.evalAnswer;
            state.evalChecked = true;
            if (state.evalChoice === item.correct) state.evalScore += 1;
            render();
        }));
    }

    function render() {
        if (state.stage !== 'materi' && breathingTimer !== null) stopAutomaticBreathing(false);
        document.querySelector('.quiz-completion-overlay')?.remove();
        const stageChanged = renderedStage !== null && renderedStage !== state.stage;
        breadcrumbActivity.textContent = stageNames[state.stage].toUpperCase();
        document.querySelectorAll('.activity-link').forEach((link) => link.classList.toggle('active', link.dataset.activity === state.stage));
        document.querySelectorAll('.activity-link').forEach((link) => {
            const locked = stages.indexOf(link.dataset.activity) > unlockedThrough;
            link.disabled = locked;
            link.setAttribute('aria-disabled', String(locked));
        });
        document.querySelectorAll('.activity-step').forEach((step, index) => {
            step.classList.toggle('active', step.dataset.step === state.stage);
            step.classList.toggle('done', stages.indexOf(state.stage) > index || state.finished);
            step.disabled = index > unlockedThrough;
            step.setAttribute('aria-disabled', String(step.disabled));
            if (step.dataset.step === state.stage) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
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
            awardXp('materi');
            state.stage = 'eksplorasi';
        } else if (state.stage === 'eksplorasi') {
            if (state.explorationIndex < explorationParts.length) return;
            awardXp('eksplorasi');
            state.stage = 'rangkuman';
        } else if (state.stage === 'rangkuman') {
            awardXp('rangkuman');
            state.stage = 'kuis'; state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false;
        }
        else if (state.stage === 'kuis') {
            if (state.finished) state.stage = 'materi';
            else if (state.evalIndex < questions.length - 1) { state.evalIndex += 1; state.evalChoice = null; state.evalChecked = false; }
            else { state.finished = true; awardXp('kuis'); }
        }
        unlockedThrough = Math.max(unlockedThrough, stages.indexOf(state.stage));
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
        if (stages.indexOf(link.dataset.activity) > unlockedThrough) return;
        state.stage = link.dataset.activity;
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; }
        closeDrawer();
        render();
    }));
    document.querySelectorAll('.activity-step').forEach((step) => step.addEventListener('click', () => {
        if (stages.indexOf(step.dataset.step) > unlockedThrough) return;
        state.stage = step.dataset.step;
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; }
        render();
    }));
    document.querySelectorAll('[data-breadcrumb-home]').forEach((shortcut) => shortcut.addEventListener('click', () => {
        state.stage = 'materi';
        render();
        document.querySelector('.lesson-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }));

    function closeDrawer() { sidebar.classList.remove('open'); scrim.classList.remove('open'); menuToggle.setAttribute('aria-expanded', 'false'); }
    menuToggle.addEventListener('click', () => { const open = !sidebar.classList.contains('open'); sidebar.classList.toggle('open', open); scrim.classList.toggle('open', open); menuToggle.setAttribute('aria-expanded', String(open)); });
    scrim.addEventListener('click', closeDrawer);
    window.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeDrawer(); });

    render();
})();

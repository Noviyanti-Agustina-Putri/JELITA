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
    const subtopicNumber = Number(body.dataset.initialSubtopic) || 1;
    let renderedStage = null;
    const state = {
        stage: stages.includes(body.dataset.initialActivity) ? body.dataset.initialActivity : 'materi',
        breathingIn: false,
        evalIndex: 0,
        evalScore: 0,
        evalChoice: null,
        evalChecked: false,
        finished: false,
        quizSubmitted: false,
        evalAnswers: [],
        explorationIndex: 0,
        explorationPhases: new Set(),
        breathingPhase: 'normal',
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

    async function submitQuizAttempt() {
        if (subtopicNumber !== 2 || state.quizSubmitted) return;
        state.quizSubmitted = true;
        try {
            const response = await fetch(body.dataset.quizUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ subtopik: 2, answers: state.evalAnswers }),
            });
            if (!response.ok) throw new Error('Pengiriman jawaban kuis gagal.');
            const result = await response.json();
            state.evalScore = Number(result.correct_count);
            render();
            if (!result.saved) showXpToast(result.message);
        } catch (error) {
            state.quizSubmitted = false;
            showXpToast('Nilai tampil, tetapi jawaban belum terkirim ke server.');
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
        if (subtopicNumber === 2) {
            title.textContent = 'Proses Inspirasi dan Ekspirasi';
            eyebrow.textContent = 'MATERI PEMBELAJARAN';
            pageCount.textContent = 'Gulir ke bawah';
            content.innerHTML = `<div class="material-stream subtopic-two-material"><article class="material-reading"><p>Bernapas terdiri atas dua gerakan: <strong>inspirasi</strong> (menarik napas) dan <strong>ekspirasi</strong> (mengembuskan napas). Perubahan gerak diafragma mengubah ukuran rongga dada sehingga udara bergerak masuk atau keluar.</p><div class="airway-flow" aria-label="Jalur udara saat inspirasi"><span>Hidung atau mulut</span><b aria-hidden="true">→</b><span>Tenggorokan</span><b aria-hidden="true">→</b><span>Bronkus</span><b aria-hidden="true">→</b><span>Paru-paru</span></div><div class="breath-compare-grid"><section class="breath-info-card inhale-info"><span class="section-eyebrow">SAAT MENARIK NAPAS</span><h3>Inspirasi</h3><p>Diafragma berkontraksi, turun, dan menjadi lebih mendatar. Rongga dada membesar, paru-paru mengembang, lalu udara masuk melalui hidung atau mulut menuju paru-paru.</p></section><section class="breath-info-card exhale-info"><span class="section-eyebrow">SAAT MENGEMBUSKAN NAPAS</span><h3>Ekspirasi</h3><p>Diafragma relaksasi, naik, dan kembali melengkung. Rongga dada mengecil, paru-paru mengempis, lalu udara keluar melalui saluran pernapasan dan hidung atau mulut.</p></section></div><section class="gas-exchange-card"><span class="gas-exchange-icon" aria-hidden="true">O₂ ⇄ CO₂</span><div><h3>Pertukaran gas di alveoli</h3><p>Di alveoli, oksigen dari udara berpindah ke darah. Karbon dioksida berpindah dari darah ke alveoli untuk dikeluarkan saat ekspirasi.</p></div></section><div class="comparison-table-wrap"><table class="breath-comparison"><caption>Perbandingan inspirasi dan ekspirasi</caption><thead><tr><th>Hal yang diamati</th><th>Inspirasi</th><th>Ekspirasi</th></tr></thead><tbody><tr><th>Arah udara</th><td>Masuk</td><td>Keluar</td></tr><tr><th>Diafragma</th><td>Berkontraksi, turun dan mendatar</td><td>Relaksasi, naik dan melengkung</td></tr><tr><th>Rongga dada</th><td>Membesar</td><td>Mengecil</td></tr><tr><th>Paru-paru</th><td>Mengembang</td><td>Mengempis</td></tr></tbody></table></div></article></div>`;
            navigationHint.textContent = 'Selesai membaca materi? Lanjutkan ke eksplorasi napas.';
            nextButton.innerHTML = 'Selanjutnya: Eksplorasi';
            return;
        }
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
        if (subtopicNumber === 2) {
            title.textContent = 'Coba Tarik dan Embuskan Napas';
            eyebrow.textContent = 'EKSPLORASI';
            pageCount.textContent = '2 dari 4';
            content.innerHTML = `<div class="breath-exploration"><p class="explore-instruction">Pilih salah satu tombol dan amati arah udara, perubahan paru-paru, serta gerak diafragma. Paru-paru mengikuti perubahan rongga dada; paru-paru bukan otot yang memompa udara.</p><div class="respiration-explorer"><div class="respiration-diagram is-normal" id="respirationDiagram"><svg viewBox="0 0 640 390" role="img" aria-labelledby="breathDiagramTitle breathDiagramDesc"><title id="breathDiagramTitle">Model gerak udara, paru-paru, dan diafragma</title><desc id="breathDiagramDesc">Saluran napas bercabang menuju paru-paru kanan dan kiri. Garis diafragma berada di bawah paru-paru.</desc><defs><marker id="airArrowIn" markerWidth="10" markerHeight="10" refX="8" refY="5" orient="auto"><path d="M0 0 L10 5 L0 10 Z" fill="#6FA8DC"/></marker><marker id="airArrowOut" markerWidth="10" markerHeight="10" refX="8" refY="5" orient="auto"><path d="M0 0 L10 5 L0 10 Z" fill="#F4A6B8"/></marker></defs><path class="torso-outline" d="M205 65 Q320 15 435 65 L470 285 Q320 350 170 285 Z"/><path class="airway" d="M320 54 L320 153 M320 153 L237 184 M320 153 L403 184"/><path class="lung-shape lung-left" d="M300 163 C263 151 216 169 203 219 C193 258 218 281 270 267 C300 258 306 212 300 163 Z"/><path class="lung-shape lung-right" d="M340 163 C377 151 424 169 437 219 C447 258 422 281 370 267 C340 258 334 212 340 163 Z"/><path class="airflow airflow-in" d="M320 18 L320 132 M315 145 L246 174 M325 145 L394 174"/><path class="airflow airflow-out" d="M246 174 L315 145 M394 174 L325 145 M320 132 L320 18"/><path class="diaphragm diaphragm-flat" d="M212 291 Q320 301 428 291"/><path class="diaphragm diaphragm-curved" d="M212 282 Q320 339 428 282"/><text x="320" y="35" text-anchor="middle" class="diagram-label">Hidung / mulut</text><text x="320" y="365" text-anchor="middle" class="diagram-label" id="diaphragmLabel">Diafragma: posisi istirahat</text></svg><div class="airflow-legend"><span class="legend-in">→ Udara masuk</span><span class="legend-out">← Udara keluar</span></div></div><aside class="respiration-state-panel"><span class="section-eyebrow">KONDISI SAAT INI</span><h3 id="breathPhaseTitle" aria-live="polite">Siap mencoba?</h3><p id="breathPhaseCopy" aria-live="polite">Pilih Tarik Napas atau Embuskan Napas untuk melihat perubahan.</p><div class="breathing-buttons exploration-breath-buttons"><button class="breath-toggle" id="exploreInhaleButton" type="button" aria-pressed="false">Tarik Napas</button><button class="breath-toggle breath-secondary" id="exploreExhaleButton" type="button" aria-pressed="false">Embuskan Napas</button><button class="breath-toggle breath-reset" id="exploreResetButton" type="button">Atur Ulang</button></div></aside></div></div>`;
            navigationHint.textContent = state.explorationPhases.size === 2 ? 'Selesai mengamati kedua gerakan? Lanjutkan ke rangkuman.' : 'Coba kedua tombol untuk membuka rangkuman.';
            nextButton.innerHTML = 'Selanjutnya: Rangkuman';
            nextButton.disabled = state.explorationPhases.size < 2;
            document.getElementById('exploreInhaleButton').addEventListener('click', () => setExplorationBreathingPhase('inhaling'));
            document.getElementById('exploreExhaleButton').addEventListener('click', () => setExplorationBreathingPhase('exhaling'));
            document.getElementById('exploreResetButton').addEventListener('click', () => {
                state.explorationPhases.clear();
                setExplorationBreathingPhase('normal');
            });
            setExplorationBreathingPhase(state.breathingPhase);
            return;
        }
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

    function setExplorationBreathingPhase(phase) {
        state.breathingPhase = phase;
        const diagram = document.getElementById('respirationDiagram');
        if (!diagram) return;
        diagram.classList.remove('is-normal', 'is-inhaling', 'is-exhaling');
        diagram.classList.add(phase === 'inhaling' ? 'is-inhaling' : phase === 'exhaling' ? 'is-exhaling' : 'is-normal');
        const titleText = phase === 'inhaling' ? 'Inspirasi · Tarik napas' : phase === 'exhaling' ? 'Ekspirasi · Embuskan napas' : 'Siap mencoba?';
        const copy = phase === 'inhaling'
            ? 'Udara bergerak masuk. Diafragma berkontraksi lalu turun dan mendatar; rongga dada membesar sehingga paru-paru mengembang.'
            : phase === 'exhaling'
                ? 'Udara bergerak keluar. Diafragma relaksasi lalu naik dan melengkung; rongga dada mengecil sehingga paru-paru mengempis.'
                : 'Pilih Tarik Napas atau Embuskan Napas untuk melihat perubahan.';
        document.getElementById('breathPhaseTitle').textContent = titleText;
        document.getElementById('breathPhaseCopy').textContent = copy;
        document.getElementById('diaphragmLabel').textContent = phase === 'inhaling' ? 'Diafragma turun dan mendatar' : phase === 'exhaling' ? 'Diafragma naik dan melengkung' : 'Diafragma: posisi istirahat';
        document.getElementById('exploreInhaleButton').setAttribute('aria-pressed', String(phase === 'inhaling'));
        document.getElementById('exploreExhaleButton').setAttribute('aria-pressed', String(phase === 'exhaling'));
        if (phase !== 'normal') state.explorationPhases.add(phase);
        const complete = state.explorationPhases.size === 2;
        nextButton.disabled = !complete;
        navigationHint.textContent = complete ? 'Selesai mengamati kedua gerakan? Lanjutkan ke rangkuman.' : 'Coba kedua tombol untuk membuka rangkuman.';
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
        if (subtopicNumber === 2) {
            title.textContent = 'Rangkuman Proses Bernapas';
            eyebrow.textContent = 'RANGKUMAN';
            pageCount.textContent = '3 dari 4';
            content.innerHTML = `<div class="summary-card subtopic-two-summary"><div class="summary-banner"><span class="section-eyebrow">SUBTOPIK 2</span><h3>Tarik dan Embuskan Napas</h3></div><div class="breathing-summary-grid"><article class="breathing-summary-item inhale-info"><span>01 · INSPIRASI</span><h4>Udara masuk</h4><p>Diafragma turun dan mendatar, rongga dada membesar, lalu paru-paru mengembang.</p></article><article class="breathing-summary-item exhale-info"><span>02 · EKSPIRASI</span><h4>Udara keluar</h4><p>Diafragma naik dan melengkung, rongga dada mengecil, lalu paru-paru mengempis.</p></article><article class="breathing-summary-item gas-info"><span>03 · PERTUKARAN GAS</span><h4>Oksigen dan karbon dioksida</h4><p>Oksigen berpindah dari alveoli ke darah. Karbon dioksida berpindah dari darah ke alveoli untuk dikeluarkan.</p></article></div><aside class="remember-card"><strong>Ingat!</strong><span>Alveoli adalah tempat pertukaran oksigen dan karbon dioksida antara udara dan darah.</span></aside></div>`;
            navigationHint.textContent = 'Selesai membaca rangkuman? Lanjutkan ke kuis.';
            nextButton.innerHTML = 'Selanjutnya: Kuis';
            return;
        }
        title.textContent = 'Rangkuman Sistem Pernapasan';
        eyebrow.textContent = 'RANGKUMAN';
        pageCount.textContent = '3 dari 4';
        content.innerHTML = `<div class="summary-card"><div class="summary-banner"><span class="section-eyebrow">SUBTOPIK 1</span><h3>Organ Pernapasan Manusia</h3></div><ul class="summary-points"><li><strong>Hidung</strong> menyaring dan menghangatkan udara yang masuk.</li><li><strong>Faring dan tenggorokan</strong> menjadi jalur udara menuju bronkus.</li><li><strong>Bronkus</strong> membawa udara ke paru-paru kanan dan kiri.</li><li>Di <strong>alveolus</strong>, oksigen berpindah ke darah dan karbon dioksida keluar dari darah.</li><li><strong>Diafragma</strong> membantu paru-paru mengembang saat menarik napas dan mengempis saat membuang napas.</li></ul></div>`;
        navigationHint.textContent = 'Selesai membaca rangkuman? Lanjutkan ke kuis.';
        nextButton.innerHTML = 'Selanjutnya: Kuis';
    }

    const subtopicOneQuestions = [
        { question: 'Organ apakah yang pertama kali dilewati udara saat kita bernapas?', options: ['Hidung', 'Paru-paru', 'Diafragma'], correct: 'Hidung' },
        { question: 'Di bagian manakah oksigen dan karbon dioksida bertukar?', options: ['Faring', 'Alveolus', 'Tenggorokan'], correct: 'Alveolus' },
        { question: 'Apa nama otot yang membantu paru-paru bergerak saat bernapas?', options: ['Bronkus', 'Diafragma', 'Hidung'], correct: 'Diafragma' },
    ];
    const subtopicTwoQuestions = [
        { question: 'Apa yang terjadi pada diafragma saat inspirasi?', options: ['Berkontraksi lalu turun dan mendatar', 'Relaksasi lalu naik dan melengkung', 'Tidak bergerak'], correct: 'Berkontraksi lalu turun dan mendatar' },
        { question: 'Apa yang terjadi pada rongga dada ketika kita menarik napas?', options: ['Membesar', 'Mengecil', 'Tetap sama'], correct: 'Membesar' },
        { question: 'Ke arah mana udara bergerak saat ekspirasi?', options: ['Keluar dari paru-paru menuju hidung atau mulut', 'Masuk dari hidung menuju paru-paru', 'Dari darah menuju bronkus'], correct: 'Keluar dari paru-paru menuju hidung atau mulut' },
        { question: 'Apa yang terjadi pada diafragma ketika mengembuskan napas?', options: ['Relaksasi lalu naik dan melengkung', 'Berkontraksi lalu turun dan mendatar', 'Mendorong udara masuk ke paru-paru'], correct: 'Relaksasi lalu naik dan melengkung' },
        { question: 'Di bagian mana oksigen dan karbon dioksida bertukar?', options: ['Alveoli', 'Hidung', 'Tenggorokan'], correct: 'Alveoli' },
    ];
    const questions = subtopicNumber === 2 ? subtopicTwoQuestions : subtopicOneQuestions;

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
                if (!passed) { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; }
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
            state.evalAnswers[state.evalIndex] = state.evalChoice;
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
        history.replaceState({}, '', `${basePath}/${subtopicNumber}/${state.stage}`);
    }

    function goNext() {
        if (state.stage === 'materi') {
            awardXp('materi');
            state.stage = 'eksplorasi';
        } else if (state.stage === 'eksplorasi') {
            if (subtopicNumber === 2 ? state.explorationPhases.size < 2 : state.explorationIndex < explorationParts.length) return;
            awardXp('eksplorasi');
            state.stage = 'rangkuman';
        } else if (state.stage === 'rangkuman') {
            awardXp('rangkuman');
            state.stage = 'kuis'; state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false;
        }
        else if (state.stage === 'kuis') {
            if (state.finished) state.stage = 'materi';
            else if (state.evalIndex < questions.length - 1) { state.evalIndex += 1; state.evalChoice = null; state.evalChecked = false; }
            else { state.finished = true; awardXp('kuis'); submitQuizAttempt(); }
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
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; }
        closeDrawer();
        render();
    }));
    document.querySelectorAll('.activity-step').forEach((step) => step.addEventListener('click', () => {
        if (stages.indexOf(step.dataset.step) > unlockedThrough) return;
        state.stage = step.dataset.step;
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; }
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

(() => {
    const root = document.body;
    const $ = (id) => document.getElementById(id);
    const storageKey = 'jelita:mini-game:paru-paruku:v1';
    const rewardKey = 'mini-game-paru-paruku-50xp';
    const newExperimentState = () => ({ current_activity: 'intro', last_saved_stage: 'intro', airflow_completed: false, challenge_completed: false, challenge_result: null, challenge_attempts: 0, last_answer: null, completed: false });
    const emptyState = () => ({ active_experiment: 1, experiments: { 1: newExperimentState(), 2: newExperimentState(), 3: newExperimentState() }, completed: false, xp_awarded: false, total_xp: 0, rewards: {} });
    function normalizeState(saved) {
        const state = { ...emptyState(), ...(saved || {}) };
        if (saved?.experiments) {
            state.experiments = { ...emptyState().experiments, ...saved.experiments };
            for (const id of [1, 2, 3]) state.experiments[id] = { ...newExperimentState(), ...(saved.experiments[id] || {}) };
        } else {
            const completed = (saved?.completed_experiments || []).map(Number);
            const airflow = (saved?.airflow_completed || []).map(Number);
            for (const id of [1, 2, 3]) {
                const isActive = id === Number(saved?.current_experiment || 1);
                state.experiments[id] = {
                    ...newExperimentState(),
                    current_activity: isActive ? (saved?.current_activity || 'intro') : completed.includes(id) ? 'completed' : 'intro',
                    last_saved_stage: isActive ? (saved?.current_activity || 'intro') : completed.includes(id) ? 'completed' : 'intro',
                    airflow_completed: airflow.includes(id),
                    challenge_completed: completed.includes(id),
                    challenge_result: completed.includes(id),
                    challenge_attempts: Number(saved?.challenge_attempts?.[id] || 0),
                    last_answer: saved?.answers?.[id] || null,
                    completed: completed.includes(id),
                };
            }
            state.active_experiment = Number(saved?.current_experiment || 1);
        }
        state.completed = [1, 2, 3].every((id) => state.experiments[id].completed);
        state.rewards ||= {};
        return state;
    }
    const progressStore = {
        load() { try { return normalizeState(JSON.parse(localStorage.getItem(storageKey))); } catch { return emptyState(); } },
        save(state) { localStorage.setItem(storageKey, JSON.stringify(state)); },
        awardOnce(state) {
            if (state.rewards[rewardKey]) return 0;
            state.rewards[rewardKey] = 50;
            state.xp_awarded = true;
            state.total_xp = Number(state.total_xp || 0) + 50;
            return 50;
        },
    };
    const game = {
        state: progressStore.load(),
        experiment: 1,
        phase: 'drag',
        challengeActive: false,
        animating: false,
        frame: 0,
        startTime: 0,
        duration: 7600,
        stage: -1,
        fallbackTimer: 0,
        dragging: null,
        selectedOrgan: null,
        pointerId: null,
        dropHandled: false,
    };
    const model = $('gameModel');
    const organDetailModel = $('organDetailModel');
    const organModelDetailPanel = $('organModelDetailPanel');
    const organModelUrls = {
        alveolus: root.dataset.alveolusModelUrl,
        bronchioles: root.dataset.bronchiolesModelUrl,
        diaphragm: root.dataset.diaphragmModelUrl,
    };
    const organModelNames = { alveolus: 'Alveolus', bronchioles: 'Bronkiolus', diaphragm: 'Diafragma' };
    let selectedDetailModel = null;
    const experimentContent = {
        1: {
            title: 'Udara Segar', particle: 'Udara segar', color: 'fresh',
            instruction: 'Seret kelompok partikel udara segar ke titik Hidung pada model 3D.',
            guide: 'Ayo ikuti udara bersih! Seret partikel ke hidung. Setelah itu, amati jalur udara sampai alveolus.',
            hint: 'Jalur udara: hidung → faring → laring → trakea → bronkus → bronkiolus → alveolus.',
            explanation: 'Di alveolus, oksigen berpindah ke darah dan karbon dioksida berpindah dari darah untuk dikeluarkan.',
        },
        2: {
            title: 'Asap Pembakaran', particle: 'Asap pembakaran', color: 'burning',
            instruction: 'Seret kelompok partikel asap ke titik Hidung pada model 3D. Ini simulasi aman; jangan mendekati asap sungguhan.',
            guide: 'Kita berada di lingkungan rawa Kalimantan. Asap kebakaran dapat mengganggu pernapasan. Amati jalurnya dari jarak aman.',
            hint: 'Asap pembakaran dapat membawa partikel yang mengganggu saluran napas. Menjauh dan mencari udara lebih bersih adalah pilihan aman.',
            explanation: 'Asap pembakaran dapat mengandung partikel dan zat yang mengganggu saluran pernapasan. Simulasi ini hanya ilustrasi paparan, bukan kerusakan seketika.',
        },
        3: {
            title: 'Asap Rokok', particle: 'Partikel ilustrasi asap rokok', color: 'smoke',
            instruction: 'Ketuk gambar sumber untuk memeriksanya, lalu seret kelompok partikel ke titik Hidung pada model 3D.',
            guide: 'Kamu akan melihat ilustrasi sumber asap rokok yang aman. Kita mengamati risiko tanpa mencoba rokok atau vape.',
            hint: 'Asap rokok mengandung zat berbahaya yang dapat mengganggu sistem pernapasan.',
            explanation: 'Asap rokok mengandung zat berbahaya yang dapat mengganggu sistem pernapasan dan berdampak buruk pada kesehatan paru-paru.',
        },
    };
    const organInfo = {
        nose: ['Hidung', 'Udara masuk melalui hidung. Rambut halus dan lendir membantu menyaring kotoran.'],
        pharynx: ['Faring', 'Faring berada di belakang rongga hidung dan mulut, lalu meneruskan udara ke laring.'],
        larynx: ['Laring', 'Laring menghubungkan faring dengan trakea.'],
        trachea: ['Trakea', 'Trakea menyalurkan udara dari laring menuju bronkus.'],
        bronchi: ['Bronkus', 'Bronkus bercabang dari trakea dan membawa udara menuju paru-paru kanan dan kiri.'],
        right_lung: ['Paru-paru kanan', 'Di dalam paru-paru, bronkus bercabang menjadi saluran yang lebih kecil.'],
        left_lung: ['Paru-paru kiri', 'Cabang saluran udara di paru-paru membawa udara menuju bagian yang lebih kecil.'],
        bronchioles: ['Bronkiolus', 'Bronkiolus adalah cabang kecil saluran udara yang menuju alveoli.'],
        alveolus: ['Alveolus', 'Alveolus adalah kantung udara kecil tempat oksigen berpindah ke darah dan karbon dioksida berpindah ke udara.'],
        diaphragm: ['Diafragma', 'Diafragma berada di bawah paru-paru dan membantu gerakan saat bernapas.'],
    };
    const organParts = [
        { key: 'nose', name: 'Hidung', position: '-0.18 0.84 0.15' },
        { key: 'pharynx', name: 'Faring', position: '-0.08 0.77 0.15' },
        { key: 'larynx', name: 'Laring', position: '-0.025 0.68 0.15' },
        { key: 'trachea', name: 'Trakea', position: '0 0.55 0.15' },
        { key: 'bronchi', name: 'Bronkus', position: '-0.075 0.45 0.15' },
        { key: 'right_lung', name: 'Paru-paru kanan', position: '-0.16 0.34 0.14' },
        { key: 'left_lung', name: 'Paru-paru kiri', position: '0.16 0.34 0.14' },
        { key: 'bronchioles', name: 'Bronkiolus', position: '-0.10 0.42 0.15' },
        { key: 'alveolus', name: 'Alveolus', position: '0.16 0.34 0.15' },
        { key: 'diaphragm', name: 'Diafragma', position: '0 0.13 0.14' },
    ];
    const organSequence = ['nose', 'pharynx', 'larynx', 'trachea', 'bronchi', 'bronchioles', 'alveolus'];
    const airflowRoutes = [
        ['-.18 .84 .155', '-.12 .80 .155', '-.08 .77 .155', '-.025 .68 .155', '0 .55 .155', '-.075 .45 .15', '-.16 .34 .14'],
        ['-.18 .84 .155', '-.12 .80 .155', '-.08 .77 .155', '-.025 .68 .155', '0 .55 .155', '.075 .45 .15', '.16 .34 .14'],
    ];
    const airflowOverlay = $('airflowRouteOverlay');
    const airflowPaths = [...airflowOverlay.querySelectorAll('[data-flow-path]')];
    let airflowAnchors = [];
    let modelReady = false;
    const motionReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function showOnly(id) {
        ['introScreen', 'experimentSelectScreen', 'playScreen', 'animationDecision', 'challengeSuccess', 'completionScreen'].forEach((screenId) => {
            const element = $(screenId);
            if (element) element.hidden = screenId !== id;
        });
        if (id === 'playScreen') $('progressHead').hidden = false;
        else if ($('progressHead')) $('progressHead').hidden = true;
        window.scrollTo({ top: 0, behavior: motionReduced ? 'auto' : 'smooth' });
    }

    function renderModelControls() {
        const organHotspots = organParts.map((part, index) => `<button class="anatomy-organ-hotspot" id="organHotspot-${part.key}" slot="hotspot-organ-${index}" data-position="${part.position}" data-normal="0 0 1" data-organ="${part.key}" aria-label="Pilih ${part.name}"><span class="anatomy-marker-dot"></span><span class="anatomy-marker-label">${part.name}</span></button>`).join('');
        const flowAnchors = airflowRoutes.map((route, routeIndex) => route.map((position, pointIndex) => `<span class="airflow-route-anchor" slot="hotspot-flow-${routeIndex}-${pointIndex}" data-position="${position}" data-normal="0 0 1" aria-hidden="true"></span>`).join('')).join('');
        model.innerHTML = `${organHotspots}${flowAnchors}`;
        airflowAnchors = airflowRoutes.map((route, routeIndex) => route.map((_, pointIndex) => model.querySelector(`[slot="hotspot-flow-${routeIndex}-${pointIndex}"]`)));

        const choices = $('gameOrganChoices');
        choices.replaceChildren(...organParts.map((part) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'respiratory-explore-part-button';
            button.dataset.organ = part.key;
            button.setAttribute('aria-pressed', 'false');
            button.textContent = part.name;
            button.addEventListener('click', chooseOrgan);
            return button;
        }));
        model.querySelectorAll('.anatomy-organ-hotspot').forEach((button) => button.addEventListener('click', chooseOrgan));
    }

    function drawAirflowRoutes() {
        if (!modelReady) return;
        const bounds = airflowOverlay.getBoundingClientRect();
        airflowOverlay.setAttribute('viewBox', `0 0 ${bounds.width} ${bounds.height}`);
        airflowAnchors.forEach((anchors, routeIndex) => {
            const points = anchors.map((anchor) => {
                const rect = anchor.getBoundingClientRect();
                return [rect.left + rect.width / 2 - bounds.left, rect.top + rect.height / 2 - bounds.top];
            });
            if (points.some(([x, y]) => !Number.isFinite(x) || !Number.isFinite(y))) return;
            let path = `M ${points[0][0]} ${points[0][1]}`;
            for (let index = 1; index < points.length - 1; index += 1) {
                const midpoint = [(points[index][0] + points[index + 1][0]) / 2, (points[index][1] + points[index + 1][1]) / 2];
                path += ` Q ${points[index][0]} ${points[index][1]} ${midpoint[0]} ${midpoint[1]}`;
            }
            path += ` L ${points.at(-1)[0]} ${points.at(-1)[1]}`;
            airflowPaths.filter((item) => Number(item.dataset.flowPath) === routeIndex).forEach((item) => item.setAttribute('d', path));
        });
    }

    function pointInsideNoseTarget(x, y, padding = 30) {
        const target = $('organHotspot-nose');
        if (!modelReady || !target) return false;
        const rect = target.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        return Math.abs(x - centerX) <= padding && Math.abs(y - centerY) <= padding;
    }

    function completedList() {
        return [1, 2, 3].filter((number) => game.state?.experiments?.[number]?.completed);
    }

    function updateProgress() {
        if (!game.state) return;
        const count = completedList().length;
        $('experimentCounter').textContent = `${count} dari 3 eksperimen selesai`;
        $('progressFill').style.width = `${count / 3 * 100}%`;
        $('currentMissionTitle').textContent = `Misi ${Math.min(game.experiment, 3)} · ${experimentContent[game.experiment].title}`;
        const totalXp = Number(game.state.total_xp || root.dataset.totalXp || 0);
        if ($('totalXp')) $('totalXp').textContent = totalXp;
    }

    async function postProgress(action, answer = null) {
        const state = game.state;
        const exp = game.experiment;
        const experimentState = state.experiments[exp];
        if (action === 'start') {
            state.active_experiment = exp;
            state.current_experiment = exp;
            if (experimentState.completed) experimentState.airflow_completed = false;
            experimentState.current_activity = experimentState.airflow_completed ? 'challenge' : 'drag_particles';
            experimentState.last_saved_stage = experimentState.current_activity;
            state.current_activity = experimentState.current_activity;
        } else if (action === 'airflow_complete') {
            if (state.active_experiment !== exp || experimentState.current_activity !== 'drag_particles') throw new Error('Mulai dengan menyeret partikel terlebih dahulu.');
            experimentState.airflow_completed = true;
            experimentState.current_activity = 'challenge';
            experimentState.last_saved_stage = 'challenge';
            state.current_activity = 'challenge';
        } else if (action === 'challenge_attempt') {
            if (state.active_experiment !== exp || experimentState.current_activity !== 'challenge') throw new Error('Selesaikan perjalanan partikel terlebih dahulu.');
            const valid = exp === 1 ? answer?.organ === 'alveolus'
                : exp === 2 ? ['move_away', 'find_clean_air', 'tell_adult'].includes(answer?.choice)
                : answer?.matches?.irritation === 'uncomfortable_breathing' && answer?.matches?.dangerous_substances === 'contains_harmful_substances' && answer?.matches?.health_risk === 'repeated_exposure_risk';
            experimentState.challenge_attempts = Number(experimentState.challenge_attempts || 0) + 1;
            experimentState.last_answer = answer;
            if (!valid) {
                experimentState.last_saved_stage = 'challenge';
                progressStore.save(state);
                game.state = state;
                updateProgress();
                return { state, correct: false, hint: exp === 1 ? 'Cari kantung udara kecil tempat pertukaran gas berlangsung.' : exp === 2 ? 'Pilih untuk menjauh, mencari udara bersih, atau memberi tahu orang dewasa.' : 'Periksa kembali pasangan dampak dan keterangannya.' };
            }
            experimentState.challenge_completed = true;
            experimentState.challenge_result = true;
            experimentState.completed = true;
            experimentState.current_activity = 'completed';
            experimentState.last_saved_stage = 'completed';
            const allDone = [1, 2, 3].every((number) => state.experiments[number].completed);
            state.completed = allDone;
            state.current_activity = allDone ? 'completed' : 'intro';
            state.current_experiment = exp;
            const reward = allDone ? progressStore.awardOnce(state) : 0;
            progressStore.save(state);
            game.state = state;
            updateProgress();
            return { state, correct: true, reward };
        }
        progressStore.save(state);
        game.state = state;
        updateProgress();
        return { state };
    }

    async function beginGame() {
        renderExperimentSelection();
        showOnly('experimentSelectScreen');
    }

    async function beginExperiment(experiment) {
        game.experiment = Number(experiment);
        game.phase = 'drag';
        game.challengeActive = false;
        const data = await postProgress('start');
        showOnly('playScreen');
        setExperiment();
        requestAnimationFrame(drawAirflowRoutes);
        const selected = data.state.experiments[game.experiment];
        if (selected.current_activity === 'challenge') {
            game.phase = 'challenge';
            renderChallenge();
        } else {
            game.phase = 'drag';
            $('dragArea').hidden = false;
            $('challengePanel').hidden = true;
            $('guideTitle').textContent = selected.completed ? 'Mari ulangi eksperimen!' : 'Misi dimulai!';
            $('guideDialogue').textContent = experimentContent[game.experiment].guide;
            $('guideHint').textContent = experimentContent[game.experiment].hint;
        }
    }

    function renderExperimentSelection() {
        const descriptions = {
            1: 'Ikuti perjalanan udara bersih sampai ke alveolus.',
            2: 'Amati asap pembakaran dan pilih tindakan yang aman.',
            3: 'Pelajari risiko asap rokok dan pasangkan dampaknya.',
        };
        const list = $('experimentChoices');
        list.replaceChildren(...[1, 2, 3].map((number) => {
            const progress = game.state.experiments[number];
            const card = document.createElement('article');
            card.className = `mg-experiment-choice${progress.completed ? ' is-complete' : ''}`;
            const status = progress.completed ? 'Selesai' : progress.current_activity !== 'intro' ? 'Sedang dicoba' : 'Belum dicoba';
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'mg-primary';
            button.dataset.experimentSelect = String(number);
            button.textContent = progress.completed ? 'Ulangi eksperimen' : progress.current_activity !== 'intro' ? 'Lanjutkan eksperimen' : 'Mulai eksperimen';
            card.innerHTML = `<span class="mg-experiment-number">EKSPERIMEN ${number}</span><h2>${experimentContent[number].title}</h2><p>${descriptions[number]}</p><strong class="mg-experiment-status">${status}</strong>`;
            card.append(button);
            return card;
        }));
        const completedCount = completedList().length;
        $('selectionProgress').textContent = `${completedCount} dari 3 eksperimen selesai`;
        $('selectionProgressFill').style.width = `${completedCount / 3 * 100}%`;
        list.querySelectorAll('[data-experiment-select]').forEach((button) => {
            button.addEventListener('click', () => beginExperiment(button.dataset.experimentSelect));
        });
        updateProgress();
    }

    function setExperiment() {
        const item = experimentContent[game.experiment];
        $('experimentNumber').textContent = `EKSPERIMEN ${game.experiment} DARI 3`;
        $('experimentTitle').textContent = item.title;
        $('actionCopy').textContent = item.instruction;
        $('particleLabel').textContent = item.particle;
        $('guideDialogue').textContent = item.guide;
        $('guideHint').textContent = item.hint;
        $('conditionArt').innerHTML = environmentMarkup(game.experiment);
        $('routeParticles').dataset.condition = item.color;
        $('gameViewerWrap').dataset.condition = item.color;
        $('organHotspot-nose').classList.toggle('is-drop-ready', game.phase === 'drag');
        $('dragArea').hidden = game.phase !== 'drag';
        $('challengePanel').hidden = true;
        $('actionFeedback').hidden = true;
        $('repeatAnimation').hidden = true;
        $('continueChallenge').hidden = true;
        $('challengeSuccess').hidden = true;
        $('completionScreen').hidden = true;
        $('playScreen').hidden = false;
        $('progressHead').hidden = false;
        if (model && !model.src) model.src = root.dataset.modelUrl;
        window.clearTimeout(game.fallbackTimer);
        game.fallbackTimer = window.setTimeout(() => { $('modelFallback').hidden = false; }, 18000);
        updateProgress();
        const source = $('cigaretteSource');
        source?.addEventListener('click', () => showFeedback('Gambar ini hanya simbol sumber asap rokok. Jangan pernah mencoba rokok atau vape.', true));
    }

    function environmentMarkup(experiment) {
        if (experiment === 2) {
            return `<svg class="mg-wetland" viewBox="0 0 400 120" role="img" aria-label="Ilustrasi rawa dan pepohonan Kalimantan"><rect width="400" height="120" fill="#e4f3ee"/><path d="M0 76Q70 52 142 76T280 72T400 76v44H0z" fill="#86c8bc"/><path d="M0 92q80-22 160 0t160 0 80 0v28H0z" fill="#71b9b0"/><g fill="#478b68"><path d="M48 77 67 31l19 46zM65 77 85 23l21 54zM325 76l19-50 21 50zM345 77l23-58 19 58z"/><rect x="78" y="69" width="8" height="20" fill="#8d7154"/><rect x="350" y="66" width="8" height="23" fill="#8d7154"/></g><g fill="#9b9186" opacity=".72"><circle cx="214" cy="36" r="14"/><circle cx="233" cy="28" r="18"/><circle cx="251" cy="37" r="13"/></g><path d="M0 7h400" stroke="#ffffff" opacity=".6"/><text x="14" y="17" class="mg-wetland-label">Ilustrasi lahan basah Kalimantan · aman diamati dari jauh</text></svg>`;
        }
        if (experiment === 3) {
            return `<button class="mg-cigarette-source" id="cigaretteSource" type="button" aria-label="Periksa ilustrasi sumber asap rokok"><span aria-hidden="true">🚭</span><p><strong>Sumber asap rokok</strong>Ketuk untuk membaca keterangan. Ini simbol saja, bukan ajakan mencoba.</p></button>`;
        }
        return `<div class="mg-fresh-art"><span aria-hidden="true">🌱</span><strong>Udara dengan kualitas baik</strong><small>Partikel bersih · ilustrasi digital</small></div>`;
    }

    function showFeedback(message, good = false) {
        const feedback = $('actionFeedback');
        feedback.hidden = false;
        feedback.classList.toggle('is-good', good);
        feedback.textContent = message;
    }

    function setupDrag() {
        const token = $('particleGroup');
        token.addEventListener('pointerdown', (event) => {
            if (game.phase !== 'drag' || game.animating) return;
            event.preventDefault();
            if (game.dragging) return;
            const rect = token.getBoundingClientRect();
            game.dragging = { dx: event.clientX - rect.left, dy: event.clientY - rect.top };
            game.pointerId = event.pointerId;
            game.dropHandled = false;
            token.setPointerCapture(event.pointerId);
            token.classList.add('is-dragging');
            token.style.left = `${rect.left}px`;
            token.style.top = `${rect.top}px`;
            token.style.width = `${rect.width}px`;
            moveDraggedToken(event);
        });
        token.addEventListener('pointermove', moveDraggedToken);
        token.addEventListener('pointerup', finishDrag);
        token.addEventListener('pointercancel', cancelDrag);
        token.addEventListener('lostpointercapture', cancelDrag);
    }

    function moveDraggedToken(event) {
        if (!game.dragging) return;
        const token = $('particleGroup');
        token.style.left = `${event.clientX - game.dragging.dx}px`;
        token.style.top = `${event.clientY - game.dragging.dy}px`;
        $('organHotspot-nose').classList.toggle('is-drop-hover', pointInsideNoseTarget(event.clientX, event.clientY));
    }

    function finishDrag(event) {
        if (!game.dragging || game.dropHandled || event.pointerId !== game.pointerId) return;
        game.dropHandled = true;
        moveDraggedToken(event);
        const validDrop = pointInsideNoseTarget(event.clientX, event.clientY);
        const token = $('particleGroup');
        if (token.hasPointerCapture(event.pointerId)) token.releasePointerCapture(event.pointerId);
        cancelDrag();
        if (validDrop) {
            $('organHotspot-nose').classList.remove('is-drop-ready');
            showFeedback('Tepat! Partikel masuk melalui hidung. Ikuti jalurnya!', true);
            runParticleAnimation(true);
        } else {
            showFeedback('Belum sampai ke target. Coba lepaskan partikel pada titik Hidung di model 3D.');
        }
    }

    function cancelDrag() {
        if (!game.dragging) return;
        game.dragging = null;
        game.pointerId = null;
        const token = $('particleGroup');
        token.classList.remove('is-dragging');
        $('organHotspot-nose').classList.remove('is-drop-hover');
        token.style.left = '';
        token.style.top = '';
        token.style.width = '';
    }

    function runParticleAnimation(saveWhenDone) {
        if (game.animating) return;
        if (!modelReady) {
            showFeedback('Tunggu sampai model 3D selesai dimuat, ya.');
            return;
        }
        drawAirflowRoutes();
        if (motionReduced || !airflowPaths.some((path) => path.getAttribute('d'))) {
            finishParticleAnimation(saveWhenDone);
            return;
        }
        game.animating = true;
        game.phase = 'animation';
        $('dragArea').hidden = true;
        $('challengePanel').hidden = true;
        $('actionFeedback').hidden = true;
        $('organHotspot-nose').classList.remove('is-drop-ready');
        $('guideTitle').textContent = 'Ikuti perjalanan partikel';
        $('guideDialogue').textContent = 'Partikel sedang bergerak melewati organ-organ pernapasan. Perhatikan bagian yang disorot.';
        $('guideHint').textContent = 'Saat mencapai paru-paru, model 3D akan diperbesar. Kamu tetap bisa memutar dan mengatur zoom dengan tangan.';
        const particles = $('routeParticles');
        particles.replaceChildren();
        const svgNS = 'http://www.w3.org/2000/svg';
        for (let routeIndex = 0; routeIndex < airflowRoutes.length; routeIndex += 1) {
            for (let index = 0; index < 5; index += 1) {
                const circle = document.createElementNS(svgNS, 'circle');
                circle.setAttribute('r', index % 2 ? '4' : '5.5');
                circle.dataset.route = String(routeIndex);
                circle.dataset.index = String(index);
                particles.append(circle);
            }
        }
        game.startTime = performance.now();
        game.stage = -1;
        $('gameViewerWrap').classList.add('has-airflow', 'is-traveling');
        $('gameViewerWrap').dataset.condition = experimentContent[game.experiment].color;
        $('repeatAnimation').hidden = true;
        $('continueChallenge').hidden = true;
        game.frame = requestAnimationFrame((now) => tickParticles(now, saveWhenDone));
    }

    function tickParticles(now, saveWhenDone) {
        const elapsed = now - game.startTime;
        const ratio = Math.min(1, elapsed / game.duration);
        drawAirflowRoutes();
        const particles = [...$('routeParticles').children];
        particles.forEach((particle, index) => {
            const path = airflowPaths[Number(particle.dataset.route) * 2];
            if (!path || !path.getAttribute('d')) return;
            const progress = Math.max(0, Math.min(1, ratio * 1.16 - Number(particle.dataset.index) * 0.045));
            const point = path.getPointAtLength(path.getTotalLength() * progress);
            particle.setAttribute('cx', point.x.toFixed(2));
            particle.setAttribute('cy', point.y.toFixed(2));
            particle.setAttribute('opacity', progress === 0 ? '0' : '1');
        });
        const stage = Math.min(6, Math.floor(ratio * 7));
        if (stage !== game.stage) {
            game.stage = stage;
            highlightOrgan(organSequence[stage]);
            const cameraSize = stage >= 5 ? '72%' : stage >= 3 ? '92%' : '110%';
            if (model) model.cameraOrbit = `0deg 75deg ${cameraSize}`;
            $('taskStatusText').textContent = `Tahap ${stage + 1} dari 7 · ${organInfo[organSequence[stage]][0]}`;
        }
        if (ratio >= 1) {
            game.frame = 0;
            finishParticleAnimation(saveWhenDone);
            return;
        }
        game.frame = requestAnimationFrame((time) => tickParticles(time, saveWhenDone));
    }

    async function finishParticleAnimation(saveWhenDone) {
        game.animating = false;
        $('gameViewerWrap').classList.remove('is-traveling');
        $('taskStatusText').textContent = 'Partikel tiba di paru-paru';
        $('guideTitle').textContent = 'Partikel sampai di paru-paru!';
        $('guideDialogue').textContent = experimentContent[game.experiment].explanation;
        $('guideHint').textContent = 'Jalur udara mengikuti titik organ pada model 3D JeLiTa. Kamu bisa memutar model dan memperbesar tampilannya.';
        if (model) model.cameraOrbit = '0deg 75deg 68%';
        try {
            if (saveWhenDone && !game.state.experiments[game.experiment].airflow_completed) {
                const data = await postProgress('airflow_complete');
                game.state = data.state;
            }
            $('repeatAnimation').hidden = false;
            $('continueChallenge').hidden = false;
            $('actionCopy').textContent = 'Partikel tiba di paru-paru. Pilih ulangi atau lanjutkan ke tantangan.';
            $('animationDecision').hidden = false;
            $('playScreen').hidden = true;
            showOnly('animationDecision');
        } catch (error) {
            showFeedback(error.message);
            $('actionCopy').textContent = 'Progres belum tersimpan. Tekan ulangi animasi untuk mencoba lagi.';
            $('repeatAnimation').hidden = false;
            $('continueChallenge').hidden = false;
            $('animationDecision').hidden = false;
            $('playScreen').hidden = true;
            showOnly('animationDecision');
        }
    }

    function highlightOrgan(key) {
        document.querySelectorAll('.anatomy-organ-hotspot, .mg-organ-choices button').forEach((zone) => {
            const selected = zone.dataset.organ === key;
            zone.classList.toggle(zone.matches('.mg-organ-choices button') ? 'is-active' : 'is-selected', selected);
            if (zone.matches('.mg-organ-choices button')) zone.setAttribute('aria-pressed', String(selected));
        });
        const [name, description] = organInfo[key];
        $('organInfoName').textContent = name;
        $('organInfoText').textContent = description;
    }

    function showOrganModel(key) {
        const url = organModelUrls[key];
        organModelDetailPanel.hidden = !url;
        if (!url) return;
        const name = organModelNames[key];
        $('organModelName').textContent = name;
        organDetailModel.alt = `Model 3D ${name}`;
        if (selectedDetailModel === key) return;
        selectedDetailModel = key;
        $('organModelStatus').textContent = `Memuat model ${name}...`;
        organDetailModel.src = url;
        organDetailModel.cameraTarget = 'auto';
        organDetailModel.cameraOrbit = '0deg 75deg auto';
    }

    async function chooseOrgan(event) {
        const zone = event.currentTarget?.closest('.anatomy-organ-hotspot, .mg-organ-choices button') || event.target.closest('.anatomy-organ-hotspot, .mg-organ-choices button');
        if (!zone) return;
        const organ = zone.dataset.organ;
        highlightOrgan(organ);
        showOrganModel(organ);
        if (!game.challengeActive || game.experiment !== 1) return;
        await answerChallenge({ organ });
    }

    function renderChallenge() {
        game.phase = 'challenge';
        game.challengeActive = true;
        $('dragArea').hidden = true;
        $('organHotspot-nose').classList.remove('is-drop-ready');
        $('challengePanel').hidden = false;
        $('actionFeedback').hidden = true;
        $('repeatAnimation').hidden = true;
        $('continueChallenge').hidden = true;
        const panel = $('challengePanel');
        if (game.experiment === 1) {
            $('guideTitle').textContent = 'Temukan alveolus!';
            $('guideDialogue').textContent = 'Pilih nama Alveolus atau titiknya pada model 3D. Kamu bisa menjelajahi organ lain sebelum memilih jawaban.';
            panel.innerHTML = `<h3>Tantangan · Temukan alveolus</h3><p>Pilih Alveolus pada daftar organ di sebelah kiri atau pada model 3D.</p><div class="mg-challenge-feedback" id="challengeFeedback" role="status" hidden></div>`;
        } else if (game.experiment === 2) {
            $('guideTitle').textContent = 'Apa yang sebaiknya kamu lakukan?';
            $('guideDialogue').textContent = 'Bayangkan kamu melihat asap di sekitar. Pilih tindakan yang aman untuk menjaga pernapasan.';
            panel.innerHTML = `<h3>Tantangan · Pilih tindakan aman</h3><p>Apa yang bisa kamu lakukan saat ada asap pembakaran?</p><form id="burningChallenge"><div class="mg-choice-list"><label class="mg-choice"><input name="safeAction" type="radio" value="move_away"><span>Menjauh dari asap dan mencari tempat dengan udara lebih bersih.</span></label><label class="mg-choice"><input name="safeAction" type="radio" value="tell_adult"><span>Memberi tahu guru atau orang dewasa tepercaya.</span></label><label class="mg-choice"><input name="safeAction" type="radio" value="stay_near"><span>Tetap bermain dekat sumber asap.</span></label></div><div class="mg-challenge-feedback" id="challengeFeedback" role="status" hidden></div><button class="mg-primary" type="submit">Periksa Pilihan</button></form>`;
            $('burningChallenge').addEventListener('submit', async (event) => {
                event.preventDefault();
                const choice = new FormData(event.currentTarget).get('safeAction');
                if (!choice) return challengeHint('Pilih satu tindakan dulu, ya.');
                await answerChallenge({ choice });
            });
        } else {
            $('guideTitle').textContent = 'Pasangkan dampak dengan keterangannya';
            $('guideDialogue').textContent = 'Baca tiap dampak, lalu pilih penjelasan yang paling sesuai. Kamu bisa mencoba lagi jika belum cocok.';
            panel.innerHTML = `<h3>Tantangan · Pasangkan dampak</h3><p>Pasangkan setiap dampak asap rokok dengan keterangannya.</p><form id="smokeChallenge"><div class="mg-match-row"><label for="matchIrritation">Saluran napas terasa tidak nyaman</label><select id="matchIrritation" name="irritation"><option value="">Pilih keterangan</option><option value="uncomfortable_breathing">Dapat menyebabkan batuk atau iritasi</option><option value="contains_harmful_substances">Asap membawa zat berbahaya</option><option value="repeated_exposure_risk">Paparan berulang berisiko bagi kesehatan</option></select></div><div class="mg-match-row"><label for="matchSubstances">Asap rokok membawa zat</label><select id="matchSubstances" name="dangerous_substances"><option value="">Pilih keterangan</option><option value="uncomfortable_breathing">Dapat menyebabkan batuk atau iritasi</option><option value="contains_harmful_substances">Asap membawa zat berbahaya</option><option value="repeated_exposure_risk">Paparan berulang berisiko bagi kesehatan</option></select></div><div class="mg-match-row"><label for="matchRisk">Paparan yang berulang</label><select id="matchRisk" name="health_risk"><option value="">Pilih keterangan</option><option value="uncomfortable_breathing">Dapat menyebabkan batuk atau iritasi</option><option value="contains_harmful_substances">Asap membawa zat berbahaya</option><option value="repeated_exposure_risk">Paparan berulang berisiko bagi kesehatan</option></select></div><div class="mg-challenge-feedback" id="challengeFeedback" role="status" hidden></div><button class="mg-primary" type="submit">Periksa Pasangan</button></form>`;
            $('smokeChallenge').addEventListener('submit', async (event) => {
                event.preventDefault();
                const form = new FormData(event.currentTarget);
                const matches = Object.fromEntries(['irritation', 'dangerous_substances', 'health_risk'].map((key) => [key, form.get(key)]));
                if (Object.values(matches).some((value) => !value)) return challengeHint('Lengkapi semua pasangan terlebih dahulu.');
                await answerChallenge({ matches });
            });
        }
    }

    function challengeHint(message) {
        const feedback = $('challengeFeedback');
        if (!feedback) return;
        feedback.hidden = false;
        feedback.classList.remove('is-good');
        feedback.textContent = message;
    }

    async function answerChallenge(answer) {
        const feedback = $('challengeFeedback');
        if (feedback) feedback.hidden = true;
        try {
            const response = await postProgress('challenge_attempt', answer);
            if (!response.correct) return challengeHint(response.hint);
            game.challengeActive = false;
            showChallengeSuccess(response);
        } catch (error) {
            challengeHint(error.message);
        }
    }

    function showChallengeSuccess(response) {
        const item = experimentContent[game.experiment];
        $('successTitle').textContent = response.state?.completed ? 'Semua eksperimen selesai!' : 'Hebat, Body Explorer!';
        $('successCopy').textContent = game.experiment === 1
            ? 'Alveolus adalah tempat pertukaran oksigen dan karbon dioksida. Paru-paru membantu tubuh memperoleh oksigen.'
            : game.experiment === 2
                ? 'Menjauh dari asap, mencari udara lebih bersih, dan meminta bantuan orang dewasa adalah tindakan yang aman.'
                : 'Kamu berhasil memasangkan dampak asap rokok. Paparan asap rokok berisiko bagi kesehatan pernapasan.';
        const reward = Number(response.reward || 0);
        $('earnedXp').hidden = reward !== 50;
        if (reward === 50) $('earnedXp').textContent = '+50 XP · tersimpan di perangkat ini';
        $('continueAfterChallenge').textContent = response.state?.completed ? 'Lihat Hasil Akhir →' : 'Pilih Eksperimen Lain →';
        $('playScreen').hidden = true;
        showOnly('challengeSuccess');
        updateProgress();
    }

    function renderCompletion() {
        const descriptions = [
            'Udara segar: partikel mengikuti jalur pernapasan; tantangan menemukan alveolus selesai.',
            'Asap pembakaran: mengenali paparan dan memilih tindakan aman.',
            'Asap rokok: memasangkan dampak paparan dengan penjelasannya.',
        ];
        $('completedChallengeList').replaceChildren(...descriptions.map((description) => {
            const item = document.createElement('li');
            item.textContent = description;
            return item;
        }));
        $('rewardCard').innerHTML = game.state?.xp_awarded
            ? `Hadiah 50 XP sudah diperoleh. Total XP Mini Game: ${Number(game.state.total_xp || 0)}.<small>Hadiah tersimpan pada browser ini dan hanya diberikan satu kali.</small>`
            : 'Semua tantangan selesai.<small>Hadiah 50 XP akan tersimpan pada browser ini.</small>';
        showOnly('completionScreen');
    }

    function setBreathing(inhaling) {
        const box = document.querySelector('.mg-breathing-box');
        box.classList.toggle('is-inhaling', inhaling);
        box.classList.toggle('is-exhaling', !inhaling);
        $('gameViewerWrap').classList.toggle('is-inhaling', inhaling);
        $('gameViewerWrap').classList.toggle('is-exhaling', !inhaling);
        $('gameViewerWrap').classList.toggle('has-airflow', true);
        $('gameViewerWrap').dataset.breathPhase = inhaling ? 'inhaling' : 'exhaling';
        drawAirflowRoutes();
        $('breathStatus').textContent = inhaling
            ? 'Saat menarik napas, paru-paru mengembang dan diafragma bergerak turun.'
            : 'Saat menghembuskan napas, paru-paru mengecil dan diafragma bergerak naik.';
    }

    renderModelControls();
    model?.addEventListener('load', () => {
        modelReady = true;
        window.clearTimeout(game.fallbackTimer);
        $('modelFallback').hidden = true;
        $('modelLoadingMessage').classList.add('is-loaded');
        $('particleGroup').disabled = false;
        drawAirflowRoutes();
    });
    model?.addEventListener('progress', (event) => {
        const percent = Math.round((event.detail?.totalProgress ?? 0) * 100);
        if (percent > 0 && percent < 100) $('modelLoadingMessage').textContent = `Memuat model anatomi 3D JeLiTa... ${percent}%`;
    });
    model?.addEventListener('error', () => {
        modelReady = false;
        $('modelFallback').hidden = false;
        $('modelLoadingMessage').textContent = 'Model 3D belum dapat dimuat. Muat ulang halaman untuk mencoba kembali.';
        $('modelLoadingMessage').classList.add('is-error');
        $('particleGroup').disabled = true;
    });
    model?.addEventListener('camera-change', drawAirflowRoutes);
    organDetailModel?.addEventListener('load', () => {
        $('organModelStatus').textContent = `Model ${organModelNames[selectedDetailModel]} siap diputar.`;
    });
    organDetailModel?.addEventListener('error', () => {
        $('organModelStatus').textContent = 'Model belum dapat dimuat. Periksa koneksi, lalu pilih organ ini lagi.';
    });
    window.addEventListener('resize', drawAirflowRoutes);

    $('startGame')?.addEventListener('click', beginGame);
    $('backToSelection')?.addEventListener('click', () => {
        if (game.dragging) cancelDrag();
        if (game.frame) cancelAnimationFrame(game.frame);
        game.frame = 0;
        game.animating = false;
        $('gameViewerWrap').classList.remove('is-traveling');
        renderExperimentSelection();
        showOnly('experimentSelectScreen');
    });
    $('backToSelectionDecision')?.addEventListener('click', () => $('backToSelection')?.click());
    $('backFromCompletion')?.addEventListener('click', () => {
        renderExperimentSelection();
        showOnly('experimentSelectScreen');
    });
    $('particleGroup')?.addEventListener('click', () => {
        if (!game.dragging && game.phase === 'drag') showFeedback('Tekan dan tahan kelompok partikel, lalu seret ke target Hidung.');
    });
    if ($('particleGroup')) {
        $('particleGroup').disabled = true;
        setupDrag();
    }
    $('continueDecision')?.addEventListener('click', async () => {
        if (!game.state.experiments[game.experiment].airflow_completed) {
            try { await postProgress('airflow_complete'); }
            catch (error) { showFeedback(error.message); return; }
        }
        $('animationDecision').hidden = true;
        $('playScreen').hidden = false;
        renderChallenge();
    });
    $('replayDecision')?.addEventListener('click', () => {
        $('animationDecision').hidden = true;
        $('playScreen').hidden = false;
        runParticleAnimation(false);
    });
    $('repeatAnimation')?.addEventListener('click', () => runParticleAnimation(false));
    $('continueChallenge')?.addEventListener('click', () => {
        $('animationDecision').hidden = true;
        $('playScreen').hidden = false;
        renderChallenge();
    });
    $('continueAfterChallenge')?.addEventListener('click', () => {
        if (game.state?.completed) return renderCompletion();
        game.challengeActive = false;
        renderExperimentSelection();
        showOnly('experimentSelectScreen');
    });
    $('inhaleButton')?.addEventListener('click', () => setBreathing(true));
    $('exhaleButton')?.addEventListener('click', () => setBreathing(false));
    $('cameraOverview')?.addEventListener('click', () => { if (model) { model.cameraTarget = 'auto'; model.cameraOrbit = '0deg 75deg auto'; model.jumpCameraToGoal(); } });
    $('cameraReset')?.addEventListener('click', () => { if (model) { model.cameraTarget = 'auto'; model.cameraOrbit = '0deg 75deg auto'; model.fieldOfView = 'auto'; model.jumpCameraToGoal(); } });
    window.addEventListener('pagehide', () => { if (game.frame) cancelAnimationFrame(game.frame); window.clearTimeout(game.fallbackTimer); }, { once: true });

    $('replayGame')?.addEventListener('click', () => {
        renderExperimentSelection();
        showOnly('experimentSelectScreen');
    });
    updateProgress();
    $('startGame').textContent = game.state.completed ? 'Lihat Semua Eksperimen →' : 'Pilih Eksperimen →';
    renderExperimentSelection();
    showOnly('experimentSelectScreen');
})();

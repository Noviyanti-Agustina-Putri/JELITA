(() => {
    const conditions = {
        fresh: {
            title: 'Udara Segar', emoji: '🌿', description: 'Udara dengan kualitas baik.',
            explanation: 'Udara masuk melalui hidung dan diteruskan menuju paru-paru. Tubuh memperoleh oksigen yang dibutuhkan untuk melakukan aktivitas.',
            science: 'Pertukaran oksigen dan karbon dioksida berlangsung di alveolus, bagian kecil di dalam paru-paru.',
            question: 'Organ utama tempat pertukaran oksigen adalah …',
            options: ['Lambung', 'Paru-paru', 'Usus', 'Kerongkongan'], answer: 1,
            hint: 'Pikirkan organ yang mengambil oksigen dari udara untuk membantu tubuh beraktivitas.',
            reason: 'Di dalam paru-paru terdapat alveolus, tempat pertukaran oksigen dan karbon dioksida berlangsung.'
        },
        burning: {
            title: 'Asap Pembakaran', emoji: '🔥', description: 'Asap yang berasal dari aktivitas pembakaran.',
            explanation: 'Asap pembakaran dapat mengandung partikel dan zat yang mengganggu saluran pernapasan. Paparan asap bisa membuat pernapasan tidak nyaman dan berisiko bagi kesehatan.',
            question: 'Apa yang dapat terjadi jika kita terpapar asap pembakaran?',
            options: ['Saluran pernapasan dapat terganggu', 'Paru-paru mendapat lebih banyak oksigen', 'Tubuh tidak lagi perlu bernapas', 'Asap berubah menjadi udara segar'], answer: 0,
            hint: 'Partikel dalam asap dapat mengganggu bagian yang dilewati udara saat bernapas.',
            reason: 'Partikel dan zat dalam asap pembakaran dapat mengganggu saluran pernapasan.'
        },
        smoke: {
            title: 'Asap Rokok', emoji: '🚭', description: 'Asap yang berasal dari rokok.',
            explanation: 'Asap rokok mengandung zat berbahaya yang dapat mengganggu sistem pernapasan dan berdampak buruk pada kesehatan paru-paru.',
            question: 'Apa dampak asap rokok terhadap sistem pernapasan?',
            options: ['Membantu paru-paru bekerja lebih sehat', 'Dapat mengganggu sistem pernapasan', 'Mengubah paru-paru menjadi otot', 'Membuat tubuh tidak membutuhkan oksigen'], answer: 1,
            hint: 'Zat berbahaya dari rokok bisa berdampak pada organ yang membantu kita bernapas.',
            reason: 'Zat berbahaya dalam asap rokok dapat mengganggu sistem pernapasan dan kesehatan paru-paru.'
        }
    };
    const conditionOrder = ['fresh', 'burning', 'smoke'];
    const $ = (id) => document.getElementById(id);
    const screens = [...document.querySelectorAll('[data-screen]')];
    const model = $('lungModel');
    const game = { selected: null, current: null, completed: {}, paused: false, elapsed: 0, frame: 0, startedAt: 0, replayDestination: 'explanation', modelFallbackTimer: 0 };
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function showScreen(name) {
        stopAnimation();
        screens.forEach((screen) => {
            const active = screen.dataset.screen === name;
            screen.hidden = !active;
            screen.classList.toggle('is-active', active);
        });
        if (name === 'choose') renderConditions();
        updateProgress(name);
        window.scrollTo({ top: 0, behavior: prefersReducedMotion.matches ? 'auto' : 'smooth' });
    }

    function updateProgress(screenName) {
        const done = Object.keys(game.completed).length;
        const copy = screenName === 'intro' ? 'Siap menjelajah' : screenName === 'result' ? '3 dari 3 kondisi dicoba' : `${done} dari 3 kondisi dicoba`;
        $('progressSummary').textContent = copy;
    }

    function renderConditions() {
        const grid = $('conditionGrid');
        grid.replaceChildren();
        conditionOrder.forEach((key) => {
            const item = conditions[key];
            const done = Boolean(game.completed[key]);
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'condition-card';
            button.dataset.condition = key;
            button.setAttribute('aria-pressed', String(game.selected === key));
            button.disabled = done;
            button.innerHTML = `<span class="condition-emoji" aria-hidden="true">${item.emoji}</span><span><strong>${item.title}</strong><small>${done ? 'Sudah dicoba!' : item.description}</small></span>${done ? '<span class="tried-mark" aria-label="Sudah dicoba">✓</span>' : ''}`;
            button.addEventListener('click', () => {
                game.selected = key;
                grid.querySelectorAll('.condition-card').forEach((card) => card.setAttribute('aria-pressed', String(card === button)));
                $('beginSimulation').disabled = false;
                $('selectionHelp').textContent = `${item.title} dipilih. Kamu dapat mencoba kondisi ini sekarang.`;
            });
            grid.append(button);
        });
        $('beginSimulation').disabled = !game.selected || Boolean(game.completed[game.selected]);
        $('selectionHelp').textContent = game.selected && !game.completed[game.selected] ? `${conditions[game.selected].title} dipilih.` : 'Pilih satu kartu terlebih dahulu.';
    }

    function setSimulationCondition(key) {
        const item = conditions[key];
        $('simulationCondition').textContent = `${item.emoji} ${item.title}`;
        $('airflowCard').dataset.condition = key;
        $('airflowCard').classList.add('is-breathing');
        $('impactNote').hidden = key === 'fresh';
        $('airParticles').replaceChildren();
        const svgNS = 'http://www.w3.org/2000/svg';
        for (let i = 0; i < 5; i += 1) {
            const particle = document.createElementNS(svgNS, 'circle');
            particle.setAttribute('r', String(i % 2 === 0 ? 5 : 3.5));
            $('airParticles').append(particle);
        }
        if (model && !model.src) model.src = document.body.dataset.lungModel;
        window.clearTimeout(game.modelFallbackTimer);
        game.modelFallbackTimer = window.setTimeout(() => $('modelFallback').removeAttribute('hidden'), 14000);
        $('pauseSimulation').hidden = false;
        $('resumeSimulation').hidden = true;
        $('toExplanation').hidden = true;
        $('simulationStatus').textContent = 'Animasi sedang berjalan';
        updateAirflow(0);
    }

    function startSimulation(destination = 'explanation') {
        game.current = game.selected;
        if (!game.current) return;
        game.replayDestination = destination;
        game.paused = false;
        game.elapsed = 0;
        setSimulationCondition(game.current);
        showScreen('simulation');
        game.startedAt = performance.now();
        if (prefersReducedMotion.matches) {
            game.elapsed = 9000;
            finishSimulation();
            return;
        }
        game.frame = requestAnimationFrame(tickSimulation);
    }

    function tickSimulation(now) {
        game.elapsed = Math.min(9000, now - game.startedAt);
        updateAirflow(game.elapsed);
        if (game.elapsed >= 9000) {
            finishSimulation();
            return;
        }
        game.frame = requestAnimationFrame(tickSimulation);
    }

    function updateAirflow(elapsed) {
        const path = $('particlePath');
        const group = $('airParticles');
        if (!path || !group) return;
        const length = path.getTotalLength();
        const activeRatio = Math.min(0.995, elapsed / 9000);
        const stage = Math.min(2, Math.floor(activeRatio * 3));
        document.querySelectorAll('.stage-item').forEach((element) => element.classList.toggle('is-current', Number(element.dataset.stage) === stage));
        document.querySelectorAll('.route-node').forEach((element, index) => element.classList.toggle('is-current', index === stage));
        [...group.children].forEach((particle, index) => {
            const raw = elapsed >= 9000 ? 0.995 : (elapsed / 4800 + index / group.children.length) % 1;
            const point = path.getPointAtLength(length * raw);
            particle.setAttribute('cx', point.x.toFixed(2));
            particle.setAttribute('cy', point.y.toFixed(2));
        });
    }

    function finishSimulation() {
        stopAnimation();
        game.elapsed = 9000;
        updateAirflow(game.elapsed);
        $('airflowCard').classList.remove('is-breathing');
        $('simulationStatus').textContent = 'Simulasi selesai. Amati jalur udara dari hidung hingga paru-paru.';
        $('pauseSimulation').hidden = true;
        $('resumeSimulation').hidden = true;
        $('toExplanation').textContent = game.replayDestination === 'feedback' ? 'Kembali ke Umpan Balik' : game.replayDestination === 'question' ? 'Kembali ke Pertanyaan' : game.replayDestination === 'explanation' && game.completed[game.current] ? 'Kembali ke Penjelasan' : 'Lanjut ke Penjelasan';
        $('toExplanation').hidden = false;
    }

    function stopAnimation() {
        if (game.frame) cancelAnimationFrame(game.frame);
        game.frame = 0;
    }

    function pauseSimulation() {
        if (!game.frame) return;
        game.elapsed = Math.min(9000, performance.now() - game.startedAt);
        stopAnimation();
        game.paused = true;
        $('pauseSimulation').hidden = true;
        $('resumeSimulation').hidden = false;
        $('simulationStatus').textContent = 'Animasi dijeda';
    }

    function resumeSimulation() {
        if (!game.paused) return;
        game.paused = false;
        game.startedAt = performance.now() - game.elapsed;
        $('pauseSimulation').hidden = false;
        $('resumeSimulation').hidden = true;
        $('simulationStatus').textContent = 'Animasi sedang berjalan';
        game.frame = requestAnimationFrame(tickSimulation);
    }

    function showExplanation() {
        const item = conditions[game.current];
        const extra = item.science ? `<p class="science-note">${item.science}</p>` : '';
        $('explanationCard').innerHTML = `<div class="explanation-icon" data-condition="${game.current}" aria-hidden="true">${item.emoji}</div><div class="explanation-copy"><span class="friendly-label">${item.title.toUpperCase()}</span><h2>Apa yang terjadi?</h2><p>${item.explanation}</p>${extra}</div>`;
        showScreen('explanation');
    }

    function showQuestion() {
        const item = conditions[game.current];
        $('questionCondition').textContent = `PERTANYAAN · ${item.title.toUpperCase()}`;
        $('questionPrompt').textContent = item.question;
        $('answerFeedback').hidden = true;
        $('answerFeedback').classList.remove('is-correct');
        $('answerOptions').replaceChildren();
        item.options.forEach((option, index) => {
            const label = document.createElement('label');
            label.className = 'answer-option';
            label.innerHTML = `<input type="radio" name="answer" value="${index}"><span>${String.fromCharCode(65 + index)}. ${option}</span>`;
            $('answerOptions').append(label);
        });
        showScreen('question');
    }

    function checkAnswer(event) {
        event.preventDefault();
        const selected = document.querySelector('input[name="answer"]:checked');
        const feedback = $('answerFeedback');
        feedback.hidden = false;
        if (!selected) {
            feedback.classList.remove('is-correct');
            feedback.textContent = 'Pilih satu jawaban dulu, ya. Kamu bisa mencoba lagi.';
            return;
        }
        const item = conditions[game.current];
        const answer = Number(selected.value);
        if (answer !== item.answer) {
            feedback.classList.remove('is-correct');
            feedback.textContent = `Coba lagi! ${item.hint}`;
            return;
        }
        feedback.hidden = true;
        game.completed[game.current] = { correct: true, answer };
        $('feedbackCopy').textContent = item.reason;
        const hasNext = conditionOrder.some((key) => !game.completed[key]);
        $('continueGame').textContent = hasNext ? 'Lanjut ke Kondisi Berikutnya →' : 'Lihat Hasil Akhir →';
        showScreen('feedback');
    }

    function showResult() {
        $('resultConditions').replaceChildren();
        conditionOrder.forEach((key) => {
            const item = conditions[key];
            const row = document.createElement('li');
            row.textContent = `${item.title} · jawaban benar`;
            $('resultConditions').append(row);
        });
        showScreen('result');
    }

    $('startGame').addEventListener('click', () => {
        game.selected = null;
        showScreen('choose');
    });
    $('beginSimulation').addEventListener('click', () => startSimulation());
    $('pauseSimulation').addEventListener('click', pauseSimulation);
    $('resumeSimulation').addEventListener('click', resumeSimulation);
    $('replaySimulation').addEventListener('click', () => startSimulation(game.replayDestination));
    $('toExplanation').addEventListener('click', () => {
        if (game.replayDestination === 'feedback') showScreen('feedback');
        else if (game.replayDestination === 'question') showScreen('question');
        else showExplanation();
    });
    $('toQuestion').addEventListener('click', showQuestion);
    $('answerForm').addEventListener('submit', checkAnswer);
    $('continueGame').addEventListener('click', () => {
        if (conditionOrder.every((key) => game.completed[key])) showResult();
        else {
            game.selected = null;
            showScreen('choose');
        }
    });
    $('playAgain').addEventListener('click', () => {
        game.selected = null;
        game.current = null;
        game.completed = {};
        showScreen('intro');
    });
    $('frontCamera').addEventListener('click', () => {
        if (!model) return;
        model.cameraOrbit = '0deg 75deg auto';
        model.fieldOfView = 'auto';
    });
    $('resetCamera').addEventListener('click', () => {
        if (!model) return;
        model.cameraOrbit = '0deg 75deg auto';
        model.cameraTarget = 'auto';
        model.fieldOfView = 'auto';
    });
    $('replayFromExplanation').addEventListener('click', () => startSimulation('explanation'));
    $('replayFromQuestion').addEventListener('click', () => startSimulation('question'));
    $('replayFromFeedback').addEventListener('click', () => startSimulation('feedback'));

    model?.addEventListener('load', () => {
        window.clearTimeout(game.modelFallbackTimer);
        $('modelFallback').hidden = true;
    });
    model?.addEventListener('error', () => $('modelFallback').removeAttribute('hidden'));
    window.addEventListener('pagehide', () => {
        stopAnimation();
        window.clearTimeout(game.modelFallbackTimer);
    }, { once: true });
})();

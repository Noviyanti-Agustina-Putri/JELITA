(() => {
    const root = document.getElementById('memoryGame');
    if (!root) return;

    const organs = JSON.parse(root.dataset.models);
    const levels = {
        easy: { pairs: 6, name: 'MUDAH' },
        medium: { pairs: 8, name: 'SEDANG' },
        hard: { pairs: 10, name: 'SULIT' },
    };
    const $ = (id) => document.getElementById(id);
    const intro = $('introScreen');
    const game = $('gameScreen');
    const grid = $('cardGrid');
    const feedback = $('gameFeedback');
    const backgroundMusic = $('backgroundMusic');
    const musicToggle = $('musicToggle');
    let level = 'easy';
    let deck = [];
    let selected = [];
    let matched = 0;
    let moves = 0;
    let score = 0;
    let elapsed = 0;
    let timer = null;
    let mismatchTimer = null;
    let locked = false;
    let attempts = 0;
    let musicEnabled = true;

    function syncMusicButton() {
        musicToggle.textContent = musicEnabled ? '♫ Musik: aktif' : '♫ Musik: mati';
        musicToggle.setAttribute('aria-pressed', String(musicEnabled));
        musicToggle.setAttribute('aria-label', musicEnabled ? 'Matikan musik latar' : 'Nyalakan musik latar');
    }

    function playBackgroundMusic() {
        if (!musicEnabled) return;
        backgroundMusic.volume = 0.32;
        backgroundMusic.play().catch(() => {
            feedback.textContent = 'Musik belum dapat diputar. Tekan tombol musik untuk mencoba lagi.';
        });
    }

    function stopBackgroundMusic() {
        backgroundMusic.pause();
        backgroundMusic.currentTime = 0;
    }

    function formatTime(seconds) {
        return `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`;
    }

    function shuffle(items) {
        const copy = [...items];
        for (let i = copy.length - 1; i > 0; i -= 1) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    }

    function currentAccuracy() {
        return attempts ? Math.round((matched / attempts) * 100) : 0;
    }

    function renderStats() {
        $('scoreValue').textContent = score.toLocaleString('id-ID');
        $('timerValue').textContent = formatTime(elapsed);
        $('movesValue').textContent = moves;
        $('matchedValue').textContent = matched;
        $('accuracyValue').textContent = `${currentAccuracy()}%`;
    }

    function showResult() {
        window.clearInterval(timer);
        timer = null;
        stopBackgroundMusic();
        $('finalScore').textContent = score.toLocaleString('id-ID');
        $('finalMoves').textContent = moves;
        $('finalTime').textContent = formatTime(elapsed);
        $('finalAccuracy').textContent = `${currentAccuracy()}%`;
        $('resultOverlay').hidden = false;
        $('playAgain').focus();
    }

    function revealModel(card, organ) {
        const face = card.querySelector('.card-face-front');
        if (face.querySelector('model-viewer')) return;
        const viewer = document.createElement('model-viewer');
        viewer.src = `${root.dataset.modelBase}/${encodeURIComponent(organ.file)}`;
        viewer.alt = `Model 3D ${organ.name} dari materi JELITA`;
        viewer.setAttribute('loading', 'eager');
        viewer.setAttribute('camera-orbit', '0deg 75deg auto');
        viewer.setAttribute('interaction-prompt', 'none');
        viewer.setAttribute('environment-image', 'neutral');
        viewer.setAttribute('exposure', '1');
        viewer.setAttribute('shadow-intensity', '0.2');
        viewer.addEventListener('error', () => {
            feedback.textContent = `Model ${organ.name} gagal dimuat. Periksa koneksi lalu mulai ulang permainan.`;
        }, { once: true });
        viewer.addEventListener('load', () => face.querySelector('.model-loading')?.remove(), { once: true });
        face.append(viewer);
    }

    function createCard(organ, index) {
        const card = document.createElement('button');
        card.className = 'memory-card';
        card.type = 'button';
        card.dataset.organ = organ.name;
        card.dataset.index = String(index);
        card.setAttribute('aria-label', `Kartu ${index + 1}, tertutup`);
        card.innerHTML = '<span class="card-inner"><span class="card-face card-face-back" aria-hidden="true"><span class="card-brand-mark">J</span></span><span class="card-face card-face-front"><span class="model-loading">Memuat model…</span></span></span>';
        card.addEventListener('click', () => onCardClick(card, organ));
        return card;
    }

    function onCardClick(card, organ) {
        if (locked || card.classList.contains('is-open') || card.classList.contains('is-matched')) return;
        if (selected.length === 0) {
            if (!timer) timer = window.setInterval(() => { elapsed += 1; renderStats(); }, 1000);
        }
        card.classList.add('is-open');
        card.setAttribute('aria-label', `Kartu terbuka: ${organ.name}`);
        revealModel(card, organ);
        selected.push({ card, organ });
        feedback.textContent = `Kartu ${organ.name} terbuka. Pilih satu kartu lagi.`;
        if (selected.length < 2) return;

        locked = true;
        moves += 1;
        attempts += 1;
        const [first, second] = selected;
        const isMatch = first.organ.name === second.organ.name;

        if (isMatch) {
            matched += 1;
            const timePenalty = Math.floor(elapsed / 10) * 2;
            const movePenalty = moves * 5;
            score += Math.max(30, 180 - timePenalty - movePenalty);
            [first.card, second.card].forEach((matchedCard) => {
                matchedCard.classList.add('is-matched');
                matchedCard.setAttribute('aria-label', `Pasangan cocok: ${first.organ.name}`);
                const detail = document.createElement('span');
                detail.className = 'organ-detail';
                detail.innerHTML = `<strong>${first.organ.name}</strong><span>${first.organ.description}</span>`;
                matchedCard.querySelector('.card-face-front').append(detail);
            });
            feedback.textContent = `Cocok! ${first.organ.name}: ${first.organ.description}`;
            selected = [];
            locked = false;
            renderStats();
            if (matched === levels[level].pairs) showResult();
            return;
        }

        feedback.textContent = 'Belum cocok. Ingat posisi kedua organ!';
        renderStats();
        mismatchTimer = window.setTimeout(() => {
            mismatchTimer = null;
            [first.card, second.card].forEach((openCard) => {
                openCard.classList.remove('is-open');
                openCard.setAttribute('aria-label', `Kartu ${Number(openCard.dataset.index) + 1}, tertutup`);
            });
            selected = [];
            locked = false;
            feedback.textContent = 'Silakan lanjutkan. Temukan pasangan berikutnya.';
        }, 1050);
    }

    function startGame() {
        window.clearInterval(timer);
        window.clearTimeout(mismatchTimer);
        timer = null;
        mismatchTimer = null;
        matched = 0;
        moves = 0;
        score = 0;
        elapsed = 0;
        attempts = 0;
        locked = false;
        selected = [];
        $('resultOverlay').hidden = true;
        $('currentLevelName').textContent = levels[level].name;
        $('totalValue').textContent = levels[level].pairs;
        const chosenOrgans = organs.slice(0, levels[level].pairs);
        deck = shuffle(chosenOrgans.flatMap((organ) => [{ ...organ }, { ...organ }]));
        grid.className = `card-grid card-grid-${level}`;
        grid.replaceChildren(...deck.map(createCard));
        feedback.textContent = 'Pilih satu kartu untuk memulai.';
        renderStats();
        intro.hidden = true;
        game.hidden = false;
        playBackgroundMusic();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.querySelectorAll('.difficulty-option').forEach((button) => {
        button.addEventListener('click', () => {
            level = button.dataset.level;
            document.querySelectorAll('.difficulty-option').forEach((option) => {
                const selectedLevel = option === button;
                option.classList.toggle('selected', selectedLevel);
                option.setAttribute('aria-pressed', String(selectedLevel));
            });
        });
    });
    $('startGame').addEventListener('click', startGame);
    $('restartGame').addEventListener('click', startGame);
    $('playAgain').addEventListener('click', startGame);
    musicToggle.addEventListener('click', () => {
        musicEnabled = !musicEnabled;
        syncMusicButton();
        if (musicEnabled) playBackgroundMusic();
        else stopBackgroundMusic();
    });
    window.addEventListener('pagehide', stopBackgroundMusic);
    syncMusicButton();
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !$('resultOverlay').hidden) $('resultOverlay').hidden = true;
    });
})();

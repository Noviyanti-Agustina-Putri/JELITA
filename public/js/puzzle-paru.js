(() => {
    const $ = (id) => document.getElementById(id);

    const LEVELS = [
        {
            index: 0,
            key: 'mudah',
            name: 'Mudah',
            grid: 2,
            pieces: 4,
            score: 40,
            xp: 20,
            fact: 'Paru-paru merupakan organ utama dalam sistem pernapasan. Paru-paru berfungsi sebagai tempat pertukaran oksigen dan karbon dioksida.',
        },
        {
            index: 1,
            key: 'sedang',
            name: 'Sedang',
            grid: 3,
            pieces: 9,
            score: 90,
            xp: 30,
            fact: 'Udara masuk melewati trakea yang bercabang menjadi dua bronkus menuju paru-paru kanan dan kiri, lalu bercabang lagi menjadi bronkiolus.',
        },
        {
            index: 2,
            key: 'menantang',
            name: 'Menantang',
            grid: 4,
            pieces: 16,
            score: 160,
            xp: 50,
            fact: 'Di ujung saluran bronkiolus terdapat alveolus, kantung udara kecil tempat oksigen berpindah ke darah dan karbon dioksida dikeluarkan saat kita mengembuskan napas.',
        },
    ];

    const PIECE_CLUES = {
        trachea: 'Potongan ini menampilkan trakea yang berbentuk saluran bercincin di bagian atas tengah.',
        bronchus: 'Perhatikan cabang saluran (bronkus) yang mengarah ke paru-paru kanan dan kiri.',
        lung: 'Cocokkan lengkungan bagian luar paru-paru yang berwarna merah muda.',
    };

    const initial = window.puzzleParuInitial || {};
    const state = {
        completed: Array.isArray(initial.completed) ? initial.completed.map(Number) : [],
        totalScore: Number(initial.score) || 0,
        totalXp: Number(document.body.dataset.totalXp || 0),
        currentLevel: Math.min(2, Math.max(0, Number(initial.level) || 0)),
        musicEnabled: true,
        sfxEnabled: true,
        pieces: [],
        selectedPieceId: null,
        hintPieceId: null,
        hintTimer: null,
        sessionScore: 0,
        saving: false,
    };

    const boardCanvas = $('puzzle-board');
    const boardCtx = boardCanvas.getContext('2d');
    const boardWrap = $('puzzle-board-wrap');
    const pieceTray = $('piece-tray');
    const backgroundMusic = $('background-music');
    const modal = $('modal');
    const modalContent = $('modal-content');

    const sourceImage = new Image();
    let imageReady = false;
    let boardWidth = 460;
    let boardHeight = 420;
    let tabSize = 18;
    let audioCtx = null;

    // --- Audio: reuse original Breath Hunter background music + clean Web Audio SFX ---
    function syncAudioButtons() {
        const musicBtn = $('music-toggle');
        const sfxBtn = $('sfx-toggle');
        if (musicBtn) {
            musicBtn.textContent = state.musicEnabled ? '♫ Musik: aktif' : '♫ Musik: mati';
            musicBtn.setAttribute('aria-pressed', String(state.musicEnabled));
            musicBtn.setAttribute('aria-label', state.musicEnabled ? 'Matikan musik latar' : 'Nyalakan musik latar');
        }
        if (sfxBtn) {
            sfxBtn.textContent = state.sfxEnabled ? '🔊 Suara: aktif' : '🔇 Suara: mati';
            sfxBtn.setAttribute('aria-pressed', String(state.sfxEnabled));
            sfxBtn.setAttribute('aria-label', state.sfxEnabled ? 'Matikan efek suara' : 'Nyalakan efek suara');
        }
    }

    function playBackgroundMusic() {
        if (!state.musicEnabled || !backgroundMusic) return;
        backgroundMusic.volume = 0.32;
        backgroundMusic.play().catch(() => {
            $('music-toggle')?.setAttribute('aria-label', 'Musik latar siap diputar setelah interaksi');
        });
    }

    function pauseBackgroundMusic(reset = false) {
        if (!backgroundMusic) return;
        backgroundMusic.pause();
        if (reset) backgroundMusic.currentTime = 0;
    }

    function playTone(frequencies, duration = 0.09, type = 'sine', volume = 0.05) {
        if (!state.sfxEnabled) return;
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            audioCtx ||= new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume();

            const now = audioCtx.currentTime;
            frequencies.forEach((freq, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                const startAt = now + idx * (duration * 0.72);
                osc.type = type;
                osc.frequency.setValueAtTime(freq, startAt);
                gain.gain.setValueAtTime(0.001, startAt);
                gain.gain.linearRampToValueAtTime(volume, startAt + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.0008, startAt + duration);
                osc.connect(gain).connect(audioCtx.destination);
                osc.start(startAt);
                osc.stop(startAt + duration + 0.02);
            });
        } catch {
            // Audio is optional; puzzle gameplay always remains usable.
        }
    }

    const sfx = {
        pick: () => playTone([460, 560], 0.06, 'sine', 0.035),
        lock: () => playTone([523.25, 659.25, 783.99], 0.09, 'triangle', 0.05),
        wrong: () => playTone([270, 220], 0.08, 'sine', 0.04),
        win: () => playTone([523.25, 659.25, 783.99, 1046.5], 0.12, 'triangle', 0.055),
    };

    // --- Jigsaw Geometry Helpers ---
    function buildEdges(gridSize) {
        const hEdges = Array.from({ length: gridSize - 1 }, (_, r) =>
            Array.from({ length: gridSize }, (_, c) => ((r + c) % 2 === 0 ? 1 : -1))
        );
        const vEdges = Array.from({ length: gridSize }, (_, r) =>
            Array.from({ length: gridSize - 1 }, (_, c) => ((r + c) % 2 === 0 ? -1 : 1))
        );
        return { hEdges, vEdges };
    }

    function traceJigsawEdge(ctx, x1, y1, x2, y2, dir, tab) {
        if (dir === 0) {
            ctx.lineTo(x2, y2);
            return;
        }
        const dx = x2 - x1;
        const dy = y2 - y1;
        const len = Math.hypot(dx, dy);
        const tx = dx / len;
        const ty = dy / len;
        // Outward normal for clockwise perimeter
        const nx = ty;
        const ny = -tx;
        const p = (u, v) => [
            x1 + tx * (len * u) + nx * (dir * tab * v),
            y1 + ty * (len * u) + ny * (dir * tab * v),
        ];

        const [aX, aY] = p(0.36, 0);
        const [b1X, b1Y] = p(0.41, 0.06);
        const [b2X, b2Y] = p(0.33, 0.56);
        const [bX, bY] = p(0.37, 0.82);
        const [c1X, c1Y] = p(0.41, 1.06);
        const [c2X, c2Y] = p(0.59, 1.06);
        const [cX, cY] = p(0.63, 0.82);
        const [d1X, d1Y] = p(0.67, 0.56);
        const [d2X, d2Y] = p(0.59, 0.06);
        const [dX, dY] = p(0.64, 0);

        ctx.lineTo(aX, aY);
        ctx.bezierCurveTo(b1X, b1Y, b2X, b2Y, bX, bY);
        ctx.bezierCurveTo(c1X, c1Y, c2X, c2Y, cX, cY);
        ctx.bezierCurveTo(d1X, d1Y, d2X, d2Y, dX, dY);
        ctx.lineTo(x2, y2);
    }

    function buildPiecePath(ctx, x, y, w, h, tab, edges) {
        ctx.beginPath();
        ctx.moveTo(x, y);
        traceJigsawEdge(ctx, x, y, x + w, y, edges.top, tab);
        traceJigsawEdge(ctx, x + w, y, x + w, y + h, edges.right, tab);
        traceJigsawEdge(ctx, x + w, y + h, x, y + h, edges.bottom, tab);
        traceJigsawEdge(ctx, x, y + h, x, y, edges.left, tab);
        ctx.closePath();
    }

    function shuffle(items) {
        const copy = [...items];
        for (let i = copy.length - 1; i > 0; i -= 1) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    }

    function activeTier() {
        return LEVELS[state.currentLevel] || LEVELS[0];
    }

    function maxUnlockedLevel() {
        return Math.min(2, state.completed.length);
    }

    function updateIntroSummary() {
        const el = $('intro-progress-summary');
        if (el) {
            el.textContent = `Progres tersimpan: ${state.completed.length} dari 3 level selesai · Total skor ${state.totalScore} poin.`;
        }
        $('header-xp').textContent = state.totalXp.toLocaleString('id-ID');
        $('xp-value').textContent = state.totalXp.toLocaleString('id-ID');
    }

    function computeBoardDimensions() {
        const ratio = imageReady && sourceImage.naturalWidth
            ? sourceImage.naturalHeight / sourceImage.naturalWidth
            : 1199 / 1312;
        const wrapWidth = boardWrap ? Math.max(250, boardWrap.clientWidth - 20) : 460;
        boardWidth = Math.min(540, wrapWidth);
        boardHeight = Math.round(boardWidth * ratio);
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        boardCanvas.width = Math.round(boardWidth * dpr);
        boardCanvas.height = Math.round(boardHeight * dpr);
        boardCanvas.style.width = `${boardWidth}px`;
        boardCanvas.style.height = `${boardHeight}px`;
        boardCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const tier = activeTier();
        const cellW = boardWidth / tier.grid;
        const cellH = boardHeight / tier.grid;
        tabSize = Math.min(cellW, cellH) * 0.21;
    }

    function setFeedback(text, tone = '') {
        const el = $('game-feedback');
        if (!el) return;
        el.textContent = text;
        el.className = `pp-feedback${tone ? ` is-${tone}` : ''}`;
    }

    function updateGameStats() {
        const tier = activeTier();
        const lockedCount = state.pieces.filter((p) => p.locked).length;
        const remaining = tier.pieces - lockedCount;
        $('level-kicker').textContent = `LEVEL ${tier.index + 1} · ${tier.name.toUpperCase()} (${tier.pieces} POTONGAN)`;
        $('score-value').textContent = (state.totalScore + state.sessionScore).toLocaleString('id-ID');
        $('xp-value').textContent = state.totalXp.toLocaleString('id-ID');
        $('header-xp').textContent = state.totalXp.toLocaleString('id-ID');
        $('progress-count').textContent = `${lockedCount} / ${tier.pieces} potongan`;
        $('progress-bar').style.width = `${(lockedCount / tier.pieces) * 100}%`;
        $('tray-remaining').textContent = `${remaining} tersisa`;
    }

    function drawBoard() {
        if (!imageReady) return;
        const tier = activeTier();
        const n = tier.grid;
        const cellW = boardWidth / n;
        const cellH = boardHeight / n;
        const allLocked = state.pieces.length > 0 && state.pieces.every((p) => p.locked);

        boardCtx.clearRect(0, 0, boardWidth, boardHeight);

        if (allLocked) {
            boardCtx.drawImage(sourceImage, 0, 0, boardWidth, boardHeight);
            return;
        }

        // Faint anatomical guide background
        boardCtx.save();
        boardCtx.globalAlpha = state.hintPieceId ? 0.26 : 0.14;
        boardCtx.drawImage(sourceImage, 0, 0, boardWidth, boardHeight);
        boardCtx.restore();

        // Draw jigsaw slot outlines
        for (const piece of state.pieces) {
            if (piece.locked) continue;
            const x = piece.col * cellW;
            const y = piece.row * cellH;
            boardCtx.save();
            buildPiecePath(boardCtx, x, y, cellW, cellH, tabSize, piece.edges);
            boardCtx.strokeStyle = piece.id === state.hintPieceId ? '#EB6494' : 'rgba(111, 168, 220, 0.48)';
            boardCtx.lineWidth = piece.id === state.hintPieceId ? 3 : 1.3;
            boardCtx.stroke();
            if (piece.id === state.hintPieceId) {
                boardCtx.fillStyle = 'rgba(249, 215, 126, 0.3)';
                boardCtx.fill();
            }
            boardCtx.restore();
        }

        // Draw locked pieces crisply from original image
        for (const piece of state.pieces) {
            if (!piece.locked) continue;
            const x = piece.col * cellW;
            const y = piece.row * cellH;
            boardCtx.save();
            buildPiecePath(boardCtx, x, y, cellW, cellH, tabSize, piece.edges);
            boardCtx.clip();
            boardCtx.drawImage(sourceImage, 0, 0, boardWidth, boardHeight);
            boardCtx.restore();

            boardCtx.save();
            buildPiecePath(boardCtx, x, y, cellW, cellH, tabSize, piece.edges);
            boardCtx.strokeStyle = 'rgba(45, 103, 157, 0.26)';
            boardCtx.lineWidth = 1.2;
            boardCtx.stroke();
            boardCtx.restore();
        }
    }

    function renderPieceToCanvas(canvas, piece, targetCellW, targetCellH, targetTab) {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const pad = targetTab;
        const w = targetCellW + pad * 2;
        const h = targetCellH + pad * 2;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        canvas.style.width = `${Math.round(w)}px`;
        canvas.style.height = `${Math.round(h)}px`;

        const ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);

        const n = activeTier().grid;
        const totalW = targetCellW * n;
        const totalH = targetCellH * n;

        ctx.save();
        buildPiecePath(ctx, pad, pad, targetCellW, targetCellH, targetTab, piece.edges);
        ctx.clip();
        ctx.drawImage(sourceImage, -(piece.col * targetCellW - pad), -(piece.row * targetCellH - pad), totalW, totalH);
        ctx.restore();

        ctx.save();
        buildPiecePath(ctx, pad, pad, targetCellW, targetCellH, targetTab, piece.edges);
        ctx.strokeStyle = 'rgba(33, 59, 93, 0.34)';
        ctx.lineWidth = 1.5;
        ctx.stroke();
        ctx.restore();
    }

    function trayPieceCellSize() {
        const n = activeTier().grid;
        const ratio = imageReady && sourceImage.naturalWidth
            ? sourceImage.naturalHeight / sourceImage.naturalWidth
            : 1199 / 1312;
        const isSmall = window.innerWidth <= 600;
        const baseW = n === 2 ? (isSmall ? 92 : 112) : n === 3 ? (isSmall ? 72 : 88) : (isSmall ? 56 : 70);
        return {
            cellW: baseW,
            cellH: Math.round(baseW * ratio),
            tab: Math.round(baseW * 0.21),
        };
    }

    function renderTray() {
        pieceTray.replaceChildren();
        const unlocked = state.pieces.filter((p) => !p.locked);
        if (!unlocked.length) {
            const doneMsg = document.createElement('p');
            doneMsg.className = 'pp-tray-empty';
            doneMsg.textContent = 'Semua potongan berhasil dipasang!';
            pieceTray.append(doneMsg);
            return;
        }

        const { cellW, cellH, tab } = trayPieceCellSize();
        for (const piece of unlocked) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `pp-piece-btn${state.selectedPieceId === piece.id ? ' is-selected' : ''}`;
            btn.dataset.pieceId = piece.id;
            btn.setAttribute('aria-label', `Potongan baris ${piece.row + 1} kolom ${piece.col + 1}`);

            const canvas = document.createElement('canvas');
            renderPieceToCanvas(canvas, piece, cellW, cellH, tab);
            btn.append(canvas);

            bindPiecePointerEvents(btn, piece);
            pieceTray.append(btn);
        }
    }

    function lockPiece(piece) {
        if (piece.locked) return;
        piece.locked = true;
        if (state.selectedPieceId === piece.id) state.selectedPieceId = null;
        if (state.hintPieceId === piece.id) state.hintPieceId = null;
        state.sessionScore += 10;
        sfx.lock();
        updateGameStats();
        drawBoard();
        renderTray();

        const tier = activeTier();
        const lockedCount = state.pieces.filter((p) => p.locked).length;
        if (lockedCount === tier.pieces) {
            setFeedback('Luar biasa! Semua potongan paru-paru tersusun utuh!', 'good');
            finishLevel();
        } else {
            setFeedback(`Tepat sekali! (${lockedCount}/${tier.pieces} potongan terpasang)`, 'good');
        }
    }

    function handleWrongPlacement(btn) {
        sfx.wrong();
        setFeedback('Belum pas di posisi itu. Coba amati bentuk lekukan dan gambarnya lagi!', 'retry');
        if (btn) {
            btn.classList.remove('is-shake');
            void btn.offsetWidth;
            btn.classList.add('is-shake');
        }
    }

    function attemptDropOnBoard(piece, clientX, clientY, sourceBtn) {
        const rect = boardCanvas.getBoundingClientRect();
        const insideBoard =
            clientX >= rect.left - 18 &&
            clientX <= rect.right + 18 &&
            clientY >= rect.top - 18 &&
            clientY <= rect.bottom + 18;
        if (!insideBoard) return false;

        const n = activeTier().grid;
        const cellW = rect.width / n;
        const cellH = rect.height / n;
        const localX = clientX - rect.left;
        const localY = clientY - rect.top;

        const targetCenterX = (piece.col + 0.5) * cellW;
        const targetCenterY = (piece.row + 0.5) * cellH;
        const dist = Math.hypot(localX - targetCenterX, localY - targetCenterY);
        const dropCol = Math.floor(localX / cellW);
        const dropRow = Math.floor(localY / cellH);

        if ((dropCol === piece.col && dropRow === piece.row) || dist <= Math.max(cellW, cellH) * 0.58) {
            lockPiece(piece);
            return true;
        }

        handleWrongPlacement(sourceBtn);
        return true;
    }

    function bindPiecePointerEvents(btn, piece) {
        btn.addEventListener('pointerdown', (event) => {
            if (event.button !== undefined && event.button !== 0) return;
            event.preventDefault();
            playBackgroundMusic();
            sfx.pick();

            const startX = event.clientX;
            const startY = event.clientY;
            const isTouch = event.pointerType === 'touch';
            let dragging = false;
            let ghost = null;

            const move = (moveEvent) => {
                const dx = moveEvent.clientX - startX;
                const dy = moveEvent.clientY - startY;
                if (!dragging && Math.hypot(dx, dy) > 6) {
                    dragging = true;
                    state.selectedPieceId = piece.id;
                    btn.classList.add('is-dragging-source');
                    boardWrap.classList.add('is-drop-ready');

                    const tier = activeTier();
                    const cellW = boardWidth / tier.grid;
                    const cellH = boardHeight / tier.grid;
                    ghost = document.createElement('canvas');
                    ghost.className = 'pp-drag-ghost';
                    renderPieceToCanvas(ghost, piece, cellW, cellH, tabSize);
                    document.body.append(ghost);
                }

                if (dragging && ghost) {
                    const liftY = isTouch ? -26 : 0;
                    ghost.style.left = `${moveEvent.clientX}px`;
                    ghost.style.top = `${moveEvent.clientY + liftY}px`;
                }
            };

            const cleanup = () => {
                window.removeEventListener('pointermove', move);
                window.removeEventListener('pointerup', up);
                window.removeEventListener('pointercancel', cancel);
                btn.classList.remove('is-dragging-source');
                boardWrap.classList.remove('is-drop-ready');
                ghost?.remove();
                ghost = null;
            };

            const up = (upEvent) => {
                const wasDragging = dragging;
                const liftY = isTouch && wasDragging ? -26 : 0;
                cleanup();

                if (wasDragging) {
                    attemptDropOnBoard(piece, upEvent.clientX, upEvent.clientY + liftY, btn);
                } else {
                    // Tap / click selects piece so student can tap destination slot on board
                    state.selectedPieceId = state.selectedPieceId === piece.id ? null : piece.id;
                    renderTray();
                    if (state.selectedPieceId) {
                        setFeedback('Potongan dipilih! Sekarang ketuk kotak tujuan pada papan puzzle.', '');
                    }
                }
            };

            const cancel = () => cleanup();

            window.addEventListener('pointermove', move);
            window.addEventListener('pointerup', up);
            window.addEventListener('pointercancel', cancel);
        });
    }

    boardCanvas.addEventListener('click', (event) => {
        if (!state.selectedPieceId) return;
        const piece = state.pieces.find((p) => p.id === state.selectedPieceId && !p.locked);
        if (!piece) return;
        const sourceBtn = pieceTray.querySelector(`[data-piece-id="${piece.id}"]`);
        attemptDropOnBoard(piece, event.clientX, event.clientY, sourceBtn);
    });

    function buildLevel(levelIndex) {
        state.currentLevel = levelIndex;
        state.selectedPieceId = null;
        state.hintPieceId = null;
        state.sessionScore = 0;

        const tier = activeTier();
        const { hEdges, vEdges } = buildEdges(tier.grid);
        const list = [];

        for (let r = 0; r < tier.grid; r += 1) {
            for (let c = 0; c < tier.grid; c += 1) {
                list.push({
                    id: `p-${r}-${c}`,
                    row: r,
                    col: c,
                    locked: false,
                    edges: {
                        top: r === 0 ? 0 : -hEdges[r - 1][c],
                        bottom: r === tier.grid - 1 ? 0 : hEdges[r][c],
                        left: c === 0 ? 0 : -vEdges[r][c - 1],
                        right: c === tier.grid - 1 ? 0 : vEdges[r][c],
                    },
                });
            }
        }

        state.pieces = shuffle(list);
        $('intro').hidden = true;
        $('complete').hidden = true;
        $('game').hidden = false;

        computeBoardDimensions();
        updateGameStats();
        drawBoard();
        renderTray();
        setFeedback(`Susun ${tier.pieces} potongan untuk membentuk gambar paru-paru utuh!`, '');
    }

    async function finishLevel() {
        const tier = activeTier();
        sfx.win();

        let awarded = false;
        let xpAwarded = 0;
        let scoreAwarded = 0;
        let saveMessage = 'Progres level tersimpan.';

        if (!state.saving) {
            state.saving = true;
            try {
                const response = await fetch(document.body.dataset.progressUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        level: tier.index,
                        pieces_placed: tier.pieces,
                    }),
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || 'Progres belum dapat disimpan.');
                }
                awarded = result.awarded === true;
                xpAwarded = Number(result.xp_awarded) || 0;
                scoreAwarded = Number(result.score_awarded) || 0;
                if (result.progress) {
                    state.completed = Array.isArray(result.progress.completed)
                        ? result.progress.completed.map(Number)
                        : state.completed;
                    state.totalScore = Number(result.progress.score) || state.totalScore;
                }
                if (typeof result.total_xp === 'number') {
                    state.totalXp = result.total_xp;
                }
                saveMessage = awarded
                    ? `Selamat! +${xpAwarded} XP dan +${scoreAwarded} poin tercatat di akunmu.`
                    : 'Level ini sudah pernah diselesaikan. Kamu tetap bisa berlatih kapan saja!';
            } catch (error) {
                saveMessage = `${error.message} Cek koneksi lalu coba selesaikan kembali.`;
            } finally {
                state.saving = false;
            }
        }

        updateIntroSummary();

        window.setTimeout(() => {
            $('game').hidden = true;
            $('complete').hidden = false;
            $('complete-badge').textContent = `LEVEL ${tier.index + 1} (${tier.name.toUpperCase()}) SELESAI!`;
            $('complete-title').textContent = tier.index === 2
                ? 'Hebat! Semua Level Puzzle Selesai!'
                : 'Hebat! Paru-Paru Tersusun Utuh!';
            $('complete-score').textContent = `${awarded ? scoreAwarded : tier.score} poin`;
            $('complete-pieces').textContent = `${tier.pieces} / ${tier.pieces}`;
            $('complete-xp').textContent = awarded ? `+${xpAwarded} XP` : 'Sudah diraih';
            $('complete-fact').textContent = tier.fact;
            $('complete-save-note').textContent = saveMessage;

            const nextBtn = $('next-level-btn');
            if (tier.index < 2) {
                nextBtn.hidden = false;
                nextBtn.textContent = `Lanjut ke Level ${tier.index + 2}`;
            } else {
                nextBtn.hidden = true;
            }
        }, 550);
    }

    function showHint() {
        const remaining = state.pieces.filter((p) => !p.locked);
        if (!remaining.length) return;
        const target = remaining[0];
        state.hintPieceId = target.id;
        state.selectedPieceId = target.id;
        sfx.pick();

        const n = activeTier().grid;
        const clue = target.row === 0 && target.col >= Math.floor((n - 1) / 2) && target.col <= Math.ceil((n - 1) / 2)
            ? PIECE_CLUES.trachea
            : target.row <= Math.floor(n / 2)
                ? PIECE_CLUES.bronchus
                : PIECE_CLUES.lung;

        setFeedback(`Petunjuk (Baris ${target.row + 1}, Kolom ${target.col + 1}): ${clue}`, 'hint');
        drawBoard();
        renderTray();

        if (state.hintTimer) window.clearTimeout(state.hintTimer);
        state.hintTimer = window.setTimeout(() => {
            state.hintPieceId = null;
            drawBoard();
        }, 3600);
    }

    function openLevelModal() {
        const unlocked = maxUnlockedLevel();
        modalContent.innerHTML = `
            <span class="pp-eyebrow">PILIH TINGKAT KESULITAN</span>
            <h2 id="modal-title">Pilih Level Puzzle</h2>
            <p class="pp-modal-sub">Selesaikan setiap level secara berurutan untuk membuka tantangan berikutnya.</p>
            <div class="pp-level-list">
                ${LEVELS.map((lv) => {
                    const isDone = state.completed.includes(lv.index);
                    const isOpen = lv.index <= unlocked;
                    const badgeClass = isDone ? 'is-done' : isOpen ? 'is-open' : 'is-locked';
                    const badgeText = isDone ? '✓ Selesai' : isOpen ? 'Siap dimainkan' : 'Terkunci';
                    return `
                        <button type="button" class="pp-level-item" data-pick-level="${lv.index}" ${isOpen ? '' : 'disabled'}>
                            <div>
                                <strong>Level ${lv.index + 1} · ${lv.name}</strong>
                                <small>${lv.pieces} potongan (${lv.grid} × ${lv.grid}) · Hadiah +${lv.xp} XP</small>
                            </div>
                            <span class="pp-level-status ${badgeClass}">${badgeText}</span>
                        </button>
                    `;
                }).join('')}
            </div>
        `;
        modalContent.querySelectorAll('[data-pick-level]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const lv = Number(btn.dataset.pickLevel);
                modal.close();
                playBackgroundMusic();
                sfx.pick();
                buildLevel(lv);
            });
        });
        modal.showModal();
    }

    function openHowToModal() {
        modalContent.innerHTML = `
            <span class="pp-eyebrow">PANDUAN PERMAINAN</span>
            <h2 id="modal-title">Cara Bermain Puzzle Paru-Paru</h2>
            <p class="pp-modal-sub">Ikuti langkah mudah berikut untuk menyusun organ pernapasan manusia:</p>
            <div class="pp-how-steps">
                <div class="pp-how-step"><span class="pp-how-num">1</span><p>Pilih potongan gambar paru-paru di sisi kanan (atau di bawah pada layar HP), lalu seret ke kotak yang sesuai di area puzzle.</p></div>
                <div class="pp-how-step"><span class="pp-how-num">2</span><p>Kamu juga dapat mengetuk potongan terlebih dahulu lalu mengetuk kotak tujuan pada papan puzzle.</p></div>
                <div class="pp-how-step"><span class="pp-how-num">3</span><p>Potongan yang tepat akan langsung terkunci! Jika belum pas, kamu bisa mencoba lagi tanpa pengurangan XP.</p></div>
            </div>
            <button type="button" class="pp-btn pp-btn-primary" id="modal-start-play">Ayo Mulai Bermain</button>
        `;
        $('modal-start-play')?.addEventListener('click', () => {
            modal.close();
            playBackgroundMusic();
            sfx.pick();
            buildLevel(maxUnlockedLevel());
        });
        modal.showModal();
    }

    // --- Event Bindings ---
    $('music-toggle')?.addEventListener('click', () => {
        state.musicEnabled = !state.musicEnabled;
        syncAudioButtons();
        if (state.musicEnabled) playBackgroundMusic();
        else pauseBackgroundMusic(true);
    });

    $('sfx-toggle')?.addEventListener('click', () => {
        state.sfxEnabled = !state.sfxEnabled;
        syncAudioButtons();
        if (state.sfxEnabled) sfx.pick();
    });

    $('start-btn')?.addEventListener('click', () => {
        playBackgroundMusic();
        sfx.pick();
        buildLevel(maxUnlockedLevel());
    });

    $('select-level-btn')?.addEventListener('click', () => {
        sfx.pick();
        openLevelModal();
    });

    $('how-to-btn')?.addEventListener('click', () => {
        sfx.pick();
        openHowToModal();
    });

    $('hint-btn')?.addEventListener('click', showHint);

    $('reset-board-btn')?.addEventListener('click', () => {
        sfx.pick();
        buildLevel(state.currentLevel);
    });

    $('back-to-intro-btn')?.addEventListener('click', () => {
        sfx.pick();
        $('game').hidden = true;
        $('complete').hidden = true;
        $('intro').hidden = false;
    });

    $('replay-btn')?.addEventListener('click', () => {
        playBackgroundMusic();
        sfx.pick();
        buildLevel(state.currentLevel);
    });

    $('next-level-btn')?.addEventListener('click', () => {
        playBackgroundMusic();
        sfx.pick();
        buildLevel(Math.min(2, state.currentLevel + 1));
    });

    $('modal-close')?.addEventListener('click', () => modal.close());
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) modal.close();
    });

    window.addEventListener('resize', () => {
        if (!$('game').hidden && imageReady) {
            computeBoardDimensions();
            drawBoard();
            renderTray();
        }
    }, { passive: true });

    window.addEventListener('pagehide', () => pauseBackgroundMusic(false));

    // --- Initialize ---
    syncAudioButtons();
    updateIntroSummary();

    sourceImage.onload = () => {
        imageReady = true;
        if (!$('game').hidden) {
            computeBoardDimensions();
            drawBoard();
            renderTray();
        }
    };
    sourceImage.onerror = () => {
        setFeedback('Gambar paru-paru gagal dimuat. Muat ulang halaman untuk mencoba lagi.', 'retry');
    };
    sourceImage.src = document.body.dataset.puzzleImage;
})();

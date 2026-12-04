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
    const sectionKey = body.dataset.initialSection || 'a';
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
        quizPassed: false,
        quizSubmitting: false,
        quizSaved: false,
        evalAnswers: [],
        explorationIndex: 0,
        exploredOrganIndexes: new Set(),
        explorationPhases: new Set(),
        breathingPhase: 'normal',
    };
    let unlockedThrough = Number(body.dataset.unlockedThrough) || 0;
    const earnedStages = new Set();
    let explorationParts = [
        { name: 'Trakea', position: '0 0.83 0.19', normal: '0 0 1' },
        { name: 'Paru-paru kanan', position: '-0.27 0.37 0.16', normal: '0 0 1' },
        { name: 'Paru-paru kiri', position: '0.27 0.37 0.16', normal: '0 0 1' },
        { name: 'Lobus paru-paru', position: '-0.34 0.55 0.16', normal: '0 0 1' },
    ];

    let breathingTimer = null;

    async function awardXp(activity) {
        if (earnedStages.has(activity)) return true;
        earnedStages.add(activity);
        try {
            const response = await fetch(body.dataset.xpUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ bagian: sectionKey, aktivitas: activity }),
            });
            if (!response.ok) throw new Error('Gagal menyimpan XP.');
            const result = await response.json();
            document.getElementById('totalXp').textContent = `${Number(result.total_xp).toLocaleString('id-ID')} XP`;
            if (result.awarded) showXpToast(result.message);
            return true;
        } catch (error) {
            earnedStages.delete(activity);
            showXpToast('XP belum tersimpan. Coba lagi setelah koneksi kembali.');
            return false;
        }
    }

    async function submitQuizAttempt() {
        if (state.quizSubmitted) return;
        state.quizSubmitted = true;
        try {
            const response = await fetch(body.dataset.quizUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ bagian: sectionKey, answers: state.evalAnswers }),
            });
            if (!response.ok) throw new Error('Pengiriman jawaban kuis gagal.');
            const result = await response.json();
            state.evalScore = Number(result.correct_count);
            state.quizSaved = result.saved === true;
            state.quizPassed = result.passed === true && state.quizSaved;
            if (state.quizPassed && !await awardXp('kuis')) {
                state.quizPassed = false;
                state.quizSaved = false;
            }
            state.quizSubmitting = false;
            render();
            if (!result.saved) showXpToast(result.message);
        } catch (error) {
            state.quizSubmitted = false;
            state.quizSubmitting = false;
            state.finished = false;
            showXpToast('Nilai tampil, tetapi jawaban belum terkirim ke server.');
            render();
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
        if (toggle) toggle.textContent = 'â–¶ Mulai Bernapas';
        if (reset) setBreathingPhase('normal');
    }

    function bindLungAnimationControls() {
        document.getElementById('inhaleButton')?.addEventListener('click', () => { stopAutomaticBreathing(false); setBreathingPhase('inhaling'); });
        document.getElementById('exhaleButton')?.addEventListener('click', () => { stopAutomaticBreathing(false); setBreathingPhase('exhaling'); });
        document.getElementById('automaticBreathingToggle')?.addEventListener('click', (event) => {
            if (breathingTimer !== null) { stopAutomaticBreathing(); return; }
            const toggle = event.currentTarget;
            toggle.textContent = 'Berhenti Bernapas';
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

    const respiratoryParts = [
        { name: 'Hidung', position: '-0.18 0.84 0.15', description: 'Udara dapat masuk melalui hidung. Rambut halus dan lendir membantu menyaring sebagian debu, sementara udara juga dihangatkan dan dilembapkan.', zoom: 'hidung' },
        { name: 'Faring', position: '-0.08 0.77 0.15', description: 'Faring adalah bagian di belakang rongga hidung dan mulut yang menjadi jalur udara menuju laring.', zoom: 'faring' },
        { name: 'Laring', position: '-0.025 0.68 0.15', description: 'Laring menghubungkan faring dengan trakea dan menjadi bagian dari saluran udara.', zoom: 'laring' },
        { name: 'Trakea', position: '0 0.55 0.15', description: 'Trakea adalah saluran yang membawa udara dari laring menuju bronkus. Di dalamnya terdapat lendir dan rambut getar yang membantu menangkap partikel.', zoom: 'trakea' },
        { name: 'Paru-paru kanan', position: '-0.12 0.34 0.14', description: 'Paru-paru kanan berada di sisi kanan tubuh orang yang bernapas. Di dalam paru-paru, bronkus bercabang menjadi saluran yang lebih kecil.', zoom: 'paru-paru-kanan' },
        { name: 'Paru-paru kiri', position: '0.12 0.34 0.14', description: 'Paru-paru kiri berada di sisi kiri tubuh orang yang bernapas. Kedua paru-paru menjadi tempat berakhirnya cabang saluran udara.', zoom: 'paru-paru-kiri' },
        { name: 'Bronkiolus', position: '-0.10 0.42 0.15', description: 'Bronkiolus adalah cabang kecil dari bronkus di dalam paru-paru. Saluran ini membawa udara menuju alveoli.', zoom: 'bronkiolus' },
        { name: 'Alveolus', position: '0.16 0.34 0.15', description: 'Alveolus (jamak: alveoli) adalah kantung udara kecil di paru-paru. Di sinilah oksigen berpindah ke darah dan karbon dioksida berpindah dari darah ke udara. Titik ini menunjukkan area di paru-paru; alveolus tidak tampak terpisah pada model torso.', zoom: 'alveolus' },
        { name: 'Diafragma', position: '0 0.13 0.14', description: 'Diafragma adalah otot di bawah paru-paru. Saat inspirasi diafragma berkontraksi, turun, dan mendatar; saat ekspirasi diafragma relaksasi dan naik kembali.', zoom: 'diafragma' },
    ];
    explorationParts = respiratoryParts.map((part) => ({ ...part, normal: '0 0 1' }));

    function renderAnatomyMaterial() {
        title.textContent = 'Proses Tarik dan Embuskan Napas';
        eyebrow.textContent = 'MATERI PEMBELAJARAN';
        pageCount.textContent = 'Gulir ke bawah';
        const airflowRoutes = [
            [[-.18, .84, .155], [-.12, .80, .155], [-.08, .77, .155], [-.025, .68, .155], [0, .55, .155], [-.075, .45, .15], [-.16, .34, .14]],
            [[-.18, .84, .155], [-.12, .80, .155], [-.08, .77, .155], [-.025, .68, .155], [0, .55, .155], [.075, .45, .15], [.16, .34, .14]],
        ];
        const airflowAnchors = airflowRoutes.map((route, routeIndex) => route.map((point, pointIndex) => `<span class="airflow-route-anchor" slot="hotspot-flow-${routeIndex}-${pointIndex}" data-position="${point.join(' ')}" data-normal="0 0 1" aria-hidden="true"></span>`).join('')).join('');
        const airflowStreams = airflowRoutes.map((_, index) => `<path class="airflow-stream-base" data-flow-path="${index}"/><path class="airflow-stream-glint" data-flow-path="${index}"/>`).join('');
        content.innerHTML = `<div class="material-stream subtopic-two-material anatomy-material">
            <p class="anatomy-intro">Pilih gerakan untuk melihat arah aliran udara dan perubahan saat bernapas. Putar atau perbesar model untuk mengamatinya dari berbagai sisi.</p>
            <div class="anatomy-dashboard">
                <section class="anatomy-model-card" aria-label="Model 3D sistem pernapasan">
                    <div class="anatomy-card-heading"><div><span class="section-eyebrow">MODEL 3D</span><h3>Sistem Pernapasan</h3></div><button class="exploration-camera-button" id="resetAnatomyViewButton" type="button">Atur ulang tampilan</button></div>
                    <div class="anatomy-viewer-wrap">
                        <svg class="torso-silhouette" viewBox="0 0 420 440" aria-hidden="true"><path class="torso-outline" d="M174 24 C174 55 168 67 152 77 C132 88 100 87 77 103 C55 118 49 151 40 188 C29 233 17 278 27 307 C35 329 59 339 88 344 L104 422 L316 422 L332 344 C361 339 385 329 393 307 C403 278 391 233 380 188 C371 151 365 118 343 103 C320 87 288 88 268 77 C252 67 246 55 246 24 L228 24 C226 53 221 69 210 70 C199 69 194 53 192 24 Z"/><path class="silhouette-diaphragm diaphragm-rest" d="M112 320 Q210 275 308 320"/><path class="silhouette-diaphragm diaphragm-inhale" d="M112 320 Q210 333 308 320"/></svg>
                        <model-viewer id="anatomyModel" src="${body.dataset.materiModelUrl}" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.25" camera-orbit="0deg 75deg auto" loading="lazy" alt="Model 3D anatomi sistem pernapasan dari file GLB JELITA">${airflowAnchors}</model-viewer>
                        <svg class="airflow-route-overlay" id="airflowRouteOverlay" aria-hidden="true" preserveAspectRatio="none">${airflowStreams}</svg>
                        <p class="model-loading" id="anatomyModelMessage" role="status" aria-live="polite">Memuat model 3Dâ€¦</p>
                        <span class="silhouette-caption">Siluet tubuh bagian atas</span>
                    </div>
                    <div class="airflow-display" id="airflowDisplay" data-phase="normal">
                        <div class="airflow-copy"><strong>Indikator alur udara</strong><span id="airflowStatus" aria-live="polite">Pilih gerakan untuk mulai mengamati.</span></div>
                        <svg class="airflow-visual" viewBox="0 0 320 86" role="img" aria-label="Ilustrasi bercabang jalur udara dari hidung melalui saluran napas menuju paru-paru"><defs><marker id="airflowArrow" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8 Z" fill="currentColor"/></marker></defs><path class="airway-guide" d="M160 8 V42 M160 42 C160 56 96 53 82 75 M160 42 C160 56 224 53 238 75"/><path class="airflow-dashes" d="M160 8 V42 M160 42 C160 56 96 53 82 75 M160 42 C160 56 224 53 238 75" marker-end="url(#airflowArrow)"/></svg>
                        <div class="airflow-labels"><span>Hidung</span><span>Faring Â· laring Â· trakea</span><span>Bronkus dan cabangnya di paru-paru</span></div>
                    </div>
                    <p class="model-limit-note">Garis aliran menunjukkan jalur udara dari hidung melewati saluran napas hingga menuju paru-paru. Tekan tombol napas untuk mengamati prosesnya.</p>
                </section>
                <aside class="anatomy-side-panel">
                    <section class="breathing-control-card" aria-labelledby="breathingControlTitle">
                        <h3 id="breathingControlTitle">Gerak Pernapasan</h3>
                        <div class="breathing-buttons anatomy-breath-buttons"><button class="breath-toggle" id="anatomyInhaleButton" type="button" aria-pressed="false">Tarik Napas</button><button class="breath-toggle breath-secondary" id="anatomyExhaleButton" type="button" aria-pressed="false">Embuskan Napas</button><button class="breath-toggle breath-reset" id="anatomyResetButton" type="button">Atur Ulang</button></div>
                        <div class="breathing-explanation" aria-live="polite"><strong id="breathingStateTitle">Pilih gerakan napas</strong><p id="breathingStateCopy">Gunakan tombol untuk mengamati arah udara dan membaca perubahan pada diafragma serta rongga dada.</p></div>
                    </section>
                </aside>
            </div>
            <p class="source-note">Keterangan anatomi diringkas untuk pembelajaran; mohon cocokkan redaksinya dengan buku IPAS Kelas VI Bab 2 sebelum digunakan sebagai materi final.</p>
            <article class="material-reading anatomy-reading"><h3>Bagaimana udara bergerak?</h3><p>Udara masuk melalui hidung atau mulut, lalu melewati faring, laring, dan trakea. Trakea bercabang menjadi bronkus, kemudian menjadi bronkiolus yang lebih kecil di dalam paru-paru. Udara mencapai alveoli melalui banyak cabang saluran tersebut.</p><div class="breath-compare-grid"><section class="breath-info-card inhale-info"><span class="section-eyebrow">SAAT MENARIK NAPAS</span><h3>Inspirasi</h3><p>Diafragma berkontraksi, turun, dan menjadi lebih mendatar. Rongga dada membesar sehingga paru-paru mengembang dan udara bergerak masuk.</p></section><section class="breath-info-card exhale-info"><span class="section-eyebrow">SAAT MENGEMBUSKAN NAPAS</span><h3>Ekspirasi</h3><p>Diafragma relaksasi dan naik kembali. Rongga dada mengecil sehingga paru-paru mengempis dan udara bergerak keluar.</p></section></div><section class="gas-exchange-card"><span class="gas-exchange-icon" aria-hidden="true">O&#8322; &harr; CO&#8322;</span><div><h3>Pertukaran gas di alveoli</h3><p>Oksigen dari udara berpindah ke darah, sementara karbon dioksida berpindah dari darah ke alveoli untuk dikeluarkan.</p></div></section></article>

        </div>`;
        const model = document.getElementById('anatomyModel');
        const modelMessage = document.getElementById('anatomyModelMessage');
        model.addEventListener('load', () => {
            modelReady = true;
            if (state.breathingPhase !== 'normal' && flowFrame === null) flowFrame = window.requestAnimationFrame(animateAirflow);
            modelMessage.textContent = 'Model 3D siap. Geser untuk memutar, cubit atau gunakan scroll untuk memperbesar.';
            modelMessage.classList.add('is-loaded');
        });
        model.addEventListener('progress', (event) => {
            const progress = Math.round((event.detail?.totalProgress ?? 0) * 100);
            if (progress > 0 && progress < 100) modelMessage.textContent = `Memuat model 3Dâ€¦ ${progress}%`;
        });
        model.addEventListener('error', () => { modelMessage.textContent = 'Model 3D belum dapat dimuat. Keterangan bagian dan materi tetap dapat digunakan.'; modelMessage.classList.add('is-error'); });
        const airflowAnchorsOnModel = airflowRoutes.map((route, routeIndex) => route.map((_, pointIndex) => model.querySelector(`[slot="hotspot-flow-${routeIndex}-${pointIndex}"]`)));
        const airflowOverlay = document.getElementById('airflowRouteOverlay');
        const airflowPaths = [...airflowOverlay.querySelectorAll('[data-flow-path]')];
        let modelReady = false;
        let flowFrame = null;
        const drawAirflowRoutes = () => {
            if (!modelReady) return;
            const bounds = airflowOverlay.getBoundingClientRect();
            airflowOverlay.setAttribute('viewBox', `0 0 ${bounds.width} ${bounds.height}`);
            airflowAnchorsOnModel.forEach((anchors, routeIndex) => {
                const points = anchors.map((anchor) => {
                    const pointBounds = anchor.getBoundingClientRect();
                    return [pointBounds.left + pointBounds.width / 2 - bounds.left, pointBounds.top + pointBounds.height / 2 - bounds.top];
                });
                if (points.some(([x, y]) => !Number.isFinite(x) || !Number.isFinite(y))) return;
                let d = `M ${points[0][0]} ${points[0][1]}`;
                for (let index = 1; index < points.length - 1; index++) {
                    const midpoint = [(points[index][0] + points[index + 1][0]) / 2, (points[index][1] + points[index + 1][1]) / 2];
                    d += ` Q ${points[index][0]} ${points[index][1]} ${midpoint[0]} ${midpoint[1]}`;
                }
                d += ` L ${points.at(-1)[0]} ${points.at(-1)[1]}`;
                airflowPaths.filter((path) => Number(path.dataset.flowPath) === routeIndex).forEach((path) => path.setAttribute('d', d));
            });
        };
        const animateAirflow = (time) => {
            if (!model.isConnected || state.breathingPhase === 'normal') { flowFrame = null; return; }
            drawAirflowRoutes();
            flowFrame = window.requestAnimationFrame(animateAirflow);
        };
        const syncAirflow = (phase) => {
            document.querySelector('.anatomy-viewer-wrap')?.classList.toggle('has-airflow', phase !== 'normal');
            if (phase === 'normal') {
                if (flowFrame !== null) window.cancelAnimationFrame(flowFrame);
                flowFrame = null;
            } else {
                if (flowFrame === null) flowFrame = window.requestAnimationFrame(animateAirflow);
            }
        };
        const setBreathing = (phase) => {
            state.breathingPhase = phase;
            const inhale = phase === 'inhaling';
            const exhale = phase === 'exhaling';
            const display = document.getElementById('airflowDisplay');
            const viewerWrap = document.querySelector('.anatomy-viewer-wrap');
            display.dataset.phase = phase;
            viewerWrap.classList.toggle('is-inhaling', inhale);
            viewerWrap.classList.toggle('is-exhaling', exhale);
            syncAirflow(phase);
            document.getElementById('anatomyInhaleButton').setAttribute('aria-pressed', String(inhale));
            document.getElementById('anatomyExhaleButton').setAttribute('aria-pressed', String(exhale));
            document.getElementById('breathingStateTitle').textContent = inhale ? 'Tarik napas (inspirasi)' : exhale ? 'Embuskan napas (ekspirasi)' : 'Pilih gerakan napas';
            document.getElementById('breathingStateCopy').textContent = inhale
                ? 'Udara bergerak masuk dari hidung, melewati faring, laring, dan trakea, lalu bercabang menuju kedua paru-paru. Diafragma berkontraksi, turun, dan mendatar; rongga dada membesar.'
                : exhale
                    ? 'Udara bergerak dari paru-paru melalui cabang saluran pernapasan, trakea, lalu keluar melalui hidung. Diafragma relaksasi dan naik; rongga dada mengecil.'
                : 'Pilih gerakan napas. Garis aliran udara akan tampak bergerak mulai dari hidung pada model.';
            document.getElementById('airflowStatus').textContent = inhale ? 'Dari hidung, udara bergerak menuju paru-paru.' : exhale ? 'Udara bergerak dari paru-paru keluar melalui hidung.' : 'Pilih gerakan untuk mulai mengamati.';
        };
        document.getElementById('anatomyInhaleButton').addEventListener('click', () => setBreathing('inhaling'));
        document.getElementById('anatomyExhaleButton').addEventListener('click', () => setBreathing('exhaling'));
        document.getElementById('anatomyResetButton').addEventListener('click', () => setBreathing('normal'));
        setBreathing('normal');
        document.getElementById('resetAnatomyViewButton').addEventListener('click', () => {
            model.cameraOrbit = '0deg 75deg auto'; model.cameraTarget = 'auto'; model.fieldOfView = 'auto'; model.jumpCameraToGoal(); setBreathing('normal');
        });
        navigationHint.textContent = 'Selesai mengamati proses napas? Lanjutkan ke eksplorasi organ.';
        nextButton.innerHTML = 'Selanjutnya: Eksplorasi Organ';
    }

    function renderMaterial() {
        if (sectionKey === 'b') {
            title.textContent = 'Kualitas Udara dan Kesehatan Pernapasan';
            eyebrow.textContent = 'MATERI PEMBELAJARAN';
            pageCount.textContent = 'Gulir ke bawah';
            content.innerHTML = `<div class="material-stream"><article class="material-reading"><p>Udara bersih tidak mengandung zat berbahaya atau polutan. Udara yang kita hirup melewati saluran pernapasan menuju paru-paru, sehingga kualitas lingkungan ikut memengaruhi kesehatan pernapasan.</p><section class="breath-info-card"><span class="section-eyebrow">SUMBER POLUTAN</span><h3>Asap dan partikel di udara</h3><p>Debu berukuran kecil, asap kendaraan bermotor, gas dari pabrik, dan asap pembakaran sampah merupakan sumber polutan. Paparan udara yang buruk secara terus-menerus meningkatkan risiko gangguan pernapasan.</p></section><section class="gas-exchange-card"><div><h3>Udara dan tubuh</h3><p>Penyaringan udara di hidung memiliki batas. Asap pembakaran dapat mengiritasi mata, hidung, dan saluran pernapasan; dampak yang disebut buku meliputi batuk, sakit kepala, dan kesulitan bernapas. Asap rokok dan paparan vape juga berisiko bagi kesehatan pernapasan.</p></div></section><p>Gangguan pernapasan juga dapat dipengaruhi infeksi mikroorganisme, faktor genetik, dan gaya hidup. Saat mengamati lingkungan, jaga jarak dari asap dan jangan sengaja menghirup polutan. Catat sumber polutan dan usulkan perbaikan lingkungan berdasarkan hasil pengamatan.</p><p class="source-note">Sumber: Buku IPAS untuk SD/MI Kelas VI, Bab 2, halaman 44-51 dan 54-56.</p></article></div>`;
            navigationHint.textContent = 'Selesai membaca? Lanjutkan ke pengamatan lingkungan yang aman.';
            nextButton.innerHTML = 'Selanjutnya: Eksplorasi';
            return;
        }
        if (sectionKey === 'c') {
            title.textContent = 'Aktivitas Fisik dan Kapasitas Paru-Paru';
            eyebrow.textContent = 'MATERI PEMBELAJARAN';
            pageCount.textContent = 'Gulir ke bawah';
            content.innerHTML = `<div class="material-stream"><article class="material-reading"><p>Aktivitas yang kita lakukan memengaruhi kerja sistem organ, termasuk sistem pernapasan. Buku IPAS Kelas VI memberi contoh joging, berenang, bersepeda, dan yoga sebagai aktivitas fisik yang melatih otot pernapasan dan meningkatkan kapasitas paru-paru.</p><section class="breath-info-card inhale-info"><span class="section-eyebrow">KAPASITAS PARU-PARU</span><h3>Kemampuan menampung udara</h3><p>Kapasitas paru-paru adalah kemampuan paru-paru untuk menampung udara yang masuk. Buku mengibaratkannya seperti ukuran balon saat ditiup. Usia, jenis kelamin, dan kondisi kesehatan juga memengaruhi kapasitas paru-paru.</p></section><section class="breath-info-card exhale-info"><span class="section-eyebrow">KEBIASAAN BERISIKO</span><h3>Asap rokok dan vape</h3><p>Rokok maupun vape dapat menyebabkan ketergantungan dan berdampak buruk pada kesehatan. Asap rokok juga berdampak pada orang di sekitarnya yang menjadi perokok pasif; dampak yang disebut buku termasuk batuk dan sesak napas. Hindari paparan asap.</p></section><section class="gas-exchange-card"><div><h3>Kebiasaan yang mendukung kesehatan</h3><p>Lakukan aktivitas fisik teratur sesuai kemampuan dan jaga kebersihan serta sanitasi rumah. Rumah lembap dan berdebu dapat mendukung mikroorganisme atau memicu asma dan alergi pada sebagian orang.</p></div></section><p class="source-note">Sumber: Buku IPAS untuk SD/MI Kelas VI, Bab 2, halaman 52-56.</p></article></div>`;
            navigationHint.textContent = 'Selesai membaca? Lanjutkan ke kegiatan pengamatan kebiasaan.';
            nextButton.innerHTML = 'Selanjutnya: Eksplorasi';
            return;
        }
        if (sectionKey === 'a') {
            renderAnatomyMaterial();
            return;
        }
        title.textContent = 'Organ Pernapasan Manusia';
        eyebrow.textContent = 'MATERI PEMBELAJARAN';
        pageCount.textContent = 'Gulir ke bawah';
        content.innerHTML = `<div class="material-stream"><article class="material-reading"><p>Manusia bernapas dengan bantuan beberapa organ yang bekerja bersama. Udara masuk melalui <strong>hidung</strong>, tempat debu disaring oleh rambut halus dan lendir. Setelah itu, udara melewati <strong>faring</strong> di belakang hidung dan mulut.</p><p>Dari faring, udara bergerak melalui <strong>tenggorokan</strong> menuju dua cabang yang disebut <strong>bronkus</strong>. Bronkus membawa udara ke paru-paru kanan dan kiri. Di dalam paru-paru, salurannya bercabang menjadi bagian-bagian yang lebih kecil.</p><p>Di ujung saluran kecil itu terdapat <strong>alveolus</strong>, kantung udara tempat oksigen masuk ke darah dan karbon dioksida berpindah dari darah untuk dikeluarkan.</p><p>Di bawah paru-paru terdapat <strong>diafragma</strong>, otot yang membantu proses bernapas. Saat menarik napas, diafragma bergerak turun dan paru-paru mengembang. Saat membuang napas, diafragma bergerak naik dan paru-paru mengempis.</p></article><section class="inline-animation interactive-lungs" aria-labelledby="animationHeading"><div class="interactive-lungs-copy"><span class="section-eyebrow">MODEL 3D INTERAKTIF</span><h3 id="animationHeading">Jelajahi Paru-Paru</h3><p>Putar paru-paru untuk melihat bentuknya dari berbagai sisi dan amati bagaimana paru-paru mengembang saat menarik napas.</p></div><div class="lung-viewer-shell"><div class="lung-viewer-stage" id="lungViewerStage"><model-viewer src="${body.dataset.modelUrl}" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D interaktif paru-paru"></model-viewer></div><span class="viewer-hint" aria-hidden="true">â†» Dapat diputar 360Â°</span></div><div class="breathing-controls"><div class="breathing-status" aria-live="polite"><span>Status Pernapasan</span><strong id="breathingStatus">Normal</strong></div><div class="breathing-buttons"><button class="breath-toggle" id="inhaleButton" type="button">Tarik Napas</button><button class="breath-toggle breath-secondary" id="exhaleButton" type="button">Hembuskan Napas</button><button class="breath-toggle breath-automatic" id="automaticBreathingToggle" type="button">â–¶ Mulai Bernapas</button></div></div></section></div>`;
        navigationHint.textContent = 'Selesai membaca materi dan mencoba animasinya? Lanjutkan ke eksplorasi.';
        nextButton.innerHTML = 'Selanjutnya: Eksplorasi Organ';
        document.getElementById('inhaleButton').addEventListener('click', () => { stopAutomaticBreathing(false); setBreathingPhase('inhaling'); });
        document.getElementById('exhaleButton').addEventListener('click', () => { stopAutomaticBreathing(false); setBreathingPhase('exhaling'); });
        document.getElementById('automaticBreathingToggle').addEventListener('click', (event) => {
            if (breathingTimer !== null) { stopAutomaticBreathing(); return; }
            const toggle = event.currentTarget;
            toggle.textContent = 'â–  Berhenti Bernapas';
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
        if (sectionKey === 'b' || sectionKey === 'c') {
            const isAir = sectionKey === 'b';
            title.textContent = isAir ? 'Amati Lingkungan dengan Aman' : 'Catat Kebiasaan Sehari-hari';
            eyebrow.textContent = 'EKSPLORASI';
            pageCount.textContent = '2 dari 4';
            const prompts = isAir
                ? ['Catat lokasi yang diamati dari tempat aman.', 'Tuliskan sumber polutan yang terlihat tanpa mendekati atau menghirup asap.', 'Pikirkan satu usulan agar udara di lokasi itu lebih bersih.']
                : ['Amati kegiatan sehari-hari yang kamu lihat, misalnya berjalan kaki atau bersepeda.', 'Catat frekuensi kegiatan dan kebiasaan yang berpotensi mengganggu pernapasan.', 'Pilih satu cara menjaga kesehatan pernapasan yang dapat dilakukan.'];
            content.innerHTML = `<div class="field-observation"><p>${isAir ? 'Aktivitas tambahan: amati kondisi udara dari tempat yang aman. Jangan mendekati pembakaran atau sengaja menghirup asap.' : 'Ikuti pengamatan pada buku: catat aktivitas di rumah atau sekolah dan frekuensinya. Pengamatan dapat dilakukan selama sepekan.'}</p>${isAir ? '' : `<div class="observation-record"><label>Lokasi yang diamati<input class="observation-input" type="text" maxlength="80" placeholder="Contoh: halaman sekolah"></label><label>Aktivitas yang ditemukan<input class="observation-input" type="text" maxlength="100" placeholder="Tuliskan hasil pengamatan"></label><label>Frekuensi dalam sepekan<input class="observation-input" type="text" maxlength="40" placeholder="Gunakan catatan atau turus"></label></div>`}<div class="observation-checklist">${prompts.map((prompt, index) => `<label><input class="field-observation-check" type="checkbox"><span>${index + 1}. ${prompt}</span></label>`).join('')}</div><p class="source-note">${isAir ? 'Rujukan kegiatan: Buku IPAS Kelas VI, halaman 50-51.' : 'Rujukan kegiatan: Buku IPAS Kelas VI, halaman 53-54.'}</p></div>`;
            const checks = [...content.querySelectorAll('.field-observation-check')];
            const observationInputs = [...content.querySelectorAll('.observation-input')];
            const updateObservationState = () => {
                nextButton.disabled = checks.some((check) => !check.checked) || observationInputs.some((input) => !input.value.trim());
                navigationHint.textContent = nextButton.disabled ? 'Lengkapi catatan dan tandai langkah pengamatan untuk melanjutkan.' : 'Pengamatan siap dirangkum.';
            };
            updateObservationState();
            checks.forEach((check) => check.addEventListener('change', () => {
                updateObservationState();
            }));
            observationInputs.forEach((input) => input.addEventListener('input', updateObservationState));
            nextButton.innerHTML = 'Selanjutnya: Rangkuman';
            return;
        }
        if (sectionKey === 'legacy-breath-diagram') {
            title.textContent = 'Coba Tarik dan Embuskan Napas';
            eyebrow.textContent = 'EKSPLORASI';
            pageCount.textContent = '2 dari 4';
            content.innerHTML = `<div class="breath-exploration"><p class="explore-instruction">Pilih salah satu tombol dan amati arah udara, perubahan paru-paru, serta gerak diafragma. Paru-paru mengikuti perubahan rongga dada; paru-paru bukan otot yang memompa udara.</p><div class="respiration-explorer"><div class="respiration-diagram is-normal" id="respirationDiagram"><svg viewBox="0 0 640 390" role="img" aria-labelledby="breathDiagramTitle breathDiagramDesc"><title id="breathDiagramTitle">Model gerak udara, paru-paru, dan diafragma</title><desc id="breathDiagramDesc">Saluran napas bercabang menuju paru-paru kanan dan kiri. Garis diafragma berada di bawah paru-paru.</desc><defs><marker id="airArrowIn" markerWidth="10" markerHeight="10" refX="8" refY="5" orient="auto"><path d="M0 0 L10 5 L0 10 Z" fill="#6FA8DC"/></marker><marker id="airArrowOut" markerWidth="10" markerHeight="10" refX="8" refY="5" orient="auto"><path d="M0 0 L10 5 L0 10 Z" fill="#F4A6B8"/></marker></defs><path class="torso-outline" d="M205 65 Q320 15 435 65 L470 285 Q320 350 170 285 Z"/><path class="airway" d="M320 54 L320 153 M320 153 L237 184 M320 153 L403 184"/><path class="lung-shape lung-left" d="M300 163 C263 151 216 169 203 219 C193 258 218 281 270 267 C300 258 306 212 300 163 Z"/><path class="lung-shape lung-right" d="M340 163 C377 151 424 169 437 219 C447 258 422 281 370 267 C340 258 334 212 340 163 Z"/><path class="airflow airflow-in" d="M320 18 L320 132 M315 145 L246 174 M325 145 L394 174"/><path class="airflow airflow-out" d="M246 174 L315 145 M394 174 L325 145 M320 132 L320 18"/><path class="diaphragm diaphragm-flat" d="M212 291 Q320 301 428 291"/><path class="diaphragm diaphragm-curved" d="M212 282 Q320 339 428 282"/><text x="320" y="35" text-anchor="middle" class="diagram-label">Hidung / mulut</text><text x="320" y="365" text-anchor="middle" class="diagram-label" id="diaphragmLabel">Diafragma: posisi istirahat</text></svg><div class="airflow-legend"><span class="legend-in">â†’ Udara masuk</span><span class="legend-out">â† Udara keluar</span></div></div><aside class="respiration-state-panel"><span class="section-eyebrow">KONDISI SAAT INI</span><h3 id="breathPhaseTitle" aria-live="polite">Siap mencoba?</h3><p id="breathPhaseCopy" aria-live="polite">Pilih Tarik Napas atau Embuskan Napas untuk melihat perubahan.</p><div class="breathing-buttons exploration-breath-buttons"><button class="breath-toggle" id="exploreInhaleButton" type="button" aria-pressed="false">Tarik Napas</button><button class="breath-toggle breath-secondary" id="exploreExhaleButton" type="button" aria-pressed="false">Embuskan Napas</button><button class="breath-toggle breath-reset" id="exploreResetButton" type="button">Atur Ulang</button></div></aside></div></div>`;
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
        title.textContent = 'Jelajahi Organ Pernapasan';
        eyebrow.textContent = 'EKSPLORASI ORGAN';
        pageCount.textContent = '2 dari 4';
        const hotspotMarkup = explorationParts.map((part, index) => `<button class="anatomy-hotspot ${index === state.explorationIndex ? 'is-active' : ''}" id="anatomyHotspot${index}" slot="hotspot-${index}" data-position="${part.position}" data-normal="${part.normal}" data-organ-index="${index}" aria-label="Pilih ${part.name}"><span class="anatomy-callout-label">${part.name}</span><span class="anatomy-highlight" aria-hidden="true"></span></button>`).join('');
        const explorationButtons = explorationParts.map((part, index) => `<button class="respiratory-explore-part-button" type="button" data-organ-index="${index}" aria-pressed="false">${part.name}</button>`).join('');
        content.innerHTML = `<div class="exploration-discovery"><div class="exploration-model-column"><p class="exploration-subtitle">Klik titik organ pada model atau pilih namanya untuk membaca fungsi dan jalur udara secara lebih rinci.</p><div class="lung-viewer-shell exploration-viewer-shell"><model-viewer id="explorationModel" src="${body.dataset.materiModelUrl}" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D sistem pernapasan dengan titik organ yang dapat dipilih">${hotspotMarkup}</model-viewer></div><div class="exploration-hints"><span>Geser model untuk melihat dari berbagai sisi.</span><span>Gunakan scroll atau pinch untuk memperbesar.</span></div><div class="exploration-camera-controls"><button class="exploration-camera-button" id="frontViewButton" type="button">Tampilan Depan</button><button class="exploration-camera-button" id="resetViewButton" type="button">Reset Tampilan</button></div></div><aside class="exploration-activity respiratory-exploration-panel" id="explorationActivityPanel" aria-labelledby="explorationActivityTitle"><h3 id="explorationActivityTitle">Pilih Organ Pernapasan</h3><p class="exploration-step-count" id="explorationProgressText"></p><div class="respiratory-exploration-list">${explorationButtons}</div><section class="respiratory-organ-detail" aria-live="polite"><span class="detail-kicker">BAGIAN DIPILIH</span><h4 id="explorationPartName"></h4><p id="explorationPartDescription"></p><button class="detail-zoom-button" id="explorationZoomButton" type="button" hidden>Lihat Detail 3D</button></section><p class="exploration-complete-copy" id="explorationCompleteMessage" hidden>Kamu sudah memilih semua bagian. Lanjutkan ke rangkuman.</p></aside></div><dialog class="anatomy-zoom-dialog" id="explorationZoomDialog" aria-labelledby="explorationZoomTitle"><form method="dialog"><button class="zoom-dialog-close" aria-label="Tutup pembesaran">Tutup</button></form><span class="section-eyebrow" id="explorationZoomEyebrow">ILUSTRASI PEMBESARAN · BUKAN SKALA SEBENARNYA</span><h3 id="explorationZoomTitle"></h3><div class="anatomy-zoom-art" id="explorationZoomArt"></div><p id="explorationZoomDescription"></p></dialog>`;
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
        document.querySelectorAll('.respiratory-explore-part-button, .anatomy-hotspot').forEach((button) => button.addEventListener('click', () => {
            state.explorationIndex = Number(button.dataset.organIndex);
            state.exploredOrganIndexes.add(state.explorationIndex);
            updateExplorationStep();
        }));
        document.getElementById('explorationZoomButton').addEventListener('click', () => {
            const part = explorationParts[state.explorationIndex];
            const detailModels = {
                hidung: { title: 'Hidung', url: body.dataset.hidungModelUrl, label: 'hidung' },
                faring: { title: 'Faring', url: body.dataset.faringModelUrl, label: 'faring' },
                laring: { title: 'Laring', url: body.dataset.laringModelUrl, label: 'laring' },
                trakea: { title: 'Trakea', url: body.dataset.trakeaModelUrl, label: 'trakea' },
                'paru-paru-kanan': { title: 'Paru-paru kanan', url: body.dataset.paruKananModelUrl, label: 'paru-paru kanan' },
                'paru-paru-kiri': { title: 'Paru-paru kiri', url: body.dataset.paruKiriModelUrl, label: 'paru-paru kiri' },
                alveolus: {
                    title: 'Alveoli di dalam paru-paru',
                    description: 'Alveoli adalah kantung-kantung udara kecil tempat oksigen berpindah ke darah dan karbon dioksida berpindah ke udara.',
                    url: body.dataset.alveolusModelUrl,
                    label: 'alveolus',
                },
                bronkiolus: {
                    title: 'Cabang bronkiolus di dalam paru-paru',
                    description: 'Bronkiolus adalah cabang kecil saluran udara di dalam paru-paru yang menuju alveoli.',
                    url: body.dataset.explorationModelUrl,
                    label: 'bronkiolus',
                },
                diafragma: {
                    title: 'Diafragma',
                    description: 'Amati bentuk otot diafragma di bawah paru-paru. Saat inspirasi, diafragma berkontraksi dan bergerak turun; saat ekspirasi, diafragma relaksasi dan naik kembali.',
                    url: body.dataset.diaphragmModelUrl,
                    label: 'diafragma',
                },
            };
            const detail = detailModels[part.zoom];
            if (!detail?.url) return;
            document.getElementById('explorationZoomTitle').textContent = detail.title;
            document.getElementById('explorationZoomDescription').textContent = detail.description || part.description;
            document.getElementById('explorationZoomEyebrow').textContent = `MODEL 3D INTERAKTIF · ${detail.label.toUpperCase()}`;
            document.getElementById('explorationZoomArt').innerHTML = `<model-viewer class="bronchiole-detail-model" src="${detail.url}" autoplay camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D detail ${detail.label}"></model-viewer>`;
            document.getElementById('explorationZoomDialog').showModal();
        });
        updateExplorationStep();
    }

    function setExplorationBreathingPhase(phase) {
        state.breathingPhase = phase;
        const diagram = document.getElementById('respirationDiagram');
        if (!diagram) return;
        diagram.classList.remove('is-normal', 'is-inhaling', 'is-exhaling');
        diagram.classList.add(phase === 'inhaling' ? 'is-inhaling' : phase === 'exhaling' ? 'is-exhaling' : 'is-normal');
        const titleText = phase === 'inhaling' ? 'Inspirasi Â· Tarik napas' : phase === 'exhaling' ? 'Ekspirasi Â· Embuskan napas' : 'Siap mencoba?';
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
        const completed = state.exploredOrganIndexes.size === parts.length;
        nextButton.disabled = !completed;
        const part = parts[state.explorationIndex];
        document.querySelectorAll('.anatomy-hotspot, .respiratory-explore-part-button').forEach((item) => {
            const selected = Number(item.dataset.organIndex) === state.explorationIndex;
            item.classList.toggle('is-active', selected);
            item.classList.toggle('is-visited', state.exploredOrganIndexes.has(Number(item.dataset.organIndex)));
            if (item.classList.contains('respiratory-explore-part-button')) item.setAttribute('aria-pressed', String(selected));
        });
        document.getElementById('explorationProgressText').textContent = `Sudah dijelajahi ${state.exploredOrganIndexes.size} dari ${parts.length} bagian`;
        document.getElementById('explorationPartName').textContent = part.name;
        document.getElementById('explorationPartDescription').textContent = part.description;
        document.getElementById('explorationCompleteMessage').hidden = !completed;
        const zoomButton = document.getElementById('explorationZoomButton');
        zoomButton.hidden = !part.zoom;
        if (!completed) {
            navigationHint.textContent = 'Pilih semua bagian pada model atau daftar untuk membuka rangkuman.';
        } else {
            navigationHint.textContent = 'Semua organ sudah dijelajahi. Lanjutkan ke rangkuman.';
        }
    }

    function renderSummary() {
        if (sectionKey === 'b') {
            title.textContent = 'Rangkuman Kualitas Udara';
            eyebrow.textContent = 'RANGKUMAN';
            pageCount.textContent = '3 dari 4';
            content.innerHTML = `<div class="summary-card"><div class="summary-banner"><span class="section-eyebrow">BAGIAN B</span><h3>Bersih Udaranya, Sehat Tubuhnya</h3></div><ul class="summary-points"><li>Udara bersih tidak mengandung zat berbahaya atau polutan.</li><li>Asap kendaraan, pabrik, dan pembakaran sampah dapat menurunkan kualitas udara.</li><li>Paparan udara buruk dapat meningkatkan risiko gangguan pernapasan.</li><li>Infeksi mikroorganisme, faktor genetik, dan gaya hidup juga memengaruhi kesehatan pernapasan.</li><li>Amati lingkungan dari tempat aman dan hindari paparan asap.</li></ul></div>`;
            navigationHint.textContent = 'Selesai membaca rangkuman? Lanjutkan ke kuis.';
            nextButton.innerHTML = 'Selanjutnya: Kuis';
            return;
        }
        if (sectionKey === 'c') {
            title.textContent = 'Rangkuman Gaya Hidup dan Pernapasan';
            eyebrow.textContent = 'RANGKUMAN';
            pageCount.textContent = '3 dari 4';
            content.innerHTML = `<div class="summary-card"><div class="summary-banner"><span class="section-eyebrow">BAGIAN C</span><h3>Gaya Hidupmu Cermin Kesehatan Ragamu</h3></div><ul class="summary-points"><li>Aktivitas fisik teratur melatih otot pernapasan dan meningkatkan kapasitas paru-paru.</li><li>Kapasitas paru-paru adalah kemampuan paru-paru menampung udara.</li><li>Usia, jenis kelamin, dan kondisi kesehatan memengaruhi kapasitas paru-paru.</li><li>Asap rokok berisiko bagi perokok dan orang di sekitarnya; kebiasaan merokok atau vape dapat menyebabkan ketergantungan.</li><li>Aktivitas fisik sesuai kemampuan serta kebersihan dan sanitasi rumah mendukung kesehatan pernapasan.</li></ul></div>`;
            navigationHint.textContent = 'Selesai membaca rangkuman? Lanjutkan ke kuis.';
            nextButton.innerHTML = 'Selanjutnya: Kuis';
            return;
        }
        if (sectionKey === 'a') {
            title.textContent = 'Rangkuman Proses Bernapas';
            eyebrow.textContent = 'RANGKUMAN';
            pageCount.textContent = '3 dari 4';
            content.innerHTML = `<div class="summary-card subtopic-two-summary"><div class="summary-banner"><span class="section-eyebrow">SUBTOPIK 2</span><h3>Tarik dan Embuskan Napas</h3></div><div class="breathing-summary-grid"><article class="breathing-summary-item inhale-info"><span>01 INSPIRASI</span><h4>Udara masuk</h4><p>Diafragma turun dan mendatar, rongga dada membesar, lalu paru-paru mengembang.</p></article><article class="breathing-summary-item exhale-info"><span>02 EKSPIRASI</span><h4>Udara keluar</h4><p>Diafragma naik dan melengkung, rongga dada mengecil, lalu paru-paru mengempis.</p></article><article class="breathing-summary-item gas-info"><span>03 PERTUKARAN GAS</span><h4>Oksigen dan karbon dioksida</h4><p>Oksigen berpindah dari alveoli ke darah. Karbon dioksida berpindah dari darah ke alveoli untuk dikeluarkan.</p></article></div><aside class="remember-card"><strong>Ingat!</strong><span>Alveoli adalah tempat pertukaran oksigen dan karbon dioksida antara udara dan darah.</span></aside></div>`;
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

    const sectionQuestions = {
        a: [
            { question: 'Apa yang terjadi pada diafragma saat inspirasi?', options: ['Berkontraksi lalu turun dan mendatar', 'Relaksasi lalu naik dan melengkung', 'Tidak bergerak'], correct: 'Berkontraksi lalu turun dan mendatar' },
            { question: 'Apa yang terjadi pada rongga dada ketika kita menarik napas?', options: ['Membesar', 'Mengecil', 'Tetap sama'], correct: 'Membesar' },
            { question: 'Ke arah mana udara bergerak saat ekspirasi?', options: ['Keluar dari paru-paru menuju hidung atau mulut', 'Masuk dari hidung menuju paru-paru', 'Dari darah menuju bronkus'], correct: 'Keluar dari paru-paru menuju hidung atau mulut' },
            { question: 'Apa yang terjadi pada diafragma ketika mengembuskan napas?', options: ['Relaksasi lalu naik dan melengkung', 'Berkontraksi lalu turun dan mendatar', 'Mendorong udara masuk ke paru-paru'], correct: 'Relaksasi lalu naik dan melengkung' },
            { question: 'Di bagian mana oksigen dan karbon dioksida bertukar?', options: ['Alveoli', 'Hidung', 'Tenggorokan'], correct: 'Alveoli' },
        ],
        b: [
            { question: 'Contoh polutan yang dapat menurunkan kualitas udara adalah ...', options: ['Asap kendaraan bermotor', 'Uap air dari napas', 'Udara di ruang terbuka yang bersih'], correct: 'Asap kendaraan bermotor' },
            { question: 'Apa yang dapat terjadi jika terus-menerus terpapar udara yang buruk?', options: ['Risiko gangguan pernapasan meningkat', 'Paru-paru tidak lagi membutuhkan udara', 'Alveoli berhenti bertukar gas selamanya'], correct: 'Risiko gangguan pernapasan meningkat' },
            { question: 'Selain polusi udara, faktor apa yang dapat memengaruhi kesehatan pernapasan?', options: ['Infeksi mikroorganisme', 'Warna pakaian', 'Bentuk alas kaki'], correct: 'Infeksi mikroorganisme' },
            { question: 'Bagaimana cara mengurangi paparan asap pembakaran sampah?', options: ['Menjaga jarak dari asap dan mengusulkan perbaikan lingkungan', 'Berdiri dekat asap agar cepat hilang', 'Membakar lebih banyak sampah sekaligus'], correct: 'Menjaga jarak dari asap dan mengusulkan perbaikan lingkungan' },
            { question: 'Apa yang sebaiknya dilakukan saat mengamati kualitas udara di sekitar?', options: ['Mencatat kondisi dan potensi sumber polutan', 'Menghirup asap untuk menguji baunya', 'Membakar bahan untuk membandingkan asap'], correct: 'Mencatat kondisi dan potensi sumber polutan' },
        ],
        c: [
            { question: 'Apa yang dapat dilatih oleh aktivitas fisik teratur seperti bersepeda?', options: ['Otot pernapasan', 'Katup epiglotis', 'Bulu hidung'], correct: 'Otot pernapasan' },
            { question: 'Apa arti kapasitas paru-paru?', options: ['Kemampuan paru-paru menampung udara', 'Jumlah tulang rusuk', 'Kecepatan udara melewati hidung'], correct: 'Kemampuan paru-paru menampung udara' },
            { question: 'Manakah faktor yang memengaruhi kapasitas paru-paru menurut materi?', options: ['Usia, jenis kelamin, dan kondisi kesehatan', 'Warna mata dan rambut', 'Hari dan bulan lahir'], correct: 'Usia, jenis kelamin, dan kondisi kesehatan' },
            { question: 'Apa risiko asap rokok bagi orang yang tidak merokok?', options: ['Gangguan seperti batuk dan sesak napas', 'Kapasitas paru-paru pasti meningkat', 'Tidak ada dampak apa pun'], correct: 'Gangguan seperti batuk dan sesak napas' },
            { question: 'Kebiasaan apa yang membantu menjaga lingkungan rumah bagi pernapasan?', options: ['Menjaga kebersihan dan sanitasi rumah', 'Membiarkan rumah lembap dan berdebu', 'Membakar sampah di dalam rumah'], correct: 'Menjaga kebersihan dan sanitasi rumah' },
        ],
    };
    function prepareQuestions() {
        const targetPositions = sectionQuestions[sectionKey].map((question, index) => index % question.options.length);
        for (let i = targetPositions.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [targetPositions[i], targetPositions[j]] = [targetPositions[j], targetPositions[i]];
        }
        return sectionQuestions[sectionKey].map((question, index) => {
            const options = [...question.options];
            for (let i = options.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [options[i], options[j]] = [options[j], options[i]];
            }
            const correctIndex = options.indexOf(question.correct);
            const target = targetPositions[index];
            [options[correctIndex], options[target]] = [options[target], options[correctIndex]];
            return { ...question, options };
        });
    }
    let questions = prepareQuestions();

    function renderQuiz() {
        eyebrow.textContent = 'KUIS';
        if (state.finished) {
            title.textContent = state.quizSubmitting ? 'Memeriksa Kuis' : (state.quizPassed ? 'Kuis Tuntas' : 'Coba Lagi');
            pageCount.textContent = state.quizSubmitting ? 'Memeriksa' : 'Selesai';
            const wrongAnswers = questions.length - state.evalScore;
            const score = Math.round((state.evalScore / questions.length) * 100);
            const passed = state.quizPassed;
            const continueLabel = sectionKey === 'c' ? 'Lanjut Kerjakan Evaluasi' : 'Lanjut Belajar';
            const continueMessage = sectionKey === 'c' ? 'Semua materi selesai. Yuk, kerjakan Evaluasi Akhir.' : 'Kamu bisa melanjutkan ke materi berikutnya.';
            content.innerHTML = state.quizSubmitting
                ? '<div class="result-panel"><h3>Memeriksa jawaban…</h3></div>'
                : `<div class="result-panel"><span class="result-mark" aria-hidden="true">${passed ? '✓' : '!'}</span><h3>${passed ? 'Kuis tuntas' : (!state.quizSaved ? 'Nilai belum tersimpan' : 'Ayo coba lagi')}</h3><p>Nilai <strong>${score}</strong></p><p>Jawaban benar: <strong>${state.evalScore}</strong> · Jawaban salah: <strong>${wrongAnswers}</strong></p></div>`;
            navigationHint.textContent = state.quizSubmitting ? 'Nilai sedang diperiksa.' : (passed ? 'Nilai memenuhi batas kelulusan.' : (!state.quizSaved ? 'Nilai belum tersimpan. Kamu tetap bisa mencoba kuis lagi.' : 'Pelajari kembali materi, lalu coba lagi, ya.'));
            nextButton.disabled = state.quizSubmitting;
            nextButton.innerHTML = state.quizSubmitting ? 'Memeriksa…' : (passed ? continueLabel : 'Coba Lagi');
            if (state.quizSubmitting) return;
            document.body.insertAdjacentHTML('beforeend', `<div class="quiz-completion-overlay"><section class="quiz-completion-dialog" role="dialog" aria-modal="true" aria-labelledby="quizCompletionTitle"><div class="completion-check" aria-hidden="true"><span>${passed ? '✓' : '!'}</span></div><h2 id="quizCompletionTitle">${passed ? 'Kuis Tuntas' : (!state.quizSaved ? 'Nilai Belum Tersimpan' : 'Ulangi Kuis')}</h2><div class="completion-score"><p>Nilai <strong>${score}</strong></p><p>Jawaban benar: <strong>${state.evalScore}</strong> · Salah: <strong>${wrongAnswers}</strong></p><div class="completion-message ${passed ? 'is-success' : 'is-encouragement'}">${passed ? continueMessage : (!state.quizSaved ? 'Nilai belum tersimpan. Kamu tetap bisa mencoba kuis lagi.' : 'Pelajari kembali materi, lalu coba lagi, ya.')}</div></div><button class="completion-continue" id="completionContinue" type="button">${passed ? continueLabel : 'Coba Lagi'}</button></section></div>`);
            document.getElementById('completionContinue').addEventListener('click', () => {
                document.querySelector('.quiz-completion-overlay')?.remove();
                if (passed) {
                    window.location.assign(body.dataset.nextSectionUrl);
                    return;
                }
                state.stage = passed ? 'materi' : 'kuis';
                if (!passed) questions = prepareQuestions();
                state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; state.quizPassed = false; state.quizSubmitting = false; state.quizSaved = false;
                render();
            });
            return;
        }
        const item = questions[state.evalIndex];
        title.textContent = 'Periksa Pemahamanmu';
        pageCount.textContent = `${state.evalIndex + 1} dari ${questions.length}`;
        const progress = Math.round(((state.evalIndex + 1) / questions.length) * 100);
        content.innerHTML = `<div class="quiz-layout"><div class="quiz-progress-wrap"><div class="quiz-progress-copy"><strong>Pertanyaan ${state.evalIndex + 1} dari ${questions.length}</strong><span>${progress}%</span></div><div class="quiz-progress-track" role="progressbar" aria-label="Progres kuis" aria-valuemin="0" aria-valuemax="${questions.length}" aria-valuenow="${state.evalIndex + 1}"><span style="width:${progress}%"></span></div></div><p class="activity-description">Pilih jawaban yang paling tepat.</p><h3 class="quiz-question">${item.question}</h3><div class="quiz-options" role="group" aria-label="Pilihan jawaban kuis">${item.options.map((answer, index) => `<button class="quiz-option ${state.evalChecked && answer === item.correct ? 'correct' : ''} ${state.evalChecked && state.evalChoice === answer && answer !== item.correct ? 'wrong' : ''} ${state.evalChecked && state.evalChoice === answer ? 'selected' : ''}" type="button" data-choice-letter="${String.fromCharCode(65 + index)}" data-eval-answer="${answer}" aria-pressed="${state.evalChoice === answer}" ${state.evalChecked ? 'disabled' : ''}>${answer}</button>`).join('')}</div><div class="quiz-feedback ${state.evalChecked ? (state.evalChoice === item.correct ? 'is-correct' : 'is-wrong') : ''}" id="evalFeedback" aria-live="polite">${state.evalChecked ? (state.evalChoice === item.correct ? 'Benar! Bagus sekali.' : `Jawaban yang tepat adalah ${item.correct}.`): 'Pilih satu jawaban untuk melihat hasilnya.'}</div></div>`;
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
        body.dataset.activeStage = state.stage;
        const stageChanged = renderedStage !== null && renderedStage !== state.stage;
        breadcrumbActivity.textContent = stageNames[state.stage].toUpperCase();
        document.querySelectorAll('.activity-link').forEach((link) => link.classList.toggle('active', link.dataset.activity === state.stage));
        document.querySelectorAll('.activity-link').forEach((link) => {
            const locked = stages.indexOf(link.dataset.activity) > unlockedThrough;
            link.disabled = locked;
            link.setAttribute('aria-disabled', String(locked));
            link.title = locked ? 'Selesaikan aktivitas sebelumnya untuk membuka tahap ini.' : '';
        });
        document.querySelectorAll('.activity-step').forEach((step, index) => {
            step.classList.toggle('active', step.dataset.step === state.stage);
            step.classList.toggle('done', stages.indexOf(state.stage) > index || (state.finished && state.quizPassed));
            step.disabled = index > unlockedThrough;
            step.setAttribute('aria-disabled', String(step.disabled));
            step.title = step.disabled ? 'Selesaikan aktivitas sebelumnya untuk membuka tahap ini.' : '';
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
        history.replaceState({}, '', `${basePath}/${sectionKey}/${state.stage}`);
    }

    let advancing = false;
    async function goNext() {
        if (advancing) return;
        advancing = true;
        nextButton.disabled = true;
        try {
        if (state.stage === 'materi') {
            if (!await awardXp('materi')) return;
            state.stage = 'eksplorasi';
        } else if (state.stage === 'eksplorasi') {
            if (sectionKey === 'a' && state.exploredOrganIndexes.size < explorationParts.length) return;
            if (!await awardXp('eksplorasi')) return;
            state.stage = 'rangkuman';
        } else if (state.stage === 'rangkuman') {
            if (!await awardXp('rangkuman')) return;
            state.stage = 'kuis'; state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false;
        }
        else if (state.stage === 'kuis') {
            if (state.finished && state.quizPassed) { window.location.assign(body.dataset.nextSectionUrl); return; }
            else if (state.finished && !state.quizSaved) { state.quizSubmitting = true; state.quizSubmitted = false; submitQuizAttempt(); }
            else if (state.finished) { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; state.quizPassed = false; state.quizSubmitting = false; state.quizSaved = false; }
            else if (state.evalIndex < questions.length - 1) { state.evalIndex += 1; state.evalChoice = null; state.evalChecked = false; }
            else { state.finished = true; state.quizSubmitting = true; submitQuizAttempt(); }
        }
        unlockedThrough = Math.max(unlockedThrough, stages.indexOf(state.stage));
        render();
        } finally {
            advancing = false;
            if (!state.quizSubmitting) nextButton.disabled = state.stage === 'kuis' && !state.finished && !state.evalChecked;
        }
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
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; state.quizPassed = false; state.quizSubmitting = false; state.quizSaved = false; }
        closeDrawer();
        render();
    }));
    document.querySelectorAll('.activity-step').forEach((step) => step.addEventListener('click', () => {
        if (stages.indexOf(step.dataset.step) > unlockedThrough) return;
        state.stage = step.dataset.step;
        if (state.stage === 'kuis') { state.evalIndex = 0; state.evalScore = 0; state.evalChoice = null; state.evalChecked = false; state.finished = false; state.evalAnswers = []; state.quizSubmitted = false; state.quizPassed = false; state.quizSubmitting = false; state.quizSaved = false; }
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

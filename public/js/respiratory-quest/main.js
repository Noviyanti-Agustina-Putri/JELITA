import { InputManager } from './input.js';
import { AssetManager } from './asset-manager.js';
import { SpriteRenderer } from './tile-renderer.js';
import { canStand, createNasalWorld, getDustParticles, hairObservations, nasalObjects } from './world.js';
import { objectives, loadProgress, saveProgress } from './progress.js';
import { applyMission } from './missions.js';
import { respiratoryQuestDesign } from './design-system.js';

const $ = id => document.getElementById(id);
const state = loadProgress();
const world = createNasalWorld();
const spawn = { x: 6 * 16 + 8, y: 29 * 16 + 8 };
const player = { x: state.x, y: state.y, face: 0, moving: false };
if (!canStand(world, player.x, player.y)) Object.assign(player, spawn);
const assets = new AssetManager(document.body.dataset.assetRoot, progress => {
  $('assetProgressWrap').hidden = false;
  $('assetProgress').max = progress.total;
  $('assetProgress').value = progress.loaded;
  $('assetProgressLabel').textContent = progress.label;
});
const canvas = $('gameCanvas'), noseModel = $('noseModel');
let renderer = null, running = false, last = 0, toastTimer, saveTimer = 0, helpAt = 0, assetsLoading = false, assetsFailed = false;
let noseModelReady = false, noseModelLoading = false, allowGameplayWithoutModel = false, defaultModelRadius = 1;
const currentLevel = respiratoryQuestDesign.levels[0];
const guidance = [
  'Gerak ke pintu masuk di sisi kiri lorong, lalu tekan E saat sudah dekat. WASD / panah untuk bergerak.',
  'Tangkap 5 partikel kuning yang bergerak di sepanjang lorong udara. Dekati tiap partikel dan tekan E; hitungannya terlihat di bawah peta.',
  'Temukan 3 titik rambut hidung di bagian depan lorong. Dekati setiap tanda dan tekan E untuk mempelajari fungsinya (0/3).',
  'Cari lapisan lendir di lorong bawah, dekat bagian tengah. Dekati objek lalu tekan E untuk memeriksanya.',
  'Pergi ke rongga hidung di lorong bawah. Tekan E, lalu jawab tantangan tentang urutan penyaringan udara.',
  'Semua objective selesai. Pergi ke pintu bercahaya di ujung kanan dan tekan E untuk membuka jalur ke faring.'
];
const oxyLines = [
  'Pintu masuk ada di sisi kiri. Dekati tanda tujuan lalu tekan E.',
  'Debu bergerak bersama aliran udara. Dekati masing-masing partikel lalu tekan E.',
  'Ada tiga titik rambut di bagian depan lorong. Periksa satu per satu dengan E.',
  'Lapisan lendir ada di bagian tengah lorong bawah. Lendir membantu menangkap benda asing.',
  'Rongga hidung ada lebih jauh di lorong bawah. Di sana ada tantangan kecil untukmu.',
  'Pintu faring berada di ujung kanan. Jalur terbuka setelah tantangan penyaringan benar.'
];
function persist() { state.x = player.x; state.y = player.y; saveProgress(state); $('xpValue').textContent = state.xp; $('dustCount').textContent = state.dust; }
function toast(message) { const el = $('toast'); el.textContent = message; el.classList.add('show'); clearTimeout(toastTimer); toastTimer = setTimeout(() => el.classList.remove('show'), 2500); }
function setModelProgress(percent, label) { $('modelProgressWrap').hidden = false; $('modelProgress').value = percent; $('modelProgressLabel').textContent = label; }
function updateGameEntry() { const ready = Boolean(renderer) && !assetsFailed; $('startGameButton').disabled = !ready; $('continueButton').disabled = !ready; }
function modelFailed(message) { noseModelLoading = false; allowGameplayWithoutModel = true; $('startButton').disabled = false; $('startButton').hidden = false; $('startButton').textContent = 'Coba muat model lagi ↻'; $('modelPlaceholder').hidden = false; $('modelPlaceholder').classList.add('is-error'); $('modelPlaceholder').querySelector('small').textContent = message; $('modelStatus').textContent = 'Model belum dapat dimuat. Kamu masih bisa masuk ke gameplay 2D.'; $('modelProgressWrap').hidden = true; $('startGameButton').hidden = false; $('startGameButton').textContent = state.completed ? 'Lihat hasil Level 1' : state.step ? 'Lanjutkan tanpa model 3D' : 'Masuk gameplay tanpa model 3D'; $('continueButton').hidden = true; updateGameEntry(); }
async function loadNoseModel() {
  if (noseModelReady || noseModelLoading) return;
  noseModelLoading = true; $('startButton').disabled = true; $('modelPlaceholder').classList.remove('is-error'); $('modelPlaceholder').querySelector('small').textContent = 'Model sedang dimuat dari penyimpanan JeLiTa…'; $('modelStatus').textContent = 'Menyiapkan pemuat model 3D…'; setModelProgress(0, 'Menyiapkan model…');
  let timer;
  try { await Promise.race([customElements.whenDefined('model-viewer'), new Promise((_, reject) => { timer = setTimeout(() => reject(new Error('viewer-timeout')), 15000); })]); clearTimeout(timer); if (!customElements.get('model-viewer')) throw new Error('viewer-unavailable'); noseModel.setAttribute('src', document.body.dataset.noseModelUrl); }
  catch { clearTimeout(timer); modelFailed('Pemuat model 3D tidak tersedia. Periksa koneksi, lalu coba lagi.'); }
}
function zoomModel(factor) { if (!noseModelReady) return; const orbit = noseModel.getCameraOrbit(); const radius = Math.min(defaultModelRadius * 2.4, Math.max(defaultModelRadius * .4, orbit.radius * factor)); noseModel.cameraOrbit = `${orbit.theta}rad ${orbit.phi}rad ${radius}m`; }
function resetModelCamera() { if (!noseModelReady) return; noseModel.cameraTarget = 'auto'; noseModel.cameraOrbit = '0deg 75deg auto'; noseModel.fieldOfView = 'auto'; }
function modelLoaded() { noseModelReady = true; noseModelLoading = false; allowGameplayWithoutModel = false; defaultModelRadius = noseModel.getCameraOrbit().radius || 1; $('modelPlaceholder').hidden = true; $('modelProgressWrap').hidden = true; $('modelStatus').textContent = 'Model hidung siap diamati. Geser untuk memutar, cubit atau scroll untuk zoom.'; $('startButton').hidden = true; $('startGameButton').hidden = state.step > 0 && !state.completed; $('startGameButton').textContent = state.completed ? 'Lihat hasil Level 1' : 'Mulai eksplorasi'; $('continueButton').hidden = !(state.step > 0 && !state.completed); $('continueButton').textContent = `Lanjutkan dari misi ${Math.min(state.step + 1, 6)}`; ['zoomInButton', 'zoomOutButton', 'resetCameraButton'].forEach(id => $(id).disabled = false); updateGameEntry(); }
noseModel.addEventListener('progress', event => { const percent = Math.round((event.detail?.totalProgress || 0) * 100); setModelProgress(percent, percent ? `Mengunduh model hidung… ${percent}%` : 'Mengunduh model hidung…'); });
noseModel.addEventListener('load', modelLoaded);
noseModel.addEventListener('error', () => { noseModel.removeAttribute('src'); modelFailed('Model hidung belum berhasil dimuat. Periksa koneksi, lalu coba lagi.'); });
function openModal(html) { $('modalContent').innerHTML = html; $('modalLayer').hidden = false; }
function closeModal() { $('modalLayer').hidden = true; }
function openBook() { const root = document.body.dataset.assetRoot; const art = (root.endsWith('/') ? root : root + '/') + 'assets/respiratory-quest/organs/nose/nasal-cavity.svg'; openModal('<span class="rq-kicker">BUKU KOLEKSI ORGAN · LEVEL 1</span><h2 id="modalTitle">Hidung &amp; rongga hidung</h2><img class="rq-book-organ" src="' + art + '" alt="Potongan samping hidung dan rongga hidung"><div class="rq-fact-grid"><div><b>Letaknya</b><p>Di bagian awal jalur pernapasan, pada wajah.</p></div><div><b>Fungsinya</b><p>Rambut dan lendir membantu menyaring debu. Rongga hidung menghangatkan dan melembapkan udara.</p></div><div><b>Jalur udara</b><p>Hidung → faring → laring → trakea → bronkus → bronkiolus → alveolus.</p></div></div>' + (state.foundOrgan ? '<span class="rq-book-found">✓ Organ sudah masuk koleksimu</span>' : '<span class="rq-book-found locked-book">Temukan rongga hidung untuk mengoleksinya</span>')); }
function pause() { if ($('gameScreen').hidden) return; if (!$('modalLayer').hidden) { closeModal(); return; } openModal('<span class="rq-kicker">PETUALANGAN DIJEDA</span><h2 id="modalTitle">Istirahat sebentar?</h2><p>Progresmu tersimpan otomatis. Tekan lanjut untuk kembali ke rongga hidung.</p><button id="resumeGame" class="rq-primary" type="button">Lanjut bermain →</button>'); $('resumeGame').onclick = closeModal; }
function showComplete() { running = false; $('gameScreen').hidden = true; $('completeScreen').hidden = false; $('completeScreen').classList.add('is-celebrating'); $('completeScreen').querySelector('small').textContent = `Level 2 terbuka (status progres: ${state.unlockedLevel}). Prototype ini berhenti setelah Level 1.`; }
function objectiveTarget(time = performance.now()) {
  if (state.step === 0) return nasalObjects.entrance;
  if (state.step === 1) { const dust = getDustParticles(time, state.collected); return dust.reduce((best, p) => !best || Math.hypot(player.x - p.x, player.y - p.y) < Math.hypot(player.x - best.x, player.y - best.y) ? p : best, null) || nasalObjects.hairs; }
  if (state.step === 2) return hairObservations.find((_, id) => !state.hairsFound.includes(id)) || nasalObjects.mucus;
  if (state.step === 3) return nasalObjects.mucus;
  if (state.step === 4) return nasalObjects.cavity;
  return nasalObjects.choana;
}
function nearbyTargets(time) {
  const targets = [];
  const add = (object, type, id) => targets.push({ ...object, type, id, d: Math.hypot(player.x - object.x, player.y - object.y) });
  if (state.step === 0) add(nasalObjects.entrance, 'entrance');
  if (state.step === 1) getDustParticles(time, state.collected).forEach(p => add({ name: 'partikel debu', ...p }, 'dust', p.id));
  if (state.step === 2) hairObservations.forEach((p, id) => { if (!state.hairsFound.includes(id)) add({ name: 'rambut hidung', ...p }, 'hair', id); });
  if (state.step === 3) add(nasalObjects.mucus, 'mucus');
  if (state.step === 4) add(nasalObjects.cavity, 'cavity');
  if (state.step === 5) add(nasalObjects.choana, 'gate');
  return targets.sort((a, b) => a.d - b.d);
}
function apply(action, id = null, correct = false) {
  const result = applyMission(state, action, id, correct); Object.assign(state, result.state);
  if (result.accepted) { persist(); toast(result.message); }
  else toast(result.message);
  if (result.advanced) { renderObjectives(); $('oxyLine').textContent = oxyLines[Math.min(state.step, 5)]; }
  if (action === 'hair' && result.accepted) {
    const facts = ['Rambut hidung membantu menahan debu berukuran lebih besar.', 'Rambut dan lipatan di bagian depan menjadi penyaring awal udara.', 'Partikel yang tertahan dapat dikeluarkan saat bersin atau membersihkan hidung.'];
    $('oxyLine').textContent = facts[id];
  }
  if (action === 'mucus' && result.accepted) { openModal('<span class="rq-kicker">PENGAMATAN LENDIR</span><h2 id="modalTitle">Lapisan pelindung</h2><p>Lendir melapisi rongga hidung dan membantu menangkap partikel asing, termasuk debu kecil. Rambut getar membantu menggerakkan lendir ke arah tenggorokan.</p><button id="mucusContinue" class="rq-primary" type="button">Lanjutkan misi →</button>'); $('mucusContinue').onclick = closeModal; }
  if (action === 'cavity' && result.accepted) { state.foundOrgan = true; persist(); openModal('<span class="rq-kicker">RONGGA HIDUNG DITEMUKAN</span><h2 id="modalTitle">Tempat udara bersiap</h2><p>Rongga hidung membantu menghangatkan dan melembapkan udara. Sekarang uji pemahamanmu tentang cara rambut dan lendir menyaring partikel.</p><button id="openAirQuiz" class="rq-primary" type="button">Mulai tantangan →</button>'); $('openAirQuiz').onclick = openPuzzle; }
  if (action === 'gate' && result.completedNow) { renderObjectives(); setTimeout(showComplete, 900); }
}
function openPuzzle() {
  openModal('<span class="rq-kicker">TANTANGAN PENYARINGAN</span><h2 id="modalTitle">Bagaimana udara dibersihkan?</h2><p>Pilih urutan yang paling tepat sebelum udara bergerak menuju faring.</p><div class="rq-quiz-options"><button data-answer="wrong" type="button">Udara langsung ke faring tanpa disaring</button><button data-answer="right" type="button">Rambut dan lendir menangkap partikel, lalu udara bergerak ke faring</button><button data-answer="wrong" type="button">Debu ditambahkan ke aliran udara</button></div><p id="quizFeedback" role="status" aria-live="polite"></p>');
  $('modalContent').querySelectorAll('[data-answer]').forEach(button => button.onclick = () => { if (button.dataset.answer === 'right') { closeModal(); apply('quiz', null, true); } else { $('quizFeedback').textContent = 'Belum tepat. Ingat, rambut hidung dan lendir membantu menahan partikel asing.'; $('quizFeedback').className = 'rq-quiz-wrong'; } });
}
function interact() {
  if (!$('modalLayer').hidden) return;
  const time = performance.now(), n = nearbyTargets(time)[0];
  if (!n || n.d > 34) { toast('Dekati tanda tujuan atau objek yang bercahaya, lalu tekan E.'); return; }
  if (n.type === 'entrance') return apply('entrance');
  if (n.type === 'dust') return apply('dust', n.id);
  if (n.type === 'hair') return apply('hair', n.id);
  if (n.type === 'mucus') return apply('mucus');
  if (n.type === 'cavity') return apply('cavity');
  if (n.type === 'gate') return apply('gate');
}
function renderObjectives() {
  const list = $('objectiveList'); list.innerHTML = '';
  objectives.forEach((text, i) => { const li = document.createElement('li'); li.textContent = text; li.className = i < state.step ? 'done' : i === state.step ? 'active' : 'locked'; const mark = document.createElement('span'); mark.textContent = i < state.step ? '✓' : i === state.step ? '◆' : '·'; li.prepend(mark); list.append(li); });
  const progress = state.step === 1 ? state.dust / 5 : state.step === 2 ? state.hairsFound.length / 3 : state.step === 4 ? (state.puzzleSolved ? 1 : 0) : state.step === 3 ? (state.mucusFound ? 1 : 0) : 0;
  $('objectiveProgress').style.width = `${((state.step + progress) / objectives.length) * 100}%`;
  $('objectiveCount').textContent = `${state.step} dari 6 misi selesai`;
  $('taskProgress').textContent = state.step === 1 ? `Partikel debu: ${state.dust}/5` : state.step === 2 ? `Titik rambut ditemukan: ${state.hairsFound.length}/3` : state.step === 4 ? (state.puzzleSolved ? 'Tantangan selesai' : 'Tantangan belum dijawab') : state.step === 5 ? 'Semua objective selesai · cari pintu faring' : state.step >= 6 ? 'Level selesai' : 'Objective berikutnya belum dimulai';
  $('missionGuide').textContent = guidance[Math.min(state.step, 5)]; $('levelStatus').textContent = state.completed ? 'SELESAI' : state.step ? 'BERJALAN' : 'TERSEDIA'; $('organFoundLabel').textContent = state.foundOrgan ? 'Sudah ditemukan ✓' : 'Belum ditemukan';
}
function start() { if (!renderer) { $('assetStatus').textContent = assetsFailed ? 'Gameplay tidak dapat dimulai karena aset gagal dimuat. ' + assets.errors.map(error => `${error.file}: ${error.reason} (${error.url})`).join(' | ') : 'Aset gameplay masih dimuat. Tunggu indikator mencapai 4/4.'; return; } if (!noseModelReady && !allowGameplayWithoutModel) { $('modelStatus').textContent = 'Tunggu model hidung selesai dimuat sebelum memulai.'; return; } $('welcomeScreen').hidden = true; if (state.completed) { showComplete(); return; } $('completeScreen').hidden = true; $('gameScreen').hidden = false; running = true; renderObjectives(); persist(); last = performance.now(); requestAnimationFrame(loop); }
function loop(t) {
  if (!running || !renderer) return;
  const dt = Math.min((t - last) / 1000 || 0, .04); last = t;
  if (!$('modalLayer').hidden) { renderer.draw(player, { ...state, target: objectiveTarget(t) }, t); requestAnimationFrame(loop); return; }
  const axis = input.axis(), speed = 112, oldX = player.x, oldY = player.y;
  if (axis.x || axis.y) player.face = Math.abs(axis.x) > Math.abs(axis.y) ? (axis.x < 0 ? 2 : 3) : (axis.y < 0 ? 1 : 0);
  const nx = player.x + axis.x * speed * dt, ny = player.y + axis.y * speed * dt;
  if (canStand(world, nx, player.y)) player.x = nx; if (canStand(world, player.x, ny)) player.y = ny;
  player.moving = oldX !== player.x || oldY !== player.y;
  const target = objectiveTarget(t); renderer.draw(player, { ...state, target }, t);
  const nearest = nearbyTargets(t)[0]; $('worldHint').innerHTML = nearest && nearest.d < 43 ? `Dekat ${nearest.name}: tekan <kbd>E</kbd>` : 'Ikuti tanda tujuan · WASD / panah bergerak';
  if (t - helpAt > 22000 && t - helpAt < 23000) { $('oxyLine').textContent = oxyLines[Math.min(state.step, 5)]; toast('Petunjuk Oxy: ' + guidance[Math.min(state.step, 5)]); helpAt = t; }
  if (t - saveTimer > 1200) { persist(); saveTimer = t; } requestAnimationFrame(loop);
}
const input = new InputManager(interact, pause);
$('startButton').onclick = loadNoseModel; $('startGameButton').onclick = start; $('continueButton').onclick = start; $('zoomInButton').onclick = () => zoomModel(.82); $('zoomOutButton').onclick = () => zoomModel(1.22); $('resetCameraButton').onclick = resetModelCamera; $('openBook').onclick = openBook; $('inspectOrgan').onclick = openBook; $('pauseButton').onclick = pause; $('closeModal').onclick = closeModal; $('returnMap').onclick = () => { $('completeScreen').hidden = true; $('welcomeScreen').hidden = false; running = false; };
$('modalLayer').addEventListener('click', event => { if (event.target === $('modalLayer')) closeModal(); });
$('.rq-level-head .rq-kicker').textContent = `LEVEL 1 DARI 7 · ${currentLevel.camera.toUpperCase()} EXPLORATION`;
renderObjectives(); persist();
assetsLoading = true;
assets.load().then(() => {
  assetsLoading = false;
  if (assets.errors.length) { assetsFailed = true; $('assetProgressWrap').hidden = true; $('assetStatus').textContent = 'Aset gameplay gagal dimuat: ' + assets.errors.map(error => `${error.file}: ${error.reason} · ${error.url}`).join(' | '); updateGameEntry(); return; }
  try { renderer = new SpriteRenderer(canvas, assets); $('assetProgressWrap').hidden = true; $('assetStatus').textContent = 'Semua aset gameplay siap (4/4): tileset, karakter, Oxy, dan partikel udara.'; updateGameEntry(); }
  catch (error) { assetsFailed = true; $('assetProgressWrap').hidden = true; $('assetStatus').textContent = 'Aset berhasil diunduh tetapi renderer gagal disiapkan: ' + error.message; updateGameEntry(); }
}).catch(error => { assetsLoading = false; assetsFailed = true; $('assetProgressWrap').hidden = true; $('assetStatus').textContent = 'Aset gameplay gagal dimuat: ' + error.message; updateGameEntry(); });

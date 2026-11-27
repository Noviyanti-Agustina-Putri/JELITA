// Pure mission reducer: objective gates and rewards stay deterministic and testable.
export function applyMission(state, action, id = null, correct = false) {
  const next = { ...state, collected: [...state.collected], hairsFound: [...state.hairsFound] };
  let accepted = false, message = '', advanced = false, completedNow = false;
  const advance = () => { next.step += 1; next.xp += 20; advanced = true; };
  if (action === 'entrance' && state.step === 0) { advance(); accepted = true; message = 'Kamu sudah masuk ke rongga hidung!'; }
  else if (action === 'dust' && state.step === 1 && !next.collected.includes(id)) {
    next.collected.push(id); next.dust = next.collected.length; next.xp += 5; accepted = true; message = `Partikel tertangkap (${next.dust}/5).`;
    if (next.dust >= 5) { advance(); message = 'Lima debu tertangkap! Cari tiga titik rambut hidung.'; }
  } else if (action === 'hair' && state.step === 2 && !next.hairsFound.includes(id)) {
    next.hairsFound.push(id); accepted = true; message = `Titik rambut ditemukan (${next.hairsFound.length}/3).`;
    if (next.hairsFound.length >= 3) { advance(); message = 'Tiga titik pengamatan rambut ditemukan!'; }
  } else if (action === 'mucus' && state.step === 3 && !state.mucusFound) {
    next.mucusFound = true; accepted = true; advance(); message = 'Lendir membantu menangkap partikel asing.';
  } else if (action === 'cavity' && state.step === 4 && !state.foundOrgan) {
    next.foundOrgan = true; accepted = true; message = 'Rongga hidung ditemukan. Jawab tantangan penyaringan udara!';
  } else if (action === 'quiz' && state.step === 4) {
    if (correct) { next.puzzleSolved = true; accepted = true; advance(); message = 'Benar! Udara disaring sebelum bergerak ke faring.'; }
    else message = 'Belum tepat. Coba pikirkan urutan penyaringan udara.';
  } else if (action === 'gate' && state.step === 5 && state.puzzleSolved) {
    accepted = true; advance(); next.completed = true; next.unlockedLevel = Math.max(2, Number(state.unlockedLevel) || 1); next.xp += 100; completedNow = true; message = 'Jalur menuju faring terbuka!';
  } else message = 'Selesaikan tujuan aktif terlebih dahulu.';
  return { state: next, accepted, advanced, completedNow, message };
}

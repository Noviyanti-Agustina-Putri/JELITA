(() => {
  'use strict';
  const app = document.getElementById('app');
  const cfg = window.BREATH_LADDER;
  const questions = cfg.questions || {};
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const ladders = { 3: 9, 8: 16, 18: 25, 24: 32, 33: 37 };
  const snakes = { 12: 7, 19: 13, 26: 20, 34: 29, 39: 31 };
  let state = cfg.state;
  let gameId = cfg.gameId;
  let phase = 'INITIALIZING';
  let syncBlocked = false;
  let character = 'oxy';
  let character2 = 'explorer';
  let currentQuestionId = null;
  let currentQuestion = null;
  let answerLocked = false;
  let submitting = false;
  let rolling = false;
  let movingPlayerIndex = null;
  let botTimer = null;
  let botBusy = false;
  let muted = false;
  let musicEnabled = true;
  const backgroundMusic = $('#backgroundMusic');
  let audioContext = null;
  let hintIndex = 0;
  const wait = (ms) => new Promise(resolve => setTimeout(resolve, ms));
  const safe = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
  const me = () => state.players[state.current_player];
  const zoneFor = cell => cell <= 14 ? 'a' : cell <= 27 ? 'b' : 'c';
  const cellPoint = cell => {
    const band = Math.floor((cell - 1) / 8);
    const offset = (cell - 1) % 8;
    return { row: 4 - band, col: band % 2 === 0 ? offset : 7 - offset };
  };

  function playTone(frequency, duration = 0.08, type = 'sine', volume = 0.035) {
    if (muted) return;
    try {
      audioContext ||= new (window.AudioContext || window.webkitAudioContext)();
      if (audioContext.state === 'suspended') audioContext.resume();
      const oscillator = audioContext.createOscillator();
      const gain = audioContext.createGain();
      oscillator.type = type;
      oscillator.frequency.value = frequency;
      gain.gain.setValueAtTime(volume, audioContext.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + duration);
      oscillator.connect(gain).connect(audioContext.destination);
      oscillator.start();
      oscillator.stop(audioContext.currentTime + duration);
    } catch (_) { /* Audio is optional; gameplay stays available. */ }
  }

  function playBackgroundMusic() {
    if (!musicEnabled) return;
    backgroundMusic.volume = 0.32;
    backgroundMusic.play().catch(() => {
      $('#music-toggle').setAttribute('aria-label', 'Musik latar tidak dapat diputar');
    });
  }

  function updateMusicToggle() {
    const button = $('#music-toggle');
    button.textContent = musicEnabled ? 'Musik: aktif' : 'Musik: mati';
    button.setAttribute('aria-pressed', String(musicEnabled));
    button.setAttribute('aria-label', musicEnabled ? 'Matikan musik latar' : 'Nyalakan musik latar');
    if (musicEnabled) playBackgroundMusic();
    else {
      backgroundMusic.pause();
      backgroundMusic.currentTime = 0;
    }
  }

  async function request(url, payload) {
    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
      },
      body: JSON.stringify(payload),
    });
    const data = await response.json().catch(() => ({ message: 'Respons server tidak dapat dibaca.' }));
    if (!response.ok) throw new Error(data.message || 'Permintaan gagal. Coba lagi.');
    return data;
  }

  function questionsForCell(cell) {
    return Object.values(questions).filter(q => q.cell === cell && !q.id.startsWith('F'));
  }

  function cellLabel(cell) {
    const list = questionsForCell(cell);
    if (list.length > 1) return `${list.length} aktivitas`;
    if (list[0]?.picture_activity) return 'Tantangan gambar';
    const types = { choice: 'Pilih jawaban', scenario: 'Pilih tindakan', order: 'Urutkan', match: 'Pasangkan', sort: 'Kelompokkan' };
    return list.length ? (types[list[0].type] || 'Tantangan') : (cell === 1 ? 'Mulai' : cell === 40 ? 'Tantangan akhir' : `Zona ${zoneFor(cell).toUpperCase()}`);
  }

  function renderBoard() {
    const board = $('#board');
    $$('.cell', board).forEach(cell => cell.remove());
    for (let row = 0; row < 5; row++) {
      for (let col = 0; col < 8; col++) {
        let number = 1;
        for (; number <= 40; number++) {
          const point = cellPoint(number);
          if (point.row === row && point.col === col) break;
        }
        const zone = zoneFor(number);
        const type = questionsForCell(number)[0]?.type || '';
        const cell = document.createElement('div');
        cell.className = `cell zone-${zone}${number === 40 ? ' finish' : ''}${questionsForCell(number).length ? ` special activity-${type}` : ''}${ladders[number] ? ' mark-ladder' : ''}${snakes[number] ? ' mark-snake' : ''}`;
        cell.dataset.cell = number;
        cell.setAttribute('aria-label', `Petak ${number}, ${cellLabel(number)}`);
        cell.innerHTML = `<span class="cellnum">${number}</span><span class="activity-mark" aria-hidden="true">${questionsForCell(number).length ? '!' : ''}</span><div class="cellhint">${ladders[number] ? `Tangga ke ${ladders[number]}` : snakes[number] ? `Ular ke ${snakes[number]}` : safe(cellLabel(number))}</div><div class="tokens"></div>`;
        board.append(cell);
      }
    }
    renderTrackOverlay();
    renderTokens();
  }

  function centers() {
    const board = $('#board');
    const bounds = board.getBoundingClientRect();
    const points = {};
    for (let cell = 1; cell <= 40; cell++) {
      const rect = $(`.cell[data-cell="${cell}"]`, board).getBoundingClientRect();
      points[cell] = { x: rect.left - bounds.left + rect.width / 2, y: rect.top - bounds.top + rect.height / 2 };
    }
    return { bounds, points };
  }

  function renderTrackOverlay() {
    const overlay = $('#track-overlay');
    if (!overlay || !$('#game') || $('#game').hidden) return;
    const { bounds, points } = centers();
    if (!bounds.width || !bounds.height) return;
    overlay.replaceChildren();
    const ns = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('viewBox', `0 0 ${bounds.width} ${bounds.height}`);
    svg.setAttribute('width', bounds.width); svg.setAttribute('height', bounds.height);
    svg.innerHTML = '<defs><linearGradient id="wood" x2="1" y2="1"><stop stop-color="#ffe4a3"/><stop offset=".55" stop-color="#bc8041"/><stop offset="1" stop-color="#805027"/></linearGradient><linearGradient id="skin" x2="0" y2="1"><stop stop-color="#b4eca4"/><stop offset=".45" stop-color="#48ab73"/><stop offset="1" stop-color="#26755e"/></linearGradient></defs>';
    const add = (tag, attrs, parent) => { const el = document.createElementNS(ns, tag); Object.entries(attrs).forEach(([key,value]) => el.setAttribute(key,value)); parent.append(el); return el; };
    Object.entries(ladders).forEach(([from,to]) => {
      const a=points[from], b=points[to], dx=b.x-a.x, dy=b.y-a.y, len=Math.hypot(dx,dy), nx=-dy/len, ny=dx/len, w=Math.min(11,bounds.width/75);
      const group=add('g',{'class':'ladder-art','data-from':from},svg);
      add('path',{'class':'route-path',d:`M ${a.x} ${a.y} L ${b.x} ${b.y}`,fill:'none',stroke:'none'},group);
      [-1,1].forEach(side => { const x1=a.x+nx*w*side,y1=a.y+ny*w*side,x2=b.x+nx*w*side,y2=b.y+ny*w*side; add('line',{x1:x1+2,y1:y1+3,x2:x2+2,y2:y2+3,stroke:'#4b392c',opacity:'.3','stroke-width':w*.75,'stroke-linecap':'round'},group); add('line',{x1,y1,x2,y2,stroke:'url(#wood)','stroke-width':w*.7,'stroke-linecap':'round'},group); });
      const steps=Math.max(3,Math.floor(len/22)); for(let i=1;i<steps;i++){const t=i/steps,x=a.x+dx*t,y=a.y+dy*t; add('line',{x1:x-nx*w,y1:y-ny*w,x2:x+nx*w,y2:y+ny*w,stroke:'#855426','stroke-width':w*.4,'stroke-linecap':'round'},group); add('line',{x1:x-nx*w,y1:y-ny*w-1,x2:x+nx*w,y2:y+ny*w-1,stroke:'#f8d58d','stroke-width':w*.14,'stroke-linecap':'round'},group);}
    });
    Object.entries(snakes).forEach(([from,to]) => {
      const a=points[from],b=points[to],dx=b.x-a.x,dy=b.y-a.y,len=Math.hypot(dx,dy),nx=-dy/len,ny=dx/len,bend=Math.min(24,len*.18),w=Math.min(17,bounds.width/48);
      const d=`M ${a.x} ${a.y} C ${a.x+dx*.3+nx*bend} ${a.y+dy*.3+ny*bend}, ${a.x+dx*.7-nx*bend} ${a.y+dy*.7-ny*bend}, ${b.x} ${b.y}`;
      const group=add('g',{'class':'snake-art','data-from':from},svg);
      add('path',{d,fill:'none',stroke:'#234b3c',opacity:'.25','stroke-width':w+5,'stroke-linecap':'round',transform:'translate(2 3)'},group);
      add('path',{d,'class':'route-path',fill:'none',stroke:'url(#skin)','stroke-width':w,'stroke-linecap':'round'},group);
      add('path',{d,fill:'none',stroke:'#d4f4bd',opacity:'.7','stroke-width':w*.15,'stroke-dasharray':'1 10','stroke-linecap':'round'},group);
      add('ellipse',{cx:a.x,cy:a.y,rx:w*.7,ry:w*.55,fill:'url(#skin)',stroke:'#347c5c','stroke-width':'1.5'},group);
      [-1,1].forEach(side=>{add('circle',{cx:a.x+side*w*.3,cy:a.y-w*.14,r:w*.15,fill:'#fff'},group);add('circle',{cx:a.x+side*w*.3,cy:a.y-w*.14,r:w*.065,fill:'#173c34'},group)});
      add('path',{d:`M ${a.x-w*.22} ${a.y+w*.17} Q ${a.x} ${a.y+w*.37} ${a.x+w*.22} ${a.y+w*.17}`,fill:'none',stroke:'#235844','stroke-width':'1.2','stroke-linecap':'round'},group);
    });
    overlay.append(svg);
  }

  function renderTokens() {
    $$('.tokens').forEach(container => container.replaceChildren());
    if (!state) return;
    state.players.forEach((player, index) => {
      const slot = $(`.cell[data-cell="${player.position}"] .tokens`);
      if (!slot) return;
      const pawn = document.createElement('span');
      const active = index === (movingPlayerIndex ?? state.current_player) && state.mode === 'multiplayer';
      pawn.className = `pawn${active ? ' pawn-current' : ''}${state.players.length > 1 ? ` pawn-${index}` : ''}`;
      pawn.setAttribute('aria-label', `${player.name}, petak ${player.position}`);
      pawn.title = `${player.name} - petak ${player.position}`;
      const sprite = document.createElement('img');
      const chosen = player.character || (index === 1 ? character2 : character);
      sprite.src = chosen === 'oxy' ? `${cfg.assetBase}/oxy-adventure.png` : `${cfg.assetBase}/explorer-adventure.png`;
      sprite.alt = '';
      sprite.draggable = false;
      sprite.className = 'pawn-sprite';
      pawn.append(sprite);
      slot.append(pawn);
    });
  }

  function renderState() {
    if (!state) return;
    renderTokens();
    const player = me();
    const botFeedback = state.last_feedback && state.players[state.last_feedback.player_index]?.is_bot;
    const botPlaying = Boolean(player.is_bot || botFeedback || botBusy);
    $('#bot-notice').hidden = !botPlaying;
    if (botPlaying) {
      const bot = state.players.find(person => person.is_bot);
      $('#bot-notice-title').textContent = `Giliran ${bot?.name || 'lawan'}`;
      if (!$('#bot-notice-text').textContent || (!botBusy && !botFeedback)) $('#bot-notice-text').textContent = 'Lawan sedang bermain. Tunggu sebentar, ya.';
    }
    const turn = state.mode === 'multiplayer' ? `Giliran ${player.name}` : `Petualangan ${player.name}`;
    $('#turn-label').textContent = `${turn} - petak ${player.position}`;
    $('#roll').disabled = Boolean(player.is_bot) || botBusy || Boolean(botTimer) || phase !== 'ACTIVE' || Boolean(state.pending || state.last_feedback) || state.status !== 'active' || rolling || submitting || syncBlocked;
    $('#reopen-challenge').hidden = !(state.pending || state.last_feedback) || !$('#challenge').hidden || Boolean(state.last_feedback ? state.players[state.last_feedback.player_index]?.is_bot : player.is_bot);
    $('#reopen-challenge').textContent = state.last_feedback ? 'Lihat Hasil Jawaban' : 'Buka Tantangan';
    $('#reopen-challenge').disabled = submitting || syncBlocked;
    $('#retry-sync').hidden = !syncBlocked;
    $('#player-stats').innerHTML = state.players.map((person, index) => {
      const zones = ['a', 'b', 'c'].map(zone => {
        const values = person.stats.by_zone[zone];
        const completion = values.answered ? Math.round(values.correct / values.answered * 100) : 0;
        return `<div class="zone-progress"><span>Zona ${zone.toUpperCase()} ${values.correct}/${values.answered}</span><i><b style="width:${completion}%"></b></i></div>`;
      }).join('');
      return `<div class="player-line${index === state.current_player ? ' active-player' : ''}"><b>${safe(person.name)}${index === state.current_player ? ' - giliran' : ''}</b><span class="player-place">Petak ${person.position} | Benar ${person.stats.correct} | Salah ${person.stats.wrong}</span>${zones}</div>`;
    }).join('');
    if (state.pending?.kind === 'final') $('#objective-text').textContent = 'Tantangan Akhir: jawab benar minimal 4 dari 5 soal.';
    else if (state.pending) $('#objective-text').textContent = `Selesaikan ${cellLabel(state.pending.cell)} di petak ${state.pending.cell}.`;
    else $('#objective-text').textContent = 'Capai petak 40, lalu jawab Tantangan Akhir.';
    scheduleBot();
  }

  function setStatus(message) { $('#status-text').textContent = String(message).replaceAll('Final Challenge', 'Tantangan Akhir'); }
  async function animateDice(number) {
    const die = $('#dice-face');
    die.classList.remove('rolling', 'dice-stop');
    die.classList.add('rolling');
    die.setAttribute('alt', 'Dadu sedang dilempar');
    $('#dice-result').textContent = 'Dadu berputar...';
    let displayFace = 1;
    const ticks = setInterval(() => {
      displayFace = displayFace % 6 + 1;
      die.src = `${cfg.assetBase}/dice-adventure-${displayFace}.svg`;
      playTone(260 + Math.random() * 160, .035, 'square', .018);
    }, 130);
    await wait(1250);
    clearInterval(ticks);
    die.classList.remove('rolling');
    die.src = `${cfg.assetBase}/dice-adventure-${number}.svg`;
    die.classList.add('dice-stop');
    die.setAttribute('alt', `Dadu menunjukkan angka ${number}`);
    $('#dice-result').textContent = `Hasil lemparan: ${number}`;
    playTone(480 + number * 45, .18, 'triangle', .05);
    await wait(240);
    die.classList.remove('dice-stop');
  }

  async function movePawn(playerIndex, from, to, stepMessage = '') {
    if (from === to) return;
    const step = to > from ? 1 : -1;
    for (let cellNumber = from + step; step > 0 ? cellNumber <= to : cellNumber >= to; cellNumber += step) {
      state.players[playerIndex].position = cellNumber;
      renderTokens();
      const cell = $(`.cell[data-cell="${cellNumber}"]`);
      const pawn = $('.pawn', cell);
      cell?.classList.add('step-highlight');
      pawn?.classList.add('jumping');
      const oldZone = zoneFor(cellNumber - step);
      const newZone = zoneFor(cellNumber);
      if (oldZone !== newZone) {
        const labels = { b: 'Zona B - Kualitas Udara', c: 'Zona C - Kebiasaan Sehat' };
        setStatus(`Memasuki ${labels[newZone] || 'Zona A - Organ Pernapasan'}!`);
      }
      playTone(330 + (cellNumber % 4) * 35, .045, 'triangle', .022);
      await wait(180);
      cell?.classList.remove('step-highlight');
    }
    if (stepMessage) setStatus(stepMessage);
  }

  async function animateTransfer(event, playerIndex) {
    const isLadder = event.type === 'ladder';
    const origin = event.from, destination = event.to;
    const cell = $(`.cell[data-cell="${origin}"]`);
    movingPlayerIndex = playerIndex;
    const routeArt = $(`.${isLadder ? 'ladder-art' : 'snake-art'}[data-from="${origin}"]`);
    routeArt?.classList.add('route-glow');
    cell?.classList.add('route-active');
    $('#board').classList.toggle('climbing', isLadder);
    setStatus(isLadder ? 'Tangga ditemukan! Bidak sedang naik.' : 'Ups, ada ular ramah! Bidak meluncur turun.');
    playTone(isLadder ? 660 : 230, .25, isLadder ? 'sine' : 'triangle', .05);
    await wait(350);
    const pawn = cell?.querySelector('.pawn');
    const path = routeArt?.querySelector('.route-path');
    if (pawn && path && typeof path.getTotalLength === 'function') {
      const board = $('#board');
      const boardRect = board.getBoundingClientRect();
      const pawnRect = pawn.getBoundingClientRect();
      const copy = pawn.cloneNode(true);
      copy.className = 'transfer-pawn';
      copy.style.width = `${pawnRect.width}px`;
      copy.style.height = `${pawnRect.height}px`;
      board.append(copy);
      pawn.style.visibility = 'hidden';
      const length = path.getTotalLength();
      const start = path.getPointAtLength(0);
      const xOffset = pawnRect.left - boardRect.left - start.x;
      const yOffset = pawnRect.top - boardRect.top - start.y;
      const duration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 950;
      await new Promise(resolve => {
        let started;
        function frame(now) {
          started ??= now;
          const t = duration ? Math.min((now - started) / duration, 1) : 1;
          const eased = t * t * (3 - 2 * t);
          const point = path.getPointAtLength(length * eased);
          copy.style.left = `${point.x + xOffset}px`;
          copy.style.top = `${point.y + yOffset}px`;
          if (t < 1) requestAnimationFrame(frame); else resolve();
        }
        requestAnimationFrame(frame);
      });
      copy.remove();
    }
    state.players[playerIndex].position = destination;
    cell?.classList.remove('route-active');
    routeArt?.classList.remove('route-glow');
    $('#board').classList.remove('climbing');
    movingPlayerIndex = null;
    renderState();
    setStatus(event.message || (isLadder ? 'Hore! Kamu naik tangga dan makin dekat ke tujuan.' : 'Kamu bertemu ular. Yuk lanjutkan dari petak ini!'));
  }

  function scheduleBot() {
    if (botTimer || botBusy || rolling || submitting || syncBlocked || phase !== 'ACTIVE' || !state || !$('#setup').hidden) return;
    const feedbackIsBot = state.last_feedback && state.players[state.last_feedback.player_index]?.is_bot;
    if (state.status !== 'active' && !feedbackIsBot) return;
    if (state.last_feedback && !feedbackIsBot) return;
    if (!feedbackIsBot && !me().is_bot) return;
    botTimer = setTimeout(async () => {
      botTimer = null;
      if (botBusy || rolling || submitting || syncBlocked || phase !== 'ACTIVE' || !$('#setup').hidden) return;
      botBusy = true;
      try {
        if (state.last_feedback) {
          const saved = state.last_feedback;
          const response = await request(app.dataset.actionUrl, {game_id:gameId, action:'ack', revision:state.revision ?? 0});
          state = response.state;
          if (state.status === 'completed') { showReport(saved.report); return; }
          if (saved.event && ['snake','ladder'].includes(saved.event.type)) await animateTransfer(saved.event, saved.player_index);
          if (!state.pending && !me().is_bot) setStatus('Giliran lawan selesai. Sekarang giliranmu!');
        } else if (state.pending && me().is_bot) {
          const questionId = state.pending.ids[state.pending.index];
          $('#bot-notice-text').textContent = `Lawan sedang menjawab: ${questions[questionId]?.question || 'tantangan ini'}`;
          setStatus(`${me().name} sedang menjawab tantangan...`);
          await wait(1600);
          const response = await request(app.dataset.actionUrl, {game_id:gameId, action:'bot_answer', revision:state.revision ?? 0});
          state = response.state;
          $('#bot-notice-text').textContent = response.feedback.correct ? 'Lawan menjawab benar.' : 'Jawaban lawan belum tepat.';
          setStatus(`${state.players[response.state.last_feedback.player_index].name} selesai menjawab.`);
          await wait(1400);
        } else if (me().is_bot) {
          $('#bot-notice-text').textContent = 'Lawan sedang melempar dadu dan bergerak.';
          setStatus(`Giliran ${me().name} melempar dadu.`);
          await roll();
        }
      } catch (_) { await syncState(); }
      finally { botBusy = false; renderState(); }
    }, 800);
  }
  async function roll() {
    if (phase !== 'ACTIVE' || !gameId || !state || state.pending || state.last_feedback || rolling || syncBlocked) return;
    rolling = true;
    const playerIndex = state.current_player;
    movingPlayerIndex = playerIndex;
    const rollButton = $('#roll');
    rollButton.disabled = true;
    rollButton.setAttribute('aria-busy', 'true');
    setStatus('Meminta hasil dadu...');
    try {
      // The server chooses the secure random result before its matching die animation starts.
      const response = await request(app.dataset.actionUrl, { game_id: gameId, action: 'roll', revision: state.revision ?? 0 });
      const event = response.event;
      state = response.state;
      await animateDice(event.die);
      if (event.from !== undefined && event.to !== undefined && event.type !== 'overshoot') {
        await movePawn(playerIndex, event.from, event.to);
      }
      renderState();
      if (event.type === 'challenge' || event.type === 'final') {
        setStatus(event.message);
        if (!state.players[playerIndex].is_bot) openChallenge(event.question_id || state.pending.ids[0]);
      } else if (event.type === 'overshoot') {
        setStatus(event.message);
      } else {
        setStatus(event.message || 'Kamu berhenti di petak aman. Giliran berikutnya.');
      }
    } catch (error) {
      await syncState();
    } finally {
      rolling = false;
      movingPlayerIndex = null;
      rollButton.removeAttribute('aria-busy');
      renderState();
    }
  }

  function drawInput(question) {
    const root = $('#challenge-input');
    root.replaceChildren();
    if (question.picture_activity?.image === 'respiratory') {
      const prompt = document.createElement('p');
      prompt.className = 'picture-instruction';
      prompt.textContent = 'Pilih salah satu titik pada gambar, lalu periksa jawabanmu.';
      const figure = document.createElement('div');
      figure.className = 'picture-activity';
      const image = document.createElement('img');
      image.src = cfg.respiratoryImage;
      image.alt = question.picture_activity.alt;
      image.className = 'picture-activity-image';
      figure.append(image);
      question.picture_activity.markers.forEach((marker, index) => {
        const label = document.createElement('label');
        label.className = 'picture-marker';
        label.style.left = `${marker.x}%`;
        label.style.top = `${marker.y}%`;
        label.innerHTML = `<input type="radio" name="picture-answer" value="${index}" aria-label="Titik ${index + 1}, ${safe(marker.description)}"><span aria-hidden="true">${index + 1}</span>`;
        figure.append(label);
      });
      root.append(prompt, figure);
      return;
    }
    if (['choice', 'scenario'].includes(question.type)) {
      const group = document.createElement('div');
      group.className = 'answers';
      question.choices.forEach((choice, index) => group.insertAdjacentHTML('beforeend', `<label class="answer-choice"><input type="radio" name="answer" value="${index}"><span>${safe(choice)}</span></label>`));
      root.append(group);
      return;
    }
    if (question.type === 'order') {
      const list = document.createElement('div');
      list.className = 'order-list';
      [...question.items].sort(() => Math.random() - .5).forEach(item => {
        const row = document.createElement('div');
        row.className = 'order-item';
        row.draggable = true;
        row.dataset.value = item;
        row.innerHTML = `<span class="drag-handle" aria-hidden="true">::</span><span class="order-label">${safe(({faring:"faring (belakang hidung dan mulut)",trakea:"trakea (batang tenggorokan)",bronkus:"bronkus (cabang tenggorokan)",alveolus:"alveolus (kantung udara)"})[item] || item)}</span><span class="order-controls"><button type="button" class="order-up" aria-label="Naikkan urutan">Naik</button><button type="button" class="order-down" aria-label="Turunkan urutan">Turun</button></span>`;
        list.append(row);
      });
      enableSort(list);
      root.append(list);
      return;
    }
    const list = document.createElement('div');
    list.className = 'activity-list';
    (question.keys || question.items || []).forEach(key => {
      const row = document.createElement('div');
      row.className = 'activity-row';
      const labels = question.type === 'sort' ? { polutan: 'Mengotori udara', bersih: 'Udara bersih', mendukung: 'Baik untuk pernapasan', berisiko: 'Kurang baik untuk pernapasan' } : {};
      const placeholder = question.type === 'sort' ? 'Pilih jawaban...' : 'Pilih pasangan...';
      row.innerHTML = `<b>${safe(key)}</b><select data-key="${safe(key)}" aria-label="Jawaban untuk ${safe(key)}"><option value="">${placeholder}</option>${question.options.map(option => `<option value="${safe(option)}">${safe(labels[option] || option)}</option>`).join('')}</select>`;
      list.append(row);
    });
    root.append(list);
  }

  function enableSort(list) {
    let dragged = null;
    list.addEventListener('dragstart', event => { dragged = event.target.closest('.order-item'); dragged?.classList.add('dragging'); });
    list.addEventListener('dragend', () => { dragged?.classList.remove('dragging'); dragged = null; });
    list.addEventListener('dragover', event => {
      event.preventDefault();
      const target = event.target.closest('.order-item');
      if (!target || !dragged || target === dragged) return;
      const rect = target.getBoundingClientRect();
      list.insertBefore(dragged, event.clientY < rect.top + rect.height / 2 ? target : target.nextSibling);
    });
    list.addEventListener('click', event => {
      const row = event.target.closest('.order-item');
      if (!row) return;
      if (event.target.closest('.order-up') && row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
      if (event.target.closest('.order-down') && row.nextElementSibling) list.insertBefore(row.nextElementSibling, row);
    });
  }

  function collectAnswer() {
    if (currentQuestion.picture_activity) {
      const selected = $('input[name="picture-answer"]:checked');
      const marker = selected && currentQuestion.picture_activity.markers[Number(selected.value)];
      return marker ? { value: marker.value } : null;
    }
    if (['choice', 'scenario'].includes(currentQuestion.type)) {
      const selected = $('input[name="answer"]:checked');
      return selected ? { value: currentQuestion.choices[Number(selected.value)] } : null;
    }
    if (currentQuestion.type === 'order') return $$('.order-item', $('#challenge-input')).map(item => item.dataset.value);
    const answer = {};
    let missing = false;
    $$('select[data-key]', $('#challenge-input')).forEach(select => {
      if (!select.value) missing = true;
      answer[select.dataset.key] = select.value;
    });
    return missing ? null : answer;
  }

  function openChallenge(id) {
    currentQuestionId = id;
    currentQuestion = questions[id];
    answerLocked = false;
    hintIndex = 0;
    if (!currentQuestion) { setStatus('Tantangan tidak ditemukan.'); return; }
    $('#challenge').hidden = false;
    $('#feedback').replaceChildren();
    $('#submit-answer').hidden = false;
    $('#submit-answer').disabled = false;
    $('#continue').hidden = true;
    const activityLabel = currentQuestion.picture_activity ? 'TANTANGAN GAMBAR' : ({choice:'PILIH JAWABAN',scenario:'PILIH TINDAKAN',order:'URUTKAN',match:'PASANGKAN',sort:'KELOMPOKKAN'}[currentQuestion.type] || 'TANTANGAN');
    $('#challenge-meta').textContent = `PETAK ${currentQuestion.cell} - ZONA ${currentQuestion.zone.toUpperCase()} - ${activityLabel}`;
    $('#challenge-title').textContent = currentQuestion.cell === 40 ? 'Tantangan Akhir: Penjaga Pernapasan' : `Tantangan petak ${currentQuestion.cell}`;
    $('#challenge-prompt').textContent = currentQuestion.question;
    $('#hint-toggle').hidden = false;
    $('#hint-toggle').textContent = 'Butuh petunjuk?';
    $('#hint-panel').hidden = true;
    $('#hint-back').hidden = true;
    $('#hint-next').hidden = true;
    drawInput(currentQuestion);
  }

  function showHint() {
    const hints = currentQuestion?.hints || [];
    if (!hints.length) {
      $('#hint-text').textContent = 'Baca kembali pertanyaannya dan cari petunjuk dari materi zona ini.';
      $('#hint-next').hidden = true;
    } else {
      $('#hint-text').textContent = hints[hintIndex];
      $('#hint-next').hidden = hintIndex >= hints.length - 1;
    }
    $('#hint-panel').hidden = false;
    $('#hint-toggle').textContent = 'Sembunyikan petunjuk';
    $('#hint-back').hidden = false;
    playTone(520, .09, 'sine', .025);
  }

  function hideHint() {
    $('#hint-panel').hidden = true;
    $('#hint-toggle').textContent = 'Lihat petunjuk';
    $('#hint-back').hidden = true;
  }

  async function acknowledgeFeedback() {
    $('#continue').disabled = true;
    try { const response = await request(app.dataset.actionUrl, { game_id: gameId, action: 'ack', revision: state.revision ?? 0 }); state = response.state; return true; }
    catch (_) { await syncState(); return false; }
    finally { $('#continue').disabled = false; }
  }
  function continueAfterChallenge(feedback, event, playerIndex) {
    $('#continue').onclick = async () => {
      if (!await acknowledgeFeedback()) return;
      $('#challenge').hidden = true;
      if (state.status === 'completed') {
        $('#game').classList.add('victory');
        playTone(740, .35, 'triangle', .05);
        showReport(window.lastBreathLadderReport);
        return;
      }
      if (event && (event.type === 'ladder' || event.type === 'snake')) {
        await animateTransfer(event, playerIndex);
      } else {
        renderState();
        setStatus(feedback.final_complete === false ? feedback.message : (event?.message || 'Tantangan petak selesai. Giliran berganti.'));
      }
    };
    $('#continue').hidden = false;
  }

  $('#submit-answer').addEventListener('click', async () => {
    if (answerLocked || submitting || syncBlocked) return;
    const answer = collectAnswer();
    if (!answer) {
      $('#feedback').innerHTML = '<div class="feedback-box wrong">Lengkapi semua pilihan terlebih dahulu.</div>';
      return;
    }
    answerLocked = true;
    submitting = true;
    $('#submit-answer').disabled = true;
    renderState();
    const playerIndex = state.current_player;
    try {
      const response = await request(app.dataset.actionUrl, { game_id: gameId, action: 'answer', question_id: currentQuestionId, answer, revision: state.revision ?? 0 });
      state = response.state;
      presentFeedback(state.last_feedback);
    } catch (error) {
      await syncState();
    } finally {
      submitting = false;
      renderState();
    }
  });


  function presentFeedback(saved) {
    if (!saved) return;
    openChallenge(saved.question_id);
    answerLocked = true;
    const feedback = saved.feedback || {};
    const isCorrect = feedback.correct;
    window.lastBreathLadderReport = saved.report;
    $('#feedback').innerHTML = `<div class="feedback-box ${isCorrect ? 'correct' : 'wrong'}"><b>${isCorrect ? 'Benar!' : 'Belum tepat.'}</b> ${safe(feedback.explanation)}${feedback.final_complete === false ? `<p>${safe(feedback.message)}</p>` : ''}</div>`;
    $('#submit-answer').hidden = true;
    const next = feedback.next_question_id || state.pending?.ids?.[state.pending.index];
    if (next) {
      $('#continue').textContent = 'Lanjut ke soal berikutnya';
      $('#continue').hidden = false;
      $('#continue').onclick = async () => { if (await acknowledgeFeedback()) openChallenge(next); };
    } else {
      $('#continue').textContent = state.status === 'completed' ? 'Lihat laporan' : 'Lanjutkan permainan';
      continueAfterChallenge(feedback, saved.event, saved.player_index);
    }
    renderState();
  }
  async function syncState() {
    syncBlocked = true; renderState();
    setStatus('Koneksi mengalami gangguan. Kami sedang memeriksa progres permainanmu.');
    try {
      const response = await fetch(app.dataset.stateUrl + '/' + encodeURIComponent(gameId), {headers:{'Accept':'application/json'}, cache:'no-store'});
      if (!response.ok) throw new Error('Tidak dapat memuat progres.');
      const data = await response.json(); state = data.state; syncBlocked = false;
      renderState();
      if (state.last_feedback && !state.players[state.last_feedback.player_index]?.is_bot) presentFeedback(state.last_feedback);
      else if (state.pending && !me().is_bot) openChallenge(state.pending.ids[state.pending.index]);
      else { $('#challenge').hidden = true; setStatus('Progres terbaru berhasil dimuat.'); }
    } catch (_) { setStatus('Progres belum dapat diperiksa. Periksa koneksi lalu coba lagi.'); }
    renderState();
  }
  $('#retry-sync').addEventListener('click', syncState);
  $('#reopen-challenge').addEventListener('click', () => {
    if (submitting || syncBlocked) return;
    if (state.last_feedback && !state.players[state.last_feedback.player_index]?.is_bot) presentFeedback(state.last_feedback);
    else if (state.pending && !me().is_bot) openChallenge(state.pending.ids[state.pending.index]);
    renderState();
  });

  function showBook() {
    const player = me();
    const organs = ['Hidung', 'Faring', 'Laring', 'Trakea', 'Bronkus', 'Bronkiolus', 'Alveolus', 'Jalur udara'];
    $('#book-content').innerHTML = `<p>Catatan untuk pemain yang sedang mendapat giliran:</p>${organs.map(organ => `<div class="player-line"><b>${organ}</b> - ${player.mastered_organs.includes(organ) ? 'Dikuasai' : player.learned_organs.includes(organ) ? 'Dipelajari' : player.found_organs.includes(organ) ? 'Ditemukan' : 'Belum ditemukan'}</div>`).join('')}`;
    $('#book-modal').hidden = false;
  }

  function showReport(report) {
    const players = report?.players || state?.players || []; 
    $('#report-content').innerHTML = players.map((player, index) => {
      const stats = player.stats || {answered:0,correct:0,wrong:0,by_zone:{a:{answered:0,correct:0},b:{answered:0,correct:0},c:{answered:0,correct:0}}};
      stats.by_zone ||= {}; for (const z of ['a','b','c']) stats.by_zone[z] ||= {answered:0,correct:0};
      const accuracy = stats.answered ? Math.round(stats.correct / stats.answered * 100) : 0;
      const revisit = ['a', 'b', 'c'].filter(zone => stats.by_zone[zone].answered && stats.by_zone[zone].correct / stats.by_zone[zone].answered < .6).map(zone => `Zona ${zone.toUpperCase()}`);
      return `<div class="report-player"><h3>${safe(player.name)}${report?.winner === index ? ' - Pemenang' : ''}</h3><p>Posisi: petak ${player.position} - Benar ${stats.correct}/${stats.answered} (${accuracy}%) - Salah ${stats.wrong}</p><p>Zona A ${stats.by_zone.a.correct}/${stats.by_zone.a.answered} - Zona B ${stats.by_zone.b.correct}/${stats.by_zone.b.answered} - Zona C ${stats.by_zone.c.correct}/${stats.by_zone.c.answered}</p><p>Ditemukan: ${safe((player.found_organs || []).join(', ') || 'Belum ada')}<br>Dipahami: ${safe((player.learned_organs || []).join(', ') || 'Belum ada')}<br>Dikuasai: ${safe((player.mastered_organs || []).join(', ') || 'Belum ada')}</p><b>${revisit.length ? 'Topik untuk diulang: ' + revisit.join(', ') : 'Terus berlatih semua zona.'}</b></div>`;
    }).join('') + (report?.status === 'completed' ? '<div class="win-banner">Hebat! Kamu menyelesaikan Tantangan Akhir.</div>' : '<p class="small">Laporan tersimpan otomatis setelah setiap aksi.</p>');
    $('#report-modal').hidden = false;
  }

  async function showHistory() {
    $('#history-modal').hidden = false;
    $('#history-content').textContent = 'Memuat riwayat...';
    try {
      const response = await fetch(app.dataset.historyUrl, {headers:{'Accept':'application/json'},cache:'no-store'});
      if (!response.ok) throw new Error();
      const data = await response.json();
      const root = $('#history-content'); root.replaceChildren();
      if (!data.games.length) { root.textContent = 'Belum ada permainan yang selesai.'; return; }
      data.games.forEach(game => {
        const row = document.createElement('div'); row.className = 'report-player';
        const label = document.createElement('p'); label.textContent = (game.completed_at || 'Tanggal tidak tersedia') + ' - ' + (game.report?.mode === 'multiplayer' ? 'Melawan komputer' : 'Bermain sendiri');
        const button = document.createElement('button'); button.className = 'secondary'; button.textContent = 'Lihat Laporan'; button.disabled = !game.report;
        button.addEventListener('click', () => { $('#history-modal').hidden = true; showReport(game.report); });
        row.append(label, button); root.append(row);
      });
    } catch (_) { $('#history-content').textContent = 'Riwayat belum dapat dimuat. Coba lagi.'; }
  }
  $('#history-setup').addEventListener('click', showHistory);
  $('#history-game').addEventListener('click', showHistory);

  $('#mode').addEventListener('change', event => {
    const multiplayer = event.target.value === 'multiplayer';
    $('#partner-wrap').hidden = !multiplayer;
    $('#partner-character').hidden = !multiplayer;
  });
  $$('.character[data-char]').forEach(button => button.addEventListener('click', () => {
    $$('.character[data-char]').forEach(item => item.classList.remove('selected'));
    button.classList.add('selected');
    character = button.dataset.char;
  }));
  $$('.character[data-char2]').forEach(button => button.addEventListener('click', () => {
    $$('.character[data-char2]').forEach(item => item.classList.remove('selected'));
    button.classList.add('selected');
    character2 = button.dataset.char2;
  }));
  $('#start').addEventListener('click', async () => {
    const mode = $('#mode').value;
    const partner = $('#partner').value.trim();
    if (mode === 'multiplayer' && !partner) { $('#partner').focus(); return; }
    if (gameId && !window.confirm('Progres permainan aktif akan dihapus. Mulai dengan pengaturan ini?')) return;
    playBackgroundMusic();
    $('#start').disabled = true;
    try {
      const response = await request(app.dataset.startUrl, { mode, partner_name: partner || null, characters: [character, character2], replace_game_id: gameId || null });
      state = response.state;
      gameId = response.game_id;
      phase = 'ACTIVE';
      $('#setup').hidden = true;
      $('#game').hidden = false;
      renderBoard();
      renderState();
      setStatus('Petualangan dimulai! Lempar dadu untuk bergerak.');
    } catch (error) { alert(error.message); }
    finally { $('#start').disabled = false; }
  });
  $('#configure').addEventListener('click', () => {
    if (rolling || submitting || syncBlocked) return;
    $('#game').hidden = true;
    $('#setup').hidden = false;
    $('#setup-cancel').hidden = false;
  });
  $('#setup-cancel').addEventListener('click', () => {
    $('#setup').hidden = true;
    if (phase === 'AWAITING_PLAYER_CHOICE') { $('#resume-choice').hidden = false; return; }
    $('#game').hidden = false;
    renderBoard();
    renderState();
  });
  $('#roll').addEventListener('click', () => { playBackgroundMusic(); roll(); });
  $('#book').addEventListener('click', showBook);
  $('#report-button').addEventListener('click', () => showReport(null));
  $('#help').addEventListener('click', () => { $('#help-modal').hidden = false; });
  $('#mute').addEventListener('click', () => {
    muted = !muted;
    $('#mute').textContent = muted ? 'Efek suara: mati' : 'Efek suara: aktif';
    $('#mute').setAttribute('aria-pressed', String(muted));
    $('#mute').setAttribute('aria-label', muted ? 'Nyalakan efek suara' : 'Matikan efek suara');
    if (!muted) playTone(520, .08);
  });
  $('#music-toggle').addEventListener('click', () => {
    musicEnabled = !musicEnabled;
    updateMusicToggle();
  });
  $('#hint-toggle').addEventListener('click', () => $('#hint-panel').hidden ? showHint() : hideHint());
  $('#hint-back').addEventListener('click', hideHint);
  $('#hint-next').addEventListener('click', () => {
    const hints = currentQuestion?.hints || [];
    if (hintIndex < hints.length - 1) hintIndex++;
    showHint();
  });
  $$('[data-close]').forEach(button => button.addEventListener('click', () => { document.getElementById(button.dataset.close).hidden = true; if (state && phase === 'ACTIVE') renderState(); }));
  $$('.veil').forEach(veil => veil.addEventListener('click', event => { if (event.target === veil && !['resume-choice', 'restart-confirm'].includes(veil.id)) { veil.hidden = true; if (state && phase === 'ACTIVE') renderState(); } }));

  function activateGame() {
    phase = 'ACTIVE';
    $('#setup').hidden = true;
    $('#game').hidden = false;
    renderBoard();
    renderState();
    setStatus('Petualangan siap dilanjutkan.');
    if (state.last_feedback && !state.players[state.last_feedback.player_index]?.is_bot) { presentFeedback(state.last_feedback); } else if (state.pending && !me().is_bot) {
      const questionId = state.pending.ids[state.pending.index];
      if (questionId) openChallenge(questionId);
    }
  }
  async function newGame(replaceId = null) {
    const players = state?.players || [];
    const response = await request(app.dataset.startUrl, {
      mode: state?.mode || 'solo',
      partner_name: players[1]?.name || null,
      characters: [players[0]?.character || 'oxy', players[1]?.character || 'explorer'],
      replace_game_id: replaceId,
    });
    state = response.state;
    gameId = response.game_id;
    $('#restart-confirm').hidden = true;
    activateGame();
  }
  $('#resume-game').addEventListener('click', () => {
    $('#resume-choice').hidden = true;
    playBackgroundMusic();
    activateGame();
  });
  $('#resume-configure').addEventListener('click', () => { $('#resume-choice').hidden = true; $('#setup').hidden = false; $('#setup-cancel').hidden = false; });
  $('#restart-choice').addEventListener('click', () => {
    $('#resume-choice').hidden = true;
    $('#restart-error').textContent = '';
    $('#restart-confirm').hidden = false;
    $('#restart-cancel').focus();
  });
  $('#restart-cancel').addEventListener('click', () => {
    $('#restart-confirm').hidden = true;
    $('#resume-choice').hidden = false;
    $('#restart-choice').focus();
  });
  $('#restart-confirm-button').addEventListener('click', async event => {
    event.currentTarget.disabled = true;
    try { playBackgroundMusic(); await newGame(gameId); }
    catch (error) { $('#restart-error').textContent = error.message; }
    finally { event.currentTarget.disabled = false; }
  });
  let previousFocus = null;
  const modalObserver = new MutationObserver(() => {
    const open = $$('.veil').find(item => !item.hidden);
    if (open) {
      if (!previousFocus) previousFocus = document.activeElement;
      if (!open.contains(document.activeElement)) $('button:not([disabled]), a[href], input:not([disabled]), select:not([disabled])', open)?.focus();
    } else if (previousFocus) { if (previousFocus.isConnected && !previousFocus.closest('[hidden]')) previousFocus.focus(); previousFocus = null; }
  });
  $$('.veil').forEach(item => modalObserver.observe(item, {attributes:true,attributeFilter:['hidden']}));
  document.addEventListener('keydown', event => {
    const open = $$('.veil').find(item => !item.hidden); if (!open) return;
    if (event.key === 'Escape') { event.preventDefault(); const close = $('[data-close]', open); if (close) close.click(); return; }
    if (event.key !== 'Tab') return;
    const controls = $$('button:not([disabled]):not([hidden]),a[href],input:not([disabled]),select:not([disabled])',open).filter(item=>!item.closest('[hidden]'));
    if (!controls.length) { event.preventDefault(); return; }
    const first=controls[0], last=controls[controls.length-1];
    if (event.shiftKey && (document.activeElement===first || !open.contains(document.activeElement))) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && (document.activeElement===last || !open.contains(document.activeElement))) { event.preventDefault(); first.focus(); }
  });

  const hasSavedProgress = game => Boolean(game.pending || game.last_feedback || Number(game.moves) > 0 || (game.history || []).length || game.players.some(player => Number(player.position) > 1 || Number(player.stats?.answered) > 0));
  if (state && state.status === 'active' && Array.isArray(state.players) && state.players.length && hasSavedProgress(state)) {
    phase = 'AWAITING_PLAYER_CHOICE';
    const labels = { a: 'Organ & jalur udara', b: 'Kualitas udara', c: 'Kebiasaan sehat' };
    const multiplayer = state.mode === 'multiplayer';
    $('#resume-summary').innerHTML = `<div class="resume-mode">${multiplayer ? `Melawan komputer · ${state.players.length} pemain <span>Giliran ${safe(me().name)}</span>` : 'Bermain sendiri'}</div>` + state.players.map(player => {
      const zone = zoneFor(player.position);
      const progress = Math.round((player.position - 1) / 39 * 100);
      return `<div class="resume-player"><div class="resume-player-head"><b>${safe(player.name)}</b><strong>Petak ${player.position} <span>/ 40</span></strong></div><div class="resume-player-detail">Zona ${zone.toUpperCase()} · ${labels[zone]} <span>Benar ${player.stats.correct} · Salah ${player.stats.wrong}</span></div><div class="resume-progress" role="progressbar" aria-label="Progres papan ${safe(player.name)}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="${progress}"><span style="width:${progress}%"></span></div><div class="resume-progress-label">Progres papan <b>${progress}%</b></div></div>`;
    }).join('');
    $('#resume-choice').hidden = false;
    $('#resume-game').focus();
  } else if (state?.status === 'active' && Array.isArray(state.players) && state.players.length) {
    activateGame();
  } else if (state?.status === 'completed' && state.last_feedback) {
    activateGame();
  } else {
    state = null; gameId = null; $('#setup').hidden = false;
  }
  if ('ResizeObserver' in window) new ResizeObserver(() => renderTrackOverlay()).observe($('#board'));
  else window.addEventListener('resize', renderTrackOverlay);
  window.BreathLadderBoard = { cellPoint };
})();

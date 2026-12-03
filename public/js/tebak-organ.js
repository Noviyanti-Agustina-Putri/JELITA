(() => {
  'use strict';
  const app=document.getElementById('app'), $=id=>document.getElementById(id), csrf=document.querySelector('meta[name="csrf-token"]').content;
  let state=null, queue=Promise.resolve(), saveTimer=null, busy=false, musicEnabled=true;
  const backgroundMusic=$('background-music'), musicToggle=$('music-toggle');
  function playBackgroundMusic(){if(!musicEnabled)return;backgroundMusic.volume=.3;backgroundMusic.play().catch(()=>musicToggle.setAttribute('aria-label','Musik latar tidak dapat diputar'));}
  function stopBackgroundMusic(){backgroundMusic.pause();}
  function syncMusicToggle(){musicToggle.textContent=musicEnabled?'♫ Musik':'♪̸ Musik';musicToggle.setAttribute('aria-pressed',String(musicEnabled));musicToggle.setAttribute('aria-label',musicEnabled?'Matikan musik latar':'Nyalakan musik latar');}
  const escape=value=>String(value ?? '').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const show=id=>['intro','resume','game','summary'].forEach(name=>$(name).hidden=name!==id);
  async function call(url,body){
    const controller=new AbortController();
    const timeout=setTimeout(()=>controller.abort(),10000);
    try {
      const response=await fetch(url,{method:body?'POST':'GET',headers:{'Accept':'application/json',...(body?{'Content-Type':'application/json','X-CSRF-TOKEN':csrf}:{})},...(body?{body:JSON.stringify(body)}:{}),signal:controller.signal});
      const data=await response.json().catch(()=>({}));
      if(!response.ok) throw new Error(data.message||'Tidak dapat menyimpan. Periksa koneksi dan coba lagi.');
      return data;
    } catch(error) {
      if(error.name==='AbortError') throw new Error('Penyimpanan terlalu lama. Periksa koneksi dan coba lagi.');
      throw error;
    } finally { clearTimeout(timeout); }
  }
  function updateCheck(){const inputs=[...document.querySelectorAll('.letter-input')]; $('check').disabled=busy || !state || state.solved || inputs.length===0 || inputs.some(input=>!input.value);}
  function entries(){const result={}; document.querySelectorAll('.letter-input').forEach(input=>{result[input.dataset.index]=input.value;});return result;}
  function enqueueSave(){if(!state || state.completed || state.solved) return; const payload={action:'save',question_id:state.id,entries:entries()}; $('save-status').textContent='Menyimpan...'; queue=queue.catch(()=>{}).then(()=>call(app.dataset.action,payload)).then(()=>{$('save-status').textContent='Tersimpan.';updateCheck();}).catch(error=>{$('save-status').textContent=error.message;updateCheck();throw error;});}
  function scheduleSave(){clearTimeout(saveTimer);saveTimer=setTimeout(()=>{saveTimer=null;enqueueSave(); queue.catch(()=>{});},250);}
  async function flush(){clearTimeout(saveTimer);saveTimer=null;enqueueSave();await queue;}
  function render(data, focus=true){state=data; $('feedback').className='feedback'; $('feedback').textContent=''; $('save-status').textContent='';
    if(data.completed){stopBackgroundMusic();show('summary');$('summary-list').innerHTML=data.summary.map(item=>`<div class="summary-item"><strong>${escape(item.answer)}</strong><p>${escape(item.explanation)}</p></div>`).join('');return;}
    show('game');$('progress').textContent=`Soal ${data.index+1} dari ${data.total}`; $('progress-segments').innerHTML=Array.from({length:data.total},(_,i)=>`<span class="${i<data.index || (i===data.index && data.solved) ? 'done' : ''}" aria-hidden="true"></span>`).join(''); const viewer=$('organ-model'); const isBronkus=data.id==='bronkus'; viewer.hidden=isBronkus; $('organ-image').hidden=!isBronkus; if(!isBronkus) viewer.src=data.model; $('organ-marker').hidden=true; $('model-help').textContent=isBronkus ? 'Tebak bagian yang berwarna kuning.' : 'Geser untuk memutar gambar'; $('model-error').hidden=true;
    $('letters').innerHTML=data.slots.map((slot,index)=>slot.kind==='separator'?`<span class="letter separator" aria-label="tanda pemisah">${escape(slot.value)}</span>`:slot.kind==='clue'?`<span class="letter clue" aria-label="Huruf petunjuk ${escape(slot.value)}">${escape(slot.value)}</span>`:`<input class="letter letter-input" data-index="${index}" value="${escape(slot.value)}" maxlength="1" inputmode="text" autocomplete="off" autocapitalize="characters" aria-label="Huruf ke ${index+1}" ${data.solved?'disabled':''}>`).join('');
    $('hints').innerHTML=data.hints.map(hint=>`<p>${escape(hint)}</p>`).join('');$('hint').hidden=data.solved;$('clear').hidden=data.solved;$('hint').disabled=data.hint_level>=2;$('check').hidden=data.solved;$('next').hidden=!data.solved; $('letters').classList.toggle('solved',data.solved); updateCheck();
    if(data.solved){$('feedback').className='feedback good';$('feedback').innerHTML=`<strong>✓ &nbsp; Hebat! Jawabanmu benar!</strong><br>${escape(data.answer)}<br><b>Tahukah Kamu?</b> ${escape(data.explanation)}`;}
    else if(focus) document.querySelector('.letter-input:not(:disabled)')?.focus();
  }
  async function start(){if(busy)return;playBackgroundMusic();busy=true;try{await queue;const data=await call(app.dataset.start,{});queue=Promise.resolve();render(data);}catch(error){alert(error.message);}finally{busy=false;updateCheck();}}
  $('start').onclick=start;$('resume-button').onclick=async()=>{playBackgroundMusic();try{render(await call(app.dataset.state));}catch(error){alert(error.message);}};
  const restart=()=>{if(window.confirm('Mulai dari awal? Kemajuan permainan ini akan dihapus.'))start();}; $('restart').onclick=restart;$('play-again').onclick=restart;
  $('letters').addEventListener('input',event=>{const input=event.target;if(!input.matches('.letter-input'))return;input.value=input.value.toUpperCase().replace(/[^A-Z]/g,'').slice(-1);scheduleSave();updateCheck();if(input.value){const all=[...document.querySelectorAll('.letter-input:not(:disabled)')];all[all.indexOf(input)+1]?.focus();}});
  $('letters').addEventListener('keydown',event=>{const input=event.target;if(!input.matches('.letter-input'))return;const all=[...document.querySelectorAll('.letter-input:not(:disabled)')],index=all.indexOf(input);if(event.key==='ArrowLeft'||(event.key==='Backspace'&&!input.value)){event.preventDefault();all[index-1]?.focus();}else if(event.key==='ArrowRight'){event.preventDefault();all[index+1]?.focus();}});
  $('answer-form').addEventListener('submit',async event=>{event.preventDefault();if(busy||!state||state.solved)return;const inputs=[...document.querySelectorAll('.letter-input')];if(inputs.some(input=>!input.value)){ $('feedback').className='feedback bad';$('feedback').textContent='Isi semua kotak kosong terlebih dahulu.';inputs.find(input=>!input.value)?.focus();return;}busy=true;$('check').disabled=true;try{await flush();const result=await call(app.dataset.action,{action:'check',question_id:state.id,entries:entries()});render(result,false);if(!result.solved){$('feedback').className='feedback bad';$('feedback').textContent='Belum tepat. Coba periksa kembali hurufnya!';}}catch(error){$('feedback').className='feedback bad';$('feedback').textContent=error.message;queue=Promise.resolve();}finally{busy=false;updateCheck();}});
  $('clear').onclick=()=>{if(busy || !state || state.solved)return;document.querySelectorAll('.letter-input').forEach(input=>input.value='');$('feedback').textContent='';$('feedback').className='feedback';updateCheck();scheduleSave();document.querySelector('.letter-input')?.focus();};
  $('hint').onclick=async()=>{if(busy)return;busy=true;try{await flush();render(await call(app.dataset.action,{action:'hint',question_id:state.id}),false);}catch(error){$('save-status').textContent=error.message;queue=Promise.resolve();}finally{busy=false;updateCheck();}};
  $('next').onclick=async()=>{if(busy)return;busy=true;try{render(await call(app.dataset.action,{action:'next',question_id:state.id}));}catch(error){$('save-status').textContent=error.message;}finally{busy=false;updateCheck();}};
  $('organ-model').addEventListener('error',()=>$('model-error').hidden=false);
  musicToggle.addEventListener('click',()=>{musicEnabled=!musicEnabled;syncMusicToggle();if(musicEnabled&&state&&!state.completed)playBackgroundMusic();else stopBackgroundMusic();});
  window.addEventListener('pagehide',stopBackgroundMusic);
  syncMusicToggle();
  show(app.dataset.saved==='1'?'resume':'intro');
})();

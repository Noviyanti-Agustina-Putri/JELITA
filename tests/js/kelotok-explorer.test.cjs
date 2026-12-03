const test = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');

test('Body Explorer keeps continuation available after the particle animation', () => {
  const els = new Map(); let callback; let completed = 0;
  function element(id) {
    if (!els.has(id)) els.set(id, { hidden:false, textContent:'', innerHTML:'', style:{}, dataset:{}, classList:{toggle(){}}, setAttribute(){}, addEventListener(){}, getTotalLength(){return 100}, getPointAtLength(n){return {x:n,y:n}} });
    return els.get(id);
  }
  const ctx = {document:{getElementById:element}, window:{}, requestAnimationFrame(fn){callback=fn; return 1}, cancelAnimationFrame(){}, Math};
  vm.runInNewContext(fs.readFileSync('public/js/kelotok-explorer.js','utf8'),ctx);
  ctx.window.KelotokExplorer.open(()=>completed++);
  element('air-play').onclick(); callback(100); callback(15000);
  assert.equal(element('air-next').hidden,false);
  element('air-next').onclick();
  assert.equal(element('air-steps').hidden,true);
  for (const organ of ['Hidung','Faring','Laring','Trakea','Bronkus','Bronkiolus','Alveolus']) element('air-choices').onclick({target:{closest(){return {disabled:false,dataset:{organ}}}}});
  element('air-check').onclick();
  element('air-play').onclick(); callback(20000); callback(35000);
  assert.equal(element('air-next').hidden,false);
  element('air-next').onclick();
  assert.equal(completed,1);
  assert.equal(element('anatomy').hidden,true);
});

test('Body Explorer restores a partially assembled organ sequence', () => {
  const els=new Map(); let callback; let writes=0;
  function element(id){if(!els.has(id))els.set(id,{hidden:false,textContent:'',innerHTML:'',style:{},dataset:{},classList:{toggle(){}},setAttribute(){},addEventListener(){},getTotalLength(){return 100},getPointAtLength(n){return {x:n,y:n}}});return els.get(id)}
  const ctx={document:{getElementById:element},window:{},requestAnimationFrame(fn){callback=fn;return 1},cancelAnimationFrame(){},Math};
  vm.runInNewContext(fs.readFileSync('public/js/kelotok-explorer.js','utf8'),ctx);
  const snapshot={phase:'challenge',time:14000,selection:['Hidung','Faring'],order:['Bronkus','Hidung','Faring','Laring','Trakea','Bronkiolus','Alveolus']};
  ctx.window.KelotokExplorer.open(()=>{},snapshot,()=>writes++);
  assert.equal(element('air-challenge').hidden,false);
  assert.match(element('air-slots').innerHTML,/Hidung/);
  assert.match(element('air-slots').innerHTML,/Faring/);
  element('air-choices').onclick({target:{closest(){return {disabled:false,dataset:{organ:'Laring'}}}}});
  assert.equal(ctx.window.KelotokExplorer.snapshot().selection.length,3);
  assert.equal(writes,1);
});

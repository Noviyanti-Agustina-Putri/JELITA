const test = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');

function initialize(state) {
  const elements = new Map();
  function element(id) {
    if (!elements.has(id)) elements.set(id, {
      id, hidden: true, disabled: false, dataset: {}, style: {}, classList: { add(){}, remove(){}, toggle(){} },
      addEventListener(){}, focus(){}, setAttribute(){}, append(){}, replaceChildren(){}, remove(){},
      getBoundingClientRect(){ return {width:0,height:0,left:0,top:0}; },
      querySelector(){ return element('child'); }, querySelectorAll(){ return []; },
    });
    return elements.get(id);
  }
  const close = element('close'); close.dataset.close = 'challenge';
  const veil = element('veil');
  const document = {
    getElementById: element,
    querySelector(selector){ return element(selector); },
    querySelectorAll(selector){ if (selector === '[data-close]') return [close]; if (selector === '.veil') return [veil]; return []; },
    createElement(){ return element('created'); },
    addEventListener(){}, activeElement: element('body'),
  };
  const window = { BREATH_LADDER: { state, gameId: state ? 12 : null, questions: {}, assetBase: '/assets' }, addEventListener(){} };
  const sandbox = { document, window, MutationObserver: class { observe(){} }, setTimeout, clearTimeout, console };
  vm.runInNewContext(fs.readFileSync('public/js/breath-ladder.js','utf8'), sandbox);
  return { elements, element };
}

test('initialization shows setup when no game is saved', () => {
  const { element } = initialize(null);
  assert.equal(element('#setup').hidden, false);
});

test('initialization offers a choice when an active game is saved', () => {
  const { element } = initialize({status:'active',mode:'solo',current_player:0,players:[{name:'Dika',position:11,stats:{correct:2,wrong:1}}]});
  assert.equal(element('#resume-choice').hidden, false);
  assert.match(element('#resume-summary').innerHTML, /Dika/);
});

test('an untouched saved session starts without a resume dialog', () => {
  const stats = {answered:0,correct:0,wrong:0,by_zone:{a:{answered:0,correct:0},b:{answered:0,correct:0},c:{answered:0,correct:0}}};
  const { element } = initialize({status:'active',mode:'solo',current_player:0,moves:0,history:[],pending:null,players:[{name:'Dika',position:1,stats}]});
  assert.equal(element('#resume-choice').hidden, true);
  assert.equal(element('#game').hidden, false);
});

test('a previous move is progress even when a player is back at the starting cell', () => {
  const { element } = initialize({status:'active',mode:'solo',current_player:0,moves:1,players:[{name:'Dika',position:1,stats:{answered:0,correct:0,wrong:0}}]});
  assert.equal(element('#resume-choice').hidden, false);
});

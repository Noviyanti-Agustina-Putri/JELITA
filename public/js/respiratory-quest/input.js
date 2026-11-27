export class InputManager {
  constructor(onInteract, onPause) {
    this.keys = new Set(); this.touch = new Set(); this.onInteract = onInteract; this.onPause = onPause;
    window.addEventListener('keydown', e => { const k=e.key.toLowerCase(); if(['arrowup','arrowdown','arrowleft','arrowright',' ','w','a','s','d','e','escape'].includes(k)) e.preventDefault(); if(!this.keys.has(k)&&k==='e')this.onInteract(); if(!this.keys.has(k)&&k==='escape')this.onPause(); this.keys.add(k); });
    window.addEventListener('keyup', e=>this.keys.delete(e.key.toLowerCase())); window.addEventListener('blur',()=>{this.keys.clear();this.touch.clear()});
    document.querySelectorAll('[data-move]').forEach(b=>{const d=b.dataset.move,down=e=>{e.preventDefault();this.touch.add(d);b.classList.add('pressed')},up=e=>{e.preventDefault();this.touch.delete(d);b.classList.remove('pressed')};b.addEventListener('pointerdown',down);['pointerup','pointercancel','pointerleave'].forEach(t=>b.addEventListener(t,up))});
    document.querySelector('[data-action="interact"]').addEventListener('pointerdown',e=>{e.preventDefault();this.onInteract()});
  }
  axis(){const u=this.keys.has('w')||this.keys.has('arrowup')||this.touch.has('up'),d=this.keys.has('s')||this.keys.has('arrowdown')||this.touch.has('down'),l=this.keys.has('a')||this.keys.has('arrowleft')||this.touch.has('left'),r=this.keys.has('d')||this.keys.has('arrowright')||this.touch.has('right');let x=Number(r)-Number(l),y=Number(d)-Number(u),m=Math.hypot(x,y)||1;return{x:x/m,y:y/m}}
}

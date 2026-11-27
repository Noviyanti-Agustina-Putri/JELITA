const W=960,H=640;
const dustSpots=[{x:220,y:455},{x:318,y:405},{x:510,y:472},{x:585,y:418},{x:690,y:463},{x:770,y:405},{x:835,y:460}];
export class SpriteRenderer{
 constructor(canvas){this.c=canvas.getContext('2d');this.time=0}
 draw(p,s){const c=this.c;this.time+=.016;const cx=Math.max(0,Math.min(W-640,p.x-320)),cy=Math.max(0,Math.min(H-400,p.y-200));c.clearRect(0,0,640,400);c.save();c.translate(-cx,-cy);
 c.fillStyle='#742d4b';c.fillRect(0,0,W,H);
 c.fillStyle='#d66d7d';c.strokeStyle='#34466d';c.lineWidth=8;
 c.beginPath();c.moveTo(32,154);c.quadraticCurveTo(70,54,190,58);c.lineTo(825,58);c.quadraticCurveTo(930,63,940,150);c.lineTo(940,272);c.quadraticCurveTo(920,300,890,306);c.lineTo(70,306);c.quadraticCurveTo(25,277,32,218);c.closePath();c.fill();c.stroke();
 c.beginPath();c.moveTo(32,422);c.quadraticCurveTo(50,338,160,336);c.lineTo(875,336);c.quadraticCurveTo(933,348,940,410);c.lineTo(940,487);c.quadraticCurveTo(920,550,835,568);c.lineTo(160,568);c.quadraticCurveTo(51,562,32,494);c.closePath();c.fill();c.stroke();
 c.fillStyle='#fff0e8';c.strokeStyle='#e77b87';c.lineWidth=5;
 c.beginPath();c.moveTo(38,167);c.quadraticCurveTo(74,83,192,84);c.lineTo(824,84);c.quadraticCurveTo(898,88,913,158);c.lineTo(913,248);c.quadraticCurveTo(889,279,840,281);c.lineTo(112,281);c.quadraticCurveTo(56,269,38,226);c.closePath();c.fill();c.stroke();
 c.beginPath();c.moveTo(38,431);c.quadraticCurveTo(64,367,161,364);c.lineTo(842,364);c.quadraticCurveTo(902,366,914,419);c.lineTo(914,473);c.quadraticCurveTo(895,529,822,539);c.lineTo(172,539);c.quadraticCurveTo(71,533,38,478);c.closePath();c.fill();c.stroke();
 c.fillStyle='#f5a9c8';c.fillRect(42,303,864,30);c.fillStyle='#b95068';c.fillRect(42,311,864,8);c.fillStyle='#ffd875';c.fillRect(906,188,20,45);c.fillRect(906,431,20,45);
 this.concha(c,205,103,1);this.concha(c,375,105,1);this.concha(c,550,105,1);this.concha(c,245,510,-1);this.concha(c,425,510,-1);this.concha(c,615,510,-1);this.concha(c,790,510,-1);
 c.fillStyle='#e59aa3';c.fillRect(47,405,96,96);c.strokeStyle='#34466d';c.lineWidth=5;c.strokeRect(47,405,96,96);c.fillStyle='#79586d';for(let i=0;i<5;i++){c.fillRect(77+i*9,434+(i%2)*8,3,25);c.fillRect(80+i*9,430+(i%2)*8,3,8)}
 c.fillStyle='#34466d';c.font='bold 11px monospace';c.fillText('VESTIBULUM',50,523);c.fillText('SEPTUM',440,328);c.fillText('MENUJU FARING',793,353);
 c.fillStyle='#91d6a2';c.fillRect(612,451,26,8);c.fillRect(628,459,22,7);c.fillStyle='#c0edb7';c.fillRect(620,447,9,5);c.fillStyle='#34466d';for(let x=404;x<446;x+=8)c.fillRect(x,449,2,12);
 dustSpots.forEach((q,i)=>{if(s.collected.includes(i))return;const b=Math.sin(this.time*2+i)*2;c.fillStyle='#b77b61';c.fillRect(q.x-5,q.y-4+b,5,5);c.fillStyle='#d5a27e';c.fillRect(q.x+2,q.y-7+b,5,5);c.fillStyle='#79586d';c.fillRect(q.x+7,q.y+1+b,4,4)});
 for(let i=0;i<8;i++){const x=(this.time*35+i*113)%780+75;for(const center of [197,451]){const y=center+Math.sin(this.time*2+i)*13;c.fillStyle='rgba(155,220,240,.9)';c.fillRect(x,y,7,5);c.fillStyle='#fff8e8';c.fillRect(x+1,y,3,2)}}
 c.fillStyle='rgba(245,169,200,.10)';c.fillRect(150,350,710,200);
 const img=document.getElementById('playerSprite');if(img?.complete&&img.naturalWidth)c.drawImage(img,Math.round(p.x-12),Math.round(p.y-25+Math.sin(this.time*9)*1.2),24,32);else{c.fillStyle='#5b92c9';c.fillRect(p.x-8,p.y-10,16,20);c.fillStyle='#f6bd9a';c.fillRect(p.x-7,p.y-20,14,12)}
 const oy=Math.sin(this.time*3)*3;c.fillStyle='#34466d';c.fillRect(p.x+18,p.y-19+oy,17,17);c.fillStyle='#9bdcf0';c.fillRect(p.x+21,p.y-16+oy,11,11);c.fillStyle='#ffd875';c.fillRect(p.x+25,p.y-13+oy,4,4);
 c.fillStyle='#34466d';c.fillRect(864,395,66,78);c.fillStyle=s.step>=5?'#91d6a2':'#b9a5e8';c.fillRect(872,402,50,64);c.fillStyle='#34466d';c.font='bold 8px monospace';c.fillText(s.step>=5?'UDARA':'CHOANA',877,425);c.fillText(s.step>=5?'BERSIH':'FARING',877,440);
 c.restore()}
 concha(c,x,y,d){c.save();c.translate(x,y);if(d<0)c.scale(1,-1);c.fillStyle='#e7a1aa';c.strokeStyle='#d45e76';c.lineWidth=4;c.beginPath();c.moveTo(0,0);c.quadraticCurveTo(22,16,13,39);c.quadraticCurveTo(8,57,38,67);c.quadraticCurveTo(5,68,-8,52);c.quadraticCurveTo(-24,28,0,0);c.closePath();c.fill();c.stroke();c.fillStyle='#ffd0d4';c.fillRect(3,13,7,5);c.restore()}
}
export const dustSpotsForWorld=dustSpots;

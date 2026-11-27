import { TILE, WORLD_WIDTH, WORLD_HEIGHT, createNasalWorld, getDustParticles, hairObservations, nasalObjects } from './world.js';
export class SpriteRenderer{
 constructor(canvas,assets){this.canvas=canvas;this.c=canvas.getContext('2d');this.assets=assets;this.world=createNasalWorld();this.mapCanvas=document.createElement('canvas');this.mapCanvas.width=WORLD_WIDTH;this.mapCanvas.height=WORLD_HEIGHT;this.map=this.mapCanvas.getContext('2d');this.map.imageSmoothingEnabled=false;this.drawTilemap()}
 drawTilemap(){const atlas=this.assets.get('tiles');if(!atlas)return;for(let row=0;row<40;row++)for(let col=0;col<60;col++){const id=this.world.tiles[row*60+col],sx=(id%8)*16,sy=Math.floor(id/8)*16;this.map.drawImage(atlas,sx,sy,16,16,col*TILE,row*TILE,TILE,TILE)}}
 cameraFor(p){return{x:Math.max(0,Math.min(WORLD_WIDTH-640,p.x-320)),y:Math.max(0,Math.min(WORLD_HEIGHT-400,p.y-200))}}
 draw(p,state,time=0){this.paint(this.c,p,state,time,this.cameraFor(p))}
 paint(c,p,state,time,camera){c.imageSmoothingEnabled=false;c.clearRect(0,0,640,400);c.drawImage(this.mapCanvas,camera.x,camera.y,640,400,0,0,640,400);const a=this.assets.get('tiles'),sheet=this.assets.get('player'),oxy=this.assets.get('oxy'),particles=this.assets.get('particles');
 if(a && state.step===1)getDustParticles(time,state.collected).forEach(d=>{this.tile(c,a,8,d.x-8,d.y-8);c.strokeStyle='#fff5a8';c.lineWidth=1;c.beginPath();c.arc(d.x-camera.x,d.y-camera.y,8+Math.sin(time/100+d.id)*2,0,Math.PI*2);c.stroke()});
 if(a){hairObservations.forEach((h,i)=>{if(!state.hairsFound.includes(i))this.tile(c,a,6,h.x-8,h.y-8)});this.tile(c,a,7,nasalObjects.mucus.x-8,nasalObjects.mucus.y-8);this.tile(c,a,11,nasalObjects.cavity.x-8,nasalObjects.cavity.y-8)}
 // Air drifts from the vestibule toward the paired posterior openings.
 if(particles)for(let i=0;i<12;i++){const x=((time*.035+i*83)%790)+25,phase=(Math.floor(time/150)+i)%8;for(const y of [180,464])c.drawImage(particles,phase*8,0,8,16,Math.round(x-camera.x),Math.round(y+Math.sin(time/500+i)*5-camera.y),8,16)}
 c.fillStyle=state.step>=5?'#e5ffcb':'#fff0c6';c.fillRect(Math.round(57*TILE-camera.x),Math.round(29*TILE-camera.y),16,16);
 if(sheet){const frame=p.moving?1+Math.floor(time/115)%3:0,dir=p.face||0;c.drawImage(sheet,dir*16,frame*24,16,24,Math.round(p.x-camera.x-8),Math.round(p.y-camera.y-17),16,24)}
 if(oxy){const frame=Math.floor(time/170)%4;c.drawImage(oxy,frame*12,0,12,12,Math.round(p.x-camera.x+10),Math.round(p.y-camera.y-12+Math.sin(time/280)*2),12,12)}
 // Mission target marker stays visible at the viewport edge when the objective is distant.
 if(state.target){const tx=state.target.x-camera.x,ty=state.target.y-camera.y,inside=tx>=18&&tx<=622&&ty>=18&&ty<=382;c.save();c.fillStyle='#ffd875';c.strokeStyle='#34466d';c.lineWidth=2;if(inside){const pulse=10+Math.sin(time/160)*2;c.beginPath();c.arc(tx,ty-13,pulse,0,Math.PI*2);c.stroke();c.beginPath();c.moveTo(tx,ty-5);c.lineTo(tx-4,ty-11);c.lineTo(tx+4,ty-11);c.closePath();c.fill()}else{const x=Math.max(15,Math.min(625,tx)),y=Math.max(15,Math.min(385,ty));const angle=Math.atan2(ty-y,tx-x);c.translate(x,y);c.rotate(angle);c.beginPath();c.moveTo(8,0);c.lineTo(-6,-6);c.lineTo(-6,6);c.closePath();c.fill();c.stroke()}c.restore()}
 // The shared posterior passage is anatomically continuous with the nasopharynx.
 c.fillStyle='#fff8e8';c.font='bold 8px monospace';c.fillText('KE FARING',Math.round(908-camera.x),Math.round(414-camera.y));
 }
 tile(c,atlas,id,x,y){c.drawImage(atlas,(id%8)*16,Math.floor(id/8)*16,16,16,Math.round(x),Math.round(y),16,16)}
 drawTitleScene(canvas){const c=canvas.getContext('2d');c.imageSmoothingEnabled=false;const p={x:25*TILE,y:29*TILE,face:2,moving:false},camera={x:Math.max(0,p.x-320),y:Math.max(0,p.y-200)};this.paint(c,p,{collected:[]},680,camera);c.fillStyle='#34466d';c.fillRect(12,12,182,30);c.fillStyle='#fff8e8';c.font='bold 10px monospace';c.fillText('LEVEL 1 · RONGGA HIDUNG',21,31)}
}

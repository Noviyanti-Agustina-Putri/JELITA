export const TILE=16, WORLD_COLS=60, WORLD_ROWS=40, WORLD_WIDTH=TILE*WORLD_COLS, WORLD_HEIGHT=TILE*WORLD_ROWS;
export const nasalObjects={
 entrance:{name:'pintu masuk hidung',x:2*TILE+8,y:29*TILE+8},
 hairs:{name:'rambut hidung',x:7*TILE+8,y:29*TILE+8},
 mucus:{name:'lendir pelindung',x:34*TILE+8,y:29*TILE+8},
 cavity:{name:'rongga hidung',x:48*TILE+8,y:29*TILE+8},
 choana:{name:'bukaan menuju faring',x:57*TILE+8,y:29*TILE+8}
};
export const hairObservations=[{x:7*TILE+8,y:29*TILE+8},{x:12*TILE+8,y:28*TILE+8},{x:17*TILE+8,y:29*TILE+8}];
export const dustTracks=[{from:13,to:19,row:29,phase:0},{from:21,to:27,row:25,phase:1.4},{from:28,to:34,row:30,phase:2.1},{from:37,to:43,row:26,phase:.7},{from:47,to:53,row:29,phase:2.8}];
export function getDustParticles(time,collected=[]){return dustTracks.map((track,id)=>{const fraction=((time/4200+track.phase)%1+1)%1;return{id,x:(track.from+(track.to-track.from)*fraction)*TILE+8,y:track.row*TILE+8}}).filter(p=>!collected.includes(p.id))}
export const conchae=[{col:12,row:24},{col:22,row:24},{col:34,row:24},{col:46,row:24},{col:17,row:32},{col:29,row:32},{col:40,row:32},{col:51,row:32}];

export function createNasalWorld(){
 const tiles=new Uint8Array(WORLD_COLS*WORLD_ROWS),walkable=new Uint8Array(WORLD_COLS*WORLD_ROWS);
 const idx=(x,y)=>y*WORLD_COLS+x;
 for(let y=0;y<WORLD_ROWS;y++)for(let x=0;x<WORLD_COLS;x++){const n=(x*31+y*47+x*y*3)%11;tiles[idx(x,y)]=n<2?12:0}
 const bands=[];
 for(let x=1;x<58;x++){
   const sway=Math.round(Math.sin(x*.28)*.7);
   const upper={top:4+sway,bottom:17+Math.round(Math.sin(x*.17)*.6)};
   const lower={top:22+Math.round(Math.cos(x*.19)*.6),bottom:35+Math.round(Math.cos(x*.23)*.5)};
   bands.push({x,upper,lower});
   for(const band of [upper,lower])for(let y=band.top;y<=band.bottom;y++){
     const edge=y===band.top||y===band.bottom;
     const i=idx(x,y);tiles[i]=edge?3:((x*13+y*7)%9===0?2:1);walkable[i]=edge?0:1;
   }
 }
 // The septum separates the paired spaces; the posterior end opens into a shared nasopharynx.
 for(let x=2;x<58;x++)for(let y=18;y<=21;y++){tiles[idx(x,y)]=4;walkable[idx(x,y)]=0}
 for(let y=14;y<=32;y++)for(let x=57;x<60;x++){const edge=y===14||y===32;tiles[idx(x,y)]=edge?3:((x+y)%3===0?2:1);walkable[idx(x,y)]=edge?0:1}
 tiles[idx(57,29)]=10;walkable[idx(57,29)]=1;
 // Anterior nares and vestibules lead into the two nasal passages.
 for(const row of [10,11,12,28,29,30])for(let x=0;x<=2;x++){tiles[idx(x,row)]=x===0?9:1;walkable[idx(x,row)]=1}
 // Conchae are lateral mucosal folds. Their cells remain solid so players route around them.
 for(let i=0;i<conchae.length;i++){const p=conchae[i],key=idx(p.col,p.row);tiles[key]=i<4?13:14;walkable[key]=0}
 // Specific interactive sprites occupy the same 16px grid as the tiles.
 for(const hair of hairObservations){const col=Math.floor(hair.x/TILE),row=Math.floor(hair.y/TILE);tiles[idx(col,row)]=6;walkable[idx(col,row)]=0}
 const mucus={col:34,row:29};tiles[idx(mucus.col,mucus.row)]=7;walkable[idx(mucus.col,mucus.row)]=0;
 const cavity={col:48,row:29};tiles[idx(cavity.col,cavity.row)]=11;
 return {tiles,walkable,index:idx};
}
export function canStand(world,x,y){
 const r=4;
 return [[x-r,y-r],[x+r,y-r],[x-r,y+r],[x+r,y+r]].every(([px,py])=>{
   const c=Math.floor(px/TILE),row=Math.floor(py/TILE);
   return c>=0&&row>=0&&c<WORLD_COLS&&row<WORLD_ROWS&&world.walkable[world.index(c,row)]===1;
 });
}

import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';

const root = path.resolve('public/assets/respiratory-quest/pixel');
fs.mkdirSync(root, { recursive: true });
const C = { '.':[0,0,0,0], '#':[59,37,67,255], d:[101,47,75,255], r:[163,61,85,255], R:[194,76,99,255], c:[220,103,117,255], p:[239,143,151,255], P:[248,177,180,255], s:[255,211,196,255], i:[255,239,218,255], w:[255,250,235,255], b:[98,173,204,255], B:[57,112,159,255], y:[255,218,119,255], g:[130,202,156,255], G:[61,132,98,255], o:[150,91,74,255] };

function image(w,h){return {w,h,p:new Uint8Array(w*h*4)}}
function dot(im,x,y,k){if(x<0||y<0||x>=im.w||y>=im.h)return;im.p.set(C[k]||C['.'],(y*im.w+x)*4)}
function rect(im,x,y,w,h,k){for(let yy=y;yy<y+h;yy++)for(let xx=x;xx<x+w;xx++)dot(im,xx,yy,k)}
function png(im){
  const rows=Buffer.alloc((im.w*4+1)*im.h);
  for(let y=0;y<im.h;y++)rows.set(im.p.subarray(y*im.w*4,(y+1)*im.w*4),y*(im.w*4+1)+1);
  const crcTable=png.crcTable||(png.crcTable=Array.from({length:256},(_,n)=>{let c=n;for(let k=0;k<8;k++)c=(c&1)?0xedb88320^(c>>>1):c>>>1;return c>>>0}));
  const crc=b=>{let c=0xffffffff;for(const v of b)c=crcTable[(c^v)&255]^(c>>>8);return(c^0xffffffff)>>>0};
  const chunk=(type,data)=>{const name=Buffer.from(type),len=Buffer.alloc(4),check=Buffer.alloc(4);len.writeUInt32BE(data.length);check.writeUInt32BE(crc(Buffer.concat([name,data])));return Buffer.concat([len,name,data,check])};
  const head=Buffer.alloc(13);head.writeUInt32BE(im.w,0);head.writeUInt32BE(im.h,4);head[8]=8;head[9]=6;
  return Buffer.concat([Buffer.from([137,80,78,71,13,10,26,10]),chunk('IHDR',head),chunk('IDAT',zlib.deflateSync(rows)),chunk('IEND',Buffer.alloc(0))]);
}

// Tile atlas: hand-authored 16px cells; nearest-neighbor in the game renderer.
const tiles=Array.from({length:16},()=>image(16,16));
// 0 mottled mucosa
rect(tiles[0],0,0,16,16,'R');rect(tiles[0],2,3,4,2,'c');rect(tiles[0],10,1,3,3,'r');rect(tiles[0],7,8,2,2,'P');rect(tiles[0],3,12,3,2,'c');rect(tiles[0],12,11,2,3,'r');dot(tiles[0],8,4,'s');dot(tiles[0],1,8,'P');
// 1 airway floor and 2 textured airway floor variants
rect(tiles[1],0,0,16,16,'i');rect(tiles[1],3,4,2,1,'s');rect(tiles[1],11,11,3,1,'P');dot(tiles[1],7,9,'w');
rect(tiles[2],0,0,16,16,'s');rect(tiles[2],2,2,5,2,'i');rect(tiles[2],11,6,2,3,'P');rect(tiles[2],5,12,4,2,'i');dot(tiles[2],13,2,'w');
// 3 textured epithelial wall
rect(tiles[3],0,0,16,16,'c');rect(tiles[3],0,0,16,3,'R');rect(tiles[3],2,5,4,2,'p');rect(tiles[3],10,8,3,2,'R');rect(tiles[3],4,13,3,2,'P');dot(tiles[3],13,4,'s');
// 4 septum tile with fine capillary hints
rect(tiles[4],0,0,16,16,'p');rect(tiles[4],0,0,16,3,'c');rect(tiles[4],0,13,16,3,'P');rect(tiles[4],3,6,3,1,'R');rect(tiles[4],10,9,3,1,'R');dot(tiles[4],7,7,'s');
// 5 curved turbinate/concha wall fold
rect(tiles[5],0,0,16,16,'.');rect(tiles[5],0,0,16,3,'#');rect(tiles[5],0,3,3,3,'#');rect(tiles[5],3,3,5,2,'R');rect(tiles[5],2,5,6,2,'c');rect(tiles[5],5,7,6,2,'p');rect(tiles[5],8,9,5,2,'P');rect(tiles[5],11,11,5,2,'#');rect(tiles[5],13,13,3,3,'#');rect(tiles[5],5,5,2,2,'s');rect(tiles[5],8,8,2,1,'i');
// 6 vestibule hairs; 7 mucus puddle; 8 dust patch
rect(tiles[6],0,0,16,16,'s');rect(tiles[6],1,2,14,12,'P');rect(tiles[6],2,3,12,9,'p');rect(tiles[6],3,5,2,7,'#');rect(tiles[6],6,3,2,8,'#');rect(tiles[6],9,4,2,7,'#');rect(tiles[6],12,3,2,8,'#');rect(tiles[6],1,13,14,2,'R');
rect(tiles[7],0,0,16,16,'.');rect(tiles[7],2,8,11,5,'G');rect(tiles[7],4,6,7,2,'g');rect(tiles[7],13,9,2,3,'G');rect(tiles[7],5,9,2,2,'w');rect(tiles[7],9,10,2,1,'g');
rect(tiles[8],0,0,16,16,'.');dot(tiles[8],4,6,'o');rect(tiles[8],8,3,2,2,'R');dot(tiles[8],12,10,'d');dot(tiles[8],6,12,'y');
// 9 dark anterior nostril, 10 posterior choana, 11 airflow highlight
rect(tiles[9],0,0,16,16,'R');rect(tiles[9],2,3,12,10,'#');rect(tiles[9],4,5,8,6,'d');rect(tiles[9],5,6,4,2,'r');rect(tiles[9],3,13,10,2,'P');
rect(tiles[10],0,0,16,16,'c');rect(tiles[10],2,2,12,12,'#');rect(tiles[10],4,4,8,8,'b');rect(tiles[10],5,5,5,6,'B');rect(tiles[10],3,13,10,2,'P');
rect(tiles[11],0,0,16,16,'.');rect(tiles[11],3,6,8,4,'b');rect(tiles[11],5,5,5,6,'w');dot(tiles[11],10,4,'i');
// 12 warm outer tissue and 13/14 upper/lower concha texture
rect(tiles[12],0,0,16,16,'r');rect(tiles[12],2,2,4,2,'R');rect(tiles[12],10,5,4,3,'c');rect(tiles[12],4,11,3,3,'R');dot(tiles[12],12,13,'p');
rect(tiles[13],0,0,16,16,'.');rect(tiles[13],0,0,16,3,'#');rect(tiles[13],1,3,4,2,'R');rect(tiles[13],4,5,5,2,'c');rect(tiles[13],8,7,5,2,'p');rect(tiles[13],11,9,5,3,'P');rect(tiles[13],7,6,2,1,'s');
rect(tiles[14],0,0,16,16,'.');rect(tiles[14],0,13,16,3,'#');rect(tiles[14],1,11,4,2,'R');rect(tiles[14],4,9,5,2,'c');rect(tiles[14],8,7,5,2,'p');rect(tiles[14],11,4,5,3,'P');rect(tiles[14],7,8,2,1,'s');
rect(tiles[15],0,0,16,16,'.');rect(tiles[15],2,2,12,12,'p');rect(tiles[15],4,4,8,8,'P');rect(tiles[15],6,5,4,5,'b');rect(tiles[15],7,6,2,3,'w');dot(tiles[15],11,4,'i');
const atlas=image(128,32);
tiles.forEach((t,i)=>{const ox=(i%8)*16,oy=Math.floor(i/8)*16;for(let y=0;y<16;y++)for(let x=0;x<16;x++){const src=(y*16+x)*4,dst=((oy+y)*atlas.w+ox+x)*4;atlas.p.set(t.p.subarray(src,src+4),dst)}});
fs.writeFileSync(path.join(root,'nasal-tileset.png'),png(atlas));

// Explorer sprite sheet: four facings, four frames each, 16x24 per frame.
const player=image(64,96);
function playerFrame(im,ox,oy,dir,frame){
  const bob=frame===1||frame===3?1:0, leg=frame===1?1:frame===3?-1:0;
  const px=(x,y,k,w=1,h=1)=>rect(im,ox+x,oy+y+(y<17?bob:0),w,h,k);
  px(4,2,'#',8,2);px(3,4,'#',10,5);px(4,5,'y',8,3);px(5,7,'s',6,3);px(4,9,'#',8,2);px(5,10,'s',6,3);
  if(dir===0){px(6,11,'#',4,1);px(5,12,'#',6,5);px(6,12,'B',4,4);px(6,13,'b',3,2);px(7,14,'y',2,2)}
  else if(dir===1){px(5,12,'#',6,5);px(6,12,'B',4,4);px(6,13,'b',3,2);px(8,13,'y',2,2)}
  else {px(4,12,'#',8,5);px(5,12,'B',6,4);px(6,13,'b',4,2);px(dir===2?5:10,7,'#',1,2)}
  px(4+leg,17,'#',3,5);px(9-leg,17,'#',3,5);px(5+leg,18,'G',2,3);px(10-leg,18,'G',2,3);px(3+leg,21,'#',4,2);px(9-leg,21,'#',4,2);px(4+leg,21,'o',3,1);px(10-leg,21,'o',3,1);if(frame===2){px(6,8,'s',4,1);px(7,15,'s',2,1)}
}
for(let dir=0;dir<4;dir++)for(let f=0;f<4;f++)playerFrame(player,dir*16,f*24,dir,f);
fs.writeFileSync(path.join(root,'explorer-sheet.png'),png(player));

// Oxy and particle sheets are pixel-grid animations, not scaled vector art.
const oxy=image(48,12);
for(let f=0;f<4;f++){const x=f*12, bob=f%2;rect(oxy,x+4,1+bob,5,1,'#');rect(oxy,x+2,2+bob,9,1,'#');rect(oxy,x+1,3+bob,11,5,'#');rect(oxy,x+2,8+bob,9,2,'#');rect(oxy,x+4,10+bob,5,1,'#');rect(oxy,x+3,3+bob,7,6,'b');rect(oxy,x+4,4+bob,4,3,'w');dot(oxy,x+8,7+bob,'B');dot(oxy,x+6,8+bob,'y')}
fs.writeFileSync(path.join(root,'oxy-sheet.png'),png(oxy));
const particles=image(64,16);
for(let f=0;f<8;f++){const x=f*8,phase=f%4;rect(particles,x+3,2+phase%2,2,1,'w');rect(particles,x+2,3,4,4,'b');dot(particles,x+3,4,'w');dot(particles,x+5,6,'B');dot(particles,x+2,8,'i');}
fs.writeFileSync(path.join(root,'air-particles.png'),png(particles));

fs.writeFileSync(path.join(root,'asset-map.json'),JSON.stringify({tileSize:16,tiles:{tissue:0,airway:1,airwayTexture:2,epitheliumWall:3,septum:4,concha:5,vestibularHairs:6,mucus:7,dust:8,nostril:9,choana:10,airflow:11,outerTissue:12,upperConcha:13,lowerConcha:14,oxygen:15},sprites:{explorer:{file:'explorer-sheet.png',frame:[16,24],directions:['down','up','left','right'],frames:4},oxy:{file:'oxy-sheet.png',frame:[12,12],frames:4},air:{file:'air-particles.png',frame:[8,16],frames:8}}},null,2));
console.log('Generated hand-pixeled 16px PNG tiles and animated sprite sheets in '+root);

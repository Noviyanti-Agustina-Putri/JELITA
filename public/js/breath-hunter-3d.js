import * as THREE from './respiratory-run/vendor/three.module.js';
import { GLTFLoader } from './respiratory-run/vendor/GLTFLoader.js';

const root = document.body.dataset.assetRoot;
const loader = new GLTFLoader();
const modelCache = new Map();
function loadModel(url, desiredSize) {
  if (!modelCache.has(url)) modelCache.set(url, new Promise((resolve, reject) => loader.load(url, data => {
    const model=data.scene;
    model.traverse(o=>{if(o.isMesh){o.castShadow=true;o.receiveShadow=true;}});
    const bounds=new THREE.Box3().setFromObject(model),size=bounds.getSize(new THREE.Vector3()),max=Math.max(size.x,size.y,size.z)||1;
    model.scale.setScalar(desiredSize/max);model.position.y=-bounds.min.y*model.scale.y;resolve(model);
  }, undefined, reject)));
  return modelCache.get(url);
}
const colors = { grass: 0x9ccb83, grass2: 0x76b876, road: 0x737e82, path: 0xd7c596, blue: 0x6fa8dc, pink: 0xf4a6b8, teal: 0x8dd3c7, yellow: 0xf9d77e, dark: 0x344c62 };

export class BreathHunterWorld {
  constructor(canvas) {
    this.canvas = canvas;
    this.scene = new THREE.Scene();
    this.scene.background = new THREE.Color(0xb9e5f4);
    this.scene.fog = new THREE.Fog(0xb9e5f4, 34, 60);
    this.camera = new THREE.OrthographicCamera(-15, 15, 9.375, -9.375, .1, 100);
    this.camera.position.set(0, 26, 23);
    this.camera.lookAt(0, 0, 0);
    this.renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: false });
    this.renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 1.5));
    this.renderer.outputColorSpace = THREE.SRGBColorSpace;
    this.renderer.shadowMap.enabled = true;
    this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    this.scene.add(new THREE.HemisphereLight(0xe8f8ff, 0x78924e, 2.2));
    const sun = new THREE.DirectionalLight(0xfff2d5, 2.5);
    sun.position.set(-8, 18, 10); sun.castShadow = true; sun.shadow.mapSize.set(1024, 1024); this.scene.add(sun);
    this.world = new THREE.Group(); this.scene.add(this.world);
    this.models = {}; this.evidence = new THREE.Group(); this.world.add(this.evidence);
    this.player = this.makePlayer(); this.world.add(this.player);
    this.clock = new THREE.Clock(); this.loadModels();
    this.resizeObserver = new ResizeObserver(() => this.resize()); this.resizeObserver.observe(canvas.parentElement);
    this.resize();
  }
  resize() { const r = this.canvas.parentElement.getBoundingClientRect(); if (r.width && r.height) this.renderer.setSize(r.width, r.height, false); }
  box(parent, x, y, z, sx, sy, sz, color, radius = 0) {
    const geo = radius ? new THREE.SphereGeometry(radius, 10, 8) : new THREE.BoxGeometry(sx, sy, sz);
    const mesh = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color, roughness: .83 }));
    mesh.position.set(x, y, z); mesh.castShadow = true; mesh.receiveShadow = true; parent.add(mesh); return mesh;
  }
  cylinder(parent, x, y, z, rt, rb, h, color, segments = 10) {
    const m = new THREE.Mesh(new THREE.CylinderGeometry(rt, rb, h, segments), new THREE.MeshStandardMaterial({ color, roughness: .82 }));
    m.position.set(x, y, z); m.castShadow = true; m.receiveShadow = true; parent.add(m); return m;
  }
  makePlayer() {
    const g = new THREE.Group();
    this.box(g, 0, .87, 0, .48, .72, .3, 0x2389bd);
    this.box(g, 0, 1.47, 0, .44, .42, .42, 0xffc59a, .23);
    this.box(g, 0, 1.68, -.02, .47, .16, .44, 0x46372f);
    this.box(g, -.105, 1.49, -.205, .045, .07, .025, 0x263b4a);
    this.box(g, .105, 1.49, -.205, .045, .07, .025, 0x263b4a);
    this.box(g, 0, .48, .02, .42, .18, .3, 0xe8eef4);
    const legA=this.box(g,-.12,.25,0,.16,.43,.18,0x365e83), legB=this.box(g,.12,.25,0,.16,.43,.18,0x365e83);
    this.box(g,-.12,.045,-.035,.2,.09,.3,0xf7f4ed); this.box(g,.12,.045,-.035,.2,.09,.3,0xf7f4ed);
    const armA=this.box(g,-.31,.91,0,.15,.52,.15,0xffc59a), armB=this.box(g,.31,.91,0,.15,.52,.15,0xffc59a);
    g.userData.limbs=[legA,legB,armA,armB]; return g;
  }
  loadModels() {
    const assets = { house: 'Building_Small_1/Building_Small_1.gltf', city: 'Building_Medium_2_001/Building_Medium_2_001.gltf', road: 'Street_2Lane/Street_2Lane.gltf', tree: 'CommonTree_1/CommonTree_1.gltf', bush: 'Bush_Common/Bush_Common.gltf' };
    Object.entries(assets).forEach(([key,path])=>loadModel(`${root}/${path}`,key==='tree'?4.4:key==='bush'?1.6:key==='road'?1.8:3.2).then(model=>{this.models[key]=model;if(this.level!==undefined)this.build(this.level);}).catch(e=>console.warn(`Model Breath Hunter tidak termuat: ${path}`,e)));
  }
  addModel(parent,key,x,z,rot=0,scale=1){const original=this.models[key];if(!original)return;const m=original.clone(true);m.scale.multiplyScalar(scale);m.position.set(x,original.position.y*scale,z);m.rotation.y=rot;parent.add(m);return m;}
  ground(parent,x,z,w,d,color){const m=new THREE.Mesh(new THREE.BoxGeometry(w,.12,d),new THREE.MeshStandardMaterial({color,roughness:1}));m.position.set(x,-.1,z);m.receiveShadow=true;parent.add(m);return m;}
  tree(parent,x,z,scale=1){if(this.models.tree){this.addModel(parent,'tree',x,z,0,scale);return;}this.cylinder(parent,x,.9,z,.18,.28,1.8,0x795b40);this.box(parent,x,2.2,z,.9,.9,.9,0x4f9e64,.6);}
  build(level) {
    this.level=level;this.world.clear();this.world.add(this.player);this.evidence=new THREE.Group();this.world.add(this.evidence);
    this.ground(this.world,0,0,31,20,level===1?0x9bbd80:colors.grass);
    if(level===1){this.ground(this.world,0,0,31,4.7,colors.road);this.ground(this.world,0,0,4.8,20,colors.road);for(let x=-14;x<15;x+=2){this.box(this.world,x,.01,0,.9,.025,.08,0xf5e4a1);}}
    else {this.ground(this.world,0,0,4.2,20,colors.path);this.ground(this.world,0,0,31,3.4,colors.path);}
    const homes=level===0?[[-11,-6], [11,-6],[-11,6],[11,6]]:level===1?[[-11,-6],[11,-6],[-11,6],[11,6]]:[[-9,-6],[9,-6]];
    homes.forEach(([x,z],i)=>{this.addModel(this.world,level===1?'city':'house',x,z,i%2?Math.PI:0,level===2?1.25:1);if(!this.models.house&&!this.models.city)this.fallbackHouse(this.world,x,z);});
    const trees=level===0?[[-13,-1],[-5,-8],[5,-8],[13,-1],[-5,8],[5,8]]:level===1?[[-13,-7],[13,-7],[-13,7],[13,7],[-8,0],[8,0]]:[[-13,-7],[13,-7],[-13,7],[13,7],[0,-8],[0,8]];
    trees.forEach(([x,z],i)=>this.tree(this.world,x,z,i%2?.92:1.08));
    if(this.models.bush){[[-9,0],[9,0],[-6,7],[6,-7]].forEach(([x,z])=>this.addModel(this.world,'bush',x,z,0,1));}
    if(level===1){for(const x of [-7,7]){this.box(this.world,x,.48,0,.75,.95,.55,0x4b8fc2);this.box(this.world,x,.97,0,.78,.12,.57,0xf2f4ef);}this.cylinder(this.world,-3,.28,3,.32,.32,.22,0x2d9ac2);this.cylinder(this.world,-3,.28,3,.11,.11,.24,0x4a5360);}
    if(level===2){this.ground(this.world,0,.5,11,8,0x70b86f);this.box(this.world,0,.01,.5,11,.04,.12,0xf5f2df);this.box(this.world,0,.01,.5,.12,.04,8,0xf5f2df);}
    this.makeEvidence(level);
  }
  fallbackHouse(parent,x,z){this.box(parent,x,1.2,z,3,2.4,2.8,0xf3d5a2);const roof=this.box(parent,x,2.6,z,3.4,.38,3.1,0xb76e57);roof.rotation.z=-.16;this.box(parent,x,.55,z-1.42,.58,1.1,.08,0x6f91a1);}
  makeEvidence(level){const points=[[[260,180],[670,160],[450,430],[580,430],[260,420]],[[300,300],[600,300],[700,390],[250,440],[490,300]],[[350,270],[600,270],[760,430],[260,430],[490,450]]][level];const ids=[['smoke','burn','window','plant','bin'],['exhaust','bus','bike','trees','walk'],['class','sort','garden','smoke','sport']][level];
    points.forEach(([px,py],i)=>{const x=(px-480)*.032,z=(py-300)*.032,id=ids[i],g=new THREE.Group();g.position.set(x,0,z);g.userData.id=id;g.userData.phase=i*1.6;this.evidence.add(g);
      if(id==='smoke'||id==='exhaust'){for(let n=0;n<4;n++){const puff=new THREE.Mesh(new THREE.SphereGeometry(.22+n*.025,10,8),new THREE.MeshStandardMaterial({color:n%2?0xe6edf0:0xb6c4c8,transparent:true,opacity:.86}));puff.position.set((n%2)*.2,.5+n*.36,0);g.add(puff);}}
      else if(id==='burn'){this.cylinder(g,0,.2,0,.28,.4,.4,0xe78c46);this.cylinder(g,0,.54,0,.06,.21,.35,0xffdc70);}
      else if(['bin','sort'].includes(id)){this.cylinder(g,0,.42,0,.38,.32,.78,0x43a889);this.cylinder(g,0,.84,0,.4,.4,.12,0x355d56);}
      else if(['window','class'].includes(id)){this.box(g,0,.85,0,1,.12,.14,0x865a3c);this.box(g,0,.43,0,.12,.8,.15,0x6fa8dc);this.box(g,0,.84,0,.9,.12,.15,0x6fa8dc);}
      else if(['plant','garden','trees'].includes(id)){this.cylinder(g,0,.4,0,.19,.3,.7,0x9a6b4a);this.box(g,0,1,0,.8,.8,.7,0x53a963,.48);this.box(g,-.28,1.22,.06,.5,.5,.48,0x78c778,.28);}
      else if(id==='bus'){this.box(g,0,.65,0,1.5,.9,.7,0xf0c952);for(const xx of [-.42,.42])this.cylinder(g,xx,.16,-.28,.16,.16,.1,0x36495b);}
      else if(id==='bike'){for(const xx of [-.42,.42]){const wheel=new THREE.Mesh(new THREE.TorusGeometry(.23,.045,6,14),new THREE.MeshStandardMaterial({color:0x38516a}));wheel.position.set(xx,.25,0);g.add(wheel);}this.box(g,0,.57,0,.7,.06,.06,0xf27682);}
      else if(id==='sport'){this.box(g,0,.5,0,.6,.55,.6,0xef845f,.24);}
      else {this.box(g,0,.48,0,.7,.82,.6,0x57a278);this.box(g,0,.94,0,.82,.12,.7,0x43805f);}
      const halo=new THREE.Mesh(new THREE.TorusGeometry(.55,.045,6,24),new THREE.MeshBasicMaterial({color:colors.yellow}));halo.rotation.x=Math.PI/2;halo.position.y=.08;halo.name='halo';g.add(halo);
      const badge=new THREE.Mesh(new THREE.SphereGeometry(.17,10,8),new THREE.MeshStandardMaterial({color:0x46a879,emissive:0x174c36}));badge.position.set(.48,1.25,0);badge.visible=false;badge.name='complete-badge';g.add(badge);
    });
  }
  render(player,level,near,found=[],active=true){if(this.level!==level)this.build(level);const tx=(player.x-480)*.032,tz=(player.y-300)*.032;this.camera.position.x+=(tx-this.camera.position.x)*.075;this.camera.position.z+=(23+tz-this.camera.position.z)*.075;this.camera.lookAt(tx,0,tz);this.player.position.set(tx,0,tz);const t=this.clock.getElapsedTime();this.player.position.y=active?Math.abs(Math.sin(t*9))*.04:0;this.player.rotation.y=Math.PI;
    this.player.userData.limbs?.forEach((limb,i)=>{limb.rotation.x=active?Math.sin(t*10+i*Math.PI)*.35:0;});this.evidence.children.forEach(g=>{const isNear=g.userData.id===near,done=found.includes(g.userData.id);g.position.y=.06+Math.sin(t*2.7+g.userData.phase)*.09;const halo=g.getObjectByName('halo'),badge=g.getObjectByName('complete-badge');if(halo)halo.material.color.set(done?colors.teal:isNear?0xffffff:colors.yellow);if(badge)badge.visible=done;g.scale.setScalar(isNear?1.18:1);});this.renderer.render(this.scene,this.camera);}
}

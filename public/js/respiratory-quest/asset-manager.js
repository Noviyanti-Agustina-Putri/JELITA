export class AssetManager{
 constructor(root,onprogress=()=>{}){const base=root.endsWith('/')?root:root+'/';this.root=new URL(base,window.location.origin).href;this.images={};this.errors=[];this.onprogress=onprogress;this.total=4;this.loaded=0}
 load(){
  const files={tiles:'nasal-tileset.png',player:'explorer-sheet.png',oxy:'oxy-sheet.png',particles:'air-particles.png'};
  this.onprogress({loaded:0,total:this.total,label:'Menyiapkan aset gameplay…'});
  return Promise.all(Object.entries(files).map(([key,file])=>new Promise(resolve=>{
    const url=new URL('assets/respiratory-quest/pixel/'+file,this.root).href;
    const img=new Image();
    img.onload=()=>{if(img.naturalWidth&&img.naturalHeight)this.images[key]=img;else this.errors.push({file,url,reason:'File terbaca tetapi dimensinya kosong.'});this.finish(file);resolve(this.images[key]||null)};
    img.onerror=async()=>{let reason='Gagal memuat gambar.';try{const response=await fetch(url,{method:'HEAD',cache:'no-store'});reason=`HTTP ${response.status}${response.statusText?' '+response.statusText:''}`;}catch(error){reason=`Jaringan atau URL tidak dapat dijangkau (${error.message}).`;}this.errors.push({file,url,reason});this.finish(file);resolve(null)};
    img.src=url;
  })));
 }
 finish(file){this.loaded++;this.onprogress({loaded:this.loaded,total:this.total,label:`Memuat aset gameplay… ${this.loaded}/${this.total} · ${file}`})}
 get(name){return this.images[name]||null}
}

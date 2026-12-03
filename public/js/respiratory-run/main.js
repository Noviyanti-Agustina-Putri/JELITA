import * as THREE from './vendor/three.module.js';
import { GLTFLoader } from './vendor/GLTFLoader.js';
import { FBXLoader } from './vendor/FBXLoader.js';

const $ = id => document.getElementById(id);
const root = (document.body.dataset.assetRoot || '').replace(/\/$/, '');
const asset = path => `${root}/${path}`;
const backgroundMusic = $('backgroundMusic');
let musicEnabled = true;
function playBackgroundMusic() {
    if (!musicEnabled) return;
    backgroundMusic.volume = 0.3;
    backgroundMusic.play().catch(() => $('musicButton').setAttribute('aria-label', 'Musik latar tidak dapat diputar'));
}
function pauseBackgroundMusic() { backgroundMusic.pause(); }
function syncMusicButton() {
    const button = $('musicButton');
    button.textContent = musicEnabled ? '♫' : '♪̸';
    button.setAttribute('aria-pressed', String(musicEnabled));
    button.setAttribute('aria-label', musicEnabled ? 'Matikan musik latar' : 'Nyalakan musik latar');
}
document.getElementById('loadingTitle').textContent = 'Menyiapkan aset game…';
document.getElementById('loadingDetail').textContent = 'Memuat Three.js dan model lokal.';
document.getElementById('loadProgress').style.width = '3%';
document.getElementById('loadPercent').textContent = '3%';
const sectionNames = ['Begini Perjalanan Udara di Tubuhmu', 'Bersih Udaranya, Sehat Tubuhnya', 'Gaya Hidupmu Cermin Kesehatan Ragamu'];
const chapters = [
    { title: 'Perjalanan Udara', subtitle: 'Jelajahi jalur udara di tubuhmu', sky: 0xbdeaf0, ground: 0x83bc82, deck: 0xb98455, bank: 0x4c9367 },
    { title: 'Misi Udara Bersih', subtitle: 'Pilih jalur dengan udara yang lebih bersih', sky: 0xd7eaf3, ground: 0x9cae91, deck: 0x777f87, bank: 0x6e9c74 },
    { title: 'Misi Hidup Sehat', subtitle: 'Rawat pernapasan dengan kebiasaan baik', sky: 0xc5e8d2, ground: 0x9dc98f, deck: 0xc9aa70, bank: 0x52956d }
];

// 15 situasi per bagian, disusun dari cakupan materi JELITA pada halaman Materi.
const bank = [
    [
        ['A01','Organ apakah yang pertama kali dilalui udara saat kita bernapas?',['Hidung','Trakea','Bronkus','Alveolus'],0,'Hidung menjadi pintu awal jalur udara menuju tubuh.','Organ ini berada di tengah wajah.','mudah'],
        ['A02','Rambut hidung membantu tubuh dengan cara…',['Menghasilkan oksigen','Menahan sebagian debu yang masuk','Memompa udara ke paru-paru','Menukar oksigen dan karbon dioksida'],1,'Rambut hidung membantu menyaring partikel yang terbawa udara.','Pikirkan benda kecil yang dapat tersangkut di bagian depan hidung.','mudah'],
        ['A03','Setelah melewati laring, udara menuju…',['Alveolus','Diafragma','Trakea','Hidung'],2,'Trakea menyalurkan udara dari laring menuju bronkus.','Organ ini berupa saluran yang bercabang ke dua paru-paru.','mudah'],
        ['A04','Trakea bercabang menjadi dua saluran yang disebut…',['Bronkus','Bronkiolus','Faring','Alveolus'],0,'Dua bronkus membawa udara ke paru-paru kanan dan kiri.','Namanya dimulai dengan “bron-”.','mudah'],
        ['A05','Pertukaran oksigen dan karbon dioksida terutama terjadi di…',['Laring','Bronkus','Alveolus','Hidung'],2,'Alveolus memiliki dinding tipis dan dikelilingi pembuluh darah kecil.','Bagian ini berada di ujung saluran udara terkecil.','sedang'],
        ['A06','Urutan jalur udara yang tepat adalah…',['Hidung–trakea–faring–alveolus','Hidung–faring–laring–trakea','Bronkus–hidung–laring–alveolus','Alveolus–trakea–hidung–faring'],1,'Udara melewati hidung, faring, laring, trakea, lalu menuju cabang paru-paru.','Pilih jalur yang bergerak dari pintu masuk ke saluran yang lebih dalam.','sedang'],
        ['A07','Udara bergerak dari bronkus menuju cabang yang lebih kecil, yaitu…',['Faring','Diafragma','Bronkiolus','Laring'],2,'Bronkiolus adalah cabang kecil yang menyalurkan udara menuju alveolus.','Nama saluran ini mirip bronkus, tetapi ukurannya lebih kecil.','mudah'],
        ['A08','Saat menarik napas, diafragma berkontraksi dan bergerak…',['Mendatar ke bawah','Naik menutup trakea','Ke dalam hidung','Menutup alveolus'],0,'Gerak diafragma ke bawah memperbesar rongga dada sehingga udara dapat masuk.','Bayangkan lantai rongga dada turun ketika menarik napas.','sedang'],
        ['A09','Saat mengembuskan napas, diafragma umumnya…',['Turun dan mendatar','Mengendur dan melengkung ke atas','Menutup bronkus','Berubah menjadi alveolus'],1,'Saat mengendur, diafragma melengkung ke atas dan membantu udara keluar.','Gerak ini kebalikan dari saat menarik napas.','sedang'],
        ['A10','Mengapa udara di hidung menjadi lebih hangat dan lembap?',['Karena rambut hidung menghasilkan panas','Karena rongga hidung membantu mengondisikan udara','Karena trakea menutup','Karena alveolus mengeluarkan air'],1,'Rongga hidung membantu menghangatkan dan melembapkan udara yang masuk.','Proses ini terjadi sebelum udara mencapai paru-paru.','sedang'],
        ['A11','Setelah laring, saluran yang dilewati udara adalah…',['Bronkiolus','Alveolus','Trakea','Diafragma'],2,'Trakea menghubungkan laring dengan bronkus.','Ingat urutan: hidung, faring, laring, lalu…','mudah'],
        ['A12','Dinding alveolus yang tipis membantu…',['Udara berputar di hidung','Pertukaran gas berlangsung','Trakea menghasilkan lendir','Diafragma menyaring debu'],1,'Dinding tipis memudahkan oksigen dan karbon dioksida bertukar antara udara dan darah.','Oksigen perlu berpindah dari kantung udara ke darah.','sedang'],
        ['A13','Apa yang terjadi pada oksigen setelah pertukaran gas di alveolus?',['Masuk ke aliran darah','Berubah menjadi bronkus','Berhenti di faring','Keluar melalui rambut hidung'],0,'Oksigen dari alveolus masuk ke pembuluh darah untuk diedarkan ke tubuh.','Pikirkan bagian tubuh yang mengangkut zat ke seluruh tubuh.','sedang'],
        ['A14','Rambut dan lendir di hidung bekerja membantu…',['Menyaring sebagian partikel','Menggerakkan diafragma','Menghasilkan karbon dioksida','Memompa darah'],0,'Rambut dan lendir membantu menangkap sebagian debu atau partikel yang masuk.','Keduanya berada di jalur awal udara.','mudah'],
        ['A15','Udara dari bronkiolus akhirnya mencapai…',['Faring','Alveolus','Hidung','Laring'],1,'Bronkiolus berakhir pada kumpulan alveolus di paru-paru.','Kantung kecil tempat pertukaran gas terjadi.','mudah']
    ],
    [
        ['B01','Saat teman membakar sampah di dekat rumah, tindakan yang lebih baik adalah…',['Berdiri dekat asap agar cepat hilang','Menjauh dari asap dan minta orang dewasa menghentikan pembakaran','Menghirup asap dalam-dalam','Menutup mata saja'],1,'Menjauh mengurangi paparan asap. Pembakaran sampah sebaiknya dihindari karena menghasilkan polutan.','Utamakan menjauh dan minta bantuan orang dewasa.','mudah'],
        ['B02','Asap rokok dapat mengganggu pernapasan karena…',['Membuat udara penuh partikel dan zat berbahaya','Mengubah bronkus menjadi alveolus','Menambah oksigen di udara','Membersihkan paru-paru'],0,'Asap rokok membawa zat yang dapat mengganggu saluran dan kesehatan pernapasan.','Asap bukan udara bersih.','mudah'],
        ['B03','Di jalan yang ramai kendaraan, kualitas udara cenderung menurun karena…',['Asap kendaraan mencemari udara','Pohon menghasilkan debu kendaraan','Air sungai berubah menjadi oksigen','Udara berhenti bergerak'],0,'Asap kendaraan membawa polutan yang dapat terhirup.','Perhatikan gas yang keluar dari knalpot.','mudah'],
        ['B04','Ketika udara berdebu, memakai masker yang sesuai dapat membantu…',['Menyaring sebagian partikel yang terhirup','Menggantikan fungsi paru-paru','Menghasilkan oksigen','Menghilangkan seluruh polusi'],0,'Masker yang sesuai membantu mengurangi sebagian partikel yang masuk, tetapi tidak menghilangkan semua polutan.','Masker menjadi penghalang pada hidung dan mulut.','sedang'],
        ['B05','Gangguan pernapasan apa yang dapat dipicu oleh debu…',['Asma atau alergi','Patah tulang','Rabun jauh','Gigi berlubang'],0,'Debu dapat memicu gangguan pernapasan seperti asma atau alergi.','Perhatikan gangguan pada saluran pernapasan.','sedang'],
        ['B06','Udara bersih penting karena…',['Membantu tubuh memperoleh udara yang lebih baik untuk bernapas','Membuat tubuh tidak perlu bernapas','Menghentikan kerja alveolus','Mengubah karbon dioksida menjadi makanan'],0,'Kita bernapas terus-menerus, sehingga kualitas udara yang dihirup penting bagi kesehatan.','Udara masuk ke tubuh setiap kali bernapas.','mudah'],
        ['B07','Jika kelas dipenuhi debu saat dibersihkan, sebaiknya…',['Menyapu sekuat mungkin di depan teman','Membuka ventilasi dan membersihkan dengan cara yang tidak menerbangkan debu','Menutup semua jendela','Meniup debu ke arah teman'],1,'Ventilasi dan cara membersihkan yang tepat membantu mengurangi debu di udara.','Jangan membuat debu beterbangan.','sedang'],
        ['B08','Tempat yang baik untuk beristirahat saat kualitas udara buruk adalah…',['Dekat sumber asap','Ruang dengan udara lebih bersih dan sirkulasi baik','Di tengah lalu lintas','Di dekat pembakaran'],1,'Mengurangi paparan dan memilih udara yang lebih bersih membantu melindungi pernapasan.','Jauhi sumber pencemaran.','mudah'],
        ['B09','Mengapa pembakaran sampah di halaman sebaiknya dihindari?',['Asapnya dapat mencemari udara yang dihirup','Asapnya membuat semua tanaman tumbuh cepat','Asapnya hanya terlihat, tidak terhirup','Api mengubah asap menjadi oksigen'],0,'Asap pembakaran mengandung partikel dan gas yang dapat mengganggu pernapasan.','Asap menyebar ke udara sekitar rumah.','mudah'],
        ['B10','Vape atau rokok elektronik bukan pilihan udara bersih karena…',['Aerosolnya tetap dapat membawa zat yang terhirup','Uapnya selalu berupa oksigen murni','Vape membersihkan trakea','Vape menghentikan polusi kendaraan'],0,'Aerosol vape bukan sekadar udara bersih dan dapat mengandung zat yang terhirup.','Jangan menyamakan aerosol dengan oksigen murni.','sedang'],
        ['B11','Saat melihat pembakaran lahan menghasilkan asap tebal, kamu sebaiknya…',['Mendekat untuk melihat','Menjauh, mencari udara lebih bersih, dan memberi tahu orang dewasa','Berlari ke arah asap','Membuka masker lalu menarik napas'],1,'Utamakan keselamatan, jauhi asap, dan minta bantuan orang dewasa.','Jangan mendekati sumber asap.','mudah'],
        ['B12','Debu yang terhirup dapat mengganggu…',['Saluran pernapasan','Fungsi rambut','Jalur makanan saja','Gerak kaki'],0,'Partikel debu dapat mengiritasi atau mengganggu saluran pernapasan.','Debu masuk bersama udara melalui hidung atau mulut.','mudah'],
        ['B13','Apa pilihan yang lebih baik saat menunggu jemputan di jalan ramai?',['Menunggu tepat di belakang knalpot','Memilih tempat yang lebih jauh dari lalu lintas dan berudara lebih bersih','Bermain di tengah jalan','Menghirup asap kendaraan'],1,'Menjauh dari sumber asap membantu mengurangi paparan polusi kendaraan.','Cari tempat yang tidak dekat knalpot.','sedang'],
        ['B14','Ventilasi yang baik membantu ruangan karena…',['Mendukung pertukaran udara','Menutup semua jalur udara','Mengubah debu menjadi air','Menghentikan pernapasan'],0,'Sirkulasi udara membantu pertukaran udara di dalam ruangan.','Udara perlu memiliki jalan untuk bergerak masuk dan keluar.','sedang'],
        ['B15','Manakah kebiasaan yang membantu menjaga kualitas udara sekitar?',['Membakar daun setiap sore','Tidak membakar sampah di sekitar rumah','Membiarkan mesin menyala tanpa perlu','Membuang sampah ke sungai'],1,'Menghindari pembakaran sampah membantu mengurangi asap yang mencemari udara.','Pilih tindakan yang mengurangi sumber asap.','mudah']
    ],
    [
        ['C01','Kamu ingin menjaga kesehatan pernapasan. Kebiasaan yang tepat adalah…',['Berolahraga teratur sesuai kemampuan','Menghindari semua gerak','Tidur di dekat asap','Menahan napas selama mungkin'],0,'Aktivitas fisik teratur sesuai kemampuan mendukung kebugaran tubuh.','Pilih kegiatan sehat yang dilakukan dengan aman.','mudah'],
        ['C02','Mengapa kita perlu menjauhi asap rokok?',['Asap dapat mengganggu kesehatan saluran pernapasan','Asap membuat paru-paru lebih kuat','Asap menghasilkan udara segar','Asap membantu alveolus beristirahat'],0,'Menjauhi asap rokok mengurangi paparan zat yang dapat mengganggu pernapasan.','Pilih tindakan yang mengurangi paparan.','mudah'],
        ['C03','Setelah berlari, napasmu menjadi lebih cepat. Hal ini terjadi karena…',['Tubuh membutuhkan lebih banyak oksigen saat beraktivitas','Hidung berhenti bekerja','Alveolus berubah menjadi trakea','Tubuh tidak lagi membutuhkan udara'],0,'Saat aktivitas meningkat, tubuh memerlukan lebih banyak oksigen sehingga pernapasan menyesuaikan.','Hubungkan gerak tubuh dan kebutuhan oksigen.','sedang'],
        ['C04','Aktivitas apa yang disebut dalam bab untuk melatih sistem pernapasan…',['Joging secara teratur','Menghirup asap pembakaran','Menahan napas','Berolahraga di tengah asap'],0,'Joging merupakan salah satu aktivitas fisik yang dapat membantu melatih sistem pernapasan.','Pilih kegiatan fisik yang dilakukan secara teratur.','mudah'],
        ['C05','Kamu melihat teman membakar sampah lalu bermain di dekatnya. Saran yang baik adalah…',['Ajak menjauh dari asap dan beri tahu orang dewasa','Ajak menghirup asap bersama','Tutup mata dan tetap bermain','Tambahkan sampah ke api'],0,'Menjauh dari asap dan meminta bantuan orang dewasa adalah langkah aman.','Cari tempat bermain dengan udara yang lebih bersih.','mudah'],
        ['C06','Mengapa lingkungan bersih penting bagi kesehatan pernapasan?',['Mengurangi sumber kotoran dan asap di sekitar','Menghilangkan kebutuhan bernapas','Menghentikan kerja paru-paru','Membuat udara tidak bergerak'],0,'Lingkungan bersih membantu mengurangi beberapa sumber polusi di sekitar kita.','Pilih alasan yang menjaga udara sekitar.','sedang'],
        ['C07','Kebiasaan yang baik ketika kualitas udara di luar sedang buruk adalah…',['Mengurangi kegiatan berat di luar dan mengikuti arahan orang dewasa','Berlari lebih lama dekat asap','Membuka semua sumber asap','Melepas masker yang dianjurkan'],0,'Mengurangi paparan dan mengikuti arahan orang dewasa membantu menjaga kesehatan.','Utamakan mengurangi waktu dekat sumber polusi.','sedang'],
        ['C08','Mana contoh kegiatan fisik yang dapat dilakukan dengan aman?',['Berjalan atau bersepeda di tempat yang aman dan udaranya baik','Berlari di tengah jalan raya','Bermain dekat pembakaran','Melompat dari atap'],0,'Pilih aktivitas sesuai kemampuan dan lakukan di tempat aman dengan udara lebih baik.','Kegiatan sehat juga perlu tempat yang aman.','mudah'],
        ['C09','Saat teman merokok di dekatmu, kamu sebaiknya…',['Menjauh dan meminta bantuan orang dewasa bila perlu','Berdiri lebih dekat','Menghirup asapnya','Mengajak teman lain mendekat'],0,'Menjauh mengurangi paparan asap rokok.','Beri jarak dari sumber asap.','mudah'],
        ['C10','Apa yang dapat dilakukan bersama keluarga untuk menjaga udara rumah?',['Tidak merokok di dalam rumah dan menjaga sirkulasi udara','Membakar sampah di kamar','Menutup ventilasi selamanya','Menyalakan kendaraan di ruang tertutup'],0,'Menghindari asap di dalam rumah dan menjaga ventilasi mendukung udara yang lebih baik.','Kurangi sumber asap dalam ruang.','sedang'],
        ['C11','Mengapa kebiasaan sehat sebaiknya dilakukan secara teratur?',['Agar menjadi bagian dari kehidupan sehari-hari','Supaya tubuh tidak perlu istirahat','Agar kita dapat menghirup asap','Supaya organ pernapasan berhenti bekerja'],0,'Kebiasaan baik yang rutin membantu menjaga kesehatan dari hari ke hari.','Pikirkan kebiasaan yang dilakukan berulang.','sedang'],
        ['C12','Ketika berolahraga kamu merasa sesak atau tidak nyaman. Tindakan bijak adalah…',['Berhenti, beristirahat, dan memberi tahu orang dewasa','Memaksa berlari lebih cepat','Menahan napas','Berpindah ke dekat asap'],0,'Berhenti dan memberi tahu orang dewasa adalah langkah aman ketika tubuh terasa tidak nyaman.','Dengarkan tanda dari tubuh.','sedang'],
        ['C13','Kebiasaan berikut yang membantu paru-paru adalah…',['Menghindari asap dan tetap aktif bergerak','Merokok agar terbiasa','Membakar sampah setiap hari','Selalu duduk dekat knalpot'],0,'Menghindari asap dan aktif bergerak adalah dua kebiasaan yang mendukung kesehatan.','Pilih tindakan yang menjauhi polusi dan menjaga kebugaran.','mudah'],
        ['C14','Kapasitas paru-paru berkaitan dengan…',['Kemampuan paru-paru menampung udara','Jumlah tulang di tangan','Warna rambut','Kecepatan makanan dicerna'],0,'Kapasitas paru-paru membahas kemampuan paru-paru menampung udara.','Pikirkan seberapa banyak udara yang dapat ditampung.','sedang'],
        ['C15','Cara terbaik memilih kebiasaan sehat adalah…',['Memilih kegiatan aman, aktif, dan menjauhi polusi','Mengikuti kebiasaan yang membuat terpapar asap','Menghindari semua olahraga','Menahan napas setiap hari'],0,'Kegiatan aktif yang aman dan mengurangi paparan polusi mendukung kesehatan pernapasan.','Gabungkan aktivitas aman dan udara yang lebih baik.','mudah']
    ]
];

const canvas = $('runCanvas');
const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: false, powerPreference: 'high-performance' });
renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.05;
const scene = new THREE.Scene();
scene.background = new THREE.Color(chapters[0].sky);
scene.fog = new THREE.Fog(chapters[0].sky, 30, 100);
const camera = new THREE.PerspectiveCamera(48, 1, 0.1, 125);
camera.position.set(0, 6.2, 10.5);
camera.lookAt(0, 1.05, -13);
scene.add(new THREE.HemisphereLight(0xdff5ff, 0x61795c, 2.0));
const sun = new THREE.DirectionalLight(0xfff5dd, 3.1); sun.position.set(-5, 12, 5); scene.add(sun);
const fill = new THREE.DirectionalLight(0xc9edff, 1.0); fill.position.set(7, 7, -12); scene.add(fill);
const loader = new GLTFLoader();
const fbxLoader = new FBXLoader();
fbxLoader.manager.setURLModifier(url => {
    const path=url.toLowerCase();
    if(path.includes('nrm-metalness'))return asset('characters/textures/neutral-normal.png');
    if(path.includes('roughness-metalness'))return asset('characters/textures/neutral-roughness.png');
    if(path.includes('metalness-metalness'))return asset('characters/textures/neutral-metalness.png');
    return url;
});
const materials = {};
const run = { ready: false, running: false, paused: false, completed: false, chapter: 0, chapterMeter: 0, totalMeter: 0, checkpointIndex: 0, nextSpawn: 38, nextRecovery: 180, lane: 1, y: 0, jumpVelocity: 0, slide: 0, lives: 3, hits: 0, chaser: .24, correct: 0, wrong: 0, checkpoints: 0, organs: 0, itemCount: 0, found: [], used: [new Set(), new Set(), new Set()], items: [], lastTime: 0, lastToast: 0, lastSave: 0, finalSequence: [], muted: true };
const player = new THREE.Group(); scene.add(player); player.position.set(0, 0, 0);
const obstacles = new THREE.Group(); scene.add(obstacles);
const decorations = new THREE.Group(); scene.add(decorations);
const sceneryGroups = [];
const trackDetails = [];
const waterDecorations = [];
const worldDecorInstances = [[],[],[]];
const trackSegments = [];
let lizard = null;
let playerModel = null;
let lizardMixer = null;
let boyModel = null;
let boyMixer = null;
let boyRigBones = [];
let boyBaseY = 0;
let selectedCharacter = 'girl';
let finishTimer = 0;
let gate = null;
const laneX = [-2.25, 0, 2.25];
// Three learning stops per chapter leave long, uninterrupted running segments.
const checkpointsAt = [500, 1000, 1500];
const spawnSpacing = 38;
const chaseStatus = $('chaserBar');

function box(parent, size, color, position, material = null) {
    const mesh = new THREE.Mesh(new THREE.BoxGeometry(...size), material || new THREE.MeshStandardMaterial({ color, roughness: .88 }));
    mesh.position.set(...position); mesh.castShadow = true; mesh.receiveShadow = true; parent.add(mesh); return mesh;
}
function makePlayer() {
    // The player model is loaded from the character selected in the pre-game screen.
}
function makeTrack() {
    const waterMat = new THREE.MeshStandardMaterial({ color: 0x62b6c1, roughness: .42, metalness: .04 });
    const grassMat = new THREE.MeshStandardMaterial({ color: chapters[0].ground, roughness: 1 });
    const boardMat = new THREE.MeshStandardMaterial({ color: chapters[0].deck, roughness: .94 });
    const railMat = new THREE.MeshStandardMaterial({ color: 0x76543d, roughness: .95 });
    box(scene, [46, .4, 220], 0xffffff, [0, -1.05, -72], grassMat);
    for (const side of [-1, 1]) {
        const river = box(scene, [7.4, .08, 220], 0xffffff, [side * 10.6, -.79, -72], waterMat);
        river.userData.phase = side * .8;
        const bank = box(scene, [1.2, .24, 220], 0xffffff, [side * 6.9, -.63, -72], new THREE.MeshStandardMaterial({ color: 0x82976b, roughness: 1 }));
        for (let i = 0; i < 18; i++) {
            const lily = new THREE.Mesh(new THREE.CircleGeometry(.24 + (i % 3) * .05, 7), new THREE.MeshStandardMaterial({ color: i % 2 ? 0x6fa981 : 0x8ac48b, roughness: 1, side: THREE.DoubleSide }));
            lily.rotation.x = -Math.PI / 2; lily.position.set(side * (9.1 + (i % 4) * .75), -.735, -i * 10.4 - 5); lily.userData.phase = i * .7; scene.add(lily); waterDecorations.push(lily);
        }
        for (let i = 0; i < 14; i++) {
            const reed = new THREE.Group(); reed.position.set(side * (7.65 + (i % 3) * .3), -.42, -i * 13 - 7);
            for (let blade = 0; blade < 3; blade++) { const leaf = new THREE.Mesh(new THREE.ConeGeometry(.07, .8 + blade * .12, 4), new THREE.MeshStandardMaterial({ color: blade % 2 ? 0x718f58 : 0x87a85f, roughness: 1 })); leaf.position.set((blade - 1) * .12, .35, 0); leaf.rotation.z = (blade - 1) * .16; reed.add(leaf); }
            scene.add(reed); waterDecorations.push(reed);
        }
    }
    for (let i = 0; i < 13; i++) {
        const seg = new THREE.Group(); seg.position.z = -i * 9.1;
        box(seg, [7.5, .23, 9.1], 0xffffff, [0, -.115, 0], grassMat);
        if (i % 5 === 2) {
            box(seg, [7.5, .1, 9.1], 0xffffff, [0, .05, 0], boardMat);
            for (let plank = 0; plank < 9; plank++) box(seg, [7.45, .035, .12], 0xffffff, [0, .118, -4.05 + plank * 1.01], railMat);
        }
        scene.add(seg); trackSegments.push(seg);
    }
    materials.water = waterMat; materials.grass = grassMat; materials.board = boardMat;
}
function makeGate() {
    const group = new THREE.Group();
    const wood = new THREE.MeshStandardMaterial({ color: 0x795339, roughness: .9 });
    const sign = new THREE.MeshStandardMaterial({ color: 0xffdf8d, roughness: .7 });
    for (const x of [-3.7, 3.7]) box(group, [.25, 3.0, .25], 0xffffff, [x, 1.05, 0], wood);
    box(group, [7.65, .28, .32], 0xffffff, [0, 2.5, 0], wood);
    box(group, [3.3, .82, .16], 0xffffff, [0, 1.95, .12], sign);
    const mark = new THREE.Mesh(new THREE.OctahedronGeometry(.3, 0), new THREE.MeshStandardMaterial({ color: 0x67ad98, roughness: .6 })); mark.position.set(0, 3.0, 0); group.add(mark);
    group.visible = false; scene.add(group); gate = group;
}
function makeWorldDetails() {
    const env = new THREE.Group(); scene.add(env); sceneryGroups.push(env);
    const polluted = new THREE.Group(); scene.add(polluted); sceneryGroups.push(polluted);
    const healthy = new THREE.Group(); scene.add(healthy); sceneryGroups.push(healthy);
    const batch=(group,geometry,material,data)=>{const mesh=new THREE.InstancedMesh(geometry,material,data.length);mesh.castShadow=true;mesh.receiveShadow=true;mesh.instanceMatrix.setUsage(THREE.DynamicDrawUsage);data.forEach((p,i)=>mesh.setMatrixAt(i,new THREE.Matrix4().compose(new THREE.Vector3(p.x,p.y,p.z),new THREE.Quaternion().setFromEuler(new THREE.Euler(0,p.r||0,0)),new THREE.Vector3(p.sx||1,p.sy||1,p.sz||1))));group.add(mesh);worldDecorInstances[sceneryGroups.indexOf(group)].push({inst:mesh,data});};
    const houses=[];const parkHouses=[];const industrial=[];const parkPoles=[];const parkLamps=[];const smoke=[];
    for(let i=0;i<8;i++)for(const side of [-1,1]){
        const z=-i*19-4;houses.push({x:side*9.3,y:.5,z,sx:1,sy:1,sz:1,r:0});parkHouses.push({x:side*10.4,y:.5,z:z-7,sx:.93,sy:.93,sz:.93,r:0});
        if(i%3===0){industrial.push({x:side*12.2,y:.7,z:z-5,sx:1,sy:1,sz:1,r:0});for(let p=0;p<4;p++)smoke.push({x:side*12.2+Math.sin(p*2)*.38,y:2.15+p*.45,z:z-5,sx:.85+p*.2,sy:.85+p*.2,sz:.85+p*.2,r:0});}
        if(i%2===0){parkPoles.push({x:side*6.6,y:1.1,z,sx:1,sy:1,sz:1,r:0});parkLamps.push({x:side*6.6,y:3,z,sx:1,sy:1,sz:1,r:0});}
    }
    const wall=new THREE.MeshStandardMaterial({color:0xe7caaa,roughness:.9});const roof=new THREE.MeshStandardMaterial({color:0x737c7d,roughness:1});const door=new THREE.MeshStandardMaterial({color:0x819ab1,roughness:.9});
    batch(polluted,new THREE.BoxGeometry(2.6,2.3,2.1),wall,houses);batch(polluted,new THREE.ConeGeometry(1.95,1,4),roof,houses.map(p=>({...p,y:2.05,r:Math.PI/4})));batch(polluted,new THREE.BoxGeometry(.46,.76,.09),door,houses.map(p=>({...p,y:-.23,z:p.z-1.08})));
    batch(polluted,new THREE.CylinderGeometry(.25,.32,2.7,6),new THREE.MeshStandardMaterial({color:0x6b777b}),industrial);
    batch(polluted,new THREE.IcosahedronGeometry(.47,1),new THREE.MeshStandardMaterial({color:0xa9aaa8,transparent:true,opacity:.56,roughness:1}),smoke);
    batch(healthy,new THREE.BoxGeometry(2.6,2.3,2.1),new THREE.MeshStandardMaterial({color:0xd9c9a4,roughness:.9}),parkHouses);
    batch(healthy,new THREE.ConeGeometry(1.85,.92,4),new THREE.MeshStandardMaterial({color:0x7a9b77,roughness:1}),parkHouses.map(p=>({...p,y:2.05,r:Math.PI/4})));
    batch(healthy,new THREE.CylinderGeometry(.045,.06,3.5,5),new THREE.MeshStandardMaterial({color:0x7a8c78}),parkPoles);
    batch(healthy,new THREE.SphereGeometry(.22,7,6),new THREE.MeshStandardMaterial({color:0xf9d77e,emissive:0x725723,emissiveIntensity:.3}),parkLamps);
}
function normalizeModel(model, height) {
    model.updateMatrixWorld(true);
    const bounds = new THREE.Box3().setFromObject(model); const size = bounds.getSize(new THREE.Vector3()); const center = bounds.getCenter(new THREE.Vector3());
    const scale = height / Math.max(size.y, size.x, size.z, .001);
    model.scale.setScalar(scale); model.position.set(-center.x * scale, -bounds.min.y * scale, -center.z * scale); model.updateMatrixWorld(true);
}
const seeded = n => { const x = Math.sin(n * 127.1 + 311.7) * 43758.5453; return x - Math.floor(x); };
function addInstancedTemplate(model, count, laneRange, seed, height, speedFactor = 1) {
    normalizeModel(model, height);
    const records = [];
    model.updateMatrixWorld(true);
    model.traverse(child => {
        if (!child.isMesh) return;
        const inst = new THREE.InstancedMesh(child.geometry, child.material, count); inst.castShadow = true; inst.receiveShadow = true; inst.instanceMatrix.setUsage(THREE.DynamicDrawUsage); scene.add(inst);
        const parts = { inst, sourcePos: child.getWorldPosition(new THREE.Vector3()), sourceQuat: child.getWorldQuaternion(new THREE.Quaternion()), sourceScale: child.getWorldScale(new THREE.Vector3()), data: [] };
        for (let i = 0; i < count; i++) {
            const side = seeded(seed + i * 3) > .5 ? 1 : -1;
            const x = side * (laneRange[0] + seeded(seed + i * 3 + 1) * laneRange[1]);
            const y = 0;
            const z = -seeded(seed + i * 3 + 2) * 148 - 4;
            const s = .76 + seeded(seed + i * 9 + 3) * .62;
            parts.data.push({ x, y, z, s });
            const matrix = new THREE.Matrix4();
            const pos = new THREE.Vector3(x + parts.sourcePos.x * s, y + parts.sourcePos.y * s, z + parts.sourcePos.z * s);
            matrix.compose(pos, parts.sourceQuat, new THREE.Vector3(parts.sourceScale.x * s, parts.sourceScale.y * s, parts.sourceScale.z * s)); inst.setMatrixAt(i, matrix);
        }
        records.push(parts);
    });
    sceneryGroups.push({ isInstances: true, records, speedFactor });
}
async function loadGLTF(path, label, progressStart = 0, progressEnd = 100) {
    return new Promise((resolve, reject) => loader.load(asset(path), result => { resolve(result); }, event => {
        const fraction=event.total?event.loaded/event.total:0;
        updateLoading(progressStart+fraction*(progressEnd-progressStart),`${label} · ${Math.round(fraction*100)}%`);
    }, reject));
}
async function loadFBX(path, label, progressStart = 0, progressEnd = 100) {
    return new Promise((resolve, reject) => fbxLoader.load(asset(path), result => resolve(result), event => {
        const fraction=event.total?event.loaded/event.total:0;
        updateLoading(progressStart+fraction*(progressEnd-progressStart),`${label} · ${Math.round(fraction*100)}%`);
    }, reject));
}
function updateLoading(value, detail) {
    $('loadProgress').style.width = `${Math.max(0, Math.min(100, value))}%`;
    $('loadPercent').textContent = `${Math.round(value)}%`; if (detail) $('loadingDetail').textContent = detail;
}
function captureCharacterPortraits(entries) {
    let portraitRenderer = null;
    try {
        portraitRenderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, preserveDrawingBuffer: true });
        portraitRenderer.setSize(280, 320, false);
        portraitRenderer.setPixelRatio(1);
        portraitRenderer.outputColorSpace = THREE.SRGBColorSpace;
        portraitRenderer.toneMapping = THREE.ACESFilmicToneMapping;
        portraitRenderer.toneMappingExposure = 1.1;
        const portraitScene = new THREE.Scene();
        portraitScene.add(new THREE.HemisphereLight(0xf3fbff, 0x798f79, 2.2));
        const key = new THREE.DirectionalLight(0xfff7ea, 2.5);
        key.position.set(1.6, 3.2, 4.2);
        portraitScene.add(key);
        const rim = new THREE.DirectionalLight(0xd2eeff, 1.1);
        rim.position.set(-2.2, 2.0, -3.0);
        portraitScene.add(rim);
        const portraitCam = new THREE.PerspectiveCamera(32, 280 / 320, 0.1, 25);

        for (const { model, imgId, fallbackId } of entries) {
            if (!model) continue;
            const imgEl = $(imgId);
            const fallbackEl = $(fallbackId);
            if (!imgEl) continue;
            const prevParent = model.parent;
            const prevPos = model.position.clone();
            const prevRotY = model.rotation.y;
            const prevVisible = model.visible;

            portraitScene.add(model);
            model.visible = true;
            model.rotation.y = 0.18;
            model.updateMatrixWorld(true);
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());
            const dist = Math.max(size.y, size.x, 1) * 2.05;
            portraitCam.position.set(center.x, center.y + size.y * 0.06, center.z + dist);
            portraitCam.lookAt(center.x, center.y + size.y * 0.04, center.z);
            portraitRenderer.render(portraitScene, portraitCam);
            imgEl.src = portraitRenderer.domElement.toDataURL('image/png');
            imgEl.hidden = false;
            if (fallbackEl) fallbackEl.hidden = true;

            if (prevParent) prevParent.add(model);
            model.position.copy(prevPos);
            model.rotation.y = prevRotY;
            model.visible = prevVisible;
        }
    } catch {
        // Keep clean SVG fallback if offscreen WebGL snapshot is unavailable.
    } finally {
        if (portraitRenderer) {
            portraitRenderer.dispose();
            portraitRenderer.forceContextLoss?.();
        }
    }
}
async function prepareAssets() {
    try {
        $('loadingTitle').textContent = 'Memuat aset lokal…';
        const lizardData = await loadGLTF('animals/monitor-lizard.glb', 'Memuat biawak', 3, 24);
        lizard = lizardData.scene; normalizeModel(lizard, 5.5); lizard.position.set(0, 0, 3.3); lizard.rotation.y = Math.PI; scene.add(lizard);
        lizardMixer = lizardData.animations?.length ? new THREE.AnimationMixer(lizard) : null;
        if (lizardMixer) lizardData.animations.forEach(clip => lizardMixer.clipAction(clip).play());
        updateLoading(24, 'Biawak siap. Memuat karakter pilihan…');
        const characterData = await loadGLTF('characters/girl.glb', 'Memuat karakter perempuan', 18, 28);
        playerModel = characterData.scene;
        playerModel.updateMatrixWorld(true);
        const bounds = new THREE.Box3().setFromObject(playerModel);
        const size = bounds.getSize(new THREE.Vector3());
        const center = bounds.getCenter(new THREE.Vector3());
        const scale = 1.95 / Math.max(size.y, .001);
        playerModel.scale.setScalar(scale);
        playerModel.position.set(-center.x * scale, -bounds.min.y * scale, -center.z * scale);
        playerModel.rotation.y = Math.PI;
        playerModel.traverse(node => { if (node.isMesh) { node.castShadow = true; node.receiveShadow = true; } });
        player.add(playerModel);
        playerModel.visible = false;
        boyModel = await loadFBX('characters/boy-character.fbx', 'Memuat karakter laki-laki', 28, 32);
        boyModel.updateMatrixWorld(true);
        const boyBounds = new THREE.Box3().setFromObject(boyModel);
        const boySize = boyBounds.getSize(new THREE.Vector3());
        const boyCenter = boyBounds.getCenter(new THREE.Vector3());
        const boyScale = 1.95 / Math.max(boySize.y, .001);
        boyModel.scale.setScalar(boyScale);
        boyModel.position.set(-boyCenter.x * boyScale, -boyBounds.min.y * boyScale, -boyCenter.z * boyScale);
        boyBaseY = boyModel.position.y;
        boyModel.rotation.y = Math.PI;
        boyModel.traverse(node => { if (node.isMesh) { node.castShadow = true; node.receiveShadow = true; } });
        boyMixer = boyModel.animations?.length ? new THREE.AnimationMixer(boyModel) : null;
        if (boyMixer) boyModel.animations.forEach(clip => boyMixer.clipAction(clip).play());
        boyModel.traverse(node => { if (node.isBone && /(arm|leg|thigh|calf|forearm)/i.test(node.name)) boyRigBones.push({bone:node,base:node.rotation.x,phase:boyRigBones.length%2?Math.PI:0}); });
        player.add(boyModel); boyModel.visible = false;
        const selectCharacter = gender => {
            selectedCharacter = gender;
            document.querySelectorAll('.rr-character-option').forEach(card => card.classList.toggle('is-selected', card.id === `${gender}CharacterCard`));
            $('boyUnavailable').hidden = gender !== 'boy'; $('girlCharacterSelected').hidden = gender !== 'girl';
            $('characterStartButton').disabled = false; playerModel.visible = gender === 'girl'; boyModel.visible = gender === 'boy';
        };
        $('boyCharacterCard').addEventListener('click', () => selectCharacter('boy'));
        $('girlCharacterCard').addEventListener('click', () => selectCharacter('girl'));
        captureCharacterPortraits([
            { model: boyModel, imgId: 'boyCharacterPreview', fallbackId: 'boyCharacterFallback' },
            { model: playerModel, imgId: 'girlCharacterPreview', fallbackId: 'girlCharacterFallback' }
        ]);
        updateLoading(28, 'Karakter siap. Menyiapkan lingkungan…');
        const nature = [
            ['environment/glTF/CommonTree_1.gltf','Pohon hutan',15,[7.4,5.5],2.9,11],
            ['environment/glTF/CommonTree_3.gltf','Pohon rawa',13,[8.0,5.8],2.5,22],
            ['environment/glTF/Bush_Common.gltf','Semak',18,[6.1,5.5],1.25,33],
            ['environment/glTF/Fern_1.gltf','Pakis rawa',18,[5.9,5.5],.8,44],
            ['environment/glTF/Rock_Medium_1.gltf','Batu sungai',14,[5.7,5.8],.8,55],
            ['environment/glTF/Grass_Common_Short.gltf','Rumput',20,[5.4,6.2],.58,66]
        ];
        for (let i = 0; i < nature.length; i++) {
            const [path,label,count,range,height,seed] = nature[i]; const start=32+i/nature.length*64; const end=32+(i+1)/nature.length*64; const data = await loadGLTF(path,`Memuat ${label.toLowerCase()}`,start,end);
            addInstancedTemplate(data.scene,count,range,seed,height); updateLoading(32 + (i + 1) / nature.length * 64,`${label} siap (${i+1}/${nature.length})`);
        }
        $('loadingTitle').textContent = 'Petualangan siap!'; updateLoading(100,'Semua model lokal berhasil dimuat.');
        run.ready = true; $('loadingScreen').hidden = true; $('startScreen').hidden = false; $('startButton').focus(); $('runStatus').textContent = 'Aset 3D lokal siap';
        const saved=readSaved();if(saved&&!saved.completed&&saved.lives>0&&saved.chapter<3){$('continueSaved').hidden=false;$('continueSaved').onclick=resumeSaved;}
    } catch (error) {
        console.error('Respiratory Run asset load failed', error);
        $('loadingTitle').textContent = 'Aset belum berhasil dimuat';
        $('loadingDetail').textContent = 'Periksa file lokal di public/assets/respiratory-run lalu muat ulang halaman.';
        $('runStatus').textContent = 'Pemuatan aset gagal';
    }
}
function resize() {
    const width = canvas.clientWidth || 800; const height = canvas.clientHeight || 520;
    renderer.setSize(width,height,false); camera.aspect = width / height; camera.updateProjectionMatrix();
}
function configureChapter(index) {
    run.chapter = index; scene.background.setHex(chapters[index].sky); scene.fog.color.setHex(chapters[index].sky);
    materials.grass.color.setHex(chapters[index].ground); materials.board.color.setHex(chapters[index].deck);
    materials.water.color.setHex(index === 1 ? 0x829899 : index === 2 ? 0x70c4cb : 0x62b6c1);
    // Set A: riparian forest; set B: roadside and smoke; set C: green neighborhood and exercise path.
    sceneryGroups.filter(g => !g.isInstances).forEach((g,i) => g.visible = i === index);
    document.body.dataset.chapter = String(index);
    $('chapterKicker').textContent = `CHAPTER ${index + 1}`; $('chapterName').textContent = chapters[index].title;
    $('headerChapter').textContent = chapters[index].title.toUpperCase();
}
function showToast(text, kind = '') {
    const el = $('gameToast'); el.textContent = text; el.className = `rr-toast is-visible ${kind}`; run.lastToast = performance.now();
}
function playTone(correct) {
    if (run.muted) return;
    try { const ctx = new (window.AudioContext || window.webkitAudioContext)(); const osc = ctx.createOscillator(); const gain = ctx.createGain(); osc.type='sine'; osc.frequency.value=correct?660:260; gain.gain.setValueAtTime(.055,ctx.currentTime); gain.gain.exponentialRampToValueAtTime(.001,ctx.currentTime+.17); osc.connect(gain).connect(ctx.destination); osc.start(); osc.stop(ctx.currentTime+.18); osc.onended=()=>ctx.close(); } catch {}
}
function makeCollectibleMesh(item) {
    const g = new THREE.Group();
    const color = item.type === 'organ' ? 0xf2a2b5 : item.type === 'air' ? 0x91d2c6 : 0xf6d279;
    const badge = new THREE.Mesh(new THREE.OctahedronGeometry(.39,0),new THREE.MeshStandardMaterial({color,roughness:.48,metalness:.05})); g.add(badge);
    const inner = item.type === 'organ' ? new THREE.Mesh(new THREE.SphereGeometry(.19,8,6),new THREE.MeshStandardMaterial({color:0xffe5e9,roughness:.6})) : new THREE.Mesh(new THREE.TorusGeometry(.16,.055,6,10),new THREE.MeshStandardMaterial({color:0xffffff,roughness:.6}));
    if(item.type==='organ'){ inner.scale.set(.72,1.2,.68); inner.position.set(0,-.04,.22); } else inner.position.z=.22;
    g.add(inner); const stem=box(g,[.045,.31,.045],0xffffff,[0,-.36,0],new THREE.MeshStandardMaterial({color:0x72aa84})); stem.rotation.z=.25;
    g.userData.item=item; return g;
}
function makeObstacleMesh(type) {
    const g = new THREE.Group();
    if(type==='log') { const m=new THREE.Mesh(new THREE.CylinderGeometry(.3,.36,2.2,7),new THREE.MeshStandardMaterial({color:0x8b5d3b,roughness:1}));m.rotation.z=Math.PI/2;m.position.y=.38;g.add(m); }
    if(type==='smoke') { for(let i=0;i<5;i++){const p=new THREE.Mesh(new THREE.IcosahedronGeometry(.34+(i%2)*.14,1),new THREE.MeshStandardMaterial({color:i%2?0x9e9f9f:0xbababa,transparent:true,opacity:.68,roughness:1}));p.position.set(Math.sin(i*2)*.36,.25+i*.4,0);g.add(p);} }
    if(type==='hanging') { box(g,[1.35,.34,.55],0xffffff,[0,1.28,0],new THREE.MeshStandardMaterial({color:0x9b643d,roughness:1})); for(const x of [-.48,.48])box(g,[.1,.85,.1],0xffffff,[x,1.79,0],new THREE.MeshStandardMaterial({color:0x725d49,roughness:1})); }
    if(type==='roll') { const branch=new THREE.Mesh(new THREE.CylinderGeometry(.14,.19,2.5,8),new THREE.MeshStandardMaterial({color:0x795536,roughness:1}));branch.rotation.z=Math.PI/2;branch.position.y=1.2;g.add(branch);for(const x of [-.82,.82]){const twig=new THREE.Mesh(new THREE.CylinderGeometry(.07,.1,.52,7),branch.material);twig.position.set(x,.79,0);twig.rotation.z=x<0?.45:-.45;g.add(twig);} }
    if(type==='stone') { const m=new THREE.Mesh(new THREE.DodecahedronGeometry(.62,0),new THREE.MeshStandardMaterial({color:0x8d9a8a,roughness:1}));m.position.y=.42;m.scale.set(1.1,.75,1.05);m.castShadow=true;g.add(m); }
    if(type==='waste') { for(let i=0;i<4;i++){const m=new THREE.Mesh(new THREE.BoxGeometry(.38,.48,.42),new THREE.MeshStandardMaterial({color:[0xe5ae5a,0x7bb5a8,0xf0d87c,0xb1bdc0][i],roughness:.8}));m.position.set((i%2)*.3-.15,.25+Math.floor(i/2)*.18,(i%2)*.18);m.rotation.y=i*.47;g.add(m);} }
    g.userData.type=type; return g;
}
function spawnItem() {
    if(run.chapterMeter<run.nextSpawn)return;
    const pattern=Math.floor(run.nextSpawn/spawnSpacing);
    run.nextSpawn += spawnSpacing;
    const obstacleType=run.chapter===0?['log','stone','hanging','roll'][pattern%4]:run.chapter===1?['smoke','waste','stone','roll'][pattern%4]:['hanging','waste','log','roll'][pattern%4];
    const lane=(pattern*7+2)%3;
    const obstacle=makeObstacleMesh(obstacleType);obstacle.position.set(laneX[lane],0,-66);obstacle.userData.lane=lane;obstacle.userData.kind='obstacle';obstacles.add(obstacle);run.items.push(obstacle);
    const collectLane=(lane+1+(pattern%2))%3;const pool=run.chapter===0?[['Organ hidung','organ','Hidung'],['Organ trakea','organ','Trakea'],['Organ bronkus','organ','Bronkus'],['Organ alveolus','organ','Alveolus']]:run.chapter===1?[['Udara bersih','air','Udara bersih'],['Penjaga hijau','air','Pohon'],['Oksigen','air','Oksigen']]:[['Kebiasaan sehat','habit','Aktif bergerak'],['Lingkungan bebas asap','habit','Bebas asap'],['Air untuk tubuh','habit','Minum air']];
    const item=pool[pattern%pool.length];const pickup=makeCollectibleMesh({id:`${run.chapter}-${pattern}`,type:item[1],name:item[2]});pickup.position.set(laneX[collectLane],.95,-73);pickup.userData.lane=collectLane;pickup.userData.kind='collect';obstacles.add(pickup);run.items.push(pickup);
}
function shiftPlayer(direction) { if(!run.running||run.paused)return;run.lane=Math.max(0,Math.min(2,run.lane+direction)); }
function jump() { if(!run.running||run.paused||run.y>.02||run.slide>0)return;run.jumpVelocity=7.2;playTone(true); }
function slide() { if(!run.running||run.paused||run.y>.02)return;run.slide=.78; }
function doMove(key) { if(key==='left')shiftPlayer(-1);if(key==='right')shiftPlayer(1);if(key==='jump')jump();if(key==='slide')slide(); }
function setHud() {
    $('checkpointCount').textContent=`${run.checkpointIndex+1}/3`;
    $('collectCount').textContent=String(run.found.length); $('lifeCount').textContent='♥'.repeat(run.lives)+'♡'.repeat(3-run.lives);
    $('distanceLabel').textContent=`${Math.round(run.totalMeter)} m`;
    $('progressBar').style.width=`${Math.min(100,run.chapterMeter/1500*100)}%`;
    chaseStatus.style.width=`${Math.min(100,run.chaser*100)}%`;
    $('chaserDistance').textContent=`${Math.max(2,Math.round((lizard?.position.z||4.9-run.chaser*4.8)*2.4))} m`;
    gate.position.set(0,0,-Math.max(1,Math.min(72,(checkpointsAt[run.checkpointIndex]-run.chapterMeter)*.13)));
    gate.visible=run.running&&!run.paused&&checkpointsAt[run.checkpointIndex]-run.chapterMeter<22;
}
function hitObstacle(item) {
    if(item.userData.hit)return;item.userData.hit=true;
    if(item.userData.type==='log'&&run.y>.65||['hanging','roll'].includes(item.userData.type)&&run.slide>0){item.visible=false;run.chaser=Math.max(0,run.chaser-.07);showToast('Hebat, kamu berhasil menghindar!','good');return;}
    run.hits++;run.lives=Math.max(0,run.lives-1);run.chaser=Math.min(1,run.chaser+.34);run.slowUntil=performance.now()+1200;player.userData.stumbleUntil=performance.now()+520;canvas.classList.remove('rr-hit-flash');void canvas.offsetWidth;canvas.classList.add('rr-hit-flash');playTone(false);
    showToast(run.hits===1?'Kamu tersandung! Biawak mendekat—hindari rintangan berikutnya.':item.userData.type==='smoke'?'Biawak menangkapmu! Jauhi asap dan cari udara lebih bersih.':'Biawak menangkapmu setelah kamu tersandung lagi.','bad');
    if(run.hits>=2&&run.chaser>=.82)finish(false);
}
function handleItem(item, dt) {
    item.position.z+=dt*(run.currentSpeed||8.2);
    if(item.userData.kind==='collect')item.rotation.y+=dt*1.6;
    if(!item.userData.hit&&item.userData.lane===run.lane&&item.position.z>-.05&&item.position.z<1.45){
        if(item.userData.kind==='collect'){item.userData.hit=true;item.visible=false;const found=item.userData.item;run.found.push(found.name);run.itemCount++;if(found.type==='organ')run.organs++;run.chaser=Math.max(0,run.chaser-.025);showToast(`${found.name} ditemukan · ${found.type==='organ'?'Bagian jalur udara':found.type==='air'?'Udara yang lebih bersih':'Kebiasaan baik'}`,'good');playTone(true);persist();}
        else if(item.userData.type==='smoke'&&run.lane!==item.userData.lane){}else hitObstacle(item);
    }
    if(item.userData.kind==='obstacle'&&item.position.z>-.05&&item.position.z<1.45&&!item.userData.hit&&item.userData.lane===run.lane)hitObstacle(item);
}
function makeFinalQuestion() {
    if(run.chapter===0)return {final:true,type:'order',part:sectionNames[0],question:'Susun jalur udara dari pintu masuk hingga menuju paru-paru.',hint:'Mulai dari organ yang berada di wajah, lalu ikuti saluran ke arah dalam.',items:['Hidung','Faring','Laring','Trakea'],answer:['Hidung','Faring','Laring','Trakea'],explanation:'Urutan awal jalur udara adalah hidung, faring, laring, trakea.',difficulty:'tantangan'};
    if(run.chapter===1)return {final:true,type:'choice',part:sectionNames[1],question:'Asap tebal muncul dekat tempat bermain. Pilih tindakan paling aman.',hint:'Utamakan mengurangi paparan dan minta bantuan orang dewasa.',options:['Menjauh ke tempat berudara lebih bersih dan memberi tahu orang dewasa','Tetap bermain agar terbiasa','Mendekati sumber asap','Membakar sampah lain supaya cepat selesai'],answer:0,explanation:'Menjauh dari asap mengurangi paparan. Beri tahu orang dewasa agar dapat membantu.',difficulty:'tantangan'};
    return {final:true,type:'multi',part:sectionNames[2],question:'Pilih tiga kebiasaan yang mendukung kesehatan pernapasan.',hint:'Pilih kegiatan yang aman, aktif, dan menjauhi sumber polusi.',options:['Berolahraga sesuai kemampuan','Menjauhi asap rokok','Membakar sampah setiap hari','Memilih tempat bermain dengan udara lebih bersih','Bermain dekat knalpot'],answer:[0,1,3],explanation:'Aktif bergerak, menjauhi asap, dan memilih lingkungan yang lebih bersih membantu menjaga kesehatan pernapasan.',difficulty:'tantangan'};
}
function chooseQuestion() {
    const list=bank[run.chapter];let available=list.filter(q=>!run.used[run.chapter].has(q[0]));if(!available.length){run.used[run.chapter].clear();available=list;}
    const q=available[Math.floor(Math.random()*available.length)];run.used[run.chapter].add(q[0]);
    return {id:q[0],part:sectionNames[run.chapter],question:q[1],options:q[2],answer:q[3],explanation:q[4],hint:q[5],difficulty:q[6],final:false,type:'choice'};
}
let currentQuestion=null;let selectedAnswer=null;let selectedMany=[];let ordered=[];let quizDone=false;
function openQuiz() {
    run.running=false;run.paused=true;pauseBackgroundMusic();currentQuestion=chooseQuestion();selectedAnswer=null;selectedMany=[];ordered=[];quizDone=false;
    $('quizPart').textContent=currentQuestion.final?`TANTANGAN AKHIR · CHAPTER ${run.chapter+1}`:`POS KUIS ${run.checkpointIndex+1} · BAGIAN ${String.fromCharCode(65+run.chapter)}`;
    $('quizCounter').textContent=`${chapters[run.chapter].title}`;$('quizQuestion').textContent=currentQuestion.question;
    $('quizTitle').textContent=currentQuestion.final?'Tantangan akhir':'Baca dengan teliti';$('hintBox').hidden=true;$('hintBox').textContent='';$('quizFeedback').hidden=true;$('continueButton').hidden=true;$('checkAnswer').hidden=false;$('hintButton').hidden=false;$('checkAnswer').disabled=true;$('checkAnswer').textContent=currentQuestion.type==='order'?'Periksa urutan':currentQuestion.type==='multi'?'Periksa pilihan':'Periksa jawaban';
    const list=$('answerList');list.replaceChildren();
    if(currentQuestion.type==='order'){
        const instructions=document.createElement('p');instructions.className='rr-order-help';instructions.textContent='Klik bagian sesuai urutan jalur udara:';list.append(instructions);
        const options=[...currentQuestion.items].sort(()=>Math.random()-.5);options.forEach(label=>{const b=document.createElement('button');b.type='button';b.className='rr-answer';b.textContent=label;b.addEventListener('click',()=>{if(quizDone||ordered.includes(label))return;ordered.push(label);b.classList.add('is-selected');b.disabled=true;b.textContent=`${ordered.length}. ${label}`;$('orderCurrent').textContent=`Urutanmu: ${ordered.join(', ')}`;$('checkAnswer').disabled=ordered.length!==currentQuestion.items.length;});list.append(b);});
        const current=document.createElement('p');current.className='rr-order-current';current.id='orderCurrent';current.textContent='Urutanmu: belum dipilih';list.append(current);
    } else currentQuestion.options.forEach((text,index)=>{const b=document.createElement('button');b.type='button';b.className='rr-answer';b.dataset.index=String(index);b.innerHTML=`<span>${String.fromCharCode(65+index)}</span><b>${text}</b>`;b.addEventListener('click',()=>{if(quizDone)return;if(currentQuestion.type==='multi'){selectedMany=selectedMany.includes(index)?selectedMany.filter(n=>n!==index):[...selectedMany,index];b.classList.toggle('is-selected');$('checkAnswer').disabled=selectedMany.length!==3;}else{selectedAnswer=index;list.querySelectorAll('.rr-answer').forEach(x=>x.classList.toggle('is-selected',x===b));$('checkAnswer').disabled=false;}});list.append(b);});
    $('hintButton').onclick=()=>{$('hintBox').hidden=false;$('hintBox').textContent=`💡 Petunjuk: ${currentQuestion.hint}`;$('hintButton').disabled=true;};
    $('checkAnswer').onclick=checkQuiz;$('continueButton').onclick=continueAfterQuiz;
    $('quizScreen').hidden=false;setHud();
}
function checkQuiz() {
    if(quizDone)return;const q=currentQuestion;let correct=false;
    if(q.type==='order')correct=ordered.every((x,i)=>x===q.answer[i]);
    else if(q.type==='multi')correct=[...selectedMany].sort().join(',')===[...q.answer].sort().join(',');
    else correct=selectedAnswer===q.answer;
    quizDone=true;run.checkpoints++;if(correct){run.correct++;run.chaser=Math.max(0,run.chaser-.13);}else{run.wrong++;run.chaser=Math.min(.86,run.chaser+.12);}
    playTone(correct);const feedback=$('quizFeedback');feedback.hidden=false;feedback.className=`rr-feedback ${correct?'is-good':'is-wrong'}`;feedback.innerHTML=`<b>${correct?'Hebat! Jawabanmu benar!':'Belum tepat, yuk pelajari lagi!'}</b><span>${q.explanation}</span>`;
    $('answerList').querySelectorAll('.rr-answer').forEach((button,index)=>{button.disabled=true;if(q.type==='choice'&&index===q.answer)button.classList.add('is-correct');});
    $('checkAnswer').hidden=true;$('hintButton').hidden=true;$('continueButton').hidden=false;$('continueButton').focus();setHud();persist();
}
function continueAfterQuiz() {
    $('quizScreen').hidden=true;run.paused=false;
    if(run.checkpointIndex===2){if(run.chapter===2){finish(true);return;}run.chapter++;run.chapterMeter=0;run.nextSpawn=spawnSpacing;run.nextRecovery=180;run.checkpointIndex=0;configureChapter(run.chapter);showToast(`Chapter ${run.chapter+1} dimulai: ${chapters[run.chapter].subtitle}`,'good');}
    else run.checkpointIndex++;
    run.running=true;playBackgroundMusic();setHud();persist();
}
function persist() {
    try{localStorage.setItem(('jelita-respiratory-run-progress:' + document.body.dataset.progressOwner),JSON.stringify({version:2,correct:run.correct,wrong:run.wrong,found:run.found,organs:run.organs,itemCount:run.itemCount,hits:run.hits,checkpoints:run.checkpoints,chapter:run.chapter,chapterMeter:run.chapterMeter,totalMeter:run.totalMeter,checkpointIndex:run.checkpointIndex,nextSpawn:run.nextSpawn,lane:run.lane,lives:run.lives,chaser:run.chaser,used:run.used.map(s=>[...s]),completed:run.completed,savedAt:Date.now()}));run.lastSave=performance.now();}catch{}
}
function readSaved(){try{return JSON.parse(localStorage.getItem(('jelita-respiratory-run-progress:' + document.body.dataset.progressOwner))||'null');}catch{return null;}}
function resumeSaved(){
    const s=readSaved();if(!s||s.version!==2||s.completed||s.lives<1||s.chapter>2)return resetGame();
    run.running=false;run.paused=false;run.completed=false;run.chapter=s.chapter;run.chapterMeter=s.chapterMeter||0;run.totalMeter=s.totalMeter||0;run.checkpointIndex=Math.min(2,s.checkpointIndex||0);run.nextSpawn=s.nextSpawn||spawnSpacing;run.lane=Math.max(0,Math.min(2,s.lane??1));run.lives=Math.min(3,s.lives||3);run.hits=s.hits||0;run.chaser=Math.max(0,Math.min(.9,s.chaser||.24));run.correct=s.correct||0;run.wrong=s.wrong||0;run.checkpoints=s.checkpoints||0;run.organs=s.organs||0;run.itemCount=s.itemCount||0;run.found=Array.isArray(s.found)?s.found:[];run.used=Array.isArray(s.used)?s.used.map(items=>new Set(items)): [new Set(),new Set(),new Set()];
    $('startScreen').hidden=true;$('characterScreen').hidden=true;$('instructionsScreen').hidden=true;$('resultScreen').hidden=true;$('gameHud').hidden=false;$('pauseButton').disabled=false;player.visible=true;if(playerModel){playerModel.visible=true;playerModel.rotation.set(0,Math.PI,0);}run.nextRecovery=run.chapterMeter+180;player.position.set(laneX[run.lane],0,0);player.rotation.set(0,0,0);player.scale.set(1,1,1);configureChapter(run.chapter);run.running=true;run.lastTime=performance.now();setHud();playBackgroundMusic();
}
function showResult(victory) {
    pauseBackgroundMusic();
    run.running=false;run.paused=true;run.completed=victory;$('quizScreen').hidden=true;$('pauseScreen').hidden=true;$('gameHud').hidden=true;
    $('resultScreen').hidden=false;$('resultIcon').textContent=victory?'🌟':'🦎';$('resultKicker').textContent=victory?'MISI SELESAI':'PERJALANAN TERHENTI';$('resultTitle').textContent=victory?'Udara bersih berhasil diselamatkan!':'Biawak mendekat!';
    $('resultCopy').textContent=victory?'Kamu sudah menjelajahi tiga chapter dan menyelesaikan tantangan menjaga pernapasan. Hebat!':'Perjalananmu berhenti kali ini. Pelajari kembali petunjuknya lalu coba lagi.';
    $('resultDistance').textContent=`${Math.round(run.totalMeter)} m`;$('resultOrgans').textContent=run.organs;$('resultObjects').textContent=run.itemCount;$('resultCorrect').textContent=run.correct;$('resultWrong').textContent=run.wrong;$('resultChapter').textContent=String(run.chapter+1);
    const learn=$('resultLearning');learn.innerHTML=`<b>Yang sudah kamu pelajari</b><p>${run.found.length?`Kamu menemukan: ${[...new Set(run.found)].join(', ')}.`:'Kumpulkan simbol edukatif pada perjalanan berikutnya.'}</p><p>Jawaban benar ${run.correct} dari ${run.correct+run.wrong} tantangan.</p>`;
    $('restartButton').onclick=()=>{resetGame();};persist();
}
function finish(victory) {
    if(victory){showResult(true);return;}
    run.running=false;run.paused=true;run.completed=false;$('quizScreen').hidden=true;$('pauseScreen').hidden=true;$('gameHud').hidden=true;
    run.finalSequence={started:performance.now(),originZ:lizard?.position.z??3.3};
    if(finishTimer)clearTimeout(finishTimer);
    finishTimer=setTimeout(()=>{run.finalSequence=null;showResult(false);},1250);
}
function resetGame() {
    if(finishTimer)clearTimeout(finishTimer);finishTimer=0;run.finalSequence=null;
    localStorage.removeItem(('jelita-respiratory-run-progress:' + document.body.dataset.progressOwner));run.running=false;run.paused=false;run.completed=false;run.chapter=0;run.chapterMeter=0;run.totalMeter=0;run.checkpointIndex=0;run.nextSpawn=spawnSpacing;run.nextRecovery=180;run.lane=1;run.y=0;run.jumpVelocity=0;run.slide=0;run.lives=3;run.hits=0;run.chaser=.24;run.correct=0;run.wrong=0;run.checkpoints=0;run.organs=0;run.itemCount=0;run.found=[];run.used=[new Set(),new Set(),new Set()];$('continueSaved').hidden=true;
    for(const item of run.items)obstacles.remove(item);run.items=[];
    $('resultScreen').hidden=true;$('startScreen').hidden=true;$('characterScreen').hidden=true;$('instructionsScreen').hidden=true;$('gameHud').hidden=false;$('pauseButton').disabled=false;player.position.set(0,0,0);player.rotation.set(0,0,0);player.scale.set(1,1,1);player.visible=true;player.userData.stumbleUntil=0;if(playerModel){playerModel.visible=selectedCharacter==='girl';playerModel.rotation.set(0,Math.PI,0);}if(boyModel)boyModel.visible=selectedCharacter==='boy';if(lizard){lizard.position.set(0,0,3.3);lizard.rotation.set(0,Math.PI,0);}configureChapter(0);run.running=true;run.lastTime=performance.now();setHud();playBackgroundMusic();
}
function openPause() { if(!run.running)return;run.running=false;run.paused=true;pauseBackgroundMusic();$('pauseScreen').hidden=false;$('resumeButton').onclick=()=>{$('pauseScreen').hidden=true;run.paused=false;run.running=true;run.lastTime=performance.now();playBackgroundMusic();}; }
function update(dt,time) {
    if(run.running){
        const speed=(8.4+Math.min(3.6,run.totalMeter*.012))*(performance.now() < (run.slowUntil||0) ? .55 : 1);run.currentSpeed=speed;run.chapterMeter+=speed*dt;run.totalMeter+=speed*dt;
        for(const seg of trackSegments){seg.position.z+=speed*dt;if(seg.position.z>7)seg.position.z-=trackSegments.length*9.1;}
        for(const record of trackDetails){for(let i=0;i<record.data.length;i++){const p=record.data[i];p.z+=speed*dt;if(p.z>7)p.z-=118.3;record.inst.setMatrixAt(i,new THREE.Matrix4().makeTranslation(p.x,p.y,p.z));}record.inst.instanceMatrix.needsUpdate=true;}
        for(const record of worldDecorInstances[run.chapter]){for(let i=0;i<record.data.length;i++){const p=record.data[i];p.z+=speed*dt;if(p.z>14)p.z-=166;record.inst.setMatrixAt(i,new THREE.Matrix4().compose(new THREE.Vector3(p.x,p.y,p.z),new THREE.Quaternion().setFromEuler(new THREE.Euler(0,p.r||0,0)),new THREE.Vector3(p.sx||1,p.sy||1,p.sz||1)));}record.inst.instanceMatrix.needsUpdate=true;}
        for(const group of sceneryGroups){if(group.isInstances){for(const record of group.records){const inst=record.inst;for(let i=0;i<record.data.length;i++){const data=record.data[i];data.z+=speed*dt*group.speedFactor;if(data.z>18)data.z-=166;const p=new THREE.Vector3(data.x+record.sourcePos.x*data.s,data.y+record.sourcePos.y*data.s,data.z+record.sourcePos.z*data.s);const s=new THREE.Vector3(record.sourceScale.x*data.s,record.sourceScale.y*data.s,record.sourceScale.z*data.s);inst.setMatrixAt(i,new THREE.Matrix4().compose(p,record.sourceQuat,s));}inst.instanceMatrix.needsUpdate=true;}}}
        if(run.chapterMeter>=run.nextSpawn)spawnItem();
        for(let i=run.items.length-1;i>=0;i--){const it=run.items[i];handleItem(it,dt);if(it.position.z>13){obstacles.remove(it);run.items.splice(i,1);}}
        if(run.jumpVelocity!==0||run.y>0){run.y=Math.max(0,run.y+run.jumpVelocity*dt);run.jumpVelocity-=18*dt;if(run.y===0)run.jumpVelocity=0;}
        if(run.slide>0)run.slide=Math.max(0,run.slide-dt);
        player.position.x+=(laneX[run.lane]-player.position.x)*Math.min(1,dt*13);player.position.y=run.y+(run.slide>0?-.28:Math.abs(Math.sin(time*.014))*.035);player.scale.y=run.slide>0?.58:1;
        const stumbled=performance.now()<(player.userData.stumbleUntil||0);if(run.slide>0){player.rotation.z=((.78-run.slide)/.78)*Math.PI*2;}else player.rotation.z+=( (stumbled?-.25:0)-player.rotation.z)*Math.min(1,dt*9);
        if(playerModel){playerModel.rotation.z=run.slide>0?Math.sin(time*.03)*.42:Math.sin(time*.012)*.025+(stumbled ? .16 : 0);playerModel.rotation.x=run.slide>0?-.32:0;}
        if(boyModel){boyModel.position.y=boyBaseY+(run.slide>0?0:Math.abs(Math.sin(time*.018))*.035);boyModel.rotation.z=run.slide>0?Math.sin(time*.03)*.42:Math.sin(time*.012)*.025+(stumbled ? .16 : 0);boyModel.rotation.x=run.slide>0?-.32:0;if(boyMixer)boyMixer.update(dt);else boyRigBones.forEach(({bone,base,phase})=>{bone.rotation.x=base+Math.sin(time*.018+phase)*.42;});}
        if(run.chapterMeter>=run.nextRecovery){run.chaser=Math.max(.12,run.chaser-.045);run.nextRecovery+=180;}
        if(lizard){lizard.position.x+=(player.position.x*.78-lizard.position.x)*Math.min(1,dt*2.2);lizard.position.y=.025+Math.abs(Math.sin(time*.013))*.07;lizard.position.z=4.9-run.chaser*4.8;lizard.rotation.z=Math.sin(time*.008)*.035;if(lizardMixer)lizardMixer.update(dt);}
        camera.position.x+=(player.position.x*.28-camera.position.x)*Math.min(1,dt*1.2);camera.lookAt(player.position.x*.16,1.05,-13);
        if(run.chapterMeter>=checkpointsAt[run.checkpointIndex])openQuiz();
        if(time-run.lastToast>2200)$('gameToast').className='rr-toast';setHud();if(time-run.lastSave>5000)persist();
    }
    if(run.finalSequence&&lizard){const t=Math.min(1,(time-run.finalSequence.started)/1250);lizard.position.z=THREE.MathUtils.lerp(run.finalSequence.originZ,.55,Math.min(1,t*1.15));lizard.position.y=.03+Math.sin(t*Math.PI)*.48;lizard.rotation.x=t>.58?-(t-.58)*1.2:0;lizard.rotation.z=Math.sin(time*.012)*.035;if(lizardMixer)lizardMixer.update(dt);}
    for(const decor of waterDecorations){if(decor.geometry?.type==='CircleGeometry')decor.rotation.z=Math.sin(time*.001+(decor.userData.phase||0))*.08;else decor.rotation.z=Math.sin(time*.001+(decor.userData.phase||0))*.025;}
    if(lizard&&!run.running&&run.paused&&!run.finalSequence)lizard.position.y=.025+Math.sin(time*.003)*.018;
    renderer.render(scene,camera);
}
function animate(time) { requestAnimationFrame(animate);const dt=run.lastTime?Math.min(.05,(time-run.lastTime)/1000):0;run.lastTime=time;update(dt,time); }

makePlayer();makeTrack();makeGate();makeWorldDetails();configureChapter(0);resize();window.addEventListener('resize',resize,{passive:true});
window.addEventListener('keydown',event=>{const key=event.key.toLowerCase();if(['arrowleft','arrowright','arrowup','arrowdown',' '].includes(key))event.preventDefault();if(key==='arrowleft'||key==='a')doMove('left');else if(key==='arrowright'||key==='d')doMove('right');else if(key==='arrowup'||key==='w'||key===' ')doMove('jump');else if(key==='arrowdown'||key==='s')doMove('slide');else if(key==='escape'&&run.running)openPause();});
document.querySelectorAll('[data-move]').forEach(button=>{button.addEventListener('pointerdown',event=>{event.preventDefault();doMove(button.dataset.move);});});
let touchStart=null;canvas.addEventListener('touchstart',event=>{const p=event.changedTouches[0];touchStart={x:p.clientX,y:p.clientY};},{passive:true});canvas.addEventListener('touchend',event=>{if(!touchStart)return;const p=event.changedTouches[0],dx=p.clientX-touchStart.x,dy=p.clientY-touchStart.y;if(Math.max(Math.abs(dx),Math.abs(dy))>28)doMove(Math.abs(dx)>Math.abs(dy)?(dx<0?'left':'right'):(dy<0?'jump':'slide'));touchStart=null;},{passive:true});
$('startButton').addEventListener('click',()=>{$('startScreen').hidden=true;$('characterScreen').hidden=false;});$('characterBackButton').addEventListener('click',()=>{$('characterScreen').hidden=true;$('startScreen').hidden=false;if(playerModel)playerModel.visible=false;if(boyModel)boyModel.visible=false;});$('characterStartButton').addEventListener('click',resetGame);$('howButton').addEventListener('click',()=>{$('startScreen').hidden=true;$('instructionsScreen').hidden=false;});$('instructionsBack').addEventListener('click',()=>{$('instructionsScreen').hidden=true;$('startScreen').hidden=false;});$('learningButton').addEventListener('click',()=>{$('resultLearning').scrollIntoView({behavior:'smooth',block:'center'});});$('pauseButton').addEventListener('click',openPause);$('musicButton').addEventListener('click',()=>{musicEnabled=!musicEnabled;syncMusicButton();if(musicEnabled&&run.running)playBackgroundMusic();else pauseBackgroundMusic();});$('muteButton').addEventListener('click',()=>{run.muted=!run.muted;$('muteButton').textContent=run.muted?'♫̸':'♫';$('muteButton').setAttribute('aria-label',run.muted?'Nyalakan suara':'Matikan suara');});
syncMusicButton();
window.addEventListener('pagehide',()=>{persist();pauseBackgroundMusic();});
requestAnimationFrame(animate);prepareAssets();

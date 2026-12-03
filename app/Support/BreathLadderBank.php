<?php

namespace App\Support;

/** Draft bank grounded in the JeLiTa lesson text and cited source-page notes. */
final class BreathLadderBank
{
    public static function all(): array
    {
        $rows = [
            // Zone A: 14 questions, including a two-part gate at cell 14.
            ['A02','a',2,'choice','Udara pertama kali masuk ke tubuh melalui organ apa?','Hidung',['Faring','Bronkus','Alveolus'],'Hidung menjadi pintu masuk udara dan rambut serta lendir membantu menyaring partikel.','Bagian A · Organ pernapasan · public/js/belajar.js (materi Bagian A).','mudah'],
            ['A03','a',3,'choice','Apa yang membantu menyaring debu di hidung?','Rambut halus dan lendir',['Diafragma dan tulang rusuk','Bronkus dan alveolus','Jantung dan darah'],'Rambut halus dan lendir membantu menahan partikel yang masuk bersama udara.','Bagian A · Organ pernapasan · public/js/belajar.js.','mudah'],
            ['A04','a',4,'order','Susun jalur udara berikut dari awal sampai pertukaran gas.',['hidung','faring','trakea','bronkus','alveolus'],['alveolus','bronkus','trakea','faring','hidung'],'Udara bergerak dari hidung melalui saluran pernapasan hingga mencapai alveolus.','Bagian A · Jalur udara · public/js/belajar.js dan app/Support/FinalAssessment.php.','sedang',['hidung','faring','trakea','bronkus','alveolus']],
            ['A05','a',5,'choice','Di mana letak faring pada jalur udara?','Di belakang hidung dan mulut',['Di ujung bronkiolus','Di bawah diafragma','Di dalam jantung'],'Materi JeLiTa menjelaskan udara melewati faring di belakang hidung dan mulut.','Bagian A · Organ pernapasan · public/js/belajar.js.','mudah'],
            ['A06','a',6,'choice','Setelah faring, udara bergerak menuju bagian mana pada jalur yang dipelajari?','Laring',['Alveolus','Lambung','Diafragma'],'Pada urutan jalur udara, udara melewati laring sebelum trakea.','Bagian A · Jalur udara · app/Support/FinalAssessment.php.','sedang'],
            ['A07','a',7,'choice','Apa fungsi trakea?','Menyalurkan udara menuju bronkus',['Menukar gas dengan darah','Menggerakkan kaki','Menyaring darah'],'Trakea menyalurkan udara dan bercabang menuju bronkus.','Bagian A · Jalur udara · app/Support/FinalAssessment.php.','mudah'],
            ['A08','a',8,'choice','Trakea bercabang menjadi dua saluran yang disebut ...','Bronkus',['Alveolus','Faring','Diafragma'],'Bronkus membawa udara menuju paru-paru kanan dan kiri.','Bagian A · Organ pernapasan · app/Support/FinalAssessment.php.','mudah'],
            ['A09','a',9,'choice','Cabang kecil setelah bronkus disebut ...','Bronkiolus',['Faring','Laring','Rongga dada'],'Bronkiolus adalah cabang kecil saluran udara di paru-paru.','Bagian A · Organ pernapasan · app/Support/FinalAssessment.php.','sedang'],
            ['A10','a',10,'choice','Di manakah oksigen berpindah ke darah dan karbon dioksida keluar dari darah?','Alveolus',['Hidung','Trakea','Faring'],'Alveolus adalah kantung udara kecil tempat pertukaran gas.','Bagian A · Pertukaran gas · public/js/belajar.js.','mudah'],
            ['A11','a',11,'choice','Apa yang dilakukan diafragma saat menarik napas?','Berkontraksi dan bergerak turun',['Relaksasi dan bergerak naik','Menutup bronkus','Berubah menjadi paru-paru'],'Saat inspirasi, diafragma berkontraksi dan turun sehingga rongga dada membesar.','Bagian A · Inspirasi · app/Support/SectionQuiz.php.','sedang'],
            ['A12','a',12,'choice','Apa yang terjadi pada rongga dada saat menarik napas?','Membesar',['Mengecil','Menghilang','Tidak pernah berubah'],'Rongga dada membesar ketika kita menarik napas.','Bagian A · Inspirasi · app/Support/SectionQuiz.php.','sedang'],
            ['A13','a',13,'choice','Saat mengembuskan napas, diafragma akan ...','Relaksasi lalu bergerak naik',['Berkontraksi lalu turun','Menutup hidung','Berpindah ke bronkiolus'],'Saat ekspirasi, diafragma relaksasi dan kembali melengkung ke atas.','Bagian A · Ekspirasi · app/Support/SectionQuiz.php.','sedang'],
            ['A14a','a',14,'match','Pasangkan organ dengan fungsi utamanya.',['Hidung'=>'Menyaring udara','Bronkus'=>'Membawa udara ke paru-paru','Alveolus'=>'Tempat pertukaran gas'],['Menyaring udara','Membawa udara ke paru-paru','Tempat pertukaran gas'],'Hidung menyaring udara, bronkus membawa udara ke paru-paru, dan alveolus menjadi tempat pertukaran gas.','Bagian A · Organ dan fungsi · public/js/belajar.js.','sedang',['Hidung','Bronkus','Alveolus']],
            ['A14b','a',14,'choice','Ketika mengembuskan napas, udara bergerak ke arah ...','Keluar dari paru-paru menuju hidung atau mulut',['Masuk dari hidung menuju alveolus','Dari darah menuju lambung','Berhenti di bronkus'],'Ekspirasi adalah pergerakan udara keluar dari paru-paru melalui saluran napas.','Bagian A · Ekspirasi · app/Support/SectionQuiz.php.','mudah'],
            // Zone B: 13 questions.
            ['B15','b',15,'choice','Manakah contoh polutan yang disebut pada materi?','Asap kendaraan bermotor',['Udara bersih di ruang terbuka','Uap air dari napas','Angin sepoi-sepoi'],'Asap kendaraan bermotor dapat menurunkan kualitas udara.','Bagian B · Sumber polutan · public/js/belajar.js (halaman 44–51).','mudah'],
            ['B16','b',16,'choice','Apa yang dapat meningkat jika seseorang terus-menerus terpapar udara buruk?','Risiko gangguan pernapasan',['Kemampuan paru-paru tidak perlu udara','Jumlah alveolus menjadi tak terbatas','Udara menjadi selalu bersih'],'Paparan udara buruk terus-menerus meningkatkan risiko gangguan pernapasan.','Bagian B · Kualitas udara · public/js/belajar.js (halaman 44–51).','sedang'],
            ['B17','b',17,'match','Cocokkan sumber dengan jenis pencemaran yang sesuai.',['Kendaraan'=>'Asap knalpot','Pembakaran sampah'=>'Asap dan partikel','Debu kecil'=>'Partikel di udara'],['Asap knalpot','Asap dan partikel','Partikel di udara'],'Kendaraan, pembakaran sampah, dan debu kecil merupakan sumber polutan yang dibahas.','Bagian B - Sumber polutan - public/js/belajar.js.','sedang',['Kendaraan','Pembakaran sampah','Debu kecil']],
            ['B18','b',18,'choice','Apa tindakan aman saat ada asap pembakaran di sekitar?','Menjaga jarak dari asap dan mengusulkan perbaikan lingkungan',['Berdiri dekat asap untuk mencium baunya','Menghirup asap dalam-dalam','Menambah bahan yang dibakar'],'Jaga jarak dari asap. Pengamatan polusi dilakukan dari tempat aman.','Bagian B · Pengamatan aman · public/js/belajar.js.','mudah'],
            ['B19','b',19,'choice','Apa yang sebaiknya dicatat saat mengamati kualitas udara?','Kondisi udara dan kemungkinan sumber polutan',['Rasa asap dengan mencicipinya','Jumlah asap yang dihirup','Warna pakaian pengamat'],'Materi mengajak siswa mencatat kondisi lingkungan dan potensi sumber polutan tanpa menghirupnya.','Bagian B · Pengamatan lingkungan · public/js/belajar.js (halaman 50–51).','mudah'],
            ['B20','b',20,'choice','Asap pembakaran dapat mengganggu bagian tubuh yang mana?','Mata, hidung, dan saluran pernapasan',['Rambut dan kuku saja','Tulang kaki saja','Tidak berdampak pada tubuh'],'Asap dapat mengiritasi mata, hidung, dan saluran pernapasan.','Bagian B · Dampak polutan · public/js/belajar.js (halaman 44–51).','sedang'],
            ['B21','b',21,'sort','Pilih apakah setiap contoh mengotori udara atau merupakan udara bersih.',['Asap kendaraan'=>'polutan','Udara bersih'=>'bersih','Asap pembakaran sampah'=>'polutan','Udara segar di taman'=>'bersih'],['polutan','bersih'],'Asap kendaraan dan asap pembakaran mengotori udara. Zat yang mengotori udara disebut polutan.','Bagian B · Kualitas udara · public/js/belajar.js.','sedang',['Asap kendaraan','Udara bersih','Asap pembakaran sampah','Udara segar di taman']],
            ['B22','b',22,'choice','Mengapa kita perlu menjaga kualitas udara?','Udara yang dihirup melewati saluran pernapasan menuju paru-paru',['Agar paru-paru berhenti bekerja','Agar tubuh tidak memerlukan oksigen','Agar asap terlihat lebih jelas'],'Kualitas lingkungan memengaruhi udara yang masuk ke saluran pernapasan.','Bagian B · Udara dan tubuh · public/js/belajar.js.','mudah'],
            ['B23','b',23,'scenario','Kamu melewati jalan yang penuh asap kendaraan. Apa pilihan yang lebih aman?','Menjauh dari sumber asap dan memilih jalur yang lebih bersih',['Berjalan tepat di belakang knalpot','Berhenti untuk menghirup asap','Membakar sampah agar asap tertutup'],'Menjaga jarak dari polutan membantu mengurangi paparan.','Bagian B · Pengamatan aman · public/js/belajar.js.','sedang'],
            ['B24','b',24,'choice','Selain polusi, faktor apa yang juga dapat memengaruhi kesehatan pernapasan?','Infeksi mikroorganisme',['Warna sepatu','Bentuk tas','Hari ulang tahun'],'Materi menyebut infeksi mikroorganisme, faktor genetik, dan gaya hidup sebagai faktor lain.','Bagian B · Faktor kesehatan · public/js/belajar.js.','sedang'],
            ['B25','b',25,'choice','Manakah contoh gas atau partikel pencemar yang disebut pada materi?','Gas dari pabrik',['Udara bersih di taman','Udara yang dikeluarkan saat bernapas saja','Cahaya matahari'],'Gas dari pabrik disebut sebagai salah satu sumber polutan.','Bagian B · Sumber polutan · public/js/belajar.js (halaman 44–51).','sedang'],
            ['B26','b',26,'choice','Jika melihat pembakaran sampah, apa usulan yang lebih baik?','Mengusulkan cara pengelolaan sampah tanpa pembakaran',['Membakar lebih banyak sampah','Memindahkan api ke dalam rumah','Mendekati asap untuk memeriksa baunya'],'Pengamatan sebaiknya menghasilkan usulan perbaikan lingkungan yang mengurangi asap.','Bagian B · Pengamatan lingkungan · public/js/belajar.js.','sedang'],
            ['B27','b',27,'choice','Apa yang termasuk paparan berisiko bagi kesehatan pernapasan?','Asap rokok dan paparan vape',['Udara segar','Ventilasi baik','Berjalan jauh dari asap'],'Materi menyebut asap rokok dan paparan vape berisiko bagi kesehatan pernapasan.','Bagian B · Dampak polutan · public/js/belajar.js (halaman 54–56).','mudah'],
            // Zone C: 13 questions, including two activities at gate 39.
            ['C28','c',28,'choice','Aktivitas apa yang dapat melatih otot pernapasan?','Bersepeda secara teratur sesuai kemampuan',['Menghirup asap','Duduk dekat knalpot','Membakar sampah'],'Bersepeda merupakan contoh aktivitas fisik yang melatih otot pernapasan.','Bagian C · Aktivitas fisik · public/js/belajar.js (halaman 52–56).','mudah'],
            ['C29','c',29,'choice','Apa arti kapasitas paru-paru?','Kemampuan paru-paru menampung udara',['Jumlah tulang di kaki','Kecepatan seseorang berlari','Banyaknya rambut di hidung'],'Kapasitas paru-paru adalah kemampuan paru-paru menampung udara yang masuk.','Bagian C · Kapasitas paru-paru · public/js/belajar.js.','mudah'],
            ['C30','c',30,'sort','Pilih apakah setiap kebiasaan baik atau kurang baik untuk pernapasan.',['Joging sesuai kemampuan'=>'mendukung','Menghindari asap rokok'=>'mendukung','Membakar sampah dekat rumah'=>'berisiko','Membiarkan rumah berdebu'=>'berisiko'],['mendukung','berisiko'],'Olahraga dan menjauhi asap baik untuk pernapasan. Asap dan debu dapat mengganggu pernapasan.','Bagian C · Kebiasaan sehat · public/js/belajar.js.','sedang',['Joging sesuai kemampuan','Menghindari asap rokok','Membakar sampah dekat rumah','Membiarkan rumah berdebu']],
            ['C31','c',31,'scenario','Rumah terasa lembap dan berdebu. Apa langkah yang membantu menjaga lingkungan rumah?','Menjaga kebersihan dan sanitasi rumah',['Menutup semua ventilasi selamanya','Menambah debu di dalam rumah','Membakar sampah di kamar'],'Kebersihan dan sanitasi rumah mendukung kesehatan pernapasan.','Bagian C · Kebiasaan sehat · public/js/belajar.js.','sedang'],
            ['C32','c',32,'choice','Dika rutin berenang. Apa manfaat berenang bagi pernapasannya?','Membantu melatih otot pernapasan',['Membuat tubuh tidak membutuhkan oksigen','Menggantikan tugas paru-paru','Menghentikan udara masuk ke paru-paru'],'Berenang adalah salah satu olahraga yang dapat melatih otot pernapasan. Olahraga teratur juga dapat membantu meningkatkan kemampuan paru-paru menampung udara.','Bagian C · Aktivitas fisik · public/js/belajar.js.','mudah'],
            ['C33','c',33,'choice','Aktivitas fisik teratur dapat membantu ...','Melatih otot pernapasan',['Menghentikan kerja paru-paru','Mengubah alveolus menjadi tulang','Menghilangkan kebutuhan bernapas'],'Aktivitas fisik dapat melatih otot pernapasan dan meningkatkan kapasitas paru-paru.','Bagian C · Aktivitas fisik · public/js/belajar.js.','mudah'],
            ['C34','c',34,'choice','Faktor mana yang dapat memengaruhi kapasitas paru-paru?','Usia dan kondisi kesehatan',['Warna baju','Nama sekolah','Bentuk sepatu'],'Materi menyebut usia, jenis kelamin, dan kondisi kesehatan sebagai faktor yang memengaruhi kapasitas paru-paru.','Bagian C · Kapasitas paru-paru · public/js/belajar.js.','sedang'],
            ['C35','c',35,'scenario','Seorang teman mulai batuk karena berada dekat asap rokok. Apa tindakan yang baik?','Ajak menjauh dari asap dan cari udara yang lebih bersih',['Ajak menghirup asap lebih dekat','Menambah asap di ruangan','Mengabaikan dan menutup semua jendela'],'Menghindari paparan asap membantu melindungi pernapasan.','Bagian C · Asap rokok · public/js/belajar.js.','mudah'],
            ['C36','c',36,'order','Susun kebiasaan berikut menjadi rencana sederhana yang sehat.',['pilih aktivitas sesuai kemampuan','lakukan secara teratur','jaga kebersihan lingkungan'],['lakukan secara teratur','pilih aktivitas sesuai kemampuan','jaga kebersihan lingkungan'],'Aktivitas yang sesuai kemampuan dilakukan teratur, sambil menjaga kebersihan lingkungan.','Bagian C · Kebiasaan sehat · public/js/belajar.js.','sedang',['pilih aktivitas sesuai kemampuan','lakukan secara teratur','jaga kebersihan lingkungan']],
            ['C37','c',37,'choice','Mengapa sebaiknya menjauhi asap rokok?','Paparan asap rokok dapat mengganggu kesehatan pernapasan',['Asap rokok membuat udara lebih bersih','Asap rokok selalu menambah oksigen','Asap rokok melatih paru-paru'],'Materi menyebut asap rokok dapat menyebabkan gangguan seperti batuk dan sesak napas.','Bagian C · Asap rokok · public/js/belajar.js.','mudah'],
            ['C38','c',38,'choice','Kebiasaan rumah mana yang mendukung kesehatan pernapasan?','Menjaga kebersihan dan sanitasi rumah',['Membiarkan debu menumpuk','Membakar sampah di dalam rumah','Menutup ventilasi dan mengunci jendela'],'Kebersihan rumah membantu mengurangi debu dan kondisi yang mendukung mikroorganisme.','Bagian C · Kebiasaan sehat · public/js/belajar.js.','sedang'],
            ['C39a','c',39,'choice','Ketika berolahraga, pilihan yang baik adalah ...','Memilih aktivitas sesuai kemampuan tubuh',['Memaksakan diri walau merasa tidak sehat','Berolahraga di tengah asap','Menghentikan semua aktivitas fisik selamanya'],'Aktivitas fisik dilakukan sesuai kemampuan dan kondisi kesehatan.','Bagian C · Aktivitas fisik · public/js/belajar.js.','sedang'],
            ['C39b','c',39,'choice','Manakah kebiasaan yang membantu menjaga kualitas udara rumah?','Menjaga kebersihan dan tidak membakar sampah di rumah',['Membakar sampah di dalam rumah','Menumpuk debu di kamar','Menghirup asap pembakaran'],'Menjaga kebersihan dan menghindari pembakaran mengurangi sumber polusi di rumah.','Bagian B dan C · Kebersihan lingkungan · public/js/belajar.js.','mudah'],
            // Two five-question final sets provide a different retry after a failed attempt.
            ['F1A1','a',40,'choice','Apa fungsi rambut hidung?','Membantu menyaring partikel yang masuk bersama udara',['Memompa darah','Menghasilkan suara','Menggerakkan kaki'],'Rambut hidung membantu menangkap partikel asing yang masuk bersama udara.','Final Challenge · Bagian A · app/Support/FinalAssessment.php.','mudah'],
            ['F1A2','a',40,'choice','Di bagian mana pertukaran oksigen dan karbon dioksida terjadi?','Alveolus',['Trakea','Hidung','Laring'],'Alveolus merupakan tempat pertukaran gas.','Final Challenge · Bagian A · app/Support/FinalAssessment.php.','mudah'],
            ['F1B1','b',40,'choice','Apa pilihan aman jika udara sekitar berasap?','Menjauh dari sumber asap',['Mendekat untuk menghirupnya','Membakar sampah tambahan','Berdiam di dekat knalpot'],'Menjaga jarak dari asap membantu mengurangi paparan polutan.','Final Challenge · Bagian B · public/js/belajar.js.','mudah'],
            ['F1B2','b',40,'choice','Manakah sumber polutan yang dibahas dalam Bagian B?','Asap kendaraan',['Angin bersih','Uap air dari napas','Udara di taman tanpa asap'],'Asap kendaraan merupakan salah satu sumber polutan.','Final Challenge · Bagian B · public/js/belajar.js.','mudah'],
            ['F1C1','c',40,'choice','Kebiasaan apa yang mendukung kesehatan pernapasan?','Aktivitas fisik teratur sesuai kemampuan',['Terpapar asap rokok','Membakar sampah dalam rumah','Membiarkan rumah berdebu'],'Aktivitas fisik sesuai kemampuan dan kebersihan lingkungan mendukung kesehatan pernapasan.','Final Challenge · Bagian C · public/js/belajar.js.','mudah'],
            ['F2A1','a',40,'choice','Urutan awal yang tepat adalah ...','Hidung lalu faring',['Alveolus lalu hidung','Bronkus lalu hidung','Diafragma lalu faring'],'Udara masuk melalui hidung lalu melewati faring.','Final Challenge · Bagian A · public/js/belajar.js.','mudah'],
            ['F2A2','a',40,'choice','Apa yang dilakukan diafragma saat menarik napas?','Berkontraksi dan turun',['Relaksasi dan naik','Menutup hidung','Menghentikan aliran udara'],'Diafragma berkontraksi dan bergerak ke bawah saat inspirasi.','Final Challenge · Bagian A · app/Support/SectionQuiz.php.','sedang'],
            ['F2B1','b',40,'choice','Asap pembakaran dapat mengganggu ...','Saluran pernapasan',['Warna rambut','Kuku saja','Bentuk sepatu'],'Asap dapat mengiritasi saluran pernapasan.','Final Challenge · Bagian B · public/js/belajar.js.','mudah'],
            ['F2B2','b',40,'choice','Apa yang sebaiknya dilakukan saat mengamati polusi?','Mencatat sumber polutan dari tempat aman',['Menghirup asap untuk mencobanya','Mendekati api pembakaran','Mencicipi debu'],'Pengamatan dilakukan dengan aman dan tidak menghirup polutan.','Final Challenge · Bagian B · public/js/belajar.js.','sedang'],
            ['F2C1','c',40,'choice','Apa arti kapasitas paru-paru?','Kemampuan paru-paru menampung udara',['Jumlah tulang rusuk','Kecepatan berjalan','Jumlah rambut hidung'],'Kapasitas paru-paru adalah kemampuan menampung udara.','Final Challenge · Bagian C · public/js/belajar.js.','mudah'],
        ];

        $questions = [];
        foreach ($rows as $row) {
            [$id, $zone, $cell, $type, $prompt, $correct, $distractors, $explanation, $reference, $difficulty] = $row;
            $questions[$id] = [
                'id' => $id, 'zone' => $zone, 'cell' => $cell, 'type' => $type,
                'question' => $prompt, 'correct' => $correct, 'options' => $distractors,
                'explanation' => $explanation, 'reference' => $reference,
                'difficulty' => $difficulty, 'validation' => 'PERLU_VALIDASI',
            ];
            if (isset($row[10])) $questions[$id]['items'] = $row[10];
        }
        return $questions;
    }

    public static function forCell(int $cell): array
    {
        return array_values(array_map(static fn (array $q): string => $q['id'], array_filter(self::all(), static fn (array $q): bool => $q['cell'] === $cell && !str_starts_with($q['id'], 'F'))));
    }

    public static function finalSet(int $attempt): array
    {
        $prefix = $attempt % 2 === 0 ? 'F1' : 'F2';
        return [$prefix.'A1', $prefix.'A2', $prefix.'B1', $prefix.'B2', $prefix.'C1'];
    }

    public static function publicQuestions(): array
    {
        return array_map(static function (array $question): array {
            if (in_array($question['type'], ['choice', 'scenario'], true)) {
                $question['choices'] = array_values(array_unique(array_merge([$question['correct']], $question['options'])));
                shuffle($question['choices']);
            }
            if (in_array($question['type'], ['match', 'sort'], true)) {
                $question['keys'] = array_keys($question['correct']);
            }
            if ($question['type'] === 'order') {
                shuffle($question['items']);
                unset($question['options']);
            }
            if ($question['id'] === 'A02') {
                $question['question'] = 'Amati gambar. Ketuk titik tempat udara pertama kali masuk saat bernapas melalui hidung.';
                $question['picture_activity'] = [
                    'image' => 'respiratory',
                    'alt' => 'Ilustrasi sistem pernapasan dengan tiga titik pilihan pada hidung, tenggorokan, dan dada.',
                    'markers' => [
                        ['x' => 35, 'y' => 20, 'value' => 'Hidung', 'description' => 'di bagian hidung'],
                        ['x' => 48, 'y' => 29, 'value' => 'Faring', 'description' => 'di belakang hidung dan mulut'],
                        ['x' => 50, 'y' => 62, 'value' => 'Bronkus', 'description' => 'di tengah dada, tempat saluran bercabang'],
                    ],
                ];
            } elseif ($question['id'] === 'A08') {
                $question['question'] = 'Amati gambar. Ketuk titik pada percabangan trakea menuju kedua paru-paru.';
                $question['picture_activity'] = [
                    'image' => 'respiratory',
                    'alt' => 'Ilustrasi sistem pernapasan dengan tiga titik pilihan pada saluran napas dan diafragma.',
                    'markers' => [
                        ['x' => 48, 'y' => 29, 'value' => 'Faring', 'description' => 'di belakang hidung dan mulut'],
                        ['x' => 50, 'y' => 62, 'value' => 'Bronkus', 'description' => 'di tengah dada, tempat saluran bercabang'],
                        ['x' => 50, 'y' => 86, 'value' => 'Diafragma', 'description' => 'di bawah paru-paru'],
                    ],
                ];
            }
            unset($question['correct']);
            return $question;
        }, self::all());
    }

    public static function isCorrect(string $id, mixed $answer): bool
    {
        $question = self::all()[$id] ?? null;
        if (!$question) return false;
        return self::normalize($answer) === self::normalize($question['correct']);
    }

    private static function normalize(mixed $value): string
    {
        if (is_array($value)) ksort($value);
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '';
    }
}


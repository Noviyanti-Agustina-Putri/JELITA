<?php

namespace App\Support;

use InvalidArgumentException;

/** Fifteen single-answer questions based on the IPAS Grade VI chapter. */
final class FinalAssessment
{
    public const TOTAL = 15;
    public const KKM = 75;

    public static function questions(): array
    {
        return [
            ['topic'=>'Organ pernapasan','text'=>'Apa fungsi bulu hidung saat udara masuk ke tubuh?','options'=>['Menyaring kotoran dari udara','Menukar oksigen dengan karbon dioksida','Menggerakkan paru-paru'],'correct'=>'a','explanation'=>'Bulu hidung membantu menyaring kotoran dari udara yang masuk.'],
            ['topic'=>'Organ pernapasan','text'=>'Bagian laring yang membantu mencegah makanan masuk ke saluran pernapasan disebut ...','options'=>['Alveolus','Epiglotis','Diafragma'],'correct'=>'b','explanation'=>'Epiglotis membantu menutup jalan napas saat menelan.'],
            ['topic'=>'Organ pernapasan','text'=>'Saluran yang menghubungkan bagian belakang tenggorokan dengan bronkus adalah ...','options'=>['Trakea','Bronkiolus','Alveolus'],'correct'=>'a','explanation'=>'Trakea menghubungkan faring dengan bronkus dan menyalurkan udara.'],
            ['topic'=>'Organ pernapasan','text'=>'Bronkus berfungsi untuk ...','options'=>['Membawa udara menuju paru-paru kanan dan kiri','Menyaring darah di jantung','Menghasilkan suara'],'correct'=>'a','explanation'=>'Bronkus menyalurkan udara dari trakea ke paru-paru kanan dan kiri.'],
            ['topic'=>'Organ pernapasan','text'=>'Udara dari bronkus diteruskan menuju alveolus melalui ...','options'=>['Laring','Bronkiolus','Diafragma'],'correct'=>'b','explanation'=>'Bronkiolus adalah cabang kecil bronkus yang membawa udara ke alveolus.'],
            ['topic'=>'Organ pernapasan','text'=>'Di bagian manakah pertukaran oksigen dan karbon dioksida terjadi?','options'=>['Alveolus','Trakea','Hidung'],'correct'=>'a','explanation'=>'Alveoli merupakan kantung udara kecil tempat pertukaran oksigen dan karbon dioksida.'],
            ['topic'=>'Organ pernapasan','text'=>'Apa yang terjadi pada diafragma saat kita menarik napas?','options'=>['Berkontraksi dan bergerak ke bawah','Relaksasi dan bergerak ke atas','Menutup trakea'],'correct'=>'a','explanation'=>'Saat inspirasi, diafragma berkontraksi dan bergerak ke bawah.'],
            ['topic'=>'Jalur udara','text'=>'Urutan awal perjalanan udara saat kita menarik napas adalah ...','options'=>['Hidung → laring → trakea','Alveolus → bronkus → hidung','Trakea → hidung → laring'],'correct'=>'a','explanation'=>'Udara masuk melalui hidung, lalu melewati laring dan trakea.'],
            ['topic'=>'Jalur udara','text'=>'Setelah melewati trakea, udara bergerak menuju ...','options'=>['Bronkus','Diafragma','Epiglotis'],'correct'=>'a','explanation'=>'Trakea bercabang menjadi bronkus yang menuju paru-paru.'],
            ['topic'=>'Jalur udara','text'=>'Saat mengembuskan napas, diafragma ...','options'=>['Relaksasi dan bergerak ke atas','Berkontraksi dan bergerak ke bawah','Berubah menjadi alveolus'],'correct'=>'a','explanation'=>'Saat ekspirasi, diafragma relaksasi dan kembali melengkung ke atas.'],
            ['topic'=>'Rumah sehat','text'=>'Mengapa rumah perlu memiliki ventilasi yang baik?','options'=>['Agar udara di dalam dan luar rumah dapat berganti','Agar semua cahaya matahari terhalang','Agar debu menumpuk di dalam rumah'],'correct'=>'a','explanation'=>'Ventilasi membantu pertukaran udara di dalam dan luar rumah.'],
            ['topic'=>'Rumah sehat','text'=>'Manfaat jendela yang memungkinkan cahaya alami masuk adalah ...','options'=>['Ruangan mendapat pencahayaan matahari','Udara kotor terperangkap selamanya','Rumah menjadi selalu lembap'],'correct'=>'a','explanation'=>'Bukaan dan jendela membantu ruangan memperoleh cahaya alami.'],
            ['topic'=>'Rumah sehat','text'=>'Daun kering dari pohon buah di rumah Aga berguguran. Cara yang lebih baik untuk mengelolanya adalah ...','options'=>['Mengolahnya menjadi kompos','Membakar daun di halaman','Menumpuk daun di dekat jendela'],'correct'=>'a','explanation'=>'Daun kering dapat dimanfaatkan menjadi kompos tanpa menghasilkan asap pembakaran.'],
            ['topic'=>'Aktivitas dan udara','text'=>'Banu bersepeda pulang saat jalan ramai dan berasap. Pilihan yang paling mendukung kesehatan tubuhnya adalah ...','options'=>['Bersepeda melalui rute lebih sepi dan banyak pepohonan','Mengikuti kendaraan bermotor dari dekat','Berhenti tepat di belakang knalpot'],'correct'=>'a','explanation'=>'Bersepeda adalah aktivitas fisik, dan memilih rute yang lebih sepi serta hijau membantu mengurangi paparan asap.'],
            ['topic'=>'Dampak asap','text'=>'Reno batuk dan merasa sesak setelah ia dan ayahnya membakar daun serta sampah rumah tangga. Mengapa asap pembakaran dapat mengganggu pernapasan?','options'=>['Asap dan partikel halus mencemari udara dan dapat mengganggu saluran pernapasan','Asap selalu membersihkan udara','Asap hanya terlihat dan tidak berdampak pada tubuh'],'correct'=>'a','explanation'=>'Asap pembakaran mencemari udara dan dapat mengganggu pernapasan, misalnya menimbulkan batuk atau sesak.'],
        ];
    }

    public static function answerKey(): array
    {
        $key = [];
        foreach (self::questions() as $index => $question) $key['q'.($index + 1)] = $question['correct'];
        return $key;
    }

    public static function score(array $answers): array
    {
        self::validateAnswers($answers);
        $key = self::answerKey();
        $scores = [];
        foreach ($key as $question => $correct) $scores[$question] = hash_equals($correct, $answers[$question]) ? 1 : 0;
        $total = array_sum($scores);
        $score = (int) round($total / self::TOTAL * 100, 0, PHP_ROUND_HALF_UP);
        return ['question_points'=>$scores,'total_points'=>$total,'score'=>$score,'passed'=>self::isPassed($score)];
    }

    public static function validateAnswers(array $answers): void
    {
        $key = self::answerKey();
        foreach ($key as $question => $_) {
            if (!isset($answers[$question]) || !is_string($answers[$question]) || !in_array($answers[$question], ['a','b','c'], true)) {
                throw new InvalidArgumentException('Pilih satu jawaban untuk setiap soal.');
            }
        }
        if (count($answers) !== self::TOTAL) throw new InvalidArgumentException('Jumlah jawaban tidak sesuai dengan jumlah soal.');
    }

    public static function isPassed(int $displayedScore): bool { return $displayedScore >= self::KKM; }
}

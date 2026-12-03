<?php

namespace App\Support;

final class TebakOrganBank
{
    public static function all(): array
    {
        return [
            'hidung' => ['answer'=>'HIDUNG','model'=>'hidung.glb','hint'=>'Udara masuk lewat bagian ini.','location'=>'Terletak di bagian tengah wajah.','explanation'=>'Hidung membantu menyaring, menghangatkan, dan melembapkan udara.'],
            'faring' => ['answer'=>'FARING','model'=>'faring.glb','hint'=>'Bagian ini menjadi jalan udara dari hidung.','location'=>'Terletak di belakang hidung dan mulut.','explanation'=>'Faring menghubungkan rongga hidung dengan saluran pernapasan.'],
            'laring' => ['answer'=>'LARING','model'=>'laring.glb','hint'=>'Bagian ini meneruskan udara ke batang tenggorokan.','location'=>'Terletak di antara faring dan trakea.','explanation'=>'Laring meneruskan udara menuju trakea dan menjadi tempat pita suara.'],
            'trakea' => ['answer'=>'TRAKEA','model'=>'trakea.glb','hint'=>'Bagian ini disebut juga batang tenggorokan.','location'=>'Terletak di leher hingga dada.','explanation'=>'Trakea menyalurkan udara menuju bronkus.'],
            'bronkus' => ['answer'=>'BRONKUS','model'=>'lung-anatomy-3d-model.glb','hint'=>'Saluran ini merupakan cabang dari trakea.','location'=>'Cabangnya menuju paru-paru kanan dan kiri.','explanation'=>'Bronkus membawa udara dari trakea menuju paru-paru.'],
            'bronkiolus' => ['answer'=>'BRONKIOLUS','model'=>'bronkiolus.glb','hint'=>'Saluran ini adalah cabang kecil dari bronkus.','location'=>'Terletak di dalam paru-paru.','explanation'=>'Bronkiolus membawa udara menuju alveolus.'],
            'paru' => ['answer'=>'PARU-PARU','model'=>'lungs_3d_model.glb','hint'=>'Organ ini mengembang saat kita menarik napas.','location'=>'Terletak di dalam rongga dada.','explanation'=>'Paru-paru membantu tubuh melakukan pertukaran oksigen dan karbon dioksida.'],
            'alveolus' => ['answer'=>'ALVEOLUS','model'=>'alveolus.glb','hint'=>'Bagian ini berupa kantung udara kecil.','location'=>'Terletak di ujung cabang saluran udara di paru-paru.','explanation'=>'Di alveolus, oksigen dan karbon dioksida bertukar dengan darah.'],
            'diafragma' => ['answer'=>'DIAFRAGMA','model'=>'diafragma.glb','hint'=>'Otot ini membantu kita menarik dan mengembuskan napas.','location'=>'Terletak di bawah paru-paru.','explanation'=>'Diafragma bergerak turun saat menarik napas dan naik saat mengembuskan napas.'],
        ];
    }

    public static function newState(): array
    {
        $bank = self::all(); $ids = array_keys($bank); shuffle($ids); $questions = []; $types = ['ends','middle','start','end','scattered','groups']; shuffle($types);
        foreach ($ids as $i => $id) {
            $answer = $bank[$id]['answer']; $positions = [];
            foreach (str_split($answer) as $index => $char) if (ctype_alpha($char)) $positions[] = $index;
            $count = count($positions); $difficulty = $i < 3 ? 'mudah' : ($i < 6 ? 'sedang' : 'sulit');
            // For four letters, one clue is necessary to keep the majority hidden.
            $shown = min($count >= 9 ? 3 : 2, max(1, intdiv($count - 1, 2)));
            $type = $types[$i % count($types)];
            if ($type === 'start') $chosen = array_slice($positions, 0, $shown);
            elseif ($type === 'end') $chosen = array_slice($positions, -$shown);
            elseif ($type === 'middle') $chosen = array_slice($positions, max(0, intdiv($count - $shown, 2)), $shown);
            elseif ($type === 'ends') { $chosen = [$positions[0], $positions[$count - 1]]; $rest = array_values(array_diff($positions, $chosen)); shuffle($rest); $chosen = array_slice(array_merge($chosen, $rest), 0, $shown); }
            elseif ($type === 'groups' && str_contains($answer, '-')) { $chosen = []; foreach (explode('-', $answer) as $groupIndex => $group) { $offset = $groupIndex === 0 ? 0 : strpos($answer, '-') + 1; $chosen[] = $offset + random_int(0, strlen($group)-1); } $rest = array_values(array_diff($positions, $chosen)); shuffle($rest); $chosen = array_slice(array_merge($chosen, $rest), 0, $shown); }
            else { $chosen = $positions; shuffle($chosen); $chosen = array_slice($chosen, 0, $shown); }
            sort($chosen); $questions[] = ['id'=>$id,'clues'=>$chosen,'blanks'=>array_values(array_diff($positions,$chosen)),'entries'=>[],'hint_level'=>0,'solved'=>false,'difficulty'=>$difficulty,'pattern'=>$type];
        }
        return ['questions'=>$questions,'index'=>0,'completed'=>false];
    }
}

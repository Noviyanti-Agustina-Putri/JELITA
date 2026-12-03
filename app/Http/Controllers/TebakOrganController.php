<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Support\TebakOrganBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class TebakOrganController extends Controller
{
    private function student(Request $request): Siswa
    {
        abort_unless($request->session()->has('auth_siswa_id'), 403);
        return Siswa::whereKey($request->session()->get('active_siswa_id'))->firstOrFail();
    }

    public function show(Request $request)
    {
        $student = $this->student($request);
        $row = DB::table('tebak_organ_games')->where('siswa_id', $student->siswa_id)->first();
        return view('tebak-organ', ['studentName'=>$student->nama, 'hasSaved'=>(bool) $row]);
    }

    public function state(Request $request)
    {
        $student = $this->student($request);
        $row = DB::table('tebak_organ_games')->where('siswa_id', $student->siswa_id)->first();
        abort_unless($row, 404);
        return response()->json($this->publicState(json_decode($row->state, true)));
    }

    public function start(Request $request)
    {
        $student = $this->student($request); $state = TebakOrganBank::newState();
        DB::table('tebak_organ_games')->updateOrInsert(['siswa_id'=>$student->siswa_id], ['state'=>json_encode($state), 'updated_at'=>now(), 'created_at'=>now()]);
        return response()->json($this->publicState($state));
    }

    public function action(Request $request)
    {
        $data = $request->validate(['action'=>'required|in:save,check,hint,next','question_id'=>'required|string','entries'=>'array','entries.*'=>'nullable|string|max:1']);
        $student = $this->student($request);
        return DB::transaction(function () use ($student, $data) {
            $row = DB::table('tebak_organ_games')->where('siswa_id',$student->siswa_id)->lockForUpdate()->first(); abort_unless($row,404);
            $state = json_decode($row->state,true); $i = $state['index']; $q = &$state['questions'][$i];
            if ($state['completed'] || $q['id'] !== $data['question_id']) return response()->json(['message'=>'Soal sudah berubah. Muat ulang halaman.'],409);
            if (in_array($data['action'], ['save','check'], true)) {
                if ($q['solved']) return response()->json(['message'=>'Soal ini sudah selesai.'],409);
                $entries = $data['entries'] ?? []; $clean = [];
                foreach ($q['blanks'] as $pos) { $value = strtoupper($entries[$pos] ?? ''); if ($value !== '' && !preg_match('/^[A-Z]$/D', $value)) return response()->json(['message'=>'Masukkan huruf saja.'],422); if ($value !== '') $clean[(string)$pos] = $value; }
                $q['entries'] = $clean;
                if ($data['action'] === 'check') {
                    $answer = TebakOrganBank::all()[$q['id']]['answer']; $actual = $answer;
                    foreach ($q['blanks'] as $pos) $actual[$pos] = $clean[(string)$pos] ?? '_';
                    $q['solved'] = hash_equals($answer, $actual);
                }
            } elseif ($data['action'] === 'hint') { $q['hint_level'] = min(2, $q['hint_level'] + 1); }
            elseif ($data['action'] === 'next') {
                if (!$q['solved']) return response()->json(['message'=>'Selesaikan soal ini dahulu.'],409);
                if ($i === count($state['questions'])-1) $state['completed'] = true; else $state['index']++;
            }
            unset($q); DB::table('tebak_organ_games')->where('id',$row->id)->update(['state'=>json_encode($state),'updated_at'=>now()]);
            return response()->json($this->publicState($state));
        },3);
    }

    private function publicState(array $state): array
    {
        $bank = TebakOrganBank::all();
        if ($state['completed']) return ['completed'=>true, 'total'=>count($state['questions']), 'summary'=>array_map(fn ($q)=>['answer'=>$bank[$q['id']]['answer'],'explanation'=>$bank[$q['id']]['explanation']], $state['questions'])];
        $q = $state['questions'][$state['index']]; $item = $bank[$q['id']]; $answer = $item['answer']; $slots = [];
        foreach (str_split($answer) as $pos=>$char) $slots[] = !ctype_alpha($char) ? ['kind'=>'separator','value'=>$char] : (in_array($pos,$q['clues'],true) ? ['kind'=>'clue','value'=>$char] : ['kind'=>'blank','value'=>$q['entries'][(string)$pos] ?? '']);
        return ['completed'=>false,'index'=>$state['index'],'total'=>count($state['questions']),'id'=>$q['id'],'slots'=>$slots,'solved'=>$q['solved'],'hint_level'=>$q['hint_level'],'hints'=>array_slice([$item['hint'],$item['location']],0,$q['hint_level']),'model'=>asset('models/'.$item['model']),'answer'=>$q['solved'] ? $answer : null,'explanation'=>$q['solved'] ? $item['explanation'] : null];
    }
}

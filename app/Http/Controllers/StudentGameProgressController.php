<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentGameProgressController extends Controller
{
    private const VIEWS = ['kelotok' => 'petualangan-kelotok', 'respiratory-run' => 'respiratory-run'];

    public function show(Request $request, string $game): View
    {
        abort_unless(isset(self::VIEWS[$game]), 404);
        $row = DB::table('student_game_progress')->where('siswa_id', $request->session()->get('auth_siswa_id'))->where('game', $game)->first();
        return view(self::VIEWS[$game], ['gameProgress' => $row ? json_decode($row->state, true) : null, 'gameKey' => $game]);
    }

    public function save(Request $request, string $game)
    {
        abort_unless(isset(self::VIEWS[$game]), 404);
        $rules = ['state' => ['required', 'array'], 'state.version' => ['required', 'integer', 'in:2']];
        if ($game === 'kelotok') {
            $rules += ['state.completed' => ['required', 'integer', 'between:0,5'], 'state.quizDone' => ['sometimes', 'boolean'], 'state.journey' => ['nullable', 'array']];
        } else {
            $rules += ['state.chapter' => ['required', 'integer', 'between:0,2'], 'state.completed' => ['sometimes', 'boolean'], 'state.lives' => ['sometimes', 'integer', 'between:0,3']];
        }
        $request->validate($rules);
        $json = json_encode($request->input('state'), JSON_THROW_ON_ERROR);
        abort_if(strlen($json) > 32768, 422, 'Progres terlalu besar.');
        $id = $request->session()->get('auth_siswa_id');
        DB::table('student_game_progress')->updateOrInsert(['siswa_id' => $id, 'game' => $game], ['state' => $json, 'updated_at' => now()]);
        return response()->json(['saved' => true]);
    }
}

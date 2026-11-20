<?php

namespace Database\Seeders;

use App\Support\SectionQuiz;
use App\Support\SubtopicTwoQuiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LearningQuizSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $topic = DB::table('topik')->where('urutan_topik', 1)->first();
        if (!$topic) {
            $topicId = DB::table('topik')->insertGetId([
                'judul' => 'Sistem Pernapasan Manusia',
                'deskripsi' => 'Kuis pembelajaran sistem pernapasan.',
                'urutan_topik' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ], 'topik_id');
            $topic = DB::table('topik')->where('topik_id', $topicId)->first();
        }

        // Titles must match the quiz lookups in BelajarController.
        $sections = \App\Support\LearningSections::all();
        $quizzes = [
            'Kuis Subtopik 2: Bagaimana Proses Kita Bernapas?' => SubtopicTwoQuiz::questions(),
            'Kuis Bagian B: '.$sections['b']['title'] => SectionQuiz::questions('b'),
            'Kuis Bagian C: '.$sections['c']['title'] => SectionQuiz::questions('c'),
        ];

        foreach ($quizzes as $title => $questions) {
            $quizId = DB::table('kuis')->where('topik_id', $topic->topik_id)->where('judul', $title)->value('kuis_id');
            if (!$quizId) {
                $quizId = DB::table('kuis')->insertGetId([
                    'topik_id' => $topic->topik_id,
                    'judul' => $title,
                    'nilai_passing' => 75,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], 'kuis_id');
            }

            foreach ($questions as $question) {
                $questionId = DB::table('pertanyaan_kuis')->where('kuis_id', $quizId)->where('teks_pertanyaan', $question['question'])->value('pertanyaan_id');
                if (!$questionId) {
                    $questionId = DB::table('pertanyaan_kuis')->insertGetId([
                        'kuis_id' => $quizId,
                        'teks_pertanyaan' => $question['question'],
                        'tipe_pertanyaan' => 'pilihan_ganda',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ], 'pertanyaan_id');
                }

                foreach ($question['options'] as $option) {
                    DB::table('opsi_kuis')->updateOrInsert(
                        ['pertanyaan_id' => $questionId, 'teks_opsi' => $option],
                        ['is_correct' => $option === $question['correct'], 'updated_at' => $now, 'created_at' => $now],
                    );
                }
            }
        }
    }
}

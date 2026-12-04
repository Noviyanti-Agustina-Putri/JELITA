<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class LearningProgress
{
    public static function sectionUnlocked(int $studentId, string $section): bool
    {
        foreach (array_keys(LearningSections::all()) as $key) {
            if ($key === $section) return true;
            if (!self::sectionComplete($studentId, $key)) return false;
        }
        return false;
    }

    public static function sectionComplete(int $studentId, string $section): bool
    {
        return array_diff(['materi', 'eksplorasi', 'rangkuman', 'kuis'], self::completedActivities($studentId, $section)) === [];
    }

    public static function allComplete(int $studentId): bool
    {
        foreach (array_keys(LearningSections::all()) as $section) {
            if (!self::sectionComplete($studentId, $section)) return false;
        }
        return true;
    }
    public static function completedActivities(int $studentId, string $section): array
    {
        $legacyIds = LearningSections::legacySources($section);

        return DB::table('xp_aktivitas')
            ->where('siswa_id', $studentId)
            ->where(static function ($query) use ($legacyIds, $section): void {
                $query->whereIn('subtopik', $legacyIds)->orWhere('bagian', $section);
            })
            ->pluck('aktivitas')->unique()->values()->all();
    }

    public static function sectionProgress(int $studentId, string $section): int
    {
        return (int) round(count(self::completedActivities($studentId, $section)) / 4 * 100);
    }

    public static function overallProgress(int $studentId): int
    {
        $completedStages = 0;
        foreach (array_keys(LearningSections::all()) as $section) {
            $completedStages += count(self::completedActivities($studentId, $section));
        }

        return (int) round($completedStages / 12 * 100);
    }
}

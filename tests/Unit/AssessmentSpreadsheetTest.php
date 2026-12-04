<?php

namespace Tests\Unit;

use App\Support\AssessmentSpreadsheet;
use PHPUnit\Framework\TestCase;
use ZipArchive;

class AssessmentSpreadsheetTest extends TestCase
{
    public function test_it_builds_an_excel_workbook_with_summary_and_filtered_student_rows(): void
    {
        $bytes = AssessmentSpreadsheet::make(
            ['class' => 'Kelas VI A', 'completed' => 1, 'passed' => 1, 'not_passed' => 0, 'average' => 87.0],
            [['No.', 'NISN', 'Nama Siswa'], [1, '0012345678', 'Ayu']],
        );
        $path = tempnam(sys_get_temp_dir(), 'jelita-xlsx-test-');
        self::assertNotFalse($path);
        file_put_contents($path, $bytes);
        $zip = new ZipArchive();

        try {
            self::assertSame(true, $zip->open($path));
            self::assertStringContainsString('Kelas VI A', $zip->getFromName('xl/worksheets/sheet1.xml'));
            self::assertStringContainsString('0012345678', $zip->getFromName('xl/worksheets/sheet2.xml'));
            self::assertStringContainsString('Ayu', $zip->getFromName('xl/worksheets/sheet2.xml'));
            self::assertStringContainsString('Nilai Siswa', $zip->getFromName('xl/workbook.xml'));
            self::assertStringContainsString('Riwayat Evaluasi', $zip->getFromName('xl/workbook.xml'));
            self::assertStringContainsString('Riwayat Kuis', $zip->getFromName('xl/workbook.xml'));
            self::assertStringContainsString('width="38"', $zip->getFromName('xl/worksheets/sheet1.xml'));
            self::assertStringContainsString('A1:B1', $zip->getFromName('xl/worksheets/sheet1.xml'));
            self::assertStringContainsString('RINGKASAN EVALUASI', $zip->getFromName('xl/worksheets/sheet1.xml'));
            self::assertStringContainsString('state="frozen"', $zip->getFromName('xl/worksheets/sheet2.xml'));
            self::assertStringContainsString('autoFilter', $zip->getFromName('xl/worksheets/sheet2.xml'));
            self::assertNotFalse($zip->getFromName('xl/styles.xml'));
            self::assertNotFalse(simplexml_load_string($zip->getFromName('xl/styles.xml')));
        } finally {
            $zip->close();
            unlink($path);
        }
    }
}

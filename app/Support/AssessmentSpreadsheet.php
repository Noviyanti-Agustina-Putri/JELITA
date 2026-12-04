<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/** Builds a small dependency-free XLSX workbook for the teacher dashboard. */
final class AssessmentSpreadsheet
{
    public static function makeStudentDirectory(array $records): string
    {
        $path = tempnam(sys_get_temp_dir(), 'jelita-siswa-');
        if ($path === false) throw new RuntimeException('Tidak dapat membuat file ekspor sementara.');
        $zip = new ZipArchive();
        try {
            if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Tidak dapat membuat file Excel.');
            $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
            $zip->addFromString('_rels/.rels', self::rootRels());
            $zip->addFromString('xl/styles.xml', self::styles());
            $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Data Siswa" sheetId="1" r:id="rId1"/></sheets></workbook>');
            $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
            $zip->addFromString('xl/worksheets/sheet1.xml', self::sheet($records, [7, 20, 32, 16, 22]));
            $zip->close();
            $bytes = file_get_contents($path);
            if ($bytes === false) throw new RuntimeException('File ekspor tidak dapat dibaca.');
            return $bytes;
        } finally {
            if (is_file($path)) unlink($path);
        }
    }

    public static function make(array $summary, array $records, array $assessmentHistory = [], array $quizHistory = []): string
    {
        $path = tempnam(sys_get_temp_dir(), 'jelita-xlsx-');
        if ($path === false) throw new RuntimeException('Tidak dapat membuat file ekspor sementara.');

        try {
            $zip = new ZipArchive();
            if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Tidak dapat membuat workbook Excel.');
            $zip->addFromString('[Content_Types].xml', self::contentTypes());
            $zip->addFromString('_rels/.rels', self::rootRels());
            $zip->addFromString('xl/workbook.xml', self::workbook());
            $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRels());
            $zip->addFromString('xl/styles.xml', self::styles());
            $zip->addFromString('xl/worksheets/sheet1.xml', self::sheet(self::summaryRows($summary), [38, 25], false));
            $zip->addFromString('xl/worksheets/sheet2.xml', self::sheet($records, [7, 18, 28, 14, 22, 12, 12, 24, 24]));
            $zip->addFromString('xl/worksheets/sheet3.xml', self::sheet($assessmentHistory ?: [['Belum ada riwayat evaluasi']], [7, 18, 28, 14, 16, 18, 12, 20, 24]));
            $zip->addFromString('xl/worksheets/sheet4.xml', self::sheet($quizHistory ?: [['Belum ada riwayat kuis']], [7, 18, 28, 14, 48, 16, 12, 20, 24]));
            $zip->close();
            $bytes = file_get_contents($path);
            if ($bytes === false) throw new RuntimeException('File ekspor tidak dapat dibaca.');
            return $bytes;
        } finally {
            if (is_file($path)) unlink($path);
        }
    }

    private static function summaryRows(array $summary): array
    {
        return [
            ['Rekap Nilai Evaluasi Siswa'],
            ['JELITA • Laporan Pembelajaran'],
            [],
            ['INFORMASI KELAS'],
            ['Kelas', $summary['class'] ?? 'Semua kelas'],
            ['Tanggal ekspor', $summary['exported_at'] ?? ''],
            [],
            ['RINGKASAN EVALUASI'],
            ['Jumlah siswa', $summary['total'] ?? 0],
            ['Siswa menyelesaikan evaluasi', $summary['completed'] ?? 0],
            ['Belum mengerjakan', $summary['not_started'] ?? 0],
            ['Mencapai KKM', $summary['passed'] ?? 0],
            ['Belum mencapai KKM', $summary['not_passed'] ?? 0],
            ['Rata-rata nilai', $summary['average'] ?? ''],
            [],
            ['Lihat lembar lain untuk nilai terbaru dan riwayat percobaan.'],
        ];
    }

    private static function sheet(array $rows, array $widths, bool $table = true): string
    {
        $xmlRows = '';
        foreach (array_values($rows) as $rowIndex => $row) {
            $number = $rowIndex + 1;
            $cells = '';
            foreach (array_values($row) as $columnIndex => $value) {
                if ($value === null) continue;
                $reference = self::columnName($columnIndex + 1).$number;
                $style = $rowIndex === 0 ? 1 : ($table && $rowIndex % 2 === 0 ? 2 : 0);
                if (! $table) $style = match (true) {
                    $rowIndex === 0 => 3,
                    $rowIndex === 1 || $rowIndex === 15 => 4,
                    in_array($rowIndex, [3, 7], true) => 5,
                    $columnIndex === 0 => 6,
                    default => 0,
                };
                if ($table && is_string($value) && in_array($value, ['Tuntas', 'Mencapai KKM'], true)) $style = 7;
                if ($table && is_string($value) && in_array($value, ['Belum tuntas', 'Belum mencapai KKM'], true)) $style = 8;
                if (is_int($value) || is_float($value)) {
                    $cells .= '<c r="'.$reference.'" s="'.$style.'"><v>'.$value.'</v></c>';
                } else {
                    $cells .= '<c r="'.$reference.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.self::escape((string) $value).'</t></is></c>';
                }
            }
            $xmlRows .= '<row r="'.$number.'" ht="'.($rowIndex === 0 ? 32 : 24).'" customHeight="1">'.$cells.'</row>';
        }
        $cols = '';
        foreach ($widths as $i => $width) $cols .= '<col min="'.($i+1).'" max="'.($i+1).'" width="'.$width.'" customWidth="1"/>';
        $views = $table ? '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>' : '';
        $filter = $table && count($rows) > 1 ? '<autoFilter ref="A1:'.self::columnName(count($rows[0])).count($rows).'"/>' : '';
        $merges = ! $table ? '<mergeCells count="5"><mergeCell ref="A1:B1"/><mergeCell ref="A2:B2"/><mergeCell ref="A4:B4"/><mergeCell ref="A8:B8"/><mergeCell ref="A16:B16"/></mergeCells>' : '';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'.$views.'<cols>'.$cols.'</cols><sheetData>'.$xmlRows.'</sheetData>'.$filter.$merges.'</worksheet>';
    }

    private static function styles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="6"><font><sz val="11"/><color rgb="FF29455E"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="16"/><name val="Calibri"/></font><font><color rgb="FF69839A"/><sz val="10"/><name val="Calibri"/></font><font><b/><color rgb="FF285779"/><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FF357656"/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="7"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF2D6D9E"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF1F7FC"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFDDEEF9"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE8F6EC"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFFFF1D9"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="9"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="3" borderId="0" xfId="0" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="2" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" indent="1"/></xf><xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="4" fillId="4" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" indent="1"/></xf><xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="5" fillId="5" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf><xf numFmtId="0" fontId="4" fillId="6" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }

    private static function columnName(int $number): string
    {
        $name = '';
        while ($number > 0) {
            $number--;
            $name = chr(65 + ($number % 26)).$name;
            $number = intdiv($number, 26);
        }
        return $name;
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/worksheets/sheet3.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/worksheets/sheet4.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>';
    }

    private static function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    }

    private static function workbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Ringkasan" sheetId="1" r:id="rId1"/><sheet name="Nilai Siswa" sheetId="2" r:id="rId2"/><sheet name="Riwayat Evaluasi" sheetId="3" r:id="rId3"/><sheet name="Riwayat Kuis" sheetId="4" r:id="rId4"/></sheets></workbook>';
    }

    private static function workbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/><Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet3.xml"/><Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet4.xml"/><Relationship Id="rId5" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>';
    }
}

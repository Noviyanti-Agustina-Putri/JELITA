<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/** Builds a small dependency-free XLSX workbook for the teacher dashboard. */
final class AssessmentSpreadsheet
{
    public static function make(array $summary, array $records): string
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
            $zip->addFromString('xl/worksheets/sheet1.xml', self::sheet(self::summaryRows($summary)));
            $zip->addFromString('xl/worksheets/sheet2.xml', self::sheet($records));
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
            ['Kelas', $summary['class'] ?? 'Semua kelas'],
            ['Tanggal ekspor', $summary['exported_at'] ?? ''],
            ['Siswa menyelesaikan evaluasi', $summary['completed'] ?? 0],
            ['Mencapai KKM', $summary['passed'] ?? 0],
            ['Belum mencapai KKM', $summary['not_passed'] ?? 0],
            ['Rata-rata nilai', $summary['average'] ?? ''],
        ];
    }

    private static function sheet(array $rows): string
    {
        $xmlRows = '';
        foreach (array_values($rows) as $rowIndex => $row) {
            $number = $rowIndex + 1;
            $cells = '';
            foreach (array_values($row) as $columnIndex => $value) {
                if ($value === null) continue;
                $reference = self::columnName($columnIndex + 1).$number;
                if (is_int($value) || is_float($value)) {
                    $cells .= '<c r="'.$reference.'"><v>'.$value.'</v></c>';
                } else {
                    $cells .= '<c r="'.$reference.'" t="inlineStr"><is><t xml:space="preserve">'.self::escape((string) $value).'</t></is></c>';
                }
            }
            $xmlRows .= '<row r="'.$number.'">'.$cells.'</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$xmlRows.'</sheetData></worksheet>';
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
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>';
    }

    private static function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    }

    private static function workbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Ringkasan" sheetId="1" r:id="rId1"/><sheet name="Nilai Siswa" sheetId="2" r:id="rId2"/></sheets></workbook>';
    }

    private static function workbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/></Relationships>';
    }
}

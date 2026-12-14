<?php
declare(strict_types=1);

/**
 * Penulis XLSX ringan tanpa dependensi Composer atau ekstensi ZipArchive.
 * File ZIP menggunakan metode STORE agar dapat berjalan pada hosting PHP
 * sederhana sekalipun ekstensi ZIP tidak tersedia.
 */
final class SimpleXlsxWriter {
    public static function download(string $filename, array $sheets): void {
        $bytes = self::build($sheets);
        if (headers_sent()) {
            throw new RuntimeException('Header unduhan sudah terkirim.');
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . self::safeFilename($filename) . '"');
        header('Content-Length: ' . strlen($bytes));
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $bytes;
        exit;
    }

    public static function build(array $sheets): string {
        if (!$sheets) $sheets = [['name' => 'Laporan', 'rows' => [['Data']]]];
        $sheets = array_slice($sheets, 0, 20);
        $files = self::packageFiles($sheets);
        return self::zipStore($files);
    }

    private static function packageFiles(array $sheets): array {
        $overrides = '';
        $sheetLinks = '';
        $sheetXml = [];
        $usedNames = [];
        foreach (array_values($sheets) as $i => $sheet) {
            $number = $i + 1;
            $name = self::sheetName((string)($sheet['name'] ?? ('Sheet ' . $number)), $usedNames);
            $usedNames[] = strtolower($name);
            $rows = is_array($sheet['rows'] ?? null) ? $sheet['rows'] : [];
            $sheetXml[$number] = self::worksheetXml($rows);
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . $number . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $sheetLinks .= '<Relationship Id="rId' . $number . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $number . '.xml"/>';
        }
        $styleId = count($sheets) + 1;
        $sheetLinks .= '<Relationship Id="rId' . $styleId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $workbookSheets = '';
        foreach (array_values($sheets) as $i => $sheet) {
            $number = $i + 1;
            $name = self::sheetName((string)($sheet['name'] ?? ('Sheet ' . $number)), []);
            // Pastikan nama sama persis dengan nama unik yang dipakai saat membuat daftar.
            $name = self::sheetName((string)($sheet['name'] ?? ('Sheet ' . $number)), array_slice($usedNames, 0, $i));
            $workbookSheets .= '<sheet name="' . self::xml($name) . '" sheetId="' . $number . '" r:id="rId' . $number . '"/>';
        }

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . $overrides . '</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><bookViews><workbookView/></bookViews><sheets>' . $workbookSheets . '</sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $sheetLinks . '</Relationships>',
            'xl/styles.xml' => self::stylesXml(),
        ];
        foreach ($sheetXml as $number => $xml) $files['xl/worksheets/sheet' . $number . '.xml'] = $xml;
        return $files;
    }

    private static function worksheetXml(array $rows): string {
        $maxColumns = 1;
        $widths = [];
        $rowXml = '';
        foreach (array_values($rows) as $rowIndex => $row) {
            if (!is_array($row)) $row = [$row];
            $maxColumns = max($maxColumns, count($row));
            $cells = '';
            foreach (array_values($row) as $columnIndex => $value) {
                $column = self::columnName($columnIndex + 1);
                $cellRef = $column . ($rowIndex + 1);
                $headerStyle = $rowIndex === 0 ? ' s="1"' : '';
                $format = null;
                if (is_array($value) && array_key_exists('value', $value)) {
                    $format = $value['format'] ?? null;
                    $value = $value['value'];
                }
                $display = is_scalar($value) || $value === null ? (string)($value ?? '') : '';
                $widths[$columnIndex + 1] = max($widths[$columnIndex + 1] ?? 10, min(54, strlen($display) + 2));
                if ($value === null || $value === '') {
                    $cells .= '<c r="' . $cellRef . '"' . $headerStyle . '/>';
                } elseif (is_bool($value)) {
                    $cells .= '<c r="' . $cellRef . '"' . $headerStyle . ' t="b"><v>' . ($value ? '1' : '0') . '</v></c>';
                } elseif (is_int($value) || is_float($value) || (is_string($value) && $format === 'number' && is_numeric($value))) {
                    $style = $rowIndex === 0 ? ' s="1"' : ($format === 'currency' ? ' s="2"' : ($format === 'decimal' ? ' s="3"' : ''));
                    $numeric = is_numeric($value) ? (string)(0 + $value) : '0';
                    $cells .= '<c r="' . $cellRef . '"' . $style . '><v>' . $numeric . '</v></c>';
                } else {
                    $cells .= '<c r="' . $cellRef . '"' . $headerStyle . ' t="inlineStr"><is><t xml:space="preserve">' . self::xml($display) . '</t></is></c>';
                }
            }
            $rowStyle = $rowIndex === 0 ? ' customHeight="22" ht="22"' : '';
            $rowXml .= '<row r="' . ($rowIndex + 1) . '"' . $rowStyle . '>' . $cells . '</row>';
        }
        $lastRow = max(1, count($rows));
        $lastCol = self::columnName($maxColumns);
        $cols = '';
        foreach ($widths as $index => $width) $cols .= '<col min="' . $index . '" max="' . $index . '" width="' . max(10, min(54, $width)) . '" customWidth="1"/>';
        $filter = count($rows) > 1 ? '<autoFilter ref="A1:' . $lastCol . $lastRow . '"/>' : '';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><dimension ref="A1:' . $lastCol . $lastRow . '"/><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><sheetFormatPr defaultRowHeight="18"/><cols>' . $cols . '</cols><sheetData>' . $rowXml . '</sheetData>' . $filter . '</worksheet>';
    }

    private static function stylesXml(): string {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="2"><numFmt numFmtId="164" formatCode="&quot;Rp&quot; #,##0"/><numFmt numFmtId="165" formatCode="#,##0.###"/></numFmts><fonts count="2"><font><sz val="11"/><name val="Aptos"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Aptos"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF334155"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left style="thin"><color rgb="FFD7DEE8"/></left><right style="thin"><color rgb="FFD7DEE8"/></right><top style="thin"><color rgb="FFD7DEE8"/></top><bottom style="thin"><color rgb="FFD7DEE8"/></bottom><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="4"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf><xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/><xf numFmtId="165" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }

    private static function zipStore(array $files): string {
        $body = '';
        $central = '';
        $offset = 0;
        $time = ((int)date('H') << 11) | ((int)date('i') << 5) | (int)(date('s') / 2);
        $date = (((int)date('Y') - 1980) << 9) | ((int)date('n') << 5) | (int)date('j');
        foreach ($files as $name => $data) {
            $name = str_replace('\\', '/', (string)$name);
            $data = (string)$data;
            $nameLength = strlen($name);
            $size = strlen($data);
            $crc = crc32($data);
            $local = pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, $time, $date, $crc, $size, $size, $nameLength, 0) . $name . $data;
            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, $time, $date, $crc, $size, $size, $nameLength, 0, 0, 0, 0, 0, $offset) . $name;
            $body .= $local;
            $offset += strlen($local);
        }
        $count = count($files);
        $centralSize = strlen($central);
        $end = pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, $centralSize, strlen($body), 0);
        return $body . $central . $end;
    }

    private static function columnName(int $number): string {
        $name = '';
        while ($number > 0) {
            $remainder = ($number - 1) % 26;
            $name = chr(65 + $remainder) . $name;
            $number = intdiv($number - 1, 26);
        }
        return $name;
    }

    private static function xml(string $value): string {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function safeFilename(string $filename): string {
        $filename = preg_replace('/[^A-Za-z0-9._-]+/', '-', $filename) ?: 'laporan-keuangan.xlsx';
        return str_ends_with(strtolower($filename), '.xlsx') ? $filename : $filename . '.xlsx';
    }

    private static function sheetName(string $name, array $used): string {
        $name = preg_replace('/[\\\\\/\?\*\[\]:]/u', ' ', trim($name)) ?: 'Laporan';
        $name = substr($name, 0, 31);
        $base = $name;
        $suffix = 1;
        while (in_array(strtolower($name), $used, true)) {
            $tail = ' ' . $suffix++;
            $name = substr($base, 0, 31 - strlen($tail)) . $tail;
        }
        return $name;
    }
}

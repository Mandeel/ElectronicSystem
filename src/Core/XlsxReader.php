<?php

namespace App\Core;

/**
 * Minimal, dependency-free .xlsx reader.
 *
 * An .xlsx file is a zip archive of XML files. This reads just enough of it
 * (shared strings + the first worksheet) to pull out a plain table of
 * values, using only extensions that ship with PHP itself (zip + SimpleXML).
 * No Composer / PhpSpreadsheet required, which keeps the app deployable on
 * plain shared hosting.
 */
class XlsxReader
{
    /**
     * Reads the first worksheet and returns rows as associative arrays,
     * keyed by the lower-cased header text found in row 1.
     *
     * @return array<int, array<string, string|null>>
     */
    public static function readAssoc(string $path): array
    {
        $rows = self::readRaw($path);
        if (count($rows) < 2) {
            return [];
        }

        $header = array_shift($rows);
        $keys = [];
        foreach ($header as $i => $label) {
            $label = trim((string) $label);
            $keys[$i] = $label !== '' ? mb_strtolower($label) : "col{$i}";
        }

        $out = [];
        foreach ($rows as $row) {
            $assoc = [];
            $hasValue = false;
            foreach ($keys as $i => $key) {
                $value = $row[$i] ?? null;
                if ($value !== null && $value !== '') {
                    $hasValue = true;
                }
                $assoc[$key] = $value;
            }
            if ($hasValue) {
                $out[] = $assoc;
            }
        }

        return $out;
    }

    /**
     * Reads the first worksheet as a plain list of rows, each a 0-indexed
     * array of cell values.
     *
     * @return array<int, array<int, string|null>>
     */
    public static function readRaw(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("File not found: {$path}");
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('الملف المرفوع ليس أرشيف xlsx صالحًا.');
        }

        $sharedStrings = self::readSharedStrings($zip);
        $sheetXml = self::readFirstSheetXml($zip);
        $zip->close();

        if ($sheetXml === null) {
            throw new \RuntimeException('لم يتم العثور على أي ورقة بيانات داخل الملف.');
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($sheetXml);
        if ($xml === false || !isset($xml->sheetData)) {
            throw new \RuntimeException('تعذر قراءة محتوى الورقة.');
        }

        $rows = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rowValues = [];
            $maxCol = -1;
            foreach ($rowNode->c as $cellNode) {
                $col = self::columnIndex((string) $cellNode['r']);
                $type = (string) $cellNode['t'];
                $rowValues[$col] = self::cellValue($cellNode, $type, $sharedStrings);
                $maxCol = max($maxCol, $col);
            }
            $line = [];
            for ($c = 0; $c <= $maxCol; $c++) {
                $line[$c] = $rowValues[$c] ?? null;
            }
            $rows[] = $line;
        }

        return $rows;
    }

    private static function readSharedStrings(\ZipArchive $zip): array
    {
        $xmlStr = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlStr === false) {
            return [];
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlStr);
        if ($xml === false) {
            return [];
        }

        $strings = [];
        foreach ($xml->si as $si) {
            $strings[] = self::textFromNode($si);
        }

        return $strings;
    }

    private static function textFromNode(\SimpleXMLElement $node): string
    {
        // Plain cells store text directly as <t>; rich-text cells split it
        // across one or more <r><t> runs that need to be concatenated.
        if (isset($node->t)) {
            return (string) $node->t;
        }

        $text = '';
        foreach ($node->r as $run) {
            $text .= (string) $run->t;
        }

        return $text;
    }

    private static function readFirstSheetXml(\ZipArchive $zip): ?string
    {
        $names = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if ($name !== false && preg_match('#^xl/worksheets/sheet\d+\.xml$#', $name)) {
                $names[] = $name;
            }
        }
        natsort($names);
        $first = reset($names);
        if ($first === false) {
            return null;
        }

        $xml = $zip->getFromName($first);
        return $xml === false ? null : $xml;
    }

    private static function cellValue(\SimpleXMLElement $cellNode, string $type, array $sharedStrings): ?string
    {
        if ($type === 'inlineStr') {
            return isset($cellNode->is) ? self::textFromNode($cellNode->is) : null;
        }

        if (!isset($cellNode->v)) {
            return null;
        }

        $raw = (string) $cellNode->v;

        if ($type === 's') {
            $idx = (int) $raw;
            return $sharedStrings[$idx] ?? '';
        }

        return $raw;
    }

    private static function columnIndex(string $cellRef): int
    {
        if (!preg_match('/^([A-Z]+)/', $cellRef, $m)) {
            return 0;
        }

        $letters = $m[1];
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return $index - 1;
    }
}

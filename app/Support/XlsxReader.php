<?php

namespace App\Support;

use DOMDocument;
use DOMXPath;
use Illuminate\Validation\ValidationException;
use SimpleXMLElement;
use ZipArchive;

class XlsxReader
{
    public function readVoters(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages(['file' => 'Berkas Excel tidak dapat dibuka.']);
        }

        try {
            $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheetXml === false || strlen($sheetXml) > 20_000_000) {
                throw ValidationException::withMessages(['file' => 'Worksheet pertama tidak ditemukan atau terlalu besar.']);
            }
            $sharedStrings = $this->sharedStrings($zip);
            $document = new DOMDocument;
            if (! $document->loadXML($sheetXml, LIBXML_NONET | LIBXML_COMPACT)) {
                throw ValidationException::withMessages(['file' => 'Struktur worksheet tidak valid.']);
            }
            $xpath = new DOMXPath($document);
            $rawRows = [];
            foreach ($xpath->query('//*[local-name()="sheetData"]/*[local-name()="row"]') as $row) {
                $values = [];
                foreach ($xpath->query('./*[local-name()="c"]', $row) as $cell) {
                    $reference = $cell->getAttribute('r');
                    preg_match('/^[A-Z]+/', $reference, $match);
                    $column = $this->columnNumber($match[0] ?? 'A');
                    $type = $cell->getAttribute('t');
                    $value = $type === 'inlineStr'
                        ? implode('', array_map(fn ($node) => $node->textContent, iterator_to_array($xpath->query('.//*[local-name()="t"]', $cell))))
                        : ($xpath->query('./*[local-name()="v"]', $cell)->item(0)?->textContent ?? '');
                    if ($type === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    }
                    $values[$column] = trim($value);
                }
                $rawRows[] = $values;
                if (count($rawRows) > 5001) {
                    throw ValidationException::withMessages(['file' => 'Maksimal 5.000 pemilih dalam satu kali import.']);
                }
            }
        } finally {
            $zip->close();
        }

        return $this->normalize($rawRows);
    }

    private function normalize(array $rows): array
    {
        if (count($rows) < 2) {
            throw ValidationException::withMessages(['file' => 'File harus memiliki header dan minimal satu baris data.']);
        }
        $headers = [];
        foreach (array_shift($rows) as $column => $header) {
            $headers[$column] = match (strtolower(trim($header))) {
                'jenis pemilih', 'jenis' => 'voter_type',
                'nomor identitas', 'nisn', 'nip', 'nuptk' => 'identity_number',
                'nama', 'nama siswa', 'nama lengkap' => 'name',
                'kelas', 'unit', 'jabatan', 'kelas/unit' => 'group',
                default => null,
            };
        }
        foreach (['voter_type', 'identity_number', 'name', 'group'] as $required) {
            if (! in_array($required, $headers, true)) {
                throw ValidationException::withMessages(['file' => 'Header wajib: Jenis Pemilih, Nomor Identitas, Nama, dan Kelas/Unit.']);
            }
        }

        $result = [];
        $seen = [];
        foreach ($rows as $index => $row) {
            $data = [];
            foreach ($headers as $column => $field) {
                if ($field) {
                    $data[$field] = trim($row[$column] ?? '');
                }
            }
            if (($data['identity_number'] ?? '') === '' && ($data['name'] ?? '') === '') {
                continue;
            }
            $line = $index + 2;
            $type = strtolower($data['voter_type'] ?? '');
            $data['voter_type'] = match ($type) {
                'siswa', 'student' => 'student',
                'guru', 'teacher' => 'teacher',
                default => '',
            };
            if ($data['voter_type'] === '') {
                throw ValidationException::withMessages(['file' => "Jenis pemilih pada baris {$line} harus Siswa atau Guru."]);
            }
            if (! preg_match('/^[A-Za-z0-9.-]{3,30}$/', $data['identity_number'] ?? '')) {
                throw ValidationException::withMessages(['file' => "Nomor identitas pada baris {$line} tidak valid. Format kolom sebagai Text agar angka nol di depan tidak hilang."]);
            }
            if (($data['name'] ?? '') === '' || mb_strlen($data['name']) > 255 || ($data['group'] ?? '') === '' || mb_strlen($data['group']) > 50) {
                throw ValidationException::withMessages(['file' => "Nama atau kelas/unit pada baris {$line} tidak valid."]);
            }
            if (isset($seen[$data['identity_number']])) {
                throw ValidationException::withMessages(['file' => "Nomor identitas {$data['identity_number']} duplikat di dalam file."]);
            }
            $seen[$data['identity_number']] = true;
            $result[] = $data;
        }
        if ($result === []) {
            throw ValidationException::withMessages(['file' => 'Tidak ada data pemilih yang dapat diimport.']);
        }

        return $result;
    }

    private function sharedStrings(ZipArchive $zip): array
    {
        $content = $zip->getFromName('xl/sharedStrings.xml');
        if ($content === false || strlen($content) > 20_000_000) {
            return [];
        }
        $xml = $this->xml($content);
        $xml->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

        return array_map(fn (SimpleXMLElement $item) => implode('', array_map('strval', $item->xpath('.//*[local-name()="t"]') ?: [])), $xml->xpath('//m:si') ?: []);
    }

    private function xml(string $content): SimpleXMLElement
    {
        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($content, SimpleXMLElement::class, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if ($xml === false) {
            throw ValidationException::withMessages(['file' => 'Struktur XML pada berkas Excel tidak valid.']);
        }

        return $xml;
    }

    private function columnNumber(string $letters): int
    {
        $number = 0;
        foreach (str_split($letters) as $letter) {
            $number = ($number * 26) + ord($letter) - 64;
        }

        return $number;
    }
}

<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Class bantu import/export Excel (Jobsheet 08) yang dipakai oleh semua menu.
 * Memakai PhpSpreadsheet: composer require phpoffice/phpspreadsheet
 */
class ExcelService
{
    /**
     * Membaca file .xlsx. Baris 1 adalah judul kolom, data mulai baris 2.
     * Hasil: [nomor baris Excel => ['kolom1' => nilai, 'kolom2' => nilai, ...]]
     */
    public static function read(UploadedFile $file, array $columns): array
    {
        $sheet = IOFactory::createReader('Xlsx')
            ->setReadDataOnly(false)            // false agar format tanggal tetap terbaca
            ->load($file->getRealPath())
            ->getActiveSheet();

        $rows = [];
        foreach ($sheet->getRowIterator(2) as $row) {
            $data = [];
            foreach ($columns as $i => $column) {
                $cell = $sheet->getCell(Coordinate::stringFromColumnIndex($i + 1) . $row->getRowIndex());
                $data[$column] = self::cellValue($cell);
            }

            // lewati baris yang seluruh kolomnya kosong
            if (array_filter($data, fn ($value) => $value !== null) !== []) {
                $rows[$row->getRowIndex()] = $data;
            }
        }

        return $rows;
    }

    // Mengubah isi sel menjadi teks: tanggal -> "Y-m-d H:i:s", 15000.0 -> "15000"
    private static function cellValue($cell): ?string
    {
        $value = $cell->getCalculatedValue();

        if ($value === null || trim((string) $value) === '') {
            return null;
        }
        if (is_numeric($value) && Date::isDateTime($cell)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d H:i:s');
        }
        if (is_float($value) && floor($value) == $value) {
            return (string) (int) $value;
        }

        return trim((string) $value);
    }

    /**
     * Memvalidasi dan menyimpan setiap baris di dalam satu transaksi database.
     * Baris yang tidak valid dilewati dan dicatat alasannya, baris valid tetap disimpan.
     *
     * $prepare : fungsi untuk mengubah data mentah Excel (misalnya kode kategori -> kategori_id)
     * $save    : fungsi untuk menyimpan satu baris yang sudah valid
     */
    public static function import(array $rows, array $rules, array $messages, array $attributes,
                                  callable $save, ?callable $prepare = null): array
    {
        $berhasil = 0;
        $gagal = [];

        DB::transaction(function () use ($rows, $rules, $messages, $attributes, $save, $prepare, &$berhasil, &$gagal) {
            foreach ($rows as $nomorBaris => $data) {
                $data = $prepare ? $prepare($data) : $data;
                $validator = Validator::make($data, $rules, $messages, $attributes);

                if ($validator->fails()) {
                    $gagal[] = ['baris' => $nomorBaris, 'pesan' => implode(' ', $validator->errors()->all())];
                    continue;
                }

                $save($validator->validated());
                $berhasil++;
            }
        });

        return ['berhasil' => $berhasil, 'gagal' => $gagal];
    }

    // Menyusun pesan ringkasan hasil import untuk dikirim sebagai JSON
    public static function importResponse(array $hasil)
    {
        $pesan = "{$hasil['berhasil']} baris berhasil diimport";
        if ($hasil['gagal'] !== []) {
            $pesan .= ', ' . count($hasil['gagal']) . ' baris dilewati';
        }

        return response()->json([
            'message'  => $pesan . '.',
            'berhasil' => $hasil['berhasil'],
            'gagal'    => $hasil['gagal'],
        ]);
    }

    /**
     * Membuat file .xlsx dan langsung mengirimkannya ke browser.
     * $sheets: ['Nama Sheet' => ['headings' => [...], 'rows' => [[...], ...]], ...]
     * Sheet pertama menjadi sheet aktif.
     */
    public static function download(string $filename, array $sheets): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $content) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle($title);

            $sheet->fromArray($content['headings'], null, 'A1');
            $lastColumn = Coordinate::stringFromColumnIndex(count($content['headings']));
            $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
            $sheet->freezePane('A2');

            $rowNumber = 2;
            foreach ($content['rows'] as $row) {
                // true = nilai 0 tetap ditulis (tidak dianggap sel kosong)
                $sheet->fromArray(array_values($row), null, "A{$rowNumber}", true);
                $rowNumber++;
            }

            foreach (range(1, count($content['headings'])) as $index) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index))->setAutoSize(true);
            }
        }
        $spreadsheet->setActiveSheetIndex(0);

        // streamDownload: file ditulis langsung ke output tanpa disimpan di server
        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
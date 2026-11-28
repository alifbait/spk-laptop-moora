<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LaptopSeeder extends Seeder
{
    private const USD_TO_IDR_RATE = 16000;
    private const BATCH_SIZE      = 1000;

    public function run(): void
    {
        $csvPath = 'C:\Users\Alif\Downloads\computer_prices_all (1).csv';

        if (!is_readable($csvPath)) {
            throw new RuntimeException("File dataset CSV tidak ditemukan atau tidak dapat dibaca di: {$csvPath}");
        }

        DB::connection()->disableQueryLog();

        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            throw new RuntimeException("Gagal membuka file CSV: {$csvPath}");
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            throw new RuntimeException("File CSV kosong atau format header tidak valid.");
        }

        // Bersihkan BOM jika ada pada kolom pertama
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $colMap    = array_flip($header);

        $batch         = [];
        $totalFiltered = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (!isset($row[$colMap['device_type']])) {
                continue;
            }

            $deviceType = trim((string) $row[$colMap['device_type']]);
            if ($deviceType !== 'Laptop') {
                continue;
            }

            $rawPrice = (float) ($row[$colMap['price']] ?? 0);
            $priceIdr = round($rawPrice * self::USD_TO_IDR_RATE, 2);

            $batch[] = [
                'id_dataset'   => isset($row[$colMap['ID']]) && $row[$colMap['ID']] !== '' ? (int) $row[$colMap['ID']] : null,
                'merek'        => substr(trim((string) ($row[$colMap['brand']] ?? '')), 0, 100),
                'model'        => substr(trim((string) ($row[$colMap['model']] ?? '')), 0, 150),
                'release_year' => isset($row[$colMap['release_year']]) && $row[$colMap['release_year']] !== '' ? (int) $row[$colMap['release_year']] : null,
                'cpu_tier'     => isset($row[$colMap['cpu_tier']]) && $row[$colMap['cpu_tier']] !== '' ? (int) $row[$colMap['cpu_tier']] : null,
                'gpu_tier'     => isset($row[$colMap['gpu_tier']]) && $row[$colMap['gpu_tier']] !== '' ? (int) $row[$colMap['gpu_tier']] : null,
                'ram_gb'       => isset($row[$colMap['ram_gb']]) && $row[$colMap['ram_gb']] !== '' ? round((float) $row[$colMap['ram_gb']], 2) : null,
                'refresh_hz'   => isset($row[$colMap['refresh_hz']]) && $row[$colMap['refresh_hz']] !== '' ? (int) $row[$colMap['refresh_hz']] : null,
                'price'        => $priceIdr,
            ];

            $totalFiltered++;

            if (count($batch) >= self::BATCH_SIZE) {
                DB::table('laptop')->insertOrIgnore($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            DB::table('laptop')->insertOrIgnore($batch);
        }

        fclose($handle);

        $totalInDb = DB::table('laptop')->count();
        if ($this->command) {
            $this->command->info("LaptopSeeder selesai: {$totalFiltered} baris Laptop diproses dari CSV, total di tabel laptop = {$totalInDb}.");
        }
    }
}

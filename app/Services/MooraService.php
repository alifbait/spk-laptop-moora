<?php

namespace App\Services;

use App\Models\DetailPerhitungan;
use App\Models\HasilPrediksi;
use App\Models\Kriteria;
use App\Models\Laptop;
use App\Models\Prediksi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MooraService
{
    public const TOP_LIMIT = 20;

    /**
     * Pemetaan kode kriteria ke kolom tabel laptop.
     */
    public const COLUMN_MAP = [
        'C01' => 'cpu_tier',
        'C02' => 'gpu_tier',
        'C03' => 'ram_gb',
        'C04' => 'refresh_hz',
        'C05' => 'price',
    ];

    /**
     * Daftar 4 profil kebutuhan dengan total bobot masing-masing = 1.00.
     */
    public static function getProfiles(?array $dbWeights = null): array
    {
        $standarWeights = $dbWeights ?: [
            'C01' => 0.30,
            'C02' => 0.25,
            'C03' => 0.10,
            'C04' => 0.10,
            'C05' => 0.25,
        ];

        return [
            'standar' => [
                'key'         => 'standar',
                'label'       => 'Standar (Acuan Jurnal)',
                'subtitle'    => 'Keseimbangan performa prosesor, grafis, dan harga sesuai jurnal referensi',
                'icon'        => 'scale',
                'weights'     => $standarWeights,
            ],
            'gaming' => [
                'key'         => 'gaming',
                'label'       => 'Gaming & Desain 3D',
                'subtitle'    => 'Prioritas tertinggi pada GPU Tier (0.35), CPU (0.25), dan Refresh Rate layar',
                'icon'        => 'gamepad-2',
                'weights'     => [
                    'C01' => 0.25,
                    'C02' => 0.35,
                    'C03' => 0.15,
                    'C04' => 0.15,
                    'C05' => 0.10,
                ],
            ],
            'programming' => [
                'key'         => 'programming',
                'label'       => 'Programming & Multitasking',
                'subtitle'    => 'Mengutamakan CPU Tier (0.35) dan kapasitas RAM besar (0.30) untuk kompilasi',
                'icon'        => 'code-2',
                'weights'     => [
                    'C01' => 0.35,
                    'C02' => 0.10,
                    'C03' => 0.30,
                    'C04' => 0.10,
                    'C05' => 0.15,
                ],
            ],
            'kuliah' => [
                'key'         => 'kuliah',
                'label'       => 'Kuliah & Kantor (Hemat Budget)',
                'subtitle'    => 'Menekan harga serendah mungkin (Cost 0.40) dengan RAM dan CPU yang memadai',
                'icon'        => 'graduation-cap',
                'weights'     => [
                    'C01' => 0.20,
                    'C02' => 0.10,
                    'C03' => 0.20,
                    'C04' => 0.10,
                    'C05' => 0.40,
                ],
            ],
        ];
    }

    /**
     * Bangun query dasar alternatif laptop yang lolos filter dan tidak memiliki nilai NULL pada 5 kriteria.
     */
    public function buildFilteredQuery(
        float $batasHarga,
        ?string $merek = null,
        ?float $minRam = null
    ): Builder {
        $query = Laptop::query()
            ->where('price', '<=', $batasHarga)
            ->whereNotNull('cpu_tier')
            ->whereNotNull('gpu_tier')
            ->whereNotNull('ram_gb')
            ->whereNotNull('refresh_hz')
            ->whereNotNull('price');

        if ($merek !== null && trim($merek) !== '') {
            $query->where('merek', trim($merek));
        }

        if ($minRam !== null && $minRam > 0) {
            $query->where('ram_gb', '>=', $minRam);
        }

        return $query;
    }

    /**
     * Jalankan perhitungan metode MOORA pada seluruh alternatif yang lolos filter,
     * lalu simpan Top 20 peringkat terbaik beserta rincian matriks perhitungannya.
     */
    public function hitungDanSimpan(
        float $batasHarga,
        string $profil = 'standar',
        ?string $merek = null,
        ?float $minRam = null
    ): Prediksi {
        $kriteriaList = Kriteria::query()->orderBy('id_kriteria', 'asc')->get();
        if ($kriteriaList->count() < 5) {
            throw ValidationException::withMessages([
                'batas_harga' => 'Master data 5 kriteria (C01 s/d C05) belum lengkap di tabel kriteria.',
            ]);
        }

        $dbWeights = [];
        foreach ($kriteriaList as $k) {
            $dbWeights[$k->kode_kriteria] = (float) $k->bobot;
        }

        $profiles       = self::getProfiles($dbWeights);
        $selectedKey    = array_key_exists($profil, $profiles) ? $profil : 'standar';
        $activeWeights  = $profiles[$selectedKey]['weights'];

        $baseQuery = $this->buildFilteredQuery($batasHarga, $merek, $minRam);

        // 1. Hitung jumlah alternatif & penyebut normalisasi vektor D_j = sqrt(SUM(x_ij^2)) dengan 1 query agregat SQL
        $agg = (clone $baseQuery)
            ->selectRaw('
                COUNT(*) AS total_alternatif,
                SUM(CAST(cpu_tier AS DECIMAL(24,6)) * CAST(cpu_tier AS DECIMAL(24,6))) AS sum_sq_c01,
                SUM(CAST(gpu_tier AS DECIMAL(24,6)) * CAST(gpu_tier AS DECIMAL(24,6))) AS sum_sq_c02,
                SUM(CAST(ram_gb AS DECIMAL(24,6)) * CAST(ram_gb AS DECIMAL(24,6))) AS sum_sq_c03,
                SUM(CAST(refresh_hz AS DECIMAL(24,6)) * CAST(refresh_hz AS DECIMAL(24,6))) AS sum_sq_c04,
                SUM(CAST(price AS DECIMAL(28,6)) * CAST(price AS DECIMAL(28,6))) AS sum_sq_c05
            ')
            ->first();

        $totalAlternatif = (int) ($agg->total_alternatif ?? 0);

        // 2. Validasi jika 0 laptop lolos filter
        if ($totalAlternatif === 0) {
            $minPriceDb = (float) (Laptop::query()->min('price') ?? 0);
            $filterInfo = [];
            if ($merek) {
                $filterInfo[] = "merek {$merek}";
            }
            if ($minRam) {
                $filterInfo[] = "minimal RAM {$minRam} GB";
            }
            $extraText = !empty($filterInfo) ? ' dengan filter ' . implode(' dan ', $filterInfo) : '';

            throw ValidationException::withMessages([
                'batas_harga' => 'Tidak ditemukan alternatif laptop dengan harga maksimal Rp '
                    . number_format($batasHarga, 0, ',', '.')
                    . $extraText
                    . '. Harga laptop termurah di dataset adalah Rp '
                    . number_format($minPriceDb, 0, ',', '.')
                    . '.',
            ]);
        }

        // 3. Penyebut akar kuadrat D_j (proteksi division by zero)
        $divisors = [
            'C01' => ((float) $agg->sum_sq_c01) > 0 ? sqrt((float) $agg->sum_sq_c01) : 0.0,
            'C02' => ((float) $agg->sum_sq_c02) > 0 ? sqrt((float) $agg->sum_sq_c02) : 0.0,
            'C03' => ((float) $agg->sum_sq_c03) > 0 ? sqrt((float) $agg->sum_sq_c03) : 0.0,
            'C04' => ((float) $agg->sum_sq_c04) > 0 ? sqrt((float) $agg->sum_sq_c04) : 0.0,
            'C05' => ((float) $agg->sum_sq_c05) > 0 ? sqrt((float) $agg->sum_sq_c05) : 0.0,
        ];

        // Faktor pengali w_j / D_j untuk masing-masing kriteria di SQL
        $factors = [];
        foreach (['C01', 'C02', 'C03', 'C04', 'C05'] as $code) {
            $w = (float) ($activeWeights[$code] ?? 0.0);
            $d = $divisors[$code];
            $factors[$code] = $d > 0 ? ($w / $d) : 0.0;
        }

        // 4. Ekspresi SQL langsung untuk menghitung nilai_benefit, nilai_cost, dan nilai_moora, ambil Top 20
        $f1 = number_format($factors['C01'], 16, '.', '');
        $f2 = number_format($factors['C02'], 16, '.', '');
        $f3 = number_format($factors['C03'], 16, '.', '');
        $f4 = number_format($factors['C04'], 16, '.', '');
        $f5 = number_format($factors['C05'], 16, '.', '');

        $benefitExpr = "((cpu_tier * {$f1}) + (gpu_tier * {$f2}) + (ram_gb * {$f3}) + (refresh_hz * {$f4}))";
        $costExpr    = "(price * {$f5})";
        $mooraExpr   = "({$benefitExpr} - {$costExpr})";

        $topLaptops = (clone $baseQuery)
            ->select([
                'laptop.*',
                DB::raw("{$benefitExpr} AS calc_benefit"),
                DB::raw("{$costExpr} AS calc_cost"),
                DB::raw("{$mooraExpr} AS calc_moora"),
            ])
            ->orderByDesc('calc_moora')
            ->orderBy('price', 'asc')
            ->orderBy('id_laptop', 'asc')
            ->limit(self::TOP_LIMIT)
            ->get();

        // 5. Simpan secara transaksional: 1 baris prediksi, <=20 baris hasil_prediksi, <=100 baris detail_perhitungan
        return DB::transaction(function () use ($batasHarga, $topLaptops, $kriteriaList, $divisors, $activeWeights) {
            $prediksi = Prediksi::query()->create([
                'batas_harga'      => round($batasHarga, 2),
                'tanggal_prediksi' => now()->format('Y-m-d H:i:s'),
            ]);

            $detailRows = [];

            foreach ($topLaptops as $index => $laptop) {
                $peringkat    = $index + 1;
                $nilaiBenefit = 0.0;
                $nilaiCost    = 0.0;
                $perKriteria  = [];

                foreach ($kriteriaList as $kriteria) {
                    $kode  = $kriteria->kode_kriteria;
                    $col   = self::COLUMN_MAP[$kode] ?? 'price';
                    $awal  = (float) $laptop->{$col};
                    $div   = $divisors[$kode] ?? 0.0;
                    $norm  = $div > 0 ? ($awal / $div) : 0.0;
                    $bobot = (float) ($activeWeights[$kode] ?? $kriteria->bobot);
                    $terbobot = $norm * $bobot;

                    if ($kriteria->jenis === 'Benefit') {
                        $nilaiBenefit += $terbobot;
                    } else {
                        $nilaiCost += $terbobot;
                    }

                    $perKriteria[] = [
                        'id_kriteria'       => $kriteria->id_kriteria,
                        'nilai_awal'        => round($awal, 6),
                        'nilai_normalisasi' => round($norm, 10),
                        'nilai_terbobot'    => round($terbobot, 10),
                    ];
                }

                $nilaiMoora = $nilaiBenefit - $nilaiCost;

                $hasil = HasilPrediksi::query()->create([
                    'id_prediksi'   => $prediksi->id_prediksi,
                    'id_laptop'     => $laptop->id_laptop,
                    'nilai_benefit' => round($nilaiBenefit, 10),
                    'nilai_cost'    => round($nilaiCost, 10),
                    'nilai_moora'   => round($nilaiMoora, 10),
                    'peringkat'     => $peringkat,
                ]);

                foreach ($perKriteria as $pk) {
                    $detailRows[] = [
                        'id_hasil'          => $hasil->id_hasil,
                        'id_kriteria'       => $pk['id_kriteria'],
                        'nilai_awal'        => $pk['nilai_awal'],
                        'nilai_normalisasi' => $pk['nilai_normalisasi'],
                        'nilai_terbobot'    => $pk['nilai_terbobot'],
                    ];
                }
            }

            if (!empty($detailRows)) {
                foreach (array_chunk($detailRows, 500) as $chunk) {
                    DetailPerhitungan::query()->insert($chunk);
                }
            }

            return $prediksi;
        });
    }
}

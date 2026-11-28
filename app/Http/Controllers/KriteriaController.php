<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Services\MooraService;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::query()
            ->orderBy('id_kriteria', 'asc')
            ->get();

        $deskripsiMap = [
            'C01' => [
                'kolom'     => 'cpu_tier',
                'deskripsi' => 'Tingkatan performa prosesor (skala tier 1 sampai 5)',
            ],
            'C02' => [
                'kolom'     => 'gpu_tier',
                'deskripsi' => 'Tingkatan performa kartu grafis (skala tier 1 sampai 5)',
            ],
            'C03' => [
                'kolom'     => 'ram_gb',
                'deskripsi' => 'Kapasitas memori utama laptop dalam satuan Gigabyte (GB)',
            ],
            'C04' => [
                'kolom'     => 'refresh_hz',
                'deskripsi' => 'Frekuensi refresh rate layar dalam satuan Hertz (Hz)',
            ],
            'C05' => [
                'kolom'     => 'price',
                'deskripsi' => 'Harga laptop dalam Rupiah (konversi kurs tetap 1 USD = Rp 16.000)',
            ],
        ];

        $profiles = MooraService::getProfiles();

        return view('kriteria.index', [
            'kriteria'     => $kriteria,
            'deskripsiMap' => $deskripsiMap,
            'profiles'     => $profiles,
        ]);
    }
}

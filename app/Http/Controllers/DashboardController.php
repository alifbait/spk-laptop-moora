<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Laptop;
use App\Models\Prediksi;

class DashboardController extends Controller
{
    public function index()
    {
        $laptopAgg = Laptop::query()
            ->selectRaw('COUNT(*) as total, MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        $stats = [
            'total_laptop'   => (int) ($laptopAgg->total ?? 0),
            'total_kriteria' => Kriteria::query()->count(),
            'total_prediksi' => Prediksi::query()->count(),
            'min_price'      => (float) ($laptopAgg->min_price ?? 0),
            'max_price'      => (float) ($laptopAgg->max_price ?? 0),
        ];

        $riwayatTerbaru = Prediksi::query()
            ->with(['topHasil.laptop'])
            ->withCount('hasilPrediksi')
            ->orderByDesc('tanggal_prediksi')
            ->orderByDesc('id_prediksi')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'stats'          => $stats,
            'riwayatTerbaru' => $riwayatTerbaru,
        ]);
    }
}

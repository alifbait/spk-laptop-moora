<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Laptop;
use App\Models\Prediksi;
use App\Services\MooraService;
use Illuminate\Http\Request;

class PrediksiController extends Controller
{
    public function __construct(
        private readonly MooraService $mooraService
    ) {}

    public function index()
    {
        $riwayat = Prediksi::query()
            ->with(['topHasil.laptop'])
            ->withCount('hasilPrediksi')
            ->orderByDesc('tanggal_prediksi')
            ->orderByDesc('id_prediksi')
            ->paginate(10);

        return view('prediksi.index', [
            'riwayat' => $riwayat,
        ]);
    }

    public function create()
    {
        $priceBounds = Laptop::query()
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        $kriteriaList = Kriteria::query()->orderBy('id_kriteria', 'asc')->get();

        $dbWeights = [];
        foreach ($kriteriaList as $k) {
            $dbWeights[$k->kode_kriteria] = (float) $k->bobot;
        }

        $profiles = MooraService::getProfiles($dbWeights);

        $daftarMerek = Laptop::query()
            ->select('merek')
            ->whereNotNull('merek')
            ->where('merek', '!=', '')
            ->distinct()
            ->orderBy('merek', 'asc')
            ->pluck('merek');

        $opsiRam = [8, 16, 32, 64];

        return view('prediksi.create', [
            'minPrice'    => (float) ($priceBounds->min_price ?? 0),
            'maxPrice'    => (float) ($priceBounds->max_price ?? 0),
            'kriteria'    => $kriteriaList,
            'profiles'    => $profiles,
            'daftarMerek' => $daftarMerek,
            'opsiRam'     => $opsiRam,
        ]);
    }

    public function store(Request $request)
    {
        // Bersihkan titik/koma pemisah ribuan jika pengguna mengetik format ribuan
        $rawHarga = (string) $request->input('batas_harga', '');
        $cleaned  = preg_replace('/[^0-9.]/', '', str_replace(',', '.', str_replace('.', '', $rawHarga)));
        if (is_numeric($rawHarga)) {
            $cleaned = $rawHarga;
        }
        $request->merge(['batas_harga' => $cleaned]);

        $validated = $request->validate([
            'batas_harga' => ['required', 'numeric', 'gt:0'],
            'profil'      => ['nullable', 'string', 'in:standar,gaming,programming,kuliah'],
            'merek'       => ['nullable', 'string', 'max:100'],
            'min_ram'     => ['nullable', 'numeric', 'in:8,16,32,64'],
        ], [
            'batas_harga.required' => 'Masukkan batas harga maksimal terlebih dahulu.',
            'batas_harga.numeric'  => 'Batas harga harus berupa angka yang valid.',
            'batas_harga.gt'       => 'Batas harga harus lebih besar dari Rp 0.',
            'profil.in'            => 'Profil kebutuhan yang dipilih tidak valid.',
            'min_ram.in'           => 'Pilihan minimal RAM tidak valid.',
        ]);

        $batasHarga = (float) $validated['batas_harga'];
        $profil     = $validated['profil'] ?? 'standar';
        $merek      = !empty($validated['merek']) ? $validated['merek'] : null;
        $minRam     = !empty($validated['min_ram']) ? (float) $validated['min_ram'] : null;

        $prediksi = $this->mooraService->hitungDanSimpan(
            $batasHarga,
            $profil,
            $merek,
            $minRam
        );

        $profiles    = MooraService::getProfiles();
        $profilLabel = $profiles[$profil]['label'] ?? 'Standar (Acuan Jurnal)';

        return redirect()
            ->route('prediksi.show', $prediksi->id_prediksi)
            ->with('success', "Perhitungan MOORA selesai menggunakan profil {$profilLabel}. Menampilkan Top {$prediksi->hasilPrediksi()->count()} rekomendasi terbaik.");
    }

    public function show(int $id)
    {
        $prediksi = Prediksi::query()
            ->with([
                'hasilPrediksi.laptop',
                'hasilPrediksi.detailPerhitungan.kriteria',
            ])
            ->findOrFail($id);

        $totalLolosDataset = Laptop::query()
            ->where('price', '<=', $prediksi->batas_harga)
            ->whereNotNull('cpu_tier')
            ->whereNotNull('gpu_tier')
            ->whereNotNull('ram_gb')
            ->whereNotNull('refresh_hz')
            ->whereNotNull('price')
            ->count();

        return view('prediksi.show', [
            'prediksi'          => $prediksi,
            'hasilPrediksi'     => $prediksi->hasilPrediksi,
            'totalLolosDataset' => $totalLolosDataset,
        ]);
    }

    public function destroy(int $id)
    {
        $prediksi = Prediksi::query()->findOrFail($id);
        $prediksi->delete();

        return redirect()
            ->route('prediksi.index')
            ->with('success', "Sesi prediksi #{$id} beserta seluruh rincian peringkat dan matriks berhasil dihapus.");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPerhitungan extends Model
{
    protected $table = 'detail_perhitungan';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = [
        'id_hasil',
        'id_kriteria',
        'nilai_awal',
        'nilai_normalisasi',
        'nilai_terbobot',
    ];

    protected $casts = [
        'id_detail'         => 'integer',
        'id_hasil'          => 'integer',
        'id_kriteria'       => 'integer',
        'nilai_awal'        => 'float',
        'nilai_normalisasi' => 'float',
        'nilai_terbobot'    => 'float',
    ];

    public function hasilPrediksi(): BelongsTo
    {
        return $this->belongsTo(HasilPrediksi::class, 'id_hasil', 'id_hasil');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }
}

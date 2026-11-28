<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilPrediksi extends Model
{
    protected $table = 'hasil_prediksi';

    protected $primaryKey = 'id_hasil';

    public $timestamps = false;

    protected $fillable = [
        'id_prediksi',
        'id_laptop',
        'nilai_benefit',
        'nilai_cost',
        'nilai_moora',
        'peringkat',
    ];

    protected $casts = [
        'id_hasil'      => 'integer',
        'id_prediksi'   => 'integer',
        'id_laptop'     => 'integer',
        'nilai_benefit' => 'float',
        'nilai_cost'    => 'float',
        'nilai_moora'   => 'float',
        'peringkat'     => 'integer',
    ];

    public function prediksi(): BelongsTo
    {
        return $this->belongsTo(Prediksi::class, 'id_prediksi', 'id_prediksi');
    }

    public function laptop(): BelongsTo
    {
        return $this->belongsTo(Laptop::class, 'id_laptop', 'id_laptop');
    }

    public function detailPerhitungan(): HasMany
    {
        return $this->hasMany(DetailPerhitungan::class, 'id_hasil', 'id_hasil')
            ->orderBy('id_kriteria', 'asc');
    }
}

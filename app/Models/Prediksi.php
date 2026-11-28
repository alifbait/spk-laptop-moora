<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Prediksi extends Model
{
    protected $table = 'prediksi';

    protected $primaryKey = 'id_prediksi';

    public $timestamps = false;

    protected $fillable = [
        'batas_harga',
        'tanggal_prediksi',
    ];

    protected $casts = [
        'id_prediksi' => 'integer',
        'batas_harga' => 'float',
    ];

    public function hasilPrediksi(): HasMany
    {
        return $this->hasMany(HasilPrediksi::class, 'id_prediksi', 'id_prediksi')
            ->orderBy('peringkat', 'asc');
    }

    public function topHasil(): HasOne
    {
        return $this->hasOne(HasilPrediksi::class, 'id_prediksi', 'id_prediksi')
            ->where('peringkat', 1);
    }
}

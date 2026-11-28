<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laptop extends Model
{
    protected $table = 'laptop';

    protected $primaryKey = 'id_laptop';

    public $timestamps = false;

    protected $fillable = [
        'id_dataset',
        'merek',
        'model',
        'release_year',
        'cpu_tier',
        'gpu_tier',
        'ram_gb',
        'refresh_hz',
        'price',
    ];

    protected $casts = [
        'id_laptop'    => 'integer',
        'id_dataset'   => 'integer',
        'release_year' => 'integer',
        'cpu_tier'     => 'integer',
        'gpu_tier'     => 'integer',
        'ram_gb'       => 'float',
        'refresh_hz'   => 'integer',
        'price'        => 'float',
    ];

    /**
     * Accessor nama_lengkap untuk mencegah duplikasi merek ("ASUS ASUS ...", "HP HP ...").
     */
    public function getNamaLengkapAttribute(): string
    {
        $merek = trim((string) $this->merek);
        $model = trim((string) $this->model);

        if ($merek === '') {
            return $model;
        }

        if ($model === '') {
            return $merek;
        }

        if (stripos($model, $merek) === 0) {
            return $model;
        }

        return $merek . ' ' . $model;
    }

    public function hasilPrediksi(): HasMany
    {
        return $this->hasMany(HasilPrediksi::class, 'id_laptop', 'id_laptop');
    }
}

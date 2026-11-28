<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $primaryKey = 'id_kriteria';

    public $timestamps = false;

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'bobot',
        'jenis',
    ];

    protected $casts = [
        'id_kriteria' => 'integer',
        'bobot'       => 'float',
    ];

    public function detailPerhitungan(): HasMany
    {
        return $this->hasMany(DetailPerhitungan::class, 'id_kriteria', 'id_kriteria');
    }
}

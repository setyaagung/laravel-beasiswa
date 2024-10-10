<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriteria';
    protected $fillable = [
        'kode',
        'nama',
        'nilai',
        'bobot',
        'keterangan'
    ];

    public function subkriteria()
    {
        return $this->hasMany(Subkriteria::class);
    }
    public function subkriterias()
    {
        return $this->hasMany(Subkriteria::class);
    }
}

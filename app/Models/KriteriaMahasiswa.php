<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KriteriaMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'kriteria_mahasiswa';
    protected $fillable = ['mahasiswa_id', 'kriteria_id', 'subkriteria_id'];


    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
    public function subkriteria()
    {
        return $this->belongsTo(Subkriteria::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    use HasFactory;

    protected $table = 'beasiswa';
    protected $fillable = ['tahun_ajaran_id', 'nama', 'kuota'];

    public function tahun_ajaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}

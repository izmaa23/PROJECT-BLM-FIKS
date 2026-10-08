<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    
    protected $fillable = [
        'peserta_id', 'mentor_id', 'kedisiplinan', 'tanggung_jawab',
        'kerjasama', 'hasil_kerja', 'nilai_akhir', 'catatan', 'tanggal_penilaian'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'mentor_id');
    }
}
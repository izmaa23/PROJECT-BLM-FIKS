<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyelesaianPkl extends Model
{
    protected $table = 'penyelesaian_pkl';
    
    protected $fillable = [
        'peserta_id', 'tanggal_selesai', 'catatan', 
        'nomor_surat', 'file_penilaian_kampus'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }
}
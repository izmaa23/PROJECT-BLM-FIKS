<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';
    
    // MATIKAN TIMESTAMPS
    public $timestamps = false;
    
    protected $fillable = [
        'id_peserta', 'tanggal', 'kegiatan', 'hasil', 
        'status_verifikasi', 'catatan_mentor'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    
    protected $fillable = [
        'peserta_id', 'mentor_id', 'judul', 'deskripsi', 'deadline',
        'status', 'hasil_kerja', 'catatan_mentor', 'tanggal_selesai'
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
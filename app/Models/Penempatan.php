<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penempatan extends Model
{
    protected $table = 'penempatan';
    
    protected $fillable = [
        'peserta_id', 'divisi_id', 'subbagian_id', 'mentor_id',
        'tanggal_mulai', 'tanggal_selesai'
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function subbagian()
    {
        return $this->belongsTo(Subbagian::class, 'subbagian_id');
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'mentor_id');
    }
}
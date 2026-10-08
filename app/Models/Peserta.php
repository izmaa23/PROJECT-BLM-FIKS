<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';
    
    protected $fillable = [
        'user_id', 'jenis_peserta', 'asal_instansi', 'jurusan',
        'no_telepon', 'alamat', 'tanggal_mulai', 'tanggal_selesai'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function penempatan()
    {
        return $this->hasOne(Penempatan::class, 'peserta_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'peserta_id');
    }

    // TAMBAHKAN INI:
    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class, 'id_peserta');
    }
    public function tugases()
    {
        return $this->hasMany(Tugas::class, 'peserta_id');
    }
    public function penilaian()
    {
        return $this->hasOne(Penilaian::class, 'peserta_id');
    }
    public function penyelesaianPkl()
    {
        return $this->hasOne(PenyelesaianPkl::class, 'peserta_id');
    }
}
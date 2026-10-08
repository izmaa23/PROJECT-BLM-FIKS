<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $table = 'mentor';
    protected $fillable = ['user_id', 'nip', 'jabatan', 'divisi_id', 'subbagian_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function subbagian()
    {
        return $this->belongsTo(Subbagian::class, 'subbagian_id');
    }
    public function tugases()
    {
        return $this->hasMany(Tugas::class, 'mentor_id');
    }
    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'mentor_id');
    }
}
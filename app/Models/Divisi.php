<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $table = 'divisi';
    protected $fillable = ['nama_divisi'];

    public function mentors()
    {
        return $this->hasMany(Mentor::class, 'divisi_id');
    }

    public function penempatans()
    {
        return $this->hasMany(Penempatan::class, 'divisi_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subbagian extends Model
{
    protected $table = 'subbagian';
    protected $fillable = ['nama_subbagian'];

    public function penempatans()
    {
        return $this->hasMany(Penempatan::class, 'subbagian_id');
    }
}
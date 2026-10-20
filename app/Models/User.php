<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    
    protected $fillable = ['username', 'name', 'password', 'role', 'photo'];

    public function mentor()
    {
        return $this->hasOne(Mentor::class, 'user_id');
    }

    public function peserta()
    {
        return $this->hasOne(Peserta::class, 'user_id');
    }
}
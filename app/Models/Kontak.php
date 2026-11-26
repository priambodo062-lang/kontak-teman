<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Kontak extends Model
{
    protected $fillable = [
        'user_id', 
        'nama',
        'no_telepon',
        'alamat',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
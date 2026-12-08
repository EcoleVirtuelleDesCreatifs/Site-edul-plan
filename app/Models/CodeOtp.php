<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeOtp extends Model
{
    protected $table = 'codes_otp';

    protected $fillable = ['identifiant', 'usage', 'code', 'tentatives', 'expire_le', 'utilise_le'];

    protected function casts(): array
    {
        return ['expire_le' => 'datetime', 'utilise_le' => 'datetime'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    public function kendaraans()
{
    return $this->hasMany(Kendaraan::class);
}

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $table = 'sparepart'; // ⬅️ INI KUNCI

    protected $fillable = [
        'kode',
        'nama',
        'stok',
        'harga',
        'satuan',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}

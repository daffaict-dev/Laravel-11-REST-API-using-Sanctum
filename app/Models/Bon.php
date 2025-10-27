<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bon extends Model
{
    use HasFactory;

    protected $table = 'bon';

    protected $fillable = [
        'product_id',
        'product_name',
        'kode_barang',
        'quantity',
        'purpose',
        'nama_pengebon',
        'bon_date'
    ];

    protected $casts = [
        'bon_date' => 'datetime',
    ];

    // Relationship dengan product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'supplier_id',
        'nama_produk',
        'stok',
        'harga_beli',
        'harga_jual',
        'deskripsi',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function purchaseDetails()
    {
    return $this->hasMany(PurchaseDetail::class);
    }
    public function saleDetails()
    {
    return $this->hasMany(SaleDetail::class);
    }
}
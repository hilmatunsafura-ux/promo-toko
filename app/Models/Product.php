<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'nama', 'harga', 'stok', 'gambar'];

    public function category() { return $this->belongsTo(Category::class); }
    public function usages()   { return $this->hasMany(PromoUsage::class); }

    // URL gambar produk (null jika belum ada gambar)
    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset($this->gambar) : null;
    }
}

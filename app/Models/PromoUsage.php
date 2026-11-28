<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoUsage extends Model
{
    protected $fillable = ['promo_id', 'product_id', 'qty', 'harga_asli', 'potongan', 'harga_akhir'];

    public function promo()   { return $this->belongsTo(Promo::class); }
    public function product() { return $this->belongsTo(Product::class); }
}

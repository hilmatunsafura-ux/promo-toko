<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['kode', 'member_id', 'voucher_id', 'subtotal', 'potongan_promo', 'potongan_vip', 'potongan_voucher', 'total'];

    // Diisi saat transaksi membuat pelanggan naik VIP otomatis (tidak disimpan)
    public bool $naikVip = false;

    public function member()  { return $this->belongsTo(Member::class); }
    public function voucher() { return $this->belongsTo(Voucher::class); }
    public function items()   { return $this->hasMany(OrderItem::class); }

    public function getTotalHematAttribute(): int
    {
        return $this->potongan_promo + $this->potongan_vip + $this->potongan_voucher;
    }
}

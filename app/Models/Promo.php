<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = ['nama', 'tipe', 'nilai', 'min_belanja', 'category_id', 'mulai', 'selesai', 'is_active'];
    protected $casts = ['mulai' => 'date', 'selesai' => 'date', 'is_active' => 'boolean'];

    public function category() { return $this->belongsTo(Category::class); }
    public function usages()   { return $this->hasMany(PromoUsage::class); }

    // Promo yang berlaku hari ini: dinyalakan DAN tanggalnya sedang berjalan
    public function scopeBerlaku($q)
    {
        return $q->where('is_active', true)
                 ->whereDate('mulai', '<=', now())
                 ->whereDate('selesai', '>=', now());
    }

    public function getStatusAttribute(): string
    {
        if (!$this->is_active) return 'Tidak Aktif';
        if (now()->lt($this->mulai)) return 'Belum Mulai';
        if (now()->gt($this->selesai->copy()->endOfDay())) return 'Berakhir';
        return 'Aktif';
    }

    // Tulisan singkat untuk tiket: "10%" atau "Rp10rb"
    public function getLabelDiskonAttribute(): string
    {
        if ($this->tipe === 'persen') return $this->nilai . '%';
        $n = (int) $this->nilai;
        return ($n >= 1000 && $n % 1000 === 0) ? 'Rp' . ($n / 1000) . 'rb' : 'Rp' . number_format($n, 0, ',', '.');
    }

    public function hitungPotongan(int $subtotal): int
    {
        if ($subtotal < $this->min_belanja) return 0;
        $p = $this->tipe === 'persen' ? intval($subtotal * $this->nilai / 100) : (int) $this->nilai;
        return min($p, $subtotal);
    }

    // Promo paling menguntungkan untuk sebuah produk (sesuai kategori), atau null
    public static function terbaik($promos, Product $p, int $subtotal): ?self
    {
        $best = $promos
            ->filter(fn($pr) => is_null($pr->category_id) || $pr->category_id == $p->category_id)
            ->sortByDesc(fn($pr) => $pr->hitungPotongan($subtotal))
            ->first();
        return ($best && $best->hitungPotongan($subtotal) > 0) ? $best : null;
    }
}

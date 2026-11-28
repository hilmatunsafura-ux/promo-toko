<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = ['kode', 'nama', 'tipe', 'nilai', 'min_belanja', 'maks_potongan', 'kuota', 'terpakai',
        'khusus_vip', 'mulai', 'selesai', 'is_active'];
    protected $casts = ['mulai' => 'date', 'selesai' => 'date', 'is_active' => 'boolean', 'khusus_vip' => 'boolean'];

    public function orders() { return $this->hasMany(Order::class); }

    // Voucher yang bisa dipakai hari ini
    public function scopeBerlaku($q)
    {
        return $q->where('is_active', true)
            ->whereDate('mulai', '<=', now())
            ->whereDate('selesai', '>=', now())
            ->where(fn($w) => $w->whereNull('kuota')->orWhereColumn('terpakai', '<', 'kuota'));
    }

    public function getLabelAttribute(): string
    {
        if ($this->tipe === 'persen') return $this->nilai . '%';
        $n = (int) $this->nilai;
        return ($n >= 1000 && $n % 1000 === 0) ? 'Rp' . ($n / 1000) . 'rb' : 'Rp' . number_format($n, 0, ',', '.');
    }

    public function getSisaKuotaAttribute(): ?int
    {
        return $this->kuota === null ? null : max(0, $this->kuota - $this->terpakai);
    }

    public function getStatusAttribute(): string
    {
        if (!$this->is_active) return 'Tidak Aktif';
        if (now()->lt($this->mulai)) return 'Belum Mulai';
        if (now()->gt($this->selesai->copy()->endOfDay())) return 'Berakhir';
        if ($this->kuota !== null && $this->terpakai >= $this->kuota) return 'Habis';
        return 'Aktif';
    }

    // Mengembalikan pesan kesalahan, atau null jika voucher boleh dipakai
    public function cek(int $subtotal, ?Member $member): ?string
    {
        if (!$this->is_active) return 'Voucher ini sedang tidak aktif.';
        if (now()->lt($this->mulai)) return 'Voucher ini belum bisa dipakai.';
        if (now()->gt($this->selesai->copy()->endOfDay())) return 'Voucher ini sudah berakhir.';
        if ($this->kuota !== null && $this->terpakai >= $this->kuota) return 'Kuota voucher ini sudah habis.';
        if ($this->khusus_vip && !($member && $member->is_vip)) return 'Voucher ini khusus member VIP.';
        if ($subtotal < $this->min_belanja) {
            return 'Belanja minimal Rp ' . number_format($this->min_belanja, 0, ',', '.') . ' untuk memakai voucher ini.';
        }
        return null;
    }

    public function hitungPotongan(int $subtotal): int
    {
        $p = $this->tipe === 'persen' ? intval($subtotal * $this->nilai / 100) : (int) $this->nilai;
        if ($this->tipe === 'persen' && $this->maks_potongan) $p = min($p, (int) $this->maks_potongan);
        return max(0, min($p, $subtotal));
    }
}

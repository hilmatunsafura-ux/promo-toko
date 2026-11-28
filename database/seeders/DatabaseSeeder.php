<?php
namespace Database\Seeders;

use App\Models\{Category, Product, Promo, PromoUsage, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Administrator', 'email' => 'admin@toko.com', 'password' => Hash::make('admin123')]);

        $makanan  = Category::create(['nama' => 'Makanan']);
        $minuman  = Category::create(['nama' => 'Minuman']);
        $skincare = Category::create(['nama' => 'Skincare']);
        $fashion  = Category::create(['nama' => 'Fashion']);

        foreach ([
            [$makanan, 'Mie Instan Goreng', 3500, 120, 'mie-instan'],
            [$makanan, 'Biskuit Cokelat', 12000, 50, 'biskuit'],
            [$makanan, 'Keripik Kentang Original', 15000, 8, 'keripik'],
            [$minuman, 'Matcha Latte Botol', 18000, 40, 'matcha'],
            [$minuman, 'Susu Strawberry', 7000, 60, 'susu-strawberry'],
            [$minuman, 'Kopi Susu Gula Aren', 16000, 35, 'kopi-susu'],
            [$skincare, 'Sunscreen SPF 50', 65000, 25, 'sunscreen'],
            [$skincare, 'Facial Wash Gentle', 38000, 30, 'facial-wash'],
            [$skincare, 'Serum Niacinamide', 89000, 12, 'serum'],
            [$fashion, 'Kaos Polos Basic', 55000, 45, 'kaos'],
            [$fashion, 'Tote Bag Kanvas', 42000, 20, 'totebag'],
            [$fashion, 'Jilbab Instan', 48000, 33, 'jilbab'],
        ] as [$cat, $nama, $harga, $stok, $img]) {
            Product::create(['category_id' => $cat->id, 'nama' => $nama, 'harga' => $harga, 'stok' => $stok, 'gambar' => "img/produk/$img.svg"]);
        }

        // Contoh promo dengan berbagai status agar semua tampilan terlihat
        Promo::create(['nama' => 'Diskon Minuman 10%', 'tipe' => 'persen', 'nilai' => 10, 'min_belanja' => 0,
            'category_id' => $minuman->id, 'mulai' => now()->subDays(3), 'selesai' => now()->addDays(30), 'is_active' => true]);
        Promo::create(['nama' => 'Potongan Skincare Rp 10.000', 'tipe' => 'nominal', 'nilai' => 10000, 'min_belanja' => 50000,
            'category_id' => $skincare->id, 'mulai' => now()->subDays(1), 'selesai' => now()->addDays(14), 'is_active' => true]);
        Promo::create(['nama' => 'Flash Sale Fashion 20%', 'tipe' => 'persen', 'nilai' => 20, 'min_belanja' => 0,
            'category_id' => $fashion->id, 'mulai' => now()->subDays(2), 'selesai' => now()->addDays(2), 'is_active' => true]);
        Promo::create(['nama' => 'Promo Semua Produk 5%', 'tipe' => 'persen', 'nilai' => 5, 'min_belanja' => 20000,
            'category_id' => null, 'mulai' => now()->subDays(20), 'selesai' => now()->subDays(8), 'is_active' => true]);
        Promo::create(['nama' => 'Promo Akhir Tahun 15%', 'tipe' => 'persen', 'nilai' => 15, 'min_belanja' => 100000,
            'category_id' => null, 'mulai' => now()->addDays(20), 'selesai' => now()->addDays(40), 'is_active' => true]);
        Promo::create(['nama' => 'Diskon Makanan Rp 2.000', 'tipe' => 'nominal', 'nilai' => 2000, 'min_belanja' => 10000,
            'category_id' => $makanan->id, 'mulai' => now()->subDays(5), 'selesai' => now()->addDays(10), 'is_active' => false]);

        // Riwayat pemakaian promo (10 hari terakhir) supaya Laporan langsung terisi
        $products = Product::all();
        $aktif = Promo::berlaku()->get();
        mt_srand(5);
        for ($i = 0; $i < 30; $i++) {
            $p = $products[mt_rand(0, $products->count() - 1)];
            $qty = mt_rand(1, 4);
            $sub = $p->harga * $qty;
            $pr = Promo::terbaik($aktif, $p, $sub);
            if (!$pr) continue;
            $pot = $pr->hitungPotongan($sub);
            $tgl = now()->subDays(mt_rand(0, 9))->setTime(mt_rand(8, 20), mt_rand(0, 59));
            $u = new PromoUsage(['promo_id' => $pr->id, 'product_id' => $p->id, 'qty' => $qty,
                'harga_asli' => $sub, 'potongan' => $pot, 'harga_akhir' => $sub - $pot]);
            $u->created_at = $tgl;
            $u->updated_at = $tgl;
            $u->save();
        }
    }
}

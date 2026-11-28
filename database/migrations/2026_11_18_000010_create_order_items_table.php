<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_produk');
            $table->unsignedBigInteger('harga');
            $table->unsignedInteger('qty');
            $table->foreignId('promo_id')->nullable()->constrained()->nullOnDelete();
            $table->string('promo_nama')->nullable();
            $table->unsignedBigInteger('potongan_promo')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('order_items'); }
};

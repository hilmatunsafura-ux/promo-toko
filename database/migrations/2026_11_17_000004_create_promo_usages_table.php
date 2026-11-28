<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promo_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('harga_asli');
            $table->unsignedBigInteger('potongan');
            $table->unsignedBigInteger('harga_akhir');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('promo_usages'); }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ho so Nha/Modem: moi modem la 1 ho so nha co dia chi.
 * Phuong/quan la khoa tong hop duong truyen theo khu vuc;
 * nha mang + goi cuoc gan theo ho so nha (khong theo tung luot do).
 * Luot do gan nha_id de xep luot vao dung nha.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nha', function (Blueprint $table): void {
            $table->id();
            $table->string('ma_nha_may')->unique();
            $table->string('ten_nha');
            $table->string('duong')->nullable();
            $table->string('phuong')->nullable();
            $table->string('quan');
            $table->string('thanh_pho');
            $table->string('nha_mang')->nullable();
            $table->unsignedInteger('goi_cuoc_mbps')->nullable();
            $table->timestamps();
        });

        Schema::table('luot_do', function (Blueprint $table): void {
            $table->foreignId('nha_id')->nullable()->constrained('nha')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('luot_do', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('nha_id');
        });

        Schema::dropIfExists('nha');
    }
};

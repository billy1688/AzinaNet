<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bo may chan doan 4 lop can them du lieu cho luot do:
 * khu vuc hanh chinh + nha mang (phat hien qua IP cong cong hoac dien thoai gui len),
 * co dong y chia se du lieu cong dong, va du lieu traceroute tho.
 * Bang ket_luan_chan_doan luu ket luan theo lop nguyen nhan cua moi luot.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('luot_do', function (Blueprint $table): void {
            $table->string('khu_vuc_hanh_chinh')->nullable();
            $table->string('nha_mang')->nullable();
            $table->string('asn')->nullable();
            $table->string('ip_cong_cong')->nullable();
            $table->boolean('dong_y_chia_se')->default(false);
            $table->json('traceroute_json')->nullable();
            $table->unsignedInteger('goi_cuoc_mbps')->nullable();
            $table->string('ma_luot_do_may')->nullable()->unique();
        });

        Schema::create('ket_luan_chan_doan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('luot_do_id')->constrained('luot_do')->cascadeOnDelete();
            $table->string('lop_nguyen_nhan');
            $table->unsignedTinyInteger('do_tin_cay')->default(0);
            $table->string('tieu_de');
            $table->json('hanh_dong')->nullable();
            $table->boolean('la_ket_luan_chinh')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ket_luan_chan_doan');

        Schema::table('luot_do', function (Blueprint $table): void {
            $table->dropColumn(['khu_vuc_hanh_chinh', 'nha_mang', 'asn', 'ip_cong_cong', 'dong_y_chia_se', 'traceroute_json', 'goi_cuoc_mbps', 'ma_luot_do_may']);
        });
    }
};

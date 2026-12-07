<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('luot_do', function (Blueprint $table): void {
            $table->id();
            $table->string('ten_khu');
            $table->string('ten_thiet_bi')->nullable();
            $table->string('ssid')->nullable();
            $table->string('bssid')->nullable();
            $table->string('bang_tan')->nullable();
            $table->unsignedSmallInteger('kenh')->nullable();
            $table->float('cuong_do_song_dbm')->nullable();
            $table->float('toc_do_tai_xuong_mbps')->nullable();
            $table->float('toc_do_tai_len_mbps')->nullable();
            $table->float('toc_do_tai_xuong_lai_mbps')->nullable();
            $table->float('ping_tb_ms')->nullable();
            $table->float('jitter_tb_ms')->nullable();
            $table->float('ti_le_mat_goi')->nullable();
            $table->float('dns_ms')->nullable();
            $table->float('diem_on_dinh')->nullable();
            $table->timestamp('bat_dau_luc')->nullable();
            $table->timestamp('ket_thuc_luc')->nullable();
            $table->timestamps();
        });

        Schema::create('mau_do', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('luot_do_id')->constrained('luot_do')->cascadeOnDelete();
            $table->timestamp('thoi_diem');
            $table->float('ping_ms')->nullable();
            $table->boolean('mat_goi')->default(false);
            $table->float('cuong_do_song_dbm')->nullable();
            $table->float('toc_do_lien_ket_mbps')->nullable();
            $table->timestamps();
        });

        Schema::create('mang_hang_xom', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('luot_do_id')->constrained('luot_do')->cascadeOnDelete();
            $table->string('ssid');
            $table->string('bssid')->nullable();
            $table->string('bang_tan')->nullable();
            $table->unsignedSmallInteger('kenh')->nullable();
            $table->float('cuong_do_song_dbm')->nullable();
            $table->timestamps();
        });

        Schema::create('thiet_bi_lan', function (Blueprint $table): void {
            $table->id();
            $table->string('ten')->nullable();
            $table->string('dia_chi_ip');
            $table->string('dia_chi_mac')->unique();
            $table->string('hang_san_xuat')->nullable();
            $table->timestamp('lan_cuoi_thay_luc')->nullable();
            $table->timestamps();
        });

        Schema::create('goi_y_toi_uu', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('luot_do_id')->nullable()->constrained('luot_do')->cascadeOnDelete();
            $table->string('ten_khu')->nullable();
            $table->string('loai');
            $table->string('muc_do');
            $table->text('noi_dung');
            $table->timestamps();
        });

        Schema::create('diem_thanh_phan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('luot_do_id')->constrained('luot_do')->cascadeOnDelete();
            $table->string('ten_tieu_chi');
            $table->float('diem_toi_da');
            $table->float('diem_dat');
            $table->string('ly_do')->nullable();
            $table->boolean('ap_dung')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diem_thanh_phan');
        Schema::dropIfExists('goi_y_toi_uu');
        Schema::dropIfExists('thiet_bi_lan');
        Schema::dropIfExists('mang_hang_xom');
        Schema::dropIfExists('mau_do');
        Schema::dropIfExists('luot_do');
    }
};

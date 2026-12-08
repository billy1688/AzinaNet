<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Luot do co hai nguon: dien thoai gui ve (mac dinh) va may chu tu do tren web.
 * trang_thai phuc vu luot do web chay nen: dang_do -> hoan_thanh / loi.
 * dns_ung_vien_ms: thoi gian phan giai cua DNS ung vien (1.1.1.1) de doi chieu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('luot_do', function (Blueprint $table): void {
            $table->string('nguon_do')->default('dien_thoai');
            $table->string('trang_thai')->default('hoan_thanh');
            $table->float('dns_ung_vien_ms')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('luot_do', function (Blueprint $table): void {
            $table->dropColumn(['nguon_do', 'trang_thai', 'dns_ung_vien_ms']);
        });
    }
};

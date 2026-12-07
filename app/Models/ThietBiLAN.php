<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Mot thiet bi trong mang LAN da tung thay qua cac luot quet.
 * Khoa dinh danh la dia chi MAC (unique), cap nhat theo lan cuoi thay.
 */
class ThietBiLAN extends Model
{
    protected $table = 'thiet_bi_lan';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lan_cuoi_thay_luc' => 'datetime',
        ];
    }
}

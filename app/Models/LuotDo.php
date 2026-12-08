<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mot phien do tai mot khu vuc (nguoi do tu nhap ten khu).
 *
 * @property int $id
 * @property string $ten_khu
 * @property float|null $diem_on_dinh
 * @property float|null $ping_tb_ms
 * @property float|null $jitter_tb_ms
 * @property float|null $ti_le_mat_goi
 * @property float|null $cuong_do_song_dbm
 * @property float|null $dns_ms
 * @property float|null $dns_ung_vien_ms
 * @property string $nguon_do
 * @property string $trang_thai
 * @property string|null $ten_thiet_bi
 * @property float|null $toc_do_tai_xuong_mbps
 * @property float|null $toc_do_tai_xuong_lai_mbps
 * @property string|null $ssid
 * @property string|null $bang_tan
 * @property int|null $kenh
 */
class LuotDo extends Model
{
    protected $table = 'luot_do';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kenh' => 'integer',
            'cuong_do_song_dbm' => 'float',
            'toc_do_tai_xuong_mbps' => 'float',
            'toc_do_tai_len_mbps' => 'float',
            'toc_do_tai_xuong_lai_mbps' => 'float',
            'ping_tb_ms' => 'float',
            'jitter_tb_ms' => 'float',
            'ti_le_mat_goi' => 'float',
            'dns_ms' => 'float',
            'dns_ung_vien_ms' => 'float',
            'diem_on_dinh' => 'float',
            'bat_dau_luc' => 'datetime',
            'ket_thuc_luc' => 'datetime',
        ];
    }

    /**
     * @return HasMany<MauDo, $this>
     */
    public function mauDo(): HasMany
    {
        return $this->hasMany(MauDo::class);
    }

    /**
     * @return HasMany<MangHangXom, $this>
     */
    public function mangHangXom(): HasMany
    {
        return $this->hasMany(MangHangXom::class);
    }

    /**
     * @return HasMany<GoiYToiUu, $this>
     */
    public function goiYToiUu(): HasMany
    {
        return $this->hasMany(GoiYToiUu::class);
    }

    /**
     * @return HasMany<DiemThanhPhan, $this>
     */
    public function diemThanhPhan(): HasMany
    {
        return $this->hasMany(DiemThanhPhan::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
 * @property string|null $khu_vuc_hanh_chinh
 * @property string|null $nha_mang
 * @property string|null $asn
 * @property string|null $ip_cong_cong
 * @property bool $dong_y_chia_se
 * @property list<array{hop: int, dia_chi: string|null, ms: float|null}>|null $traceroute_json
 * @property int|null $goi_cuoc_mbps
 * @property string|null $ma_luot_do_may
 * @property int|null $nha_id
 * @property Nha|null $nha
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
            'dong_y_chia_se' => 'boolean',
            'traceroute_json' => 'array',
            'goi_cuoc_mbps' => 'integer',
            'bat_dau_luc' => 'datetime',
            'ket_thuc_luc' => 'datetime',
        ];
    }

    /**
     * Ho so nha/modem cua luot (neu app gui kem ho so nha).
     *
     * @return BelongsTo<Nha, $this>
     */
    public function nha(): BelongsTo
    {
        return $this->belongsTo(Nha::class);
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

    /**
     * @return HasMany<KetLuanChanDoan, $this>
     */
    public function ketLuanChanDoan(): HasMany
    {
        return $this->hasMany(KetLuanChanDoan::class);
    }

    /**
     * @return HasOne<KetLuanChanDoan, $this>
     */
    public function ketLuanChinh(): HasOne
    {
        return $this->hasOne(KetLuanChanDoan::class)->where('la_ket_luan_chinh', true);
    }
}

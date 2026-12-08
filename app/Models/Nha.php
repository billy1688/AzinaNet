<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Ho so mot nha/modem: dia chi + nha mang + goi cuoc la nguon chuan,
 * luot do chi tham chieu. Phuong/quan dung lam khoa tong hop theo khu vuc.
 *
 * @property int $id
 * @property string $ma_nha_may
 * @property string $ten_nha
 * @property string|null $duong
 * @property string|null $phuong
 * @property string $quan
 * @property string $thanh_pho
 * @property string|null $nha_mang
 * @property int|null $goi_cuoc_mbps
 */
class Nha extends Model
{
    protected $table = 'nha';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'goi_cuoc_mbps' => 'integer',
        ];
    }

    /**
     * @return HasMany<LuotDo, $this>
     */
    public function luotDo(): HasMany
    {
        return $this->hasMany(LuotDo::class);
    }

    /** Dia chi gop 1 dong: duong - phuong - quan - thanh pho (bo qua phan rong). */
    public function diaChiGop(): string
    {
        $phan = array_filter([$this->duong, $this->phuong, $this->quan, $this->thanh_pho]);

        return implode(', ', $phan);
    }

    /** Khu vuc hanh chinh gop tu dia chi nha: phuong, quan, thanh pho. */
    public function khuVucHanhChinh(): ?string
    {
        $phan = array_filter([$this->phuong, $this->quan, $this->thanh_pho]);

        return $phan === [] ? null : implode(', ', $phan);
    }

    /** Diem on dinh trung binh cua cac luot da co diem thuoc nha nay. */
    public function diemOnDinhTrungBinh(): ?float
    {
        $diem = $this->luotDo()->whereNotNull('diem_on_dinh')->avg('diem_on_dinh');

        return $diem === null ? null : round((float) $diem, 1);
    }
}

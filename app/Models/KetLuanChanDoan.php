<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mot ket luan chan doan cua mot luot do: nguyen nhan thuoc lop nao trong 4 lop
 * (thiet_bi_dau_cuoi / wifi_nha / nha_mang / dns_dich_vu / chua_ro),
 * do tin cay 0-100, cau ket luan tieng thuong va cac hanh dong goi y.
 * Moi luot co dung mot ket luan chinh (la_ket_luan_chinh = true).
 *
 * @property int $id
 * @property int $luot_do_id
 * @property string $lop_nguyen_nhan
 * @property int $do_tin_cay
 * @property string $tieu_de
 * @property list<string>|null $hanh_dong
 * @property bool $la_ket_luan_chinh
 */
class KetLuanChanDoan extends Model
{
    protected $table = 'ket_luan_chan_doan';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'do_tin_cay' => 'integer',
            'hanh_dong' => 'array',
            'la_ket_luan_chinh' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<LuotDo, $this>
     */
    public function luotDo(): BelongsTo
    {
        return $this->belongsTo(LuotDo::class);
    }
}

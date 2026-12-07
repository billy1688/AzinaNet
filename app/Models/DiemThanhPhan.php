<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Diem cua mot tieu chi cham trong mot luot do (minh bach cau thanh diem on dinh).
 *
 * @property string $ten_tieu_chi
 * @property float $diem_toi_da
 * @property float $diem_dat
 * @property string|null $ly_do
 * @property bool $ap_dung
 */
class DiemThanhPhan extends Model
{
    protected $table = 'diem_thanh_phan';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'diem_toi_da' => 'float',
            'diem_dat' => 'float',
            'ap_dung' => 'boolean',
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

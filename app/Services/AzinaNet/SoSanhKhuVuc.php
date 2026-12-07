<?php

namespace App\Services\AzinaNet;

use App\Models\LuotDo;

/**
 * Tong hop ket qua theo khu vuc de xep hang: khu nao on dinh hon.
 * Dung chung cho trang tong quan.
 */
class SoSanhKhuVuc
{
    /**
     * @return list<array{ten_khu: string, so_luot: int, diem_tb: float|null, diem_moi_nhat: float|null, ping_tb: float|null, mat_goi_tb: float|null}>
     */
    public function xepHang(): array
    {
        $hang = [];
        $cacKhu = LuotDo::query()->select('ten_khu')->distinct()->pluck('ten_khu');
        foreach ($cacKhu as $tenKhu) {
            $luot = LuotDo::query()->where('ten_khu', $tenKhu)->orderByDesc('id')->get();
            $moiNhat = $luot->first();
            $hang[] = [
                'ten_khu' => $tenKhu,
                'so_luot' => $luot->count(),
                'diem_tb' => $luot->avg('diem_on_dinh') !== null ? round((float) $luot->avg('diem_on_dinh'), 1) : null,
                'diem_moi_nhat' => $moiNhat?->diem_on_dinh,
                'ping_tb' => $luot->avg('ping_tb_ms') !== null ? round((float) $luot->avg('ping_tb_ms'), 1) : null,
                'mat_goi_tb' => $luot->avg('ti_le_mat_goi') !== null ? round((float) $luot->avg('ti_le_mat_goi'), 1) : null,
            ];
        }
        usort($hang, fn (array $a, array $b) => ($b['diem_tb'] ?? -1) <=> ($a['diem_tb'] ?? -1));

        return $hang;
    }
}

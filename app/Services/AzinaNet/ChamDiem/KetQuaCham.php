<?php

namespace App\Services\AzinaNet\ChamDiem;

/**
 * Class dung chung tao mang ket qua cho cac tieu chi cham (tranh lap code).
 */
class KetQuaCham
{
    /**
     * @return array{ten_tieu_chi: string, diem_dat: float, ly_do: string, ap_dung: bool}
     */
    public static function apDung(string $tenTieuChi, float $diemToiDa, float $heSoTru, string $lyDo): array
    {
        $heSoTru = max(0.0, min(1.0, $heSoTru));

        return [
            'ten_tieu_chi' => $tenTieuChi,
            'diem_dat' => round($diemToiDa * (1 - $heSoTru), 2),
            'ly_do' => $heSoTru > 0 ? $lyDo : '',
            'ap_dung' => true,
        ];
    }

    /**
     * @return array{ten_tieu_chi: string, diem_dat: float, ly_do: string, ap_dung: bool}
     */
    public static function khongApDung(string $tenTieuChi): array
    {
        return [
            'ten_tieu_chi' => $tenTieuChi,
            'diem_dat' => 0.0,
            'ly_do' => '',
            'ap_dung' => false,
        ];
    }
}

<?php

namespace App\Services\AzinaNet\ChamDiem;

/**
 * Registry cac tieu chi cham diem: doc danh sach tu config/azinanet.php.
 * Them/bot tieu chi chi can sua config + them class, khong sua class dieu phoi.
 */
class DanhSachChamDiem
{
    /**
     * @return list<array{phan: ChamDiemPhan, diem_toi_da: float}>
     */
    public function tatCa(): array
    {
        $danhSach = config('azinanet.cham_diem', []);
        if (! is_array($danhSach)) {
            return [];
        }
        $ketQua = [];
        foreach ($danhSach as $muc) {
            if (! is_array($muc) || ! isset($muc['class']) || ! is_string($muc['class'])) {
                continue;
            }
            $phan = app($muc['class']);
            if (! $phan instanceof ChamDiemPhan) {
                continue;
            }
            $ketQua[] = [
                'phan' => $phan,
                'diem_toi_da' => isset($muc['diem_toi_da']) && is_numeric($muc['diem_toi_da']) ? (float) $muc['diem_toi_da'] : 0.0,
            ];
        }

        return $ketQua;
    }
}

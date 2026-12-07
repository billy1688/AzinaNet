<?php

namespace App\Services\AzinaNet\PhanTich;

/**
 * Registry cac phan phan tich: doc danh sach tu config/azinanet.php.
 * Them/bot mot khia canh phan tich chi can sua config + them class moi.
 */
class DanhSachPhanTich
{
    /**
     * @return list<PhanTichPhan>
     */
    public function tatCa(): array
    {
        $danhSach = config('azinanet.phan_tich', []);
        if (! is_array($danhSach)) {
            return [];
        }
        $ketQua = [];
        foreach ($danhSach as $tenClass) {
            if (! is_string($tenClass)) {
                continue;
            }
            $phan = app($tenClass);
            if ($phan instanceof PhanTichPhan) {
                $ketQua[] = $phan;
            }
        }

        return $ketQua;
    }
}

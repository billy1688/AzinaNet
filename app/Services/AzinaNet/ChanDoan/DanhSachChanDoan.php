<?php

namespace App\Services\AzinaNet\ChanDoan;

/**
 * Registry cac phan chan doan: doc danh sach tu config/azinanet.php (khoa 'chan_doan').
 * Them/bot mot lop chan doan chi can sua config + them class moi cai ChanDoanPhan,
 * khong sua class dieu phoi QuyTrinhChanDoan.
 */
class DanhSachChanDoan
{
    /**
     * @return list<ChanDoanPhan>
     */
    public function tatCa(): array
    {
        $danhSach = config('azinanet.chan_doan', []);
        if (! is_array($danhSach)) {
            return [];
        }
        $ketQua = [];
        foreach ($danhSach as $tenClass) {
            if (! is_string($tenClass)) {
                continue;
            }
            $phan = app($tenClass);
            if ($phan instanceof ChanDoanPhan) {
                $ketQua[] = $phan;
            }
        }

        return $ketQua;
    }
}

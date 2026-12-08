<?php

namespace App\Services\AzinaNet\DoLuong;

/**
 * Registry cac bo do: doc danh sach tu config/azinanet.php (khoa 'bo_do').
 * Them/bot mot bo do chi can sua config + them class moi cai CongDoLuong,
 * khong sua class dieu phoi QuyTrinhDoWeb.
 */
class DanhSachBoDo
{
    /**
     * @return list<CongDoLuong>
     */
    public function tatCa(): array
    {
        $danhSach = config('azinanet.bo_do', []);
        if (! is_array($danhSach)) {
            return [];
        }
        $ketQua = [];
        foreach ($danhSach as $tenClass) {
            if (! is_string($tenClass)) {
                continue;
            }
            $boDo = app($tenClass);
            if ($boDo instanceof CongDoLuong) {
                $ketQua[] = $boDo;
            }
        }

        return $ketQua;
    }
}

<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\LuotDo;

/**
 * Mot phan phan tich doc lap cua mot luot do.
 *
 * Moi class cai interface nay chi phan tich mot khia canh, tra ve:
 *   - diem_thanh_phan: mang chi tiet diem (chi PhanTichOnDinh dung, con lai de rong)
 *   - goi_y: danh sach goi y {loai, muc_do, noi_dung}
 * Phan thieu du lieu thi tra ve hai mang rong (tu bo qua, khong loi ca luot).
 * The log cua phan do chinh phan khai bao qua tagLog().
 *
 * @phpstan-type KetQuaPhan array{diem_thanh_phan: array<string, mixed>, goi_y: list<array{loai: string, muc_do: string, noi_dung: string}>}
 */
interface PhanTichPhan
{
    public function tagLog(): string;

    /**
     * @return array{diem_thanh_phan: array<string, mixed>, goi_y: list<array{loai: string, muc_do: string, noi_dung: string}>}
     */
    public function phanTich(LuotDo $luotDo): array;
}

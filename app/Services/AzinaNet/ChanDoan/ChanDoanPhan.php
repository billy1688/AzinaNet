<?php

namespace App\Services\AzinaNet\ChanDoan;

use App\Models\LuotDo;

/**
 * Mot phan chan doan doc lap: chi danh gia DUNG MOT lop nguyen nhan
 * (thiet bi dau cuoi / wifi trong nha / nha mang / dns-dich vu).
 *
 * Tra ve null neu du lieu cho thay lop nay khong phai nguyen nhan
 * (hoac khong du du lieu de ket luan). Tra ve mang ket luan khi co bang chung:
 *   - lop: khoa lop nguyen nhan
 *   - do_tin_cay: 0-100, QuyTrinhChanDoan chon gia tri cao nhat lam ket luan chinh
 *   - tieu_de: cau ket luan tieng thuong (chuoi lay tu lang/vi/azinanet.php)
 *   - hanh_dong: toi da 3 viec cu the nguoi dung nen lam
 *
 * @phpstan-type KetLuan array{lop: string, do_tin_cay: int, tieu_de: string, hanh_dong: list<string>}
 */
interface ChanDoanPhan
{
    /**
     * @param  array<string, mixed>  $duLieu  Payload goc cua luot (thiet_bi_dau_cuoi, traceroute, ping_internet_ms...)
     * @return array{lop: string, do_tin_cay: int, tieu_de: string, hanh_dong: list<string>}|null
     */
    public function danhGia(LuotDo $luot, array $duLieu): ?array;
}

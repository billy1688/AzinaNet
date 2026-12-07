<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use App\Models\MauDo;
use Illuminate\Support\Collection;

/**
 * Mot tieu chi cham diem on dinh doc lap.
 *
 * Vao: LuotDo + danh sach MauDo + diem toi da cua tieu chi (khai bao o config).
 * Ra: mang ket qua thanh phan:
 *   - ap_dung = false: tieu chi thieu du lieu, bi loai khoi mau so khi chuan hoa.
 *   - ap_dung = true: diem_dat trong [0, diem_toi_da], ly_do_tru rong neu khong tru.
 *
 * @return array{ten_tieu_chi: string, diem_dat: float, ly_do: string, ap_dung: bool}
 */
interface ChamDiemPhan
{
    public function tenTieuChi(): string;

    /**
     * @param  Collection<int, MauDo>  $mauDo
     * @return array{ten_tieu_chi: string, diem_dat: float, ly_do: string, ap_dung: bool}
     */
    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array;
}

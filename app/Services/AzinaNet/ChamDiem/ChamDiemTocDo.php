<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi toc do: dua tren do rot toc do tai xuong giua dau phien va cuoi phien.
 * Rot 0% khong tru; rot 50% tro len tru het. He so tru = ti_le_rot * 2.
 * Thieu mot trong hai so do thi khong ap dung.
 */
class ChamDiemTocDo implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'toc_do';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        $dau = $luotDo->toc_do_tai_xuong_mbps;
        $cuoi = $luotDo->toc_do_tai_xuong_lai_mbps;
        if ($dau === null || $cuoi === null || $dau <= 0) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $tiLeRot = max(0.0, ($dau - $cuoi) / $dau);

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, $tiLeRot * 2, 'rot_toc_do='.round($tiLeRot * 100, 1).'% ('.$dau.'->'.$cuoi.' Mbps)');
    }
}

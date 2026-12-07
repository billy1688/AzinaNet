<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi ti le mat goi (%): 0% khong tru; 10% tro len tru het.
 * He so tru = ti_le_mat_goi / 10, kep trong [0, 1].
 */
class ChamDiemMatGoi implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'mat_goi';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        if ($luotDo->ti_le_mat_goi === null) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $heSoTru = $luotDo->ti_le_mat_goi / 10;

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, $heSoTru, 'mat_goi='.round($luotDo->ti_le_mat_goi, 1).'%');
    }
}

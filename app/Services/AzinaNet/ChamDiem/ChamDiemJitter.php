<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi jitter trung binh: <= 5ms khong tru; 50ms tro len tru het.
 * He so tru = (jitter_tb - 5) / 45, kep trong [0, 1].
 */
class ChamDiemJitter implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'jitter';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        if ($luotDo->jitter_tb_ms === null) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $heSoTru = ($luotDo->jitter_tb_ms - 5) / 45;

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, $heSoTru, 'jitter_tb='.round($luotDo->jitter_tb_ms, 1).'ms');
    }
}

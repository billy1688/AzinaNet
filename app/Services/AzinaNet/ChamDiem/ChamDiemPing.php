<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi ping trung binh: <= 20ms khong tru; 200ms tro len tru het.
 * He so tru = (ping_tb - 20) / 180, kep trong [0, 1].
 */
class ChamDiemPing implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'ping';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        if ($luotDo->ping_tb_ms === null) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $heSoTru = ($luotDo->ping_tb_ms - 20) / 180;

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, $heSoTru, 'ping_tb='.round($luotDo->ping_tb_ms, 1).'ms');
    }
}

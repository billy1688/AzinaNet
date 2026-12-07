<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi DNS: <= 20ms khong tru; 200ms tro len tru het.
 * He so tru = (dns_ms - 20) / 180, kep trong [0, 1]. Khong co dns_ms thi khong ap dung.
 */
class ChamDiemDNS implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'dns';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        if ($luotDo->dns_ms === null) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $heSoTru = ($luotDo->dns_ms - 20) / 180;

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, $heSoTru, 'dns='.round($luotDo->dns_ms, 1).'ms');
    }
}

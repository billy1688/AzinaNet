<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;

/**
 * Luat: DNS cham hon 100ms thi goi y doi DNS nhanh hon.
 */
class PhanTichDNS implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        if ($luotDo->dns_ms === null || $luotDo->dns_ms <= 100) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }

        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'dns_cham',
            'muc_do' => GoiYToiUu::MUC_THONG_TIN,
            'noi_dung' => __('azinanet.goi_y.dns_cham', ['dns' => round($luotDo->dns_ms, 1)]),
        ]]];
    }
}

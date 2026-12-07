<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;

/**
 * Luat: jitter trung binh cao hon 30ms thi goi y jitter cao.
 */
class PhanTichJitter implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        if ($luotDo->jitter_tb_ms === null || $luotDo->jitter_tb_ms <= 30) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }

        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'jitter_cao',
            'muc_do' => GoiYToiUu::MUC_CANH_BAO,
            'noi_dung' => __('azinanet.goi_y.jitter_cao', ['jitter' => round($luotDo->jitter_tb_ms, 1)]),
        ]]];
    }
}

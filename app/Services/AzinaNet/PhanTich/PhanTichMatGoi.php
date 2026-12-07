<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;

/**
 * Luat: ti le mat goi tren 2% thi goi y (nghiem trong neu tren 5%).
 */
class PhanTichMatGoi implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        if ($luotDo->ti_le_mat_goi === null || $luotDo->ti_le_mat_goi <= 2) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }

        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'mat_goi',
            'muc_do' => $luotDo->ti_le_mat_goi > 5 ? GoiYToiUu::MUC_NGHIEM_TRONG : GoiYToiUu::MUC_CANH_BAO,
            'noi_dung' => __('azinanet.goi_y.mat_goi', ['ti_le' => round($luotDo->ti_le_mat_goi, 1)]),
        ]]];
    }
}

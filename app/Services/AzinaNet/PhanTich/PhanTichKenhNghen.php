<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;

/**
 * Luat: co it nhat 1 mang hang xom cung kenh voi song tu -70 dBm tro len thi kenh dang nghen.
 */
class PhanTichKenhNghen implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        if ($luotDo->kenh === null) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }
        $soMang = $luotDo->mangHangXom()
            ->where('kenh', $luotDo->kenh)
            ->where('cuong_do_song_dbm', '>=', -70)
            ->count();
        if ($soMang < 1) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }

        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'kenh_nghen',
            'muc_do' => GoiYToiUu::MUC_CANH_BAO,
            'noi_dung' => __('azinanet.goi_y.kenh_nghen', ['so_mang' => $soMang, 'kenh' => $luotDo->kenh]),
        ]]];
    }
}

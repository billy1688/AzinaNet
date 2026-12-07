<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;

/**
 * Luat: dang o bang 2.4GHz song yeu (duoi -65 dBm) trong khi quet thay cung SSID
 * co bang 5GHz thi goi y uu tien noi bang 5GHz tai khu nay.
 */
class PhanTichBangTan implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        if ($luotDo->bang_tan === null || ! str_contains($luotDo->bang_tan, '2.4')
            || $luotDo->cuong_do_song_dbm === null || $luotDo->cuong_do_song_dbm >= -65
            || $luotDo->ssid === null) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }
        $co5GHz = $luotDo->mangHangXom()
            ->where('ssid', $luotDo->ssid)
            ->where('bang_tan', 'like', '%5%')
            ->exists();
        if (! $co5GHz) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }

        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'uu_tien_5ghz',
            'muc_do' => GoiYToiUu::MUC_THONG_TIN,
            'noi_dung' => __('azinanet.goi_y.uu_tien_5ghz'),
        ]]];
    }
}

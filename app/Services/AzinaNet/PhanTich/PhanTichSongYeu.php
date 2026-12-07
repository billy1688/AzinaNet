<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;

/**
 * Luat: song trung binh yeu hon -70 dBm thi goi y song yeu (nghiem trong neu duoi -80).
 */
class PhanTichSongYeu implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        $song = $luotDo->cuong_do_song_dbm;
        if ($song === null || $song >= -70) {
            return ['diem_thanh_phan' => [], 'goi_y' => []];
        }

        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'song_yeu',
            'muc_do' => $song < -80 ? GoiYToiUu::MUC_NGHIEM_TRONG : GoiYToiUu::MUC_CANH_BAO,
            'noi_dung' => __('azinanet.goi_y.song_yeu', ['song' => round($song)]),
        ]]];
    }
}

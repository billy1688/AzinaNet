<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi song Wi-Fi: gop do manh song trung binh + dao dong song (stddev dBm).
 * - Do manh: >= -50dBm dat toi da; -85dBm tro xuong bang 0; khoang giua noi suy tuyen tinh.
 * - Dao dong: stddev song moi 10dBm tru them 0.1 he so, toi da tru them 0.3.
 */
class ChamDiemSong implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'song';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        $songs = $mauDo->filter(fn ($mau) => $mau->cuong_do_song_dbm !== null)->map(fn ($mau) => (float) $mau->cuong_do_song_dbm)->values();
        $tb = $songs->isNotEmpty() ? (float) $songs->avg() : $luotDo->cuong_do_song_dbm;
        if ($tb === null) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $heSoDat = max(0.0, min(1.0, ($tb + 85) / 35));
        $lyDo = 'song_tb='.round($tb, 1).'dBm';
        if ($songs->count() >= 2) {
            $phuongSai = $songs->map(fn (float $song) => ($song - $tb) ** 2)->avg();
            $stddev = sqrt((float) $phuongSai);
            $heSoDat = max(0.0, $heSoDat - min(0.3, $stddev / 100));
            if ($stddev > 0) {
                $lyDo .= ' stddev_song='.round($stddev, 1).'dBm';
            }
        }

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, 1 - $heSoDat, $lyDo);
    }
}

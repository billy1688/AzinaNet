<?php

namespace App\Services\AzinaNet\ChamDiem;

use App\Models\LuotDo;
use Illuminate\Support\Collection;

/**
 * Tieu chi do dao dong ping: do lech chuan (stddev) cua ping cac mau do.
 * stddev = 0 khong tru; stddev >= 50ms tru het. Can toi thieu 2 mau co ping.
 */
class ChamDiemDoDaoDongPing implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'dao_dong_ping';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        $pings = $mauDo->filter(fn ($mau) => $mau->ping_ms !== null)->map(fn ($mau) => (float) $mau->ping_ms)->values();
        if ($pings->count() < 2) {
            return KetQuaCham::khongApDung($this->tenTieuChi());
        }
        $tb = $pings->avg();
        $phuongSai = $pings->map(fn (float $ping) => ($ping - $tb) ** 2)->avg();
        $stddev = sqrt((float) $phuongSai);

        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, $stddev / 50, 'stddev_ping='.round($stddev, 1).'ms');
    }
}

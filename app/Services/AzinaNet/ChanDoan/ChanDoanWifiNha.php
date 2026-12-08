<?php

namespace App\Services\AzinaNet\ChanDoan;

use App\Models\LuotDo;

/**
 * Lop WI-FI / BO PHAT TRONG NHA: duong truyen tu thiet bi toi bo phat (gateway) co van de.
 * Bang chung: ping gateway cao hoac dao dong, mat goi ngay o chang dau tien,
 * song yeu, hoac kenh dang dung bi nhieu mang hang xom manh de len.
 */
class ChanDoanWifiNha implements ChanDoanPhan
{
    public function danhGia(LuotDo $luot, array $duLieu): ?array
    {
        /** @var list<array{do_tin_cay: int, khoa: string, tham_so: array<string, string|int|float>}> $lyDo */
        $lyDo = [];

        if ($luot->cuong_do_song_dbm !== null && $luot->cuong_do_song_dbm < -70) {
            $lyDo[] = ['do_tin_cay' => 80, 'khoa' => 'wifi_song_yeu', 'tham_so' => ['song' => $luot->cuong_do_song_dbm]];
        }
        if ($luot->ping_tb_ms !== null && $luot->ping_tb_ms > 20) {
            $lyDo[] = ['do_tin_cay' => 75, 'khoa' => 'wifi_ping_gateway_cao', 'tham_so' => ['ping' => $luot->ping_tb_ms]];
        }
        if ($luot->ti_le_mat_goi !== null && $luot->ti_le_mat_goi > 0) {
            $lyDo[] = ['do_tin_cay' => 70, 'khoa' => 'wifi_mat_goi', 'tham_so' => ['ti_le' => $luot->ti_le_mat_goi]];
        }
        if ($luot->jitter_tb_ms !== null && $luot->jitter_tb_ms > 30) {
            $lyDo[] = ['do_tin_cay' => 65, 'khoa' => 'wifi_jitter_cao', 'tham_so' => ['jitter' => $luot->jitter_tb_ms]];
        }

        $soMangCungKenh = 0;
        if ($luot->kenh !== null) {
            foreach ($luot->mangHangXom as $mang) {
                if ($mang->kenh === $luot->kenh && $mang->cuong_do_song_dbm !== null && $mang->cuong_do_song_dbm >= -70) {
                    $soMangCungKenh++;
                }
            }
        }
        if ($soMangCungKenh >= 2) {
            $lyDo[] = ['do_tin_cay' => 60, 'khoa' => 'wifi_kenh_nghen', 'tham_so' => ['so_mang' => $soMangCungKenh, 'kenh' => (int) $luot->kenh]];
        }

        if ($lyDo === []) {
            return null;
        }

        usort($lyDo, static fn (array $a, array $b): int => $b['do_tin_cay'] <=> $a['do_tin_cay']);
        $chinh = $lyDo[0];

        return [
            'lop' => 'wifi_nha',
            'do_tin_cay' => $chinh['do_tin_cay'],
            'tieu_de' => __('azinanet.chan_doan.'.$chinh['khoa'], $chinh['tham_so']),
            'hanh_dong' => $this->hanhDong('azinanet.chan_doan.'.$chinh['khoa'].'_hd'),
        ];
    }

    /**
     * @return list<string>
     */
    private function hanhDong(string $khoa): array
    {
        $giaTri = __($khoa);

        return is_array($giaTri) ? array_values(array_map(static fn ($dong): string => (string) $dong, $giaTri)) : [];
    }
}

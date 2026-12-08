<?php

namespace App\Services\AzinaNet\DoLuong;

use RuntimeException;
use Throwable;

/**
 * Bo do Wi-Fi qua nmcli: mang dang noi (ssid/bssid/bang tan/kenh/song)
 * + toan bo mang con lai thanh MangHangXom.
 *
 * nmcli chi cho SIGNAL theo % (0-100), khong cho dBm: quy doi gan dung
 * dBm = %/2 - 100 (cong thuc quy doi chat luong song thong dung).
 * Kem 3 mau song cua mang dang noi cach nhau 2 giay o khoa 'mau_song'
 * de quy trinh gan vao cac MauDo dau phien.
 * Mang dang noi kem 'toc_do_link_mbps' (truong RATE cua nmcli, vd "270 Mbit/s"):
 * toc do lien ket ma thiet bi thuong luong duoc voi bo phat — bang chung cho
 * chan doan lop thiet bi dau cuoi (song manh ma link thap = tran cua may do).
 */
class BoDoWifi implements CongDoLuong
{
    public function __construct(private ChayLenhHeThong $lenh) {}

    public function tenPhan(): string
    {
        return 'wifi';
    }

    public function do(array $boiCanh): array
    {
        $ketQua = $this->lenh->chay(
            ['nmcli', '-t', '-f', 'IN-USE,SSID,BSSID,MODE,CHAN,FREQ,RATE,SIGNAL', 'dev', 'wifi', 'list', '--rescan', 'yes'],
            30,
        );
        $phanTich = $this->phanTichDanhSachWifi($ketQua['ra']);
        if ($phanTich['dang_noi'] === null) {
            throw new RuntimeException('nmcli khong thay mang Wi-Fi dang noi');
        }

        $mauSong = [$phanTich['dang_noi']['cuong_do_song_dbm']];
        for ($i = 0; $i < 2; $i++) {
            sleep(2);
            try {
                $lai = $this->lenh->chay(['nmcli', '-t', '-f', 'IN-USE,SIGNAL', 'dev', 'wifi', 'list', '--rescan', 'no'], 15);
                $dbm = $this->phanTichSongDangNoi($lai['ra']);
                if ($dbm !== null) {
                    $mauSong[] = $dbm;
                }
            } catch (Throwable) {
                // Mau song bo sung: loi thi bo qua, khong chet ca phan wifi.
            }
        }

        return array_merge($phanTich['dang_noi'], [
            'mang_hang_xom' => $phanTich['hang_xom'],
            'mau_song' => $mauSong,
        ]);
    }

    /**
     * Parse output "nmcli -t -f IN-USE,SSID,BSSID,MODE,CHAN,FREQ,RATE,SIGNAL dev wifi list".
     * Dinh dang -t: dau ':' tach truong, ':' trong BSSID duoc escape thanh '\:'.
     * Output 7 truong (khong co RATE, nmcli ban cu) van parse duoc, link = null.
     *
     * @return array{dang_noi: array{ssid: string, bssid: string|null, bang_tan: string, kenh: int, cuong_do_song_dbm: float, toc_do_link_mbps: int|null}|null, hang_xom: list<array{ssid: string, bssid: string|null, bang_tan: string, kenh: int, cuong_do_song_dbm: float}>}
     */
    public function phanTichDanhSachWifi(string $ra): array
    {
        $dangNoi = null;
        $hangXom = [];
        foreach (explode("\n", $ra) as $dong) {
            $dong = trim($dong);
            if ($dong === '') {
                continue;
            }
            $truong = $this->tachTruong($dong);
            if (count($truong) < 7) {
                continue;
            }
            [$dangDung, $ssid, $bssid, , $kenh, $tanSo] = $truong;
            $coRate = count($truong) >= 8;
            $tinHieu = $coRate ? $truong[7] : $truong[6];
            $tanSoMHz = (int) preg_replace('/\D/', '', $tanSo);
            $banGhi = [
                'ssid' => $ssid,
                'bssid' => $bssid !== '' ? $bssid : null,
                'bang_tan' => $tanSoMHz >= 4900 ? '5GHz' : '2.4GHz',
                'kenh' => (int) $kenh,
                'cuong_do_song_dbm' => $this->sangDbm((int) $tinHieu),
            ];
            if ($dangDung === '*') {
                $dangNoi = array_merge($banGhi, [
                    'toc_do_link_mbps' => $coRate ? $this->phanTichRate($truong[6]) : null,
                ]);
            } elseif ($ssid !== '') {
                $hangXom[] = $banGhi;
            }
        }

        return ['dang_noi' => $dangNoi, 'hang_xom' => $hangXom];
    }

    /** Parse truong RATE cua nmcli (dang "270 Mbit/s") thanh Mbps, null neu khong co so. */
    public function phanTichRate(string $rate): ?int
    {
        if (preg_match('/(\d+)/', $rate, $khop) !== 1) {
            return null;
        }

        return (int) $khop[1];
    }

    /** Parse output "nmcli -t -f IN-USE,SIGNAL dev wifi list" lay song mang dang noi (dBm). */
    public function phanTichSongDangNoi(string $ra): ?float
    {
        foreach (explode("\n", $ra) as $dong) {
            $truong = $this->tachTruong(trim($dong));
            if (count($truong) >= 2 && $truong[0] === '*') {
                return $this->sangDbm((int) $truong[1]);
            }
        }

        return null;
    }

    /**
     * Tach truong theo ':' khong bi escape (BSSID chua '\:').
     *
     * @return list<string>
     */
    private function tachTruong(string $dong): array
    {
        $cacTruong = preg_split('/(?<!\\\\):/', $dong);
        if ($cacTruong === false) {
            return [];
        }

        return array_map(
            static fn (string $truong): string => str_replace('\\:', ':', $truong),
            $cacTruong,
        );
    }

    /** Quy doi SIGNAL % cua nmcli sang dBm gan dung. */
    private function sangDbm(int $phanTram): float
    {
        return round($phanTram / 2 - 100, 1);
    }
}

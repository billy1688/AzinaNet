<?php

namespace App\Services\AzinaNet\ChanDoan;

use App\Models\LuotDo;

/**
 * Lop THIET BI DAU CUOI: chinh may dang do la nguyen nhan cham.
 * Bang chung: song manh nhung toc do lien ket (link) thap = tran phan cung cua may;
 * may khong ho tro 5GHz ma dang ket o 2.4GHz nghen; may dang bat VPN hoac
 * tiet kiem pin lam so do sai lech.
 * Du lieu tu payload phan thiet_bi_dau_cuoi (dien thoai gui) hoac, voi luot do web,
 * toc_do_link_mbps tu BoDoWifi cua may chu. Thieu du lieu thi tra null.
 */
class ChanDoanThietBiDauCuoi implements ChanDoanPhan
{
    public function danhGia(LuotDo $luot, array $duLieu): ?array
    {
        $thietBi = is_array($duLieu['thiet_bi_dau_cuoi'] ?? null) ? $duLieu['thiet_bi_dau_cuoi'] : [];

        $link = $thietBi['link_mbps'] ?? $duLieu['toc_do_link_mbps'] ?? null;
        $link = is_numeric($link) ? (float) $link : null;
        $song = $luot->cuong_do_song_dbm;

        /** @var list<array{lop: string, do_tin_cay: int, tieu_de: string, hanh_dong: list<string>}> $ungVien */
        $ungVien = [];

        if ($link !== null && $song !== null && $song >= -60 && $link < 100) {
            $ungVien[] = [
                'lop' => 'thiet_bi_dau_cuoi',
                'do_tin_cay' => 85,
                'tieu_de' => __('azinanet.chan_doan.thiet_bi_link_thap', ['link' => $this->dinhDangSo($link)]),
                'hanh_dong' => $this->hanhDong('azinanet.chan_doan.thiet_bi_link_thap_hd'),
            ];
        }

        if (($thietBi['ho_tro_5ghz'] ?? null) === false && $luot->bang_tan === '2.4GHz') {
            $ungVien[] = [
                'lop' => 'thiet_bi_dau_cuoi',
                'do_tin_cay' => 75,
                'tieu_de' => __('azinanet.chan_doan.thiet_bi_khong_5ghz'),
                'hanh_dong' => $this->hanhDong('azinanet.chan_doan.thiet_bi_khong_5ghz_hd'),
            ];
        }

        if (($thietBi['dang_vpn'] ?? null) === true) {
            $ungVien[] = [
                'lop' => 'thiet_bi_dau_cuoi',
                'do_tin_cay' => 70,
                'tieu_de' => __('azinanet.chan_doan.thiet_bi_vpn'),
                'hanh_dong' => $this->hanhDong('azinanet.chan_doan.thiet_bi_vpn_hd'),
            ];
        }

        if (($thietBi['tiet_kiem_pin'] ?? null) === true) {
            $ungVien[] = [
                'lop' => 'thiet_bi_dau_cuoi',
                'do_tin_cay' => 55,
                'tieu_de' => __('azinanet.chan_doan.thiet_bi_tiet_kiem_pin'),
                'hanh_dong' => $this->hanhDong('azinanet.chan_doan.thiet_bi_tiet_kiem_pin_hd'),
            ];
        }

        if ($ungVien === []) {
            return null;
        }

        usort($ungVien, static fn (array $a, array $b): int => $b['do_tin_cay'] <=> $a['do_tin_cay']);

        return $ungVien[0];
    }

    /**
     * @return list<string>
     */
    private function hanhDong(string $khoa): array
    {
        $giaTri = __($khoa);

        return is_array($giaTri) ? array_values(array_map(static fn ($dong): string => (string) $dong, $giaTri)) : [];
    }

    private function dinhDangSo(float $so): string
    {
        return rtrim(rtrim(number_format($so, 1, '.', ''), '0'), '.');
    }
}

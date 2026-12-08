<?php

namespace App\Services\AzinaNet\ChanDoan;

use App\Models\LuotDo;

/**
 * Lop DUONG TRUYEN NHA MANG: trong nha on nhung ra ngoai Internet thi te.
 * Dieu kien nen: chang dau tien (ping gateway) phai tot — neu gateway da te
 * thi loi nam o lop Wi-Fi, class nay tu tra null.
 * Bang chung: ping internet cao/mat goi trong khi gateway tot; traceroute cho thay
 * do tre nhay vot ngay tu hop 2-4 (mang truy cap cua nha mang); toc do tai xuong
 * thap bat thuong so voi tai len; hoac toc do xuong do duoc chua bang nua goi cuoc
 * nguoi dung da dang ky (khi co goi_cuoc_mbps) — moc doi chieu chac nhat.
 */
class ChanDoanNhaMang implements ChanDoanPhan
{
    public function danhGia(LuotDo $luot, array $duLieu): ?array
    {
        $pingGateway = $luot->ping_tb_ms;
        $matGoiGateway = $luot->ti_le_mat_goi;
        $gatewayTot = $pingGateway !== null && $pingGateway <= 10
            && ($matGoiGateway === null || $matGoiGateway <= 0.0);

        /** @var list<array{do_tin_cay: int, khoa: string, tham_so: array<string, string|int|float>}> $ungVien */
        $ungVien = [];

        $xuong = $luot->toc_do_tai_xuong_mbps;
        $len = $luot->toc_do_tai_len_mbps;
        $goiCuoc = $luot->goi_cuoc_mbps;
        if ($gatewayTot && $goiCuoc !== null && $goiCuoc > 0
            && $xuong !== null && $xuong < 0.5 * $goiCuoc) {
            $ungVien[] = ['do_tin_cay' => 90, 'khoa' => 'nha_mang_goi_cuoc', 'tham_so' => ['xuong' => $xuong, 'goi' => $goiCuoc]];
        }

        $pingInternet = $duLieu['ping_internet_ms'] ?? null;
        $pingInternet = is_numeric($pingInternet) ? (float) $pingInternet : null;
        if ($gatewayTot && $pingInternet !== null && $pingInternet > 80) {
            $ungVien[] = ['do_tin_cay' => 85, 'khoa' => 'nha_mang_ping_cao', 'tham_so' => ['ping' => $pingInternet]];
        }

        if ($gatewayTot && $this->hopNhaMangNhayVot($luot, $duLieu)) {
            $ungVien[] = ['do_tin_cay' => 75, 'khoa' => 'nha_mang_hop_nhay', 'tham_so' => []];
        }

        if ($pingGateway !== null && $pingGateway <= 20
            && $xuong !== null && $len !== null && $len > 0 && $xuong < 0.4 * $len) {
            $ungVien[] = ['do_tin_cay' => 60, 'khoa' => 'nha_mang_toc_do_lech', 'tham_so' => ['xuong' => $xuong, 'len' => $len]];
        }

        if ($ungVien === []) {
            return null;
        }

        usort($ungVien, static fn (array $a, array $b): int => $b['do_tin_cay'] <=> $a['do_tin_cay']);
        $chinh = $ungVien[0];

        return [
            'lop' => 'nha_mang',
            'do_tin_cay' => $chinh['do_tin_cay'],
            'tieu_de' => __('azinanet.chan_doan.'.$chinh['khoa'], $chinh['tham_so']),
            'hanh_dong' => $this->hanhDong('azinanet.chan_doan.'.$chinh['khoa'].'_hd', $chinh['tham_so']),
        ];
    }

    /**
     * Traceroute: hop 1 (trong nha) thap nhung co hop 2-4 vot tren 60ms
     * = do tre xuat hien ngay khi vua ra khoi nha, o mang truy cap cua nha mang.
     *
     * @param  array<string, mixed>  $duLieu
     */
    private function hopNhaMangNhayVot(LuotDo $luot, array $duLieu): bool
    {
        $cacHop = $luot->traceroute_json;
        if (! is_array($cacHop) || $cacHop === []) {
            $cacHop = is_array($duLieu['traceroute'] ?? null) ? $duLieu['traceroute'] : [];
        }

        $msHop1 = null;
        foreach ($cacHop as $hop) {
            if (! is_array($hop)) {
                continue;
            }
            $soHop = isset($hop['hop']) && is_numeric($hop['hop']) ? (int) $hop['hop'] : null;
            $ms = isset($hop['ms']) && is_numeric($hop['ms']) ? (float) $hop['ms'] : null;
            if ($soHop === 1) {
                $msHop1 = $ms;
            }
            if ($soHop !== null && $soHop >= 2 && $soHop <= 4 && $ms !== null && $ms > 60
                && ($msHop1 === null || $msHop1 <= 15)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, string|int|float>  $thamSo
     * @return list<string>
     */
    private function hanhDong(string $khoa, array $thamSo = []): array
    {
        $giaTri = __($khoa);
        if (! is_array($giaTri)) {
            return [];
        }
        $thayThe = [];
        foreach ($thamSo as $ten => $so) {
            $thayThe[':'.$ten] = (string) $so;
        }

        return array_values(array_map(
            static fn ($dong): string => strtr((string) $dong, $thayThe),
            $giaTri,
        ));
    }
}

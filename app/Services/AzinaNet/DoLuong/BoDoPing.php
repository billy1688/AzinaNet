<?php

namespace App\Services\AzinaNet\DoLuong;

use Throwable;

/**
 * Bo do ping: mot lenh ping toi gateway trong suot thoi luong phien,
 * parse tung dong thanh day MauDo theo thoi gian (mau nao mat goi thi
 * mat_goi = true, ping_ms = null). Day mau nay la dau vao cho cham diem on dinh.
 * Kem mot luot ping internet (1.1.1.1) lay trung binh de ghi log doi chieu.
 */
class BoDoPing implements CongDoLuong
{
    public function __construct(private ChayLenhHeThong $lenh) {}

    public function tenPhan(): string
    {
        return 'ping';
    }

    public function do(array $boiCanh): array
    {
        $gateway = (string) $boiCanh['gateway'];
        $soGoi = max(1, (int) $boiCanh['thoi_luong_giay']);
        $batDau = now();

        $ketQua = $this->lenh->chay(['ping', '-c', (string) $soGoi, '-i', '1', $gateway], $soGoi + 20);
        $cacMau = $this->phanTichPing($ketQua['ra'], $soGoi);

        $mauDo = [];
        foreach ($cacMau as $i => $mau) {
            $mauDo[] = [
                'thoi_diem' => $batDau->copy()->addSeconds($i)->format('Y-m-d H:i:s'),
                'ping_ms' => $mau['ping_ms'],
                'mat_goi' => $mau['mat_goi'],
                'cuong_do_song_dbm' => null,
                'toc_do_lien_ket_mbps' => null,
            ];
        }

        $pingInternet = null;
        try {
            $ketQuaInternet = $this->lenh->chay(['ping', '-c', '5', '1.1.1.1'], 30);
            $pingInternet = $this->phanTichPingTrungBinh($ketQuaInternet['ra']);
        } catch (Throwable) {
            $pingInternet = null;
        }

        return [
            'mau_do' => $mauDo,
            'ping_internet_ms' => $pingInternet,
        ];
    }

    /**
     * Parse output ping: gom cac dong tra loi theo icmp_seq, seq nao thieu
     * (timeout / unreachable) thi danh dau mat goi.
     *
     * @return list<array{ping_ms: float|null, mat_goi: bool}>
     */
    public function phanTichPing(string $ra, int $soGoi): array
    {
        $theoSeq = [];
        foreach (explode("\n", $ra) as $dong) {
            if (preg_match('/icmp_seq=(\d+).*time=([\d.]+)\s*ms/', $dong, $m) === 1) {
                $theoSeq[(int) $m[1]] = (float) $m[2];
            }
        }

        $mau = [];
        for ($seq = 1; $seq <= $soGoi; $seq++) {
            $mau[] = isset($theoSeq[$seq])
                ? ['ping_ms' => $theoSeq[$seq], 'mat_goi' => false]
                : ['ping_ms' => null, 'mat_goi' => true];
        }

        return $mau;
    }

    /** Parse dong tom tat "rtt min/avg/max/mdev = a/b/c/d ms" lay so trung binh. */
    public function phanTichPingTrungBinh(string $ra): ?float
    {
        if (preg_match('/(?:rtt|round-trip)[^=]*=\s*[\d.]+\/([\d.]+)\//', $ra, $m) === 1) {
            return (float) $m[1];
        }

        return null;
    }
}

<?php

namespace App\Services\AzinaNet\DoLuong;

use RuntimeException;

/**
 * Bo do duong truyen bang tracepath (may Mint khong co traceroute):
 * chay "tracepath -n -m 15 1.1.1.1", parse tung hop thanh mang
 * {hop, dia_chi, ms} de luu vao traceroute_json cua luot do.
 * Hop nao khong co phan hoi (no reply) van ghi lai voi dia_chi/ms = null —
 * chan doan nha mang can thay cho nao dut mau.
 * Nhieu dong cung mot hop (tracepath thu nhieu lan) thi gop: dia chi dau tien
 * co duoc, ms lay trung binh cac lan co phan hoi.
 */
class BoDoTraceroute implements CongDoLuong
{
    public function __construct(private ChayLenhHeThong $lenh) {}

    public function tenPhan(): string
    {
        return 'traceroute';
    }

    public function do(array $boiCanh): array
    {
        $ketQua = $this->lenh->chay(['tracepath', '-n', '-m', '15', '1.1.1.1'], 90);
        $cacHop = $this->phanTichTracepath($ketQua['ra']);
        if ($cacHop === []) {
            throw new RuntimeException('tracepath khong tra ve hop nao');
        }

        return ['traceroute' => $cacHop];
    }

    /**
     * Parse output tracepath. Cac dang dong that tren Mint:
     *   " 1:  192.168.0.1                                           5.009ms "
     *   " 6:  113.171.49.193                                       34.537ms asymm 10 "
     *   "12:  no reply"
     * Dong " 1?: [LOCALHOST]  pmtu 1500" chi la thong tin pmtu, bo qua.
     *
     * @return list<array{hop: int, dia_chi: string|null, ms: float|null}>
     */
    public function phanTichTracepath(string $ra): array
    {
        /** @var array<int, array{dia_chi: string|null, cac_ms: list<float>}> $theoHop */
        $theoHop = [];
        foreach (explode("\n", $ra) as $dong) {
            if (preg_match('/^\s*(\d+):\s+(?:(\d{1,3}(?:\.\d{1,3}){3})|(no reply))(?:\s+([\d.]+)\s*ms)?/', $dong, $khop) !== 1) {
                continue;
            }
            $soHop = (int) $khop[1];
            $theoHop[$soHop] ??= ['dia_chi' => null, 'cac_ms' => []];
            if (($khop[2] ?? '') !== '' && $theoHop[$soHop]['dia_chi'] === null) {
                $theoHop[$soHop]['dia_chi'] = $khop[2];
            }
            if (isset($khop[4]) && is_numeric($khop[4])) {
                $theoHop[$soHop]['cac_ms'][] = (float) $khop[4];
            }
        }

        ksort($theoHop);
        $cacHop = [];
        foreach ($theoHop as $soHop => $duLieu) {
            $cacHop[] = [
                'hop' => $soHop,
                'dia_chi' => $duLieu['dia_chi'],
                'ms' => $duLieu['cac_ms'] === [] ? null : round(array_sum($duLieu['cac_ms']) / count($duLieu['cac_ms']), 2),
            ];
        }

        return $cacHop;
    }
}

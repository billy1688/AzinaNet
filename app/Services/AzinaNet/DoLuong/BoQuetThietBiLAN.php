<?php

namespace App\Services\AzinaNet\DoLuong;

/**
 * Bo quet thiet bi LAN: ping sweep ca /24 cua gateway de danh thuc bang ARP,
 * roi doc "ip neigh" lay IP + MAC (bo entry FAILED / khong co lladdr).
 * Ket qua dung schema thiet_bi_lan cua payload (upsert theo MAC o quy trinh nhan).
 */
class BoQuetThietBiLAN implements CongDoLuong
{
    public function __construct(private ChayLenhHeThong $lenh) {}

    public function tenPhan(): string
    {
        return 'lan';
    }

    public function do(array $boiCanh): array
    {
        $gateway = (string) $boiCanh['gateway'];
        $interface = (string) $boiCanh['interface'];
        $cacOctet = explode('.', $gateway);
        $tienTo = implode('.', array_slice($cacOctet, 0, 3)).'.';

        $this->lenh->chayShell(
            'for i in $(seq 1 254); do ping -c 1 -W 1 '.$tienTo.'$i >/dev/null 2>&1 & done; wait',
            60,
        );

        $ketQua = $this->lenh->chay(['ip', 'neigh', 'show', 'dev', $interface], 15);

        return ['thiet_bi_lan' => $this->phanTichNeigh($ketQua['ra'])];
    }

    /**
     * Parse output "ip neigh show": chi giu dong co lladdr va trang thai khac FAILED.
     *
     * @return list<array{ten: null, dia_chi_ip: string, dia_chi_mac: string, hang_san_xuat: null}>
     */
    public function phanTichNeigh(string $ra): array
    {
        $thietBi = [];
        foreach (explode("\n", $ra) as $dong) {
            if (preg_match('/^(\d+\.\d+\.\d+\.\d+)\s+lladdr\s+([0-9a-fA-F:]{17})\s+(\w+)/', trim($dong), $m) !== 1) {
                continue;
            }
            if (strtoupper($m[3]) === 'FAILED') {
                continue;
            }
            $thietBi[] = [
                'ten' => null,
                'dia_chi_ip' => $m[1],
                'dia_chi_mac' => strtolower($m[2]),
                'hang_san_xuat' => null,
            ];
        }

        return $thietBi;
    }
}

<?php

namespace App\Services\AzinaNet\DoLuong;

use RuntimeException;
use Throwable;

/**
 * Bo do DNS bang dig: do "Query time" cua resolver hien tai cua may
 * (doc tu nmcli dev show) va cua 1.1.1.1 tren 3 domain mau,
 * lay trung binh. dns_ms = resolver hien tai, dns_ung_vien_ms = 1.1.1.1.
 */
class BoDoDNS implements CongDoLuong
{
    /** @var list<string> */
    private const DOMAIN_MAU = ['google.com', 'facebook.com', 'vnexpress.net'];

    public function __construct(private ChayLenhHeThong $lenh) {}

    public function tenPhan(): string
    {
        return 'dns';
    }

    public function do(array $boiCanh): array
    {
        $interface = (string) $boiCanh['interface'];
        $ketQuaShow = $this->lenh->chay(['nmcli', 'dev', 'show', $interface], 15);
        $resolverHienTai = $this->phanTichResolver($ketQuaShow['ra']) ?? '192.168.0.1';

        $dnsHienTai = $this->doResolver($resolverHienTai);
        if ($dnsHienTai === null) {
            throw new RuntimeException('Khong do duoc thoi gian phan giai DNS hien tai');
        }

        $ketQua = ['dns_ms' => $dnsHienTai];
        if ($resolverHienTai !== '1.1.1.1') {
            $ketQua['dns_ung_vien_ms'] = $this->doResolver('1.1.1.1');
        }

        return $ketQua;
    }

    /** Trung binh Query time (ms) cua mot resolver tren cac domain mau, null neu do loi het. */
    private function doResolver(string $resolver): ?float
    {
        $cacLan = [];
        foreach (self::DOMAIN_MAU as $domain) {
            try {
                $ketQua = $this->lenh->chay(['dig', '@'.$resolver, $domain, '+time=2', '+tries=1'], 10);
                $thoiGian = $this->phanTichDig($ketQua['ra']);
                if ($thoiGian !== null) {
                    $cacLan[] = $thoiGian;
                }
            } catch (Throwable) {
                // Bo qua domain do loi, con domain khac van tinh duoc.
            }
        }

        return $cacLan === [] ? null : round(array_sum($cacLan) / count($cacLan), 2);
    }

    /** Parse dong ";; Query time: 30 msec" cua dig. */
    public function phanTichDig(string $ra): ?float
    {
        if (preg_match('/Query time:\s*(\d+)\s*msec/', $ra, $m) === 1) {
            return (float) $m[1];
        }

        return null;
    }

    /** Parse dong "IP4.DNS[1]: 192.168.0.1" cua nmcli dev show. */
    public function phanTichResolver(string $ra): ?string
    {
        if (preg_match('/IP4\.DNS\[\d+\]:\s*(\S+)/', $ra, $m) === 1) {
            return $m[1];
        }

        return null;
    }
}

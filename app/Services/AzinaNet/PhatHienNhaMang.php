<?php

namespace App\Services\AzinaNet;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Class dung chung tra thong tin duong truyen cong cong cua diem do:
 * IP cong cong, nha mang + ASN (tach tu truong org dang "AS45899 VNPT Corp"),
 * thanh pho / vung theo ipinfo.io.
 *
 * Chi la tra cuu bo tro: loi mang, het thoi gian cho hoac phan hoi la deu tra null,
 * khong nem loi — luot do thieu thong tin nay van chay binh thuong.
 */
class PhatHienNhaMang
{
    /**
     * @return array{ip_cong_cong: string|null, asn: string|null, nha_mang: string|null, city: string|null, region: string|null}|null
     */
    public function tra(): ?array
    {
        try {
            $phanHoi = Http::timeout(4)->acceptJson()->get('https://ipinfo.io/json');
            if (! $phanHoi->successful()) {
                return null;
            }

            $org = trim((string) $phanHoi->json('org', ''));
            $asn = null;
            $nhaMang = null;
            if (preg_match('/^(AS\d+)\s+(.+)$/', $org, $khop) === 1) {
                $asn = $khop[1];
                $nhaMang = trim($khop[2]);
            } elseif ($org !== '') {
                $nhaMang = $org;
            }

            $ip = $phanHoi->json('ip');

            return [
                'ip_cong_cong' => is_string($ip) && $ip !== '' ? $ip : null,
                'asn' => $asn,
                'nha_mang' => $nhaMang,
                'city' => $this->chuoiHoacNull($phanHoi->json('city')),
                'region' => $this->chuoiHoacNull($phanHoi->json('region')),
            ];
        } catch (Throwable) {
            return null;
        }
    }

    private function chuoiHoacNull(mixed $giaTri): ?string
    {
        return is_string($giaTri) && $giaTri !== '' ? $giaTri : null;
    }
}

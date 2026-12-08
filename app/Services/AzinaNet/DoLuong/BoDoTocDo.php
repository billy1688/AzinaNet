<?php

namespace App\Services\AzinaNet\DoLuong;

use CurlHandle;
use RuntimeException;

/**
 * Bo do toc do bang PHP curl toi Cloudflare speed test:
 * tai xuong __down voi so byte that nhan duoc / thoi gian that,
 * tai len POST __up voi 10MB du lieu. Timeout chat 20 giay moi chieu.
 */
class BoDoTocDo implements CongDoLuong
{
    public function tenPhan(): string
    {
        return 'toc_do';
    }

    public function do(array $boiCanh): array
    {
        return [
            'toc_do_tai_xuong_mbps' => $this->doTaiXuong(25_000_000, 20),
            'toc_do_tai_len_mbps' => $this->doTaiLen(10_000_000, 20),
        ];
    }

    private function doTaiXuong(int $soByte, int $timeoutGiay): float
    {
        $daNhan = 0;
        $curl = curl_init('https://speed.cloudflare.com/__down?bytes='.$soByte);
        if ($curl === false) {
            throw new RuntimeException('Khong khoi tao duoc curl do tai xuong');
        }
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_WRITEFUNCTION => static function (CurlHandle $curl, string $duLieu) use (&$daNhan): int {
                $daNhan += strlen($duLieu);

                return strlen($duLieu);
            },
            CURLOPT_TIMEOUT => $timeoutGiay,
            CURLOPT_CONNECTTIMEOUT => 10,
        ]);
        $batDau = microtime(true);
        $thanhCong = curl_exec($curl);
        $soGiay = microtime(true) - $batDau;
        $loi = curl_error($curl);
        curl_close($curl);

        if ($thanhCong === false || $daNhan === 0 || $soGiay <= 0) {
            throw new RuntimeException('Do toc do tai xuong loi: '.$loi);
        }

        return round($daNhan * 8 / $soGiay / 1_000_000, 2);
    }

    private function doTaiLen(int $soByte, int $timeoutGiay): float
    {
        $duLieu = str_repeat('a', $soByte);
        $curl = curl_init('https://speed.cloudflare.com/__up');
        if ($curl === false) {
            throw new RuntimeException('Khong khoi tao duoc curl do tai len');
        }
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $duLieu,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeoutGiay,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['Content-Type: application/octet-stream'],
        ]);
        $batDau = microtime(true);
        $thanhCong = curl_exec($curl);
        $soGiay = microtime(true) - $batDau;
        $loi = curl_error($curl);
        curl_close($curl);

        if ($thanhCong === false || $soGiay <= 0) {
            throw new RuntimeException('Do toc do tai len loi: '.$loi);
        }

        return round($soByte * 8 / $soGiay / 1_000_000, 2);
    }
}

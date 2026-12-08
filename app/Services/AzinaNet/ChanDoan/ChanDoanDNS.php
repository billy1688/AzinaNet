<?php

namespace App\Services\AzinaNet\ChanDoan;

use App\Models\LuotDo;

/**
 * Lop DNS / DICH VU: moi chang deu on nhung phan giai ten mien cham,
 * lam mo web ung dung co cam giac "mang cham" du toc do that khong te.
 * Neu chang trong nha dang co van de (ping gateway cao / mat goi nhieu)
 * thi DNS cham chi la he qua — class nay tu tra null de lop Wi-Fi dung truoc.
 */
class ChanDoanDNS implements ChanDoanPhan
{
    public function danhGia(LuotDo $luot, array $duLieu): ?array
    {
        $dns = $luot->dns_ms;
        if ($dns === null || $dns <= 100) {
            return null;
        }

        $trongNhaTe = ($luot->ping_tb_ms !== null && $luot->ping_tb_ms > 20)
            || ($luot->ti_le_mat_goi !== null && $luot->ti_le_mat_goi > 2);
        if ($trongNhaTe) {
            return null;
        }

        $ungVien = $luot->dns_ung_vien_ms;
        if ($ungVien !== null && $ungVien < $dns * 0.6) {
            return [
                'lop' => 'dns_dich_vu',
                'do_tin_cay' => 80,
                'tieu_de' => __('azinanet.chan_doan.dns_cham_ung_vien', ['dns' => $dns, 'ung_vien' => $ungVien]),
                'hanh_dong' => $this->hanhDong('azinanet.chan_doan.dns_cham_ung_vien_hd'),
            ];
        }

        if ($dns > 150) {
            return [
                'lop' => 'dns_dich_vu',
                'do_tin_cay' => 60,
                'tieu_de' => __('azinanet.chan_doan.dns_cham', ['dns' => $dns]),
                'hanh_dong' => $this->hanhDong('azinanet.chan_doan.dns_cham_hd'),
            ];
        }

        return null;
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

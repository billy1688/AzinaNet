<?php

namespace App\Services\AzinaNet\DoLuong;

/**
 * Mot bo do doc lap cua mot phien do (tren web may chu hoac sau nay tren dien thoai).
 *
 * Moi class cai interface nay chi do DUNG MOT PHAN, tra ve mang du lieu dung
 * hinh dang phan tuong ung trong payload ma QuyTrinhNhanLuotDo dang nhan
 * (mau_do, mang_hang_xom, thiet_bi_lan, dns_ms, toc_do_...) — khong co schema thu hai.
 * Loi khi do thi nem exception de quy trinh dieu phoi cach ly phan do.
 *
 * @phpstan-type BoiCanhDo array{thoi_luong_giay: int, gateway: string, interface: string}
 */
interface CongDoLuong
{
    /** Khoa phan do: 'ping', 'wifi', 'toc_do', 'dns', 'lan'. */
    public function tenPhan(): string;

    /**
     * @param  array{thoi_luong_giay: int, gateway: string, interface: string}  $boiCanh
     * @return array<string, mixed>
     */
    public function do(array $boiCanh): array;
}

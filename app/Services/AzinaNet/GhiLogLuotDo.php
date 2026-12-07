<?php

namespace App\Services\AzinaNet;

/**
 * Class DUY NHAT duoc cham vao file log luot do (chuan log nha 06/12).
 *
 * - Mot luot do dung mot file: storage/logs/azinanet/<id>.log
 * - Moi dong buoc co the luong o dau dong: [NHAN] [CHAM-DIEM] [PHAN-TICH] [GOI-Y] [LAN]
 * - Dong phan quyet nam cuoi file, phan quyet de dau dong:
 *   "RESULT: SUCCESS — ..." hoac "RESULT: FAIL — <ly do>"
 * - Cac class phan tich / quy trinh khong tu mo file log, chi bao buoc qua class nay.
 * - Loi nhan du lieu (chua co LuotDo) ghi vao storage/logs/azinanet/nhan-loi.log.
 */
class GhiLogLuotDo
{
    public function thuMuc(): string
    {
        return storage_path('logs/azinanet');
    }

    public function duongDan(int $luotDoId): string
    {
        return $this->thuMuc().'/'.$luotDoId.'.log';
    }

    public function ghiBuoc(int $luotDoId, string $tag, string $noiDung): void
    {
        $this->ghiDong($this->duongDan($luotDoId), '['.$tag.'] '.$noiDung);
    }

    public function ghiKetQua(int $luotDoId, bool $thanhCong, string $noiDung): void
    {
        $dong = $thanhCong ? 'RESULT: SUCCESS — '.$noiDung : 'RESULT: FAIL — '.$noiDung;
        $this->ghiDong($this->duongDan($luotDoId), $dong);
    }

    public function ghiNhanLoi(string $lyDo): void
    {
        $file = $this->thuMuc().'/nhan-loi.log';
        $this->ghiDong($file, '[NHAN] payload khong hop le');
        $this->ghiDong($file, 'RESULT: FAIL — '.$lyDo);
    }

    public function doc(int $luotDoId): ?string
    {
        $file = $this->duongDan($luotDoId);
        if (! is_file($file)) {
            return null;
        }
        $noiDung = file_get_contents($file);

        return $noiDung === false ? null : $noiDung;
    }

    private function ghiDong(string $file, string $dong): void
    {
        if (! is_dir($this->thuMuc())) {
            mkdir($this->thuMuc(), 0775, true);
        }
        file_put_contents($file, $dong."\n", FILE_APPEND | LOCK_EX);
    }
}

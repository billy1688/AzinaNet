<?php

namespace App\Services\AzinaNet;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;
use App\Services\AzinaNet\PhanTich\DanhSachPhanTich;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class DIEU PHOI phan tich — chi lap registry DanhSachPhanTich (config/azinanet.php)
 * roi gop + luu cac goi y. Khong chua luat phan tich cua bat ky khia canh nao.
 *
 * Cach ly loi: mot phan phan tich nem loi thi ghi log (he thong + log luot do)
 * va bo qua phan do, cac phan khac van chay, luot do van duoc luu.
 */
class PhanTichGoiY
{
    public function __construct(
        private DanhSachPhanTich $danhSachPhanTich,
        private GhiLogLuotDo $ghiLog,
    ) {}

    /**
     * @return array{so_goi_y: int, diem_on_dinh: float|null}
     */
    public function chay(LuotDo $luotDo): array
    {
        $soGoiY = 0;
        foreach ($this->danhSachPhanTich->tatCa() as $phan) {
            try {
                $ketQua = $phan->phanTich($luotDo);
            } catch (Throwable $e) {
                Log::warning('AzinaNet: phan tich loi', ['phan' => $phan::class, 'loi' => $e->getMessage()]);
                $this->ghiLog->ghiBuoc($luotDo->id, $phan->tagLog(), class_basename($phan).': loi phan tich — '.$e->getMessage());

                continue;
            }
            foreach ($ketQua['goi_y'] as $goiY) {
                GoiYToiUu::create([
                    'luot_do_id' => $luotDo->id,
                    'ten_khu' => $luotDo->ten_khu,
                    'loai' => $goiY['loai'],
                    'muc_do' => $goiY['muc_do'],
                    'noi_dung' => $goiY['noi_dung'],
                ]);
                $this->ghiLog->ghiBuoc($luotDo->id, 'GOI-Y', $goiY['loai'].': '.$goiY['noi_dung']);
                $soGoiY++;
            }
        }

        return ['so_goi_y' => $soGoiY, 'diem_on_dinh' => $luotDo->fresh()?->diem_on_dinh];
    }
}

<?php

namespace App\Services\AzinaNet\PhanTich;

use App\Models\DiemThanhPhan;
use App\Models\GoiYToiUu;
use App\Models\LuotDo;
use App\Services\AzinaNet\ChamDiem\DanhSachChamDiem;
use App\Services\AzinaNet\GhiLogLuotDo;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class DIEU PHOI cham diem on dinh — khong chua cong thuc cua bat ky tieu chi nao.
 *
 * Chi lap registry DanhSachChamDiem (config/azinanet.php), cong diem cac tieu chi
 * ap dung roi chuan hoa ve thang 100: diem = tong_diem_dat / tong_diem_toi_da_ap_dung * 100.
 * Tieu chi khong ap dung (thieu du lieu) bi loai khoi mau so. Tieu chi nem loi thi
 * ghi log + luu DiemThanhPhan ghi nhan loi, cac tieu chi khac van chay tiep.
 * Ket qua tung tieu chi luu vao bang diem_thanh_phan va ghi log the [CHAM-DIEM].
 */
class PhanTichOnDinh implements PhanTichPhan
{
    public function __construct(
        private DanhSachChamDiem $danhSachChamDiem,
        private GhiLogLuotDo $ghiLog,
    ) {}

    public function tagLog(): string
    {
        return 'CHAM-DIEM';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        $mauDo = $luotDo->mauDo()->orderBy('thoi_diem')->get();
        $tongDat = 0.0;
        $tongToiDaApDung = 0.0;
        $chiTiet = [];

        foreach ($this->danhSachChamDiem->tatCa() as $muc) {
            $phan = $muc['phan'];
            $diemToiDa = $muc['diem_toi_da'];
            try {
                $ketQua = $phan->cham($luotDo, $mauDo, $diemToiDa);
            } catch (Throwable $e) {
                Log::warning('AzinaNet: tieu chi cham loi', ['tieu_chi' => $phan->tenTieuChi(), 'loi' => $e->getMessage()]);
                $this->ghiLog->ghiBuoc($luotDo->id, 'CHAM-DIEM', $phan->tenTieuChi().': loi cham — '.$e->getMessage());
                DiemThanhPhan::create([
                    'luot_do_id' => $luotDo->id,
                    'ten_tieu_chi' => $phan->tenTieuChi(),
                    'diem_toi_da' => $diemToiDa,
                    'diem_dat' => 0,
                    'ly_do' => 'Lỗi chấm: '.$e->getMessage(),
                    'ap_dung' => false,
                ]);
                $chiTiet[$phan->tenTieuChi()] = ['loi_cham' => $e->getMessage()];

                continue;
            }

            DiemThanhPhan::create([
                'luot_do_id' => $luotDo->id,
                'ten_tieu_chi' => $ketQua['ten_tieu_chi'],
                'diem_toi_da' => $diemToiDa,
                'diem_dat' => $ketQua['ap_dung'] ? $ketQua['diem_dat'] : 0,
                'ly_do' => $ketQua['ap_dung'] ? ($ketQua['ly_do'] !== '' ? $ketQua['ly_do'] : null) : 'Không áp dụng (thiếu dữ liệu)',
                'ap_dung' => $ketQua['ap_dung'],
            ]);

            if (! $ketQua['ap_dung']) {
                $this->ghiLog->ghiBuoc($luotDo->id, 'CHAM-DIEM', $ketQua['ten_tieu_chi'].': khong ap dung');
                $chiTiet[$ketQua['ten_tieu_chi']] = ['ap_dung' => false];

                continue;
            }

            $tongDat += $ketQua['diem_dat'];
            $tongToiDaApDung += $diemToiDa;
            $dong = $ketQua['ten_tieu_chi'].': '.$ketQua['diem_dat'].'/'.$diemToiDa;
            if ($ketQua['ly_do'] !== '') {
                $dong .= ' — '.$ketQua['ly_do'];
            }
            $this->ghiLog->ghiBuoc($luotDo->id, 'CHAM-DIEM', $dong);
            $chiTiet[$ketQua['ten_tieu_chi']] = ['diem_dat' => $ketQua['diem_dat'], 'diem_toi_da' => $diemToiDa, 'ly_do' => $ketQua['ly_do']];
        }

        $diem = $tongToiDaApDung > 0 ? round($tongDat / $tongToiDaApDung * 100, 1) : null;
        $luotDo->diem_on_dinh = $diem;
        $luotDo->save();
        $this->ghiLog->ghiBuoc($luotDo->id, 'CHAM-DIEM', 'tong: '.($diem === null ? 'khong cham duoc' : $diem.'/100'));

        $goiY = [];
        if ($diem !== null && $diem < 50) {
            $goiY[] = [
                'loai' => 'on_dinh_thap',
                'muc_do' => $diem < 35 ? GoiYToiUu::MUC_NGHIEM_TRONG : GoiYToiUu::MUC_CANH_BAO,
                'noi_dung' => __('azinanet.goi_y.on_dinh_thap', ['diem' => $diem]),
            ];
        }

        return ['diem_thanh_phan' => $chiTiet, 'goi_y' => $goiY];
    }
}

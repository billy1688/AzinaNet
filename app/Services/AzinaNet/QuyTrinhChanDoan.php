<?php

namespace App\Services\AzinaNet;

use App\Models\KetLuanChanDoan;
use App\Models\LuotDo;
use App\Services\AzinaNet\ChanDoan\DanhSachChanDoan;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class DIEU PHOI chan doan — chi lap registry DanhSachChanDoan (config/azinanet.php),
 * gop cac ket luan theo lop nguyen nhan roi luu vao ket_luan_chan_doan.
 * Ket luan co do tin cay cao nhat la ket luan chinh; cac ket luan con lai la phu.
 * Khong phan nao ket luan duoc thi luu mot ket luan "chua_ro".
 *
 * Cach ly loi: mot phan chan doan nem loi thi ghi log (he thong + log luot do,
 * the [CHAN-DOAN]) va bo qua, cac phan khac van chay.
 */
class QuyTrinhChanDoan
{
    public function __construct(
        private DanhSachChanDoan $danhSachChanDoan,
        private GhiLogLuotDo $ghiLog,
    ) {}

    /**
     * @param  array<string, mixed>  $duLieu  Payload goc cua luot
     * @return list<KetLuanChanDoan>
     */
    public function chay(LuotDo $luotDo, array $duLieu): array
    {
        /** @var list<array{lop: string, do_tin_cay: int, tieu_de: string, hanh_dong: list<string>}> $cacKetLuan */
        $cacKetLuan = [];
        foreach ($this->danhSachChanDoan->tatCa() as $phan) {
            try {
                $ketQua = $phan->danhGia($luotDo, $duLieu);
            } catch (Throwable $e) {
                Log::warning('AzinaNet: chan doan loi', ['phan' => $phan::class, 'loi' => $e->getMessage()]);
                $this->ghiLog->ghiBuoc($luotDo->id, 'CHAN-DOAN', class_basename($phan).': loi chan doan — '.$e->getMessage());

                continue;
            }
            if ($ketQua !== null) {
                $cacKetLuan[] = $ketQua;
                $this->ghiLog->ghiBuoc($luotDo->id, 'CHAN-DOAN', $ketQua['lop'].' tin_cay='.$ketQua['do_tin_cay'].': '.$ketQua['tieu_de']);
            }
        }

        if ($cacKetLuan === []) {
            $cacKetLuan[] = [
                'lop' => 'chua_ro',
                'do_tin_cay' => 0,
                'tieu_de' => __('azinanet.chan_doan.chua_ro'),
                'hanh_dong' => $this->hanhDongChuaRo(),
            ];
            $this->ghiLog->ghiBuoc($luotDo->id, 'CHAN-DOAN', 'chua_ro: chua du bang chung de ket luan lop nguyen nhan');
        }

        usort($cacKetLuan, static fn (array $a, array $b): int => $b['do_tin_cay'] <=> $a['do_tin_cay']);

        $luotDo->ketLuanChanDoan()->delete();
        $daLuu = [];
        foreach ($cacKetLuan as $i => $ketLuan) {
            $daLuu[] = KetLuanChanDoan::create([
                'luot_do_id' => $luotDo->id,
                'lop_nguyen_nhan' => $ketLuan['lop'],
                'do_tin_cay' => $ketLuan['do_tin_cay'],
                'tieu_de' => $ketLuan['tieu_de'],
                'hanh_dong' => $ketLuan['hanh_dong'],
                'la_ket_luan_chinh' => $i === 0,
            ]);
        }

        return $daLuu;
    }

    /**
     * @return list<string>
     */
    private function hanhDongChuaRo(): array
    {
        $giaTri = __('azinanet.chan_doan.chua_ro_hd');

        return is_array($giaTri) ? array_values(array_map(static fn ($dong): string => (string) $dong, $giaTri)) : [];
    }
}

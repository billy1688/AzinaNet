<?php

namespace App\Services\AzinaNet;

use App\Models\LuotDo;
use App\Services\AzinaNet\DoLuong\DanhSachBoDo;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Quy trinh do ngay tren web: may chu Mint tu do tai vi tri cua no.
 *
 * batDau(): tao LuotDo (nguon_do = web, trang_thai = dang_do) roi khoi chay nen
 * lenh artisan azinanet:do-web tach han khoi request.
 * thucHien(): lap registry DanhSachBoDo theo thu tu config, gom tung phan vao
 * payload roi hoan tat bang chinh QuyTrinhNhanLuotDo::hoanTatTuPayload
 * (dung chung loi luu + phan tich + cham diem, khong chep logic lan hai).
 * Phan do nao loi thi ghi log [DO-WEB] FAIL phan do va bo qua (cach ly loi);
 * chi khi MOI phan deu loi luot moi danh dau 'loi'.
 */
class QuyTrinhDoWeb
{
    public function __construct(
        private DanhSachBoDo $danhSachBoDo,
        private QuyTrinhNhanLuotDo $quyTrinhNhan,
        private GhiLogLuotDo $ghiLog,
        private PhatHienNhaMang $phatHienNhaMang,
    ) {}

    public function batDau(string $tenKhu, int $thoiLuong, ?string $khuVucHanhChinh = null): LuotDo
    {
        $luotDo = LuotDo::create([
            'ten_khu' => $tenKhu,
            'ten_thiet_bi' => 'Máy chủ Mint',
            'nguon_do' => 'web',
            'trang_thai' => 'dang_do',
            'khu_vuc_hanh_chinh' => $khuVucHanhChinh,
            'bat_dau_luc' => now(),
        ]);

        $this->chayNen($luotDo, $thoiLuong);

        return $luotDo;
    }

    public function thucHien(LuotDo $luotDo, int $thoiLuong = 30): LuotDo
    {
        $boiCanh = [
            'thoi_luong_giay' => $thoiLuong,
            'gateway' => (string) config('azinanet.do_web.gateway', '192.168.0.1'),
            'interface' => (string) config('azinanet.do_web.interface', 'wlp3s0'),
        ];

        $payload = [
            'ten_khu' => $luotDo->ten_khu,
            'ten_thiet_bi' => $luotDo->ten_thiet_bi ?? 'Máy chủ Mint',
            'bat_dau_luc' => $luotDo->bat_dau_luc ?? now(),
        ];

        $cacBoDo = $this->danhSachBoDo->tatCa();
        $soPhanLoi = 0;
        foreach ($cacBoDo as $boDo) {
            try {
                $phan = $boDo->do($boiCanh);
                $payload = array_merge($payload, $phan);
                $this->ghiLog->ghiBuoc($luotDo->id, 'DO-WEB', $boDo->tenPhan().' '.$this->tomTatPhan($boDo->tenPhan(), $phan));
            } catch (Throwable $e) {
                $soPhanLoi++;
                Log::warning('AzinaNet: bo do web loi', ['phan' => $boDo->tenPhan(), 'loi' => $e->getMessage()]);
                $this->ghiLog->ghiBuoc($luotDo->id, 'DO-WEB', 'FAIL phan='.$boDo->tenPhan().' — '.$e->getMessage());
            }
        }

        // Gan mau song (khoa phu cua BoDoWifi) vao cac mau ping dau phien.
        if (isset($payload['mau_song']) && is_array($payload['mau_song'])
            && isset($payload['mau_do']) && is_array($payload['mau_do'])) {
            foreach ($payload['mau_song'] as $i => $dbm) {
                if (isset($payload['mau_do'][$i]) && is_array($payload['mau_do'][$i])) {
                    $payload['mau_do'][$i]['cuong_do_song_dbm'] = $dbm;
                }
            }
        }
        unset($payload['mau_song']);

        // Giu ping_internet_ms trong payload: chan doan lop nha mang can no lam bang chung.
        if (isset($payload['ping_internet_ms'])) {
            $this->ghiLog->ghiBuoc($luotDo->id, 'DO-WEB', 'ping_internet_ms='.(is_numeric($payload['ping_internet_ms']) ? (string) round((float) $payload['ping_internet_ms'], 2) : '-'));
        }

        // Phat hien nha mang qua IP cong cong cua chinh may chu (tra cuu bo tro,
        // loi thi tra null va bo qua). Khu vuc chi dien khi nguoi dung khong nhap tay.
        $thongTinMang = $this->phatHienNhaMang->tra();
        if ($thongTinMang !== null) {
            $payload['nha_mang'] = $thongTinMang['nha_mang'];
            $payload['asn'] = $thongTinMang['asn'];
            $payload['ip_cong_cong'] = $thongTinMang['ip_cong_cong'];
            if ($luotDo->khu_vuc_hanh_chinh === null || $luotDo->khu_vuc_hanh_chinh === '') {
                $payload['khu_vuc_hanh_chinh'] = $thongTinMang['region'] ?? $thongTinMang['city'];
            }
            $this->ghiLog->ghiBuoc($luotDo->id, 'DO-WEB', 'nha_mang='.($thongTinMang['nha_mang'] ?? '-').' asn='.($thongTinMang['asn'] ?? '-').' ip_cong_cong='.($thongTinMang['ip_cong_cong'] ?? '-'));
        }

        $payload['ket_thuc_luc'] = now();

        if ($cacBoDo !== [] && $soPhanLoi >= count($cacBoDo)) {
            $luotDo->update(['trang_thai' => 'loi', 'ket_thuc_luc' => now()]);
            $this->ghiLog->ghiKetQua($luotDo->id, false, 'tat ca cac phan do deu loi');

            return $luotDo->fresh() ?? $luotDo;
        }

        try {
            $this->quyTrinhNhan->hoanTatTuPayload($luotDo, $payload);
            $luotDo->update(['trang_thai' => 'hoan_thanh', 'ket_thuc_luc' => now()]);
        } catch (Throwable $e) {
            Log::error('AzinaNet: hoan tat luot do web loi', ['luot_do_id' => $luotDo->id, 'loi' => $e->getMessage()]);
            $luotDo->update(['trang_thai' => 'loi', 'ket_thuc_luc' => now()]);
        }

        return $luotDo->fresh() ?? $luotDo;
    }

    /** Khoi chay lenh do o nen, tach han khoi request web (nohup + &). */
    private function chayNen(LuotDo $luotDo, int $thoiLuong): void
    {
        if (app()->runningUnitTests()) {
            return;
        }
        $lenh = 'nohup '.escapeshellarg(PHP_BINARY).' '.escapeshellarg(base_path('artisan'))
            .' azinanet:do-web '.(int) $luotDo->id.' '.(int) $thoiLuong
            .' >> '.escapeshellarg(storage_path('logs/azinanet-do-web.log')).' 2>&1 &';
        exec($lenh);
    }

    /**
     * Tom tat mot phan do thanh vai so chinh de ghi log, khong ghi dong thua.
     *
     * @param  array<string, mixed>  $phan
     */
    private function tomTatPhan(string $tenPhan, array $phan): string
    {
        return match ($tenPhan) {
            'ping' => 'mau_do='.(isset($phan['mau_do']) && is_array($phan['mau_do']) ? count($phan['mau_do']) : 0),
            'wifi' => 'ssid='.($phan['ssid'] ?? '-').' kenh='.($phan['kenh'] ?? '-')
                .' song='.($phan['cuong_do_song_dbm'] ?? '-')
                .' hang_xom='.(isset($phan['mang_hang_xom']) && is_array($phan['mang_hang_xom']) ? count($phan['mang_hang_xom']) : 0),
            'dns' => 'dns_ms='.($phan['dns_ms'] ?? '-').' ung_vien_ms='.($phan['dns_ung_vien_ms'] ?? '-'),
            'toc_do' => 'tai_xuong='.($phan['toc_do_tai_xuong_mbps'] ?? '-').' tai_len='.($phan['toc_do_tai_len_mbps'] ?? '-'),
            'lan' => 'thiet_bi='.(isset($phan['thiet_bi_lan']) && is_array($phan['thiet_bi_lan']) ? count($phan['thiet_bi_lan']) : 0),
            'traceroute' => 'so_hop='.(isset($phan['traceroute']) && is_array($phan['traceroute']) ? count($phan['traceroute']) : 0),
            default => 'khoa='.implode(',', array_keys($phan)),
        };
    }
}

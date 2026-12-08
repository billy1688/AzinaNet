<?php

namespace App\Services\AzinaNet;

use App\Models\LuotDo;
use App\Models\Nha;
use App\Models\ThietBiLAN;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Dong goi tron mot lan nhan du lieu do:
 * tao LuotDo -> tao MauDo / MangHangXom -> upsert ThietBiLAN -> cham diem + phan tich
 * (qua PhanTichGoiY dieu phoi registry) -> ghi log + dong RESULT.
 *
 * Hai duong dung chung mot loi:
 *  - nhan(): du lieu tu dien thoai qua API (tao LuotDo moi).
 *  - hoanTatTuPayload(): LuotDo da tao san (luot do tren web) + payload gom tu cac bo do.
 * Moi phan cua payload deu doc lap tuy chon: gui phan nao xu ly phan do,
 * thieu phan nao thi phan tich tuong ung tu bo qua. Controller khong tu lam cac buoc nay.
 */
class QuyTrinhNhanLuotDo
{
    public function __construct(
        private PhanTichGoiY $phanTichGoiY,
        private GhiLogLuotDo $ghiLog,
        private QuyTrinhChanDoan $quyTrinhChanDoan,
    ) {}

    /**
     * Chong trung cho app dien thoai luu offline roi gui lai: payload co
     * ma_luot_do_may (UUID app tu sinh). UUID da ton tai thi tra ve luot cu
     * kem co trung_lap = true, KHONG tao ban ghi moi va khong chay lai
     * phan tich / cham diem / chan doan.
     *
     * @param  array<string, mixed>  $duLieu  Du lieu da qua NhanLuotDoRequest
     * @return array{luot_do: LuotDo, diem_on_dinh: float|null, so_goi_y: int, trung_lap: bool}
     */
    public function nhan(array $duLieu): array
    {
        $maMay = $duLieu['ma_luot_do_may'] ?? null;
        $maMay = is_string($maMay) && $maMay !== '' ? $maMay : null;

        if ($maMay !== null) {
            $luotCu = LuotDo::where('ma_luot_do_may', $maMay)->first();
            if ($luotCu !== null) {
                return [
                    'luot_do' => $luotCu,
                    'diem_on_dinh' => $luotCu->diem_on_dinh,
                    'so_goi_y' => $luotCu->goiYToiUu()->count(),
                    'trung_lap' => true,
                ];
            }
        }

        $nha = $this->dongBoHoSoNha($duLieu['nha'] ?? null);

        try {
            $luotDo = LuotDo::create([
                'ten_khu' => $duLieu['ten_khu'],
                'ma_luot_do_may' => $maMay,
                'nha_id' => $nha?->id,
            ]);
        } catch (QueryException $e) {
            // Hai lan gui cung UUID chay gan nhu dong thoi: unique chan lan sau,
            // tra ve luot da tao cua lan truoc nhu mot lan gui trung.
            $luotCu = $maMay !== null ? LuotDo::where('ma_luot_do_may', $maMay)->first() : null;
            if ($luotCu === null) {
                throw $e;
            }

            return [
                'luot_do' => $luotCu,
                'diem_on_dinh' => $luotCu->diem_on_dinh,
                'so_goi_y' => $luotCu->goiYToiUu()->count(),
                'trung_lap' => true,
            ];
        }

        return $this->hoanTatTuPayload($luotDo, $duLieu) + ['trung_lap' => false];
    }

    /**
     * Dien payload vao LuotDo da co, tao cac ban ghi con, upsert thiet bi LAN,
     * chay phan tich + cham diem va dong log RESULT cho luot.
     *
     * @param  array<string, mixed>  $duLieu
     * @return array{luot_do: LuotDo, diem_on_dinh: float|null, so_goi_y: int}
     */
    public function hoanTatTuPayload(LuotDo $luotDo, array $duLieu): array
    {
        /** @var list<array<string, mixed>> $mauDo */
        $mauDo = is_array($duLieu['mau_do'] ?? null) ? $duLieu['mau_do'] : [];
        /** @var list<array<string, mixed>> $mangHangXom */
        $mangHangXom = is_array($duLieu['mang_hang_xom'] ?? null) ? $duLieu['mang_hang_xom'] : [];
        /** @var list<array<string, mixed>> $thietBiLan */
        $thietBiLan = is_array($duLieu['thiet_bi_lan'] ?? null) ? $duLieu['thiet_bi_lan'] : [];

        $nhaHoSo = $luotDo->nha;

        DB::transaction(function () use ($luotDo, $duLieu, $mauDo, $mangHangXom, $nhaHoSo): void {
            $luotDo->fill([
                'ten_khu' => $duLieu['ten_khu'] ?? $luotDo->ten_khu,
                'ten_thiet_bi' => $duLieu['ten_thiet_bi'] ?? $luotDo->ten_thiet_bi,
                'ssid' => $duLieu['ssid'] ?? null,
                'bssid' => $duLieu['bssid'] ?? null,
                'bang_tan' => $duLieu['bang_tan'] ?? null,
                'kenh' => $duLieu['kenh'] ?? null,
                'cuong_do_song_dbm' => $duLieu['cuong_do_song_dbm'] ?? $this->trungBinhMau($mauDo, 'cuong_do_song_dbm'),
                'toc_do_tai_xuong_mbps' => $duLieu['toc_do_tai_xuong_mbps'] ?? null,
                'toc_do_tai_len_mbps' => $duLieu['toc_do_tai_len_mbps'] ?? null,
                'toc_do_tai_xuong_lai_mbps' => $duLieu['toc_do_tai_xuong_lai_mbps'] ?? null,
                'ping_tb_ms' => $duLieu['ping_tb_ms'] ?? $this->trungBinhMau($mauDo, 'ping_ms'),
                'jitter_tb_ms' => $duLieu['jitter_tb_ms'] ?? $this->jitterTuMau($mauDo),
                'ti_le_mat_goi' => $duLieu['ti_le_mat_goi'] ?? $this->tiLeMatGoiTuMau($mauDo),
                'dns_ms' => $duLieu['dns_ms'] ?? null,
                'dns_ung_vien_ms' => $duLieu['dns_ung_vien_ms'] ?? null,
                'khu_vuc_hanh_chinh' => $duLieu['khu_vuc_hanh_chinh'] ?? $luotDo->khu_vuc_hanh_chinh ?? $nhaHoSo?->khuVucHanhChinh(),
                'nha_mang' => $duLieu['nha_mang'] ?? $luotDo->nha_mang ?? $nhaHoSo?->nha_mang,
                'asn' => $duLieu['asn'] ?? $luotDo->asn,
                'ip_cong_cong' => $duLieu['ip_cong_cong'] ?? $luotDo->ip_cong_cong,
                'dong_y_chia_se' => (bool) ($duLieu['dong_y_chia_se'] ?? $luotDo->dong_y_chia_se ?? false),
                'traceroute_json' => $duLieu['traceroute'] ?? $luotDo->traceroute_json,
                'goi_cuoc_mbps' => $duLieu['goi_cuoc_mbps'] ?? $luotDo->goi_cuoc_mbps ?? $nhaHoSo?->goi_cuoc_mbps,
                'bat_dau_luc' => $duLieu['bat_dau_luc'] ?? $luotDo->bat_dau_luc ?? now(),
                'ket_thuc_luc' => $duLieu['ket_thuc_luc'] ?? null,
            ]);
            $luotDo->save();

            foreach ($mauDo as $mau) {
                $luotDo->mauDo()->create([
                    'thoi_diem' => $mau['thoi_diem'] ?? now(),
                    'ping_ms' => $mau['ping_ms'] ?? null,
                    'mat_goi' => (bool) ($mau['mat_goi'] ?? false),
                    'cuong_do_song_dbm' => $mau['cuong_do_song_dbm'] ?? null,
                    'toc_do_lien_ket_mbps' => $mau['toc_do_lien_ket_mbps'] ?? null,
                ]);
            }
            foreach ($mangHangXom as $mang) {
                $luotDo->mangHangXom()->create([
                    'ssid' => $mang['ssid'],
                    'bssid' => $mang['bssid'] ?? null,
                    'bang_tan' => $mang['bang_tan'] ?? null,
                    'kenh' => $mang['kenh'] ?? null,
                    'cuong_do_song_dbm' => $mang['cuong_do_song_dbm'] ?? null,
                ]);
            }
        });

        $this->ghiLog->ghiBuoc($luotDo->id, 'NHAN', 'ten_khu='.$luotDo->ten_khu
            .' ssid='.($luotDo->ssid ?? '-')
            .' mau_do='.count($mauDo)
            .' mang_hang_xom='.count($mangHangXom)
            .' thiet_bi_lan='.count($thietBiLan));

        try {
            if ($thietBiLan !== []) {
                foreach ($thietBiLan as $thietBi) {
                    ThietBiLAN::updateOrCreate(
                        ['dia_chi_mac' => $thietBi['dia_chi_mac']],
                        [
                            'ten' => $thietBi['ten'] ?? null,
                            'dia_chi_ip' => $thietBi['dia_chi_ip'],
                            'hang_san_xuat' => $thietBi['hang_san_xuat'] ?? null,
                            'lan_cuoi_thay_luc' => now(),
                        ],
                    );
                }
                $this->ghiLog->ghiBuoc($luotDo->id, 'LAN', 'cap_nhat '.count($thietBiLan).' thiet_bi');
            }

            $ketQua = $this->phanTichGoiY->chay($luotDo);

            // Chan doan 4 lop chay sau cham diem + goi y, dung payload goc
            // (thiet_bi_dau_cuoi, traceroute, ping_internet_ms...) lam bang chung.
            $this->quyTrinhChanDoan->chay($luotDo->fresh() ?? $luotDo, $duLieu);
        } catch (Throwable $e) {
            $this->ghiLog->ghiKetQua($luotDo->id, false, $e->getMessage());
            throw $e;
        }

        $this->ghiLog->ghiKetQua($luotDo->id, true, 'diem_on_dinh='.($ketQua['diem_on_dinh'] ?? 'null').' goi_y='.$ketQua['so_goi_y']);

        return ['luot_do' => $luotDo->fresh() ?? $luotDo, 'diem_on_dinh' => $ketQua['diem_on_dinh'], 'so_goi_y' => $ketQua['so_goi_y']];
    }

    /**
     * Ho so nha la nguon chuan: payload co object nha kem ma_nha_may thi
     * updateOrCreate theo ma_nha_may — app sua ho so thi lan gui sau cap nhat
     * lai ho so, khong tao nha trung. Khong co object nha thi tra null
     * (hanh vi cu giu nguyen).
     *
     * @param  mixed  $duLieuNha  Object nha trong payload (da qua NhanLuotDoRequest)
     */
    private function dongBoHoSoNha(mixed $duLieuNha): ?Nha
    {
        if (! is_array($duLieuNha)) {
            return null;
        }
        $maNhaMay = $duLieuNha['ma_nha_may'] ?? null;
        if (! is_string($maNhaMay) || $maNhaMay === '') {
            return null;
        }

        return Nha::updateOrCreate(
            ['ma_nha_may' => $maNhaMay],
            [
                'ten_nha' => $duLieuNha['ten_nha'] ?? '',
                'duong' => $duLieuNha['duong'] ?? null,
                'phuong' => $duLieuNha['phuong'] ?? null,
                'quan' => $duLieuNha['quan'] ?? '',
                'thanh_pho' => $duLieuNha['thanh_pho'] ?? '',
                'nha_mang' => $duLieuNha['nha_mang'] ?? null,
                'goi_cuoc_mbps' => $duLieuNha['goi_cuoc_mbps'] ?? null,
            ],
        );
    }

    /**
     * @param  list<array<string, mixed>>  $mauDo
     */
    private function trungBinhMau(array $mauDo, string $truong): ?float
    {
        $giaTri = [];
        foreach ($mauDo as $mau) {
            if (isset($mau[$truong]) && is_numeric($mau[$truong])) {
                $giaTri[] = (float) $mau[$truong];
            }
        }

        return $giaTri === [] ? null : round(array_sum($giaTri) / count($giaTri), 2);
    }

    /**
     * Jitter uoc tinh tu mau: trung binh do lech tuyet doi giua hai mau ping lien tiep.
     *
     * @param  list<array<string, mixed>>  $mauDo
     */
    private function jitterTuMau(array $mauDo): ?float
    {
        $pings = [];
        foreach ($mauDo as $mau) {
            $pings[] = isset($mau['ping_ms']) && is_numeric($mau['ping_ms']) ? (float) $mau['ping_ms'] : null;
        }
        $lech = [];
        for ($i = 1; $i < count($pings); $i++) {
            if ($pings[$i] !== null && $pings[$i - 1] !== null) {
                $lech[] = abs($pings[$i] - $pings[$i - 1]);
            }
        }

        return $lech === [] ? null : round(array_sum($lech) / count($lech), 2);
    }

    /**
     * @param  list<array<string, mixed>>  $mauDo
     */
    private function tiLeMatGoiTuMau(array $mauDo): ?float
    {
        if ($mauDo === []) {
            return null;
        }
        $mat = 0;
        foreach ($mauDo as $mau) {
            if (! empty($mau['mat_goi'])) {
                $mat++;
            }
        }

        return round($mat / count($mauDo) * 100, 2);
    }
}

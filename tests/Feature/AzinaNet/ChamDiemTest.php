<?php

namespace Tests\Feature\AzinaNet;

use App\Models\DiemThanhPhan;
use App\Models\LuotDo;
use App\Models\MauDo;
use App\Services\AzinaNet\ChamDiem\ChamDiemDNS;
use App\Services\AzinaNet\ChamDiem\ChamDiemDoDaoDongPing;
use App\Services\AzinaNet\ChamDiem\ChamDiemJitter;
use App\Services\AzinaNet\ChamDiem\ChamDiemMatGoi;
use App\Services\AzinaNet\ChamDiem\ChamDiemPhan;
use App\Services\AzinaNet\ChamDiem\ChamDiemPing;
use App\Services\AzinaNet\ChamDiem\ChamDiemSong;
use App\Services\AzinaNet\ChamDiem\ChamDiemTocDo;
use App\Services\AzinaNet\ChamDiem\KetQuaCham;
use App\Services\AzinaNet\PhanTich\PhanTichOnDinh;
use App\Services\AzinaNet\SoSanhKhuVuc;
use Illuminate\Support\Collection;
use RuntimeException;

class ChamDiemGiaDay implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'gia_day';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        return KetQuaCham::apDung($this->tenTieuChi(), $diemToiDa, 0, '');
    }
}

class ChamDiemGiaLoi implements ChamDiemPhan
{
    public function tenTieuChi(): string
    {
        return 'gia_loi';
    }

    public function cham(LuotDo $luotDo, Collection $mauDo, float $diemToiDa): array
    {
        throw new RuntimeException('loi cham gia');
    }
}

/**
 * @param  list<float|null>  $pings
 * @return Collection<int, MauDo>
 */
function aznetMauTuPing(array $pings): Collection
{
    return collect(array_map(fn (?float $ping) => new MauDo(['ping_ms' => $ping, 'mat_goi' => $ping === null, 'cuong_do_song_dbm' => -55]), $pings));
}

test('tung tieu chi cham tru dung ca chinh cua no', function (): void {
    // Ping: 200ms tru het 20 diem; 20ms khong tru
    expect((new ChamDiemPing)->cham(new LuotDo(['ping_tb_ms' => 200]), collect(), 20)['diem_dat'])->toBe(0.0)
        ->and((new ChamDiemPing)->cham(new LuotDo(['ping_tb_ms' => 20]), collect(), 20)['diem_dat'])->toBe(20.0);
    // Dao dong ping: mau 10/60 xen ke -> stddev 25 -> tru nua cua 15
    expect((new ChamDiemDoDaoDongPing)->cham(new LuotDo, aznetMauTuPing([10, 60, 10, 60]), 15)['diem_dat'])->toBe(7.5);
    // Jitter: 50ms tru het
    expect((new ChamDiemJitter)->cham(new LuotDo(['jitter_tb_ms' => 50]), collect(), 15)['diem_dat'])->toBe(0.0);
    // Mat goi: 10% tru het
    expect((new ChamDiemMatGoi)->cham(new LuotDo(['ti_le_mat_goi' => 10]), collect(), 20)['diem_dat'])->toBe(0.0);
    // Song: -85dBm bang 0; -50dBm toi da
    $songYeu = collect([new MauDo(['cuong_do_song_dbm' => -85]), new MauDo(['cuong_do_song_dbm' => -85])]);
    $songManh = collect([new MauDo(['cuong_do_song_dbm' => -50]), new MauDo(['cuong_do_song_dbm' => -50])]);
    expect((new ChamDiemSong)->cham(new LuotDo, $songYeu, 15)['diem_dat'])->toBe(0.0)
        ->and((new ChamDiemSong)->cham(new LuotDo, $songManh, 15)['diem_dat'])->toBe(15.0);
    // Toc do: rot 60% tru het
    expect((new ChamDiemTocDo)->cham(new LuotDo(['toc_do_tai_xuong_mbps' => 100, 'toc_do_tai_xuong_lai_mbps' => 40]), collect(), 10)['diem_dat'])->toBe(0.0);
    // DNS: 200ms tru het; khong co dns thi khong ap dung
    expect((new ChamDiemDNS)->cham(new LuotDo(['dns_ms' => 200]), collect(), 5)['diem_dat'])->toBe(0.0)
        ->and((new ChamDiemDNS)->cham(new LuotDo, collect(), 5)['ap_dung'])->toBeFalse();
});

test('dieu phoi cham: phien on dinh diem cao hon phien dao dong mat goi', function (): void {
    $onDinh = LuotDo::create(['ten_khu' => 'Khu A', 'ping_tb_ms' => 10, 'jitter_tb_ms' => 2, 'ti_le_mat_goi' => 0, 'cuong_do_song_dbm' => -50, 'dns_ms' => 10]);
    foreach ([10, 11, 10, 11] as $ping) {
        $onDinh->mauDo()->create(['thoi_diem' => now(), 'ping_ms' => $ping, 'mat_goi' => false, 'cuong_do_song_dbm' => -50]);
    }
    $batOn = LuotDo::create(['ten_khu' => 'Khu B', 'ping_tb_ms' => 150, 'jitter_tb_ms' => 45, 'ti_le_mat_goi' => 8, 'cuong_do_song_dbm' => -82, 'dns_ms' => 180]);
    foreach ([40, 260, 30, null] as $ping) {
        $batOn->mauDo()->create(['thoi_diem' => now(), 'ping_ms' => $ping, 'mat_goi' => $ping === null, 'cuong_do_song_dbm' => -82]);
    }
    $dichVu = app(PhanTichOnDinh::class);
    $dichVu->phanTich($onDinh);
    $dichVu->phanTich($batOn);
    expect($onDinh->fresh()->diem_on_dinh)->toBeGreaterThan($batOn->fresh()->diem_on_dinh);
});

test('them tieu chi gia vao config thi tong diem thay doi dung', function (): void {
    $luot = LuotDo::create(['ten_khu' => 'Khu C', 'ping_tb_ms' => 200]);
    app(PhanTichOnDinh::class)->phanTich($luot);
    expect($luot->fresh()->diem_on_dinh)->toBe(0.0);

    $registry = config('azinanet.cham_diem');
    $registry[] = ['class' => ChamDiemGiaDay::class, 'diem_toi_da' => 100];
    config(['azinanet.cham_diem' => $registry]);
    $luot2 = LuotDo::create(['ten_khu' => 'Khu C', 'ping_tb_ms' => 200]);
    app(PhanTichOnDinh::class)->phanTich($luot2);
    // ping 0/20 + gia_day 100/100 -> (0 + 100) / 120 * 100
    expect($luot2->fresh()->diem_on_dinh)->toBe(83.3);
});

test('tieu chi nem loi thi luot van co diem va co ghi nhan loi', function (): void {
    $registry = config('azinanet.cham_diem');
    $registry[] = ['class' => ChamDiemGiaLoi::class, 'diem_toi_da' => 10];
    config(['azinanet.cham_diem' => $registry]);
    $luot = LuotDo::create(['ten_khu' => 'Khu D', 'ping_tb_ms' => 15]);
    app(PhanTichOnDinh::class)->phanTich($luot);
    expect($luot->fresh()->diem_on_dinh)->toBe(100.0)
        ->and(DiemThanhPhan::where('luot_do_id', $luot->id)->where('ten_tieu_chi', 'gia_loi')->first()?->ly_do)->toContain('Lỗi chấm');
    $log = (string) file_get_contents(storage_path('logs/azinanet/'.$luot->id.'.log'));
    expect($log)->toContain('loi cham');
    unlink(storage_path('logs/azinanet/'.$luot->id.'.log'));
});

test('thieu dns thi tieu chi dns khong ap dung va khong keo diem chuan hoa', function (): void {
    $luot = LuotDo::create(['ten_khu' => 'Khu E', 'ping_tb_ms' => 110]);
    app(PhanTichOnDinh::class)->phanTich($luot);
    $diemCoDnsTrongRegistry = $luot->fresh()->diem_on_dinh;
    expect(DiemThanhPhan::where('luot_do_id', $luot->id)->where('ten_tieu_chi', 'dns')->first()?->ap_dung)->toBeFalse();

    config(['azinanet.cham_diem' => array_values(array_filter(
        config('azinanet.cham_diem'),
        fn (array $muc) => $muc['class'] !== ChamDiemDNS::class,
    ))]);
    $luot2 = LuotDo::create(['ten_khu' => 'Khu E', 'ping_tb_ms' => 110]);
    app(PhanTichOnDinh::class)->phanTich($luot2);
    expect($luot2->fresh()->diem_on_dinh)->toBe($diemCoDnsTrongRegistry)->toBe(50.0);
});

test('so sanh khu vuc xep hang dung thu tu', function (): void {
    LuotDo::create(['ten_khu' => 'Khu tot', 'diem_on_dinh' => 90, 'ping_tb_ms' => 10, 'ti_le_mat_goi' => 0]);
    LuotDo::create(['ten_khu' => 'Khu xau', 'diem_on_dinh' => 40, 'ping_tb_ms' => 100, 'ti_le_mat_goi' => 5]);
    LuotDo::create(['ten_khu' => 'Khu tot', 'diem_on_dinh' => 80, 'ping_tb_ms' => 12, 'ti_le_mat_goi' => 0]);
    $hang = app(SoSanhKhuVuc::class)->xepHang();
    expect($hang[0]['ten_khu'])->toBe('Khu tot')
        ->and($hang[1]['ten_khu'])->toBe('Khu xau')
        ->and($hang[0]['diem_tb'])->toBe(85.0);
});

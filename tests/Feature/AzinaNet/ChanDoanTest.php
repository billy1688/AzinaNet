<?php

namespace Tests\Feature\AzinaNet;

use App\Models\KetLuanChanDoan;
use App\Models\LuotDo;
use App\Services\AzinaNet\ChanDoan\ChanDoanPhan;
use App\Services\AzinaNet\ChanDoan\ChanDoanWifiNha;
use App\Services\AzinaNet\DoLuong\BoDoTraceroute;
use App\Services\AzinaNet\DoLuong\BoDoWifi;
use App\Services\AzinaNet\DoLuong\ChayLenhHeThong;
use App\Services\AzinaNet\PhatHienNhaMang;
use App\Services\AzinaNet\QuyTrinhChanDoan;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ChanDoanGiaLoi implements ChanDoanPhan
{
    public function danhGia(LuotDo $luot, array $duLieu): ?array
    {
        throw new RuntimeException('loi chan doan gia');
    }
}

/**
 * Tao mot LuotDo truc tiep trong DB voi cac so do dac trung cua mot ca chan doan.
 *
 * @param  array<string, mixed>  $truong
 */
function aznetLuotDoCa(array $truong = []): LuotDo
{
    return LuotDo::create(array_merge([
        'ten_khu' => 'Khu test',
        'ping_tb_ms' => 3,
        'jitter_tb_ms' => 1,
        'ti_le_mat_goi' => 0,
        'cuong_do_song_dbm' => -55,
    ], $truong));
}

test('bo do traceroute parse dung output tracepath that tren Mint', function (): void {
    $ra = <<<'TXT'
         1?: [LOCALHOST]                      pmtu 1500
         1:  192.168.0.1                                           5.009ms 
         1:  192.168.0.1                                           1.557ms 
         2:  192.168.1.1                                           2.161ms 
         4:  172.17.100.14                                        29.144ms 
        12:  no reply
             Too many hops: pmtu 1492
        TXT;

    $cacHop = (new BoDoTraceroute(new ChayLenhHeThong))->phanTichTracepath($ra);

    expect($cacHop)->toHaveCount(4)
        ->and($cacHop[0])->toBe(['hop' => 1, 'dia_chi' => '192.168.0.1', 'ms' => 3.28])
        ->and($cacHop[1]['hop'])->toBe(2)
        ->and($cacHop[1]['ms'])->toBe(2.16)
        ->and($cacHop[3])->toBe(['hop' => 12, 'dia_chi' => null, 'ms' => null]);
});

test('bo do wifi parse them truong RATE thanh toc do link', function (): void {
    $boDo = new BoDoWifi(new ChayLenhHeThong);
    $ra = "*:VangTrang:AC\\:A7\\:F1\\:45\\:86\\:D6:Infra:161:5805 MHz:270 Mbit/s:53\n"
        ." :SANHTRAN:DC\\:F8\\:B9\\:E6\\:3A\\:DA:Infra:5:2432 MHz:130 Mbit/s:35\n";

    $phanTich = $boDo->phanTichDanhSachWifi($ra);

    expect($phanTich['dang_noi'])->not->toBeNull()
        ->and($phanTich['dang_noi']['toc_do_link_mbps'])->toBe(270)
        ->and($phanTich['dang_noi']['cuong_do_song_dbm'])->toBe(-73.5)
        ->and($boDo->phanTichRate('866 Mbit/s'))->toBe(866)
        ->and($boDo->phanTichRate(''))->toBeNull();
});

test('phat hien nha mang parse org thanh asn va ten nha mang', function (): void {
    Http::fake([
        'https://ipinfo.io/*' => Http::response([
            'ip' => '203.0.113.5',
            'org' => 'AS45899 VNPT Corp',
            'city' => 'Ho Chi Minh City',
            'region' => 'Ho Chi Minh',
        ], 200),
    ]);

    $ketQua = (new PhatHienNhaMang)->tra();

    expect($ketQua)->not->toBeNull()
        ->and($ketQua['ip_cong_cong'])->toBe('203.0.113.5')
        ->and($ketQua['asn'])->toBe('AS45899')
        ->and($ketQua['nha_mang'])->toBe('VNPT Corp')
        ->and($ketQua['region'])->toBe('Ho Chi Minh');
});

test('phat hien nha mang loi thi tra null, khong nem', function (): void {
    Http::fake([
        'https://ipinfo.io/*' => Http::response([], 500),
    ]);

    expect((new PhatHienNhaMang)->tra())->toBeNull();
});

test('chan doan dung lop thiet bi dau cuoi khi song manh ma link thap', function (): void {
    $luot = aznetLuotDoCa(['bang_tan' => '5GHz', 'cuong_do_song_dbm' => -52]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, [
        'thiet_bi_dau_cuoi' => ['link_mbps' => 54, 'chuan_wifi' => '802.11n', 'ho_tro_5ghz' => true, 'dang_vpn' => false, 'tiet_kiem_pin' => false],
    ]);

    $chinh = collect($ketQua)->firstWhere('la_ket_luan_chinh', true);
    expect($chinh)->not->toBeNull()
        ->and($chinh->lop_nguyen_nhan)->toBe('thiet_bi_dau_cuoi')
        ->and($chinh->do_tin_cay)->toBe(85)
        ->and($chinh->hanh_dong)->not->toBeEmpty();
});

test('chan doan dung lop wifi nha khi song yeu va ping gateway cao', function (): void {
    $luot = aznetLuotDoCa(['cuong_do_song_dbm' => -78, 'ping_tb_ms' => 25, 'ti_le_mat_goi' => 3, 'jitter_tb_ms' => 40]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, []);

    $chinh = collect($ketQua)->firstWhere('la_ket_luan_chinh', true);
    expect($chinh)->not->toBeNull()
        ->and($chinh->lop_nguyen_nhan)->toBe('wifi_nha');
});

test('chan doan dung lop nha mang khi gateway tot ma internet te', function (): void {
    $luot = aznetLuotDoCa(['toc_do_tai_xuong_mbps' => 20, 'toc_do_tai_len_mbps' => 80]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, ['ping_internet_ms' => 120]);

    $chinh = collect($ketQua)->firstWhere('la_ket_luan_chinh', true);
    expect($chinh)->not->toBeNull()
        ->and($chinh->lop_nguyen_nhan)->toBe('nha_mang')
        ->and($chinh->do_tin_cay)->toBe(85);
});

test('chan doan nha mang doi chieu goi cuoc: xuong duoi nua goi thi tin cay cao nhat', function (): void {
    $luot = aznetLuotDoCa(['toc_do_tai_xuong_mbps' => 40, 'toc_do_tai_len_mbps' => 90, 'goi_cuoc_mbps' => 100]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, []);

    $chinh = collect($ketQua)->firstWhere('la_ket_luan_chinh', true);
    expect($chinh)->not->toBeNull()
        ->and($chinh->lop_nguyen_nhan)->toBe('nha_mang')
        ->and($chinh->do_tin_cay)->toBe(90)
        ->and($chinh->tieu_de)->toContain('40')
        ->and($chinh->tieu_de)->toContain('100');
});

test('khong co goi cuoc thi luat doi chieu goi khong chay, luat cu van chay', function (): void {
    // Xuong 40, len 90 nhung KHONG co goi cuoc va khong co ping internet:
    // luat goi cuoc khong ap, luat lech xuong/len cung khong dat (40 >= 0.4*90) -> chua ro.
    $luotKhongGoi = aznetLuotDoCa(['toc_do_tai_xuong_mbps' => 40, 'toc_do_tai_len_mbps' => 90]);
    $ketQuaKhongGoi = app(QuyTrinhChanDoan::class)->chay($luotKhongGoi, []);
    expect($ketQuaKhongGoi[0]->lop_nguyen_nhan)->toBe('chua_ro');

    // Cung so do nhung co ping internet cao: luat cu (ping internet) van ket luan nha mang.
    $luotLuatCu = aznetLuotDoCa(['toc_do_tai_xuong_mbps' => 40, 'toc_do_tai_len_mbps' => 90]);
    $ketQuaLuatCu = app(QuyTrinhChanDoan::class)->chay($luotLuatCu, ['ping_internet_ms' => 120]);
    $chinhLuatCu = collect($ketQuaLuatCu)->firstWhere('la_ket_luan_chinh', true);
    expect($chinhLuatCu)->not->toBeNull()
        ->and($chinhLuatCu->lop_nguyen_nhan)->toBe('nha_mang')
        ->and($chinhLuatCu->do_tin_cay)->toBe(85);
});

test('chan doan dung lop dns khi moi lop khac on nhung dns cham', function (): void {
    $luot = aznetLuotDoCa(['dns_ms' => 180, 'dns_ung_vien_ms' => 20]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, []);

    $chinh = collect($ketQua)->firstWhere('la_ket_luan_chinh', true);
    expect($chinh)->not->toBeNull()
        ->and($chinh->lop_nguyen_nhan)->toBe('dns_dich_vu');
});

test('chan doan ra chua ro khi khong du bang chung', function (): void {
    $luot = aznetLuotDoCa(['dns_ms' => 10]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, []);

    expect($ketQua)->toHaveCount(1)
        ->and($ketQua[0]->lop_nguyen_nhan)->toBe('chua_ro')
        ->and($ketQua[0]->la_ket_luan_chinh)->toBeTrue();
});

test('chan doan cach ly loi: mot phan nem loi, phan khac van ket luan', function (): void {
    config(['azinanet.chan_doan' => [ChanDoanGiaLoi::class, ChanDoanWifiNha::class]]);
    $luot = aznetLuotDoCa(['cuong_do_song_dbm' => -80]);

    $ketQua = app(QuyTrinhChanDoan::class)->chay($luot, []);

    $chinh = collect($ketQua)->firstWhere('la_ket_luan_chinh', true);
    expect($chinh)->not->toBeNull()
        ->and($chinh->lop_nguyen_nhan)->toBe('wifi_nha')
        ->and(KetLuanChanDoan::where('luot_do_id', $luot->id)->count())->toBe(1);
});

test('endpoint toc do LAN: thieu khoa bi 401, co khoa do duoc hai chieu', function (): void {
    config(['azinanet.api_key' => 'khoa-test-azinanet']);

    $this->get('/api/v1/speedtest/ping')->assertUnauthorized();

    $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->get('/api/v1/speedtest/ping')
        ->assertNoContent();

    $taiXuong = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->get('/api/v1/speedtest/down?bytes=1000');
    $taiXuong->assertOk();
    expect(strlen($taiXuong->streamedContent()))->toBe(1000);

    $this->call('POST', '/api/v1/speedtest/up', [], [], [], [
        'HTTP_X_API_KEY' => 'khoa-test-azinanet',
        'CONTENT_TYPE' => 'application/octet-stream',
    ], str_repeat('x', 1234))
        ->assertOk()
        ->assertExactJson(['nhan_bytes' => 1234]);
});

test('API chong trung: gui cung ma_luot_do_may hai lan chi tao mot luot', function (): void {
    config(['azinanet.api_key' => 'khoa-test-azinanet']);
    $payload = ['ten_khu' => 'Phong khach', 'ma_luot_do_may' => 'uuid-offline-0001'];

    $lanMot = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')->postJson('/api/v1/luot-do', $payload);
    $lanMot->assertCreated()->assertJsonPath('trung_lap', false);

    $lanHai = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')->postJson('/api/v1/luot-do', $payload);
    $lanHai->assertOk()
        ->assertJsonPath('trung_lap', true)
        ->assertJsonPath('id', $lanMot->json('id'));

    expect(LuotDo::count())->toBe(1)
        ->and(KetLuanChanDoan::count())->toBe(1);
});

test('API nhan them thong tin mang, thiet bi dau cuoi va traceroute', function (): void {
    config(['azinanet.api_key' => 'khoa-test-azinanet']);

    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')->postJson('/api/v1/luot-do', [
        'ten_khu' => 'Phong khach',
        'khu_vuc_hanh_chinh' => 'Quan 5, TP. Ho Chi Minh',
        'nha_mang' => 'VNPT Corp',
        'asn' => 'AS45899',
        'ip_cong_cong' => '203.0.113.5',
        'dong_y_chia_se' => true,
        'goi_cuoc_mbps' => 100,
        'thiet_bi_dau_cuoi' => ['dang_vpn' => true, 'ho_tro_5ghz' => true],
        'traceroute' => [
            ['hop' => 1, 'dia_chi' => '192.168.0.1', 'ms' => 2.5],
            ['hop' => 2, 'dia_chi' => null, 'ms' => null],
        ],
    ]);
    $response->assertCreated();

    $luot = LuotDo::query()->orderByDesc('id')->first();
    expect($luot)->not->toBeNull()
        ->and($luot->khu_vuc_hanh_chinh)->toBe('Quan 5, TP. Ho Chi Minh')
        ->and($luot->nha_mang)->toBe('VNPT Corp')
        ->and($luot->asn)->toBe('AS45899')
        ->and($luot->dong_y_chia_se)->toBeTrue()
        ->and($luot->goi_cuoc_mbps)->toBe(100)
        ->and($luot->traceroute_json)->toHaveCount(2)
        ->and($luot->ketLuanChinh)->not->toBeNull()
        ->and($luot->ketLuanChinh->lop_nguyen_nhan)->toBe('thiet_bi_dau_cuoi');
});

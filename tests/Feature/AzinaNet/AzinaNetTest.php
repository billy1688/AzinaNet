<?php

namespace Tests\Feature\AzinaNet;

use App\Models\GoiYToiUu;
use App\Models\LuotDo;
use App\Models\MangHangXom;
use App\Models\MauDo;
use App\Models\ThietBiLAN;
use App\Models\User;
use App\Services\AzinaNet\PhanTich\PhanTichPhan;
use RuntimeException;

class PhanTichGiaLoi implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        throw new RuntimeException('loi phan tich gia');
    }
}

class PhanTichGiaThem implements PhanTichPhan
{
    public function tagLog(): string
    {
        return 'PHAN-TICH';
    }

    public function phanTich(LuotDo $luotDo): array
    {
        return ['diem_thanh_phan' => [], 'goi_y' => [[
            'loai' => 'gia_them',
            'muc_do' => 'thong_tin',
            'noi_dung' => 'Goi y tu phan tich gia them qua config',
        ]]];
    }
}

/**
 * @return array<string, mixed>
 */
function aznetPayloadDayDu(): array
{
    $mau = [];
    for ($i = 0; $i < 10; $i++) {
        $mau[] = [
            'thoi_diem' => now()->addSeconds($i * 2)->toIso8601String(),
            'ping_ms' => 12,
            'mat_goi' => false,
            'cuong_do_song_dbm' => -78,
            'toc_do_lien_ket_mbps' => 72,
        ];
    }

    return [
        'ten_khu' => 'Phong khach',
        'ten_thiet_bi' => 'OPPO Reno6',
        'ssid' => 'VangTrang',
        'bssid' => 'aa:bb:cc:dd:ee:ff',
        'bang_tan' => '2.4GHz',
        'kenh' => 5,
        'cuong_do_song_dbm' => -78,
        'toc_do_tai_xuong_mbps' => 80,
        'toc_do_tai_len_mbps' => 40,
        'toc_do_tai_xuong_lai_mbps' => 78,
        'ping_tb_ms' => 12,
        'jitter_tb_ms' => 3,
        'ti_le_mat_goi' => 0,
        'dns_ms' => 15,
        'bat_dau_luc' => now()->subSeconds(20)->toIso8601String(),
        'ket_thuc_luc' => now()->toIso8601String(),
        'mau_do' => $mau,
        'mang_hang_xom' => [
            ['ssid' => 'SANHTRAN', 'bssid' => '11:22:33:44:55:66', 'bang_tan' => '2.4GHz', 'kenh' => 5, 'cuong_do_song_dbm' => -60],
        ],
        'thiet_bi_lan' => [
            ['ten' => 'Router', 'dia_chi_ip' => '192.168.0.1', 'dia_chi_mac' => '00:11:22:33:44:55', 'hang_san_xuat' => 'TP-Link'],
        ],
    ];
}

beforeEach(function (): void {
    config(['azinanet.api_key' => 'khoa-test-azinanet']);
});

test('api thieu hoac sai khoa bi 401', function (): void {
    $this->postJson('/api/v1/luot-do', aznetPayloadDayDu())->assertUnauthorized();
    $this->withHeader('X-Api-Key', 'sai-khoa')->postJson('/api/v1/luot-do', aznetPayloadDayDu())->assertUnauthorized();
    $this->getJson('/api/v1/ping-health')->assertOk()->assertJson(['ok' => true]);
});

test('api nhan payload hop le tao du du lieu, co diem va goi y song yeu', function (): void {
    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadDayDu())
        ->assertCreated()
        ->assertJsonStructure(['id', 'diem_on_dinh', 'so_goi_y']);

    $id = $response->json('id');
    expect(LuotDo::count())->toBe(1)
        ->and(MauDo::count())->toBe(10)
        ->and(MangHangXom::count())->toBe(1)
        ->and(ThietBiLAN::count())->toBe(1)
        ->and($response->json('diem_on_dinh'))->not->toBeNull()
        ->and(GoiYToiUu::where('luot_do_id', $id)->where('loai', 'song_yeu')->exists())->toBeTrue()
        ->and(GoiYToiUu::where('luot_do_id', $id)->where('loai', 'kenh_nghen')->exists())->toBeTrue();
});

test('payload chi co mau_do van nhan va van tinh diem', function (): void {
    $mau = [];
    for ($i = 0; $i < 5; $i++) {
        $mau[] = ['thoi_diem' => now()->addSeconds($i)->toIso8601String(), 'ping_ms' => 15, 'mat_goi' => false, 'cuong_do_song_dbm' => -55];
    }
    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', ['ten_khu' => 'Phong ngu', 'mau_do' => $mau])
        ->assertCreated();
    expect($response->json('diem_on_dinh'))->not->toBeNull()
        ->and(MauDo::count())->toBe(5);
});

test('phan tich loi bi cach ly, cac goi y khac van co', function (): void {
    $registry = config('azinanet.phan_tich');
    array_unshift($registry, PhanTichGiaLoi::class);
    config(['azinanet.phan_tich' => $registry]);

    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadDayDu())
        ->assertCreated();
    expect(GoiYToiUu::where('luot_do_id', $response->json('id'))->where('loai', 'song_yeu')->exists())->toBeTrue();
});

test('them phan tich gia vao config thi goi y cua no xuat hien', function (): void {
    $registry = config('azinanet.phan_tich');
    $registry[] = PhanTichGiaThem::class;
    config(['azinanet.phan_tich' => $registry]);

    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadDayDu())
        ->assertCreated();
    expect(GoiYToiUu::where('luot_do_id', $response->json('id'))->where('loai', 'gia_them')->exists())->toBeTrue();
});

test('luot hop le co file log dung chuan', function (): void {
    foreach (glob(storage_path('logs/azinanet/*.log')) ?: [] as $fileCu) {
        unlink($fileCu);
    }
    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadDayDu())
        ->assertCreated();
    $file = storage_path('logs/azinanet/'.$response->json('id').'.log');
    expect(is_file($file))->toBeTrue();
    $dong = array_values(array_filter(array_map('trim', explode("\n", (string) file_get_contents($file))), fn (string $d) => $d !== ''));
    expect(end($dong))->toStartWith('RESULT: SUCCESS');
    foreach (array_slice($dong, 0, -1) as $d) {
        expect($d)->toMatch('/^\[[A-Z-]+\] /');
    }
    unlink($file);
});

test('payload sai validation ghi RESULT FAIL vao log nhan loi', function (): void {
    $file = storage_path('logs/azinanet/nhan-loi.log');
    if (is_file($file)) {
        unlink($file);
    }
    $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', ['ssid' => 'VangTrang'])
        ->assertUnprocessable();
    expect(is_file($file))->toBeTrue()
        ->and((string) file_get_contents($file))->toContain('RESULT: FAIL');
    unlink($file);
});

test('trang web azinanet can dang nhap va mo 200 khi da dang nhap', function (): void {
    $this->get('/azinanet')->assertRedirect('/login');
    $user = User::factory()->create();
    $this->actingAs($user)->get('/azinanet')->assertOk();
    $this->actingAs($user)->get('/azinanet/luot-do')->assertOk();
    $this->actingAs($user)->get('/azinanet/thiet-bi')->assertOk();
});

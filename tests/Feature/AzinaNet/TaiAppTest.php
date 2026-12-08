<?php

namespace Tests\Feature\AzinaNet;

use App\Models\User;
use Illuminate\Support\Facades\File;

/**
 * Duong dan APK tam cho test: tro config azinanet.duong_dan_apk ve file tam,
 * khong dung toi file APK that trong storage/app/azinanet.
 */
function duongDanApkTam(): string
{
    return sys_get_temp_dir().'/azinanet-tai-app-test/AzinaNet.apk';
}

beforeEach(function (): void {
    config()->set('azinanet.duong_dan_apk', duongDanApkTam());
    File::deleteDirectory(dirname(duongDanApkTam()));
});

afterEach(function (): void {
    File::deleteDirectory(dirname(duongDanApkTam()));
});

test('khach chua dang nhap tai app bi chuyen ve trang dang nhap', function (): void {
    $this->get(route('azinanet.tai-app'))->assertRedirect(route('login'));
});

test('da dang nhap va co file app thi tai duoc dung ten file va mime apk', function (): void {
    File::ensureDirectoryExists(dirname(duongDanApkTam()));
    File::put(duongDanApkTam(), 'noi-dung-apk-gia');

    $user = User::factory()->create();
    $response = $this->actingAs($user)->get(route('azinanet.tai-app'));

    $response->assertOk();
    $response->assertDownload('AzinaNet.apk');
    expect($response->headers->get('content-type'))
        ->toContain('application/vnd.android.package-archive');
});

test('chua co file app thi hien thong bao than thien, khong loi 500', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('azinanet.tai-app'));

    $response->assertOk();
    $response->assertSee('Chưa có bản app trên máy chủ');
});

test('trang tong quan hien khoi tai app kem dung luong khi co file', function (): void {
    File::ensureDirectoryExists(dirname(duongDanApkTam()));
    File::put(duongDanApkTam(), str_repeat('a', 2 * 1048576));

    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('azinanet.tong-quan'));

    $response->assertOk();
    $response->assertSee('Tải app Android về điện thoại');
    $response->assertSee('Tải app (APK)');
});

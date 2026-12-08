<?php

namespace Tests\Feature\AzinaNet;

use App\Models\LuotDo;
use App\Models\Nha;
use App\Models\User;

/**
 * @return array<string, mixed>
 */
function aznetPayloadCoNha(array $nha = []): array
{
    return [
        'ten_khu' => 'Nha toi - Phong khach',
        'ten_thiet_bi' => 'OPPO Reno6',
        'ssid' => 'VangTrang',
        'ping_tb_ms' => 10,
        'nha' => array_merge([
            'ma_nha_may' => 'uuid-nha-0001',
            'ten_nha' => 'Nha toi',
            'duong' => '123 Duong ABC',
            'phuong' => 'Phuong 1',
            'quan' => 'Quan 5',
            'thanh_pho' => 'TP. Ho Chi Minh',
            'nha_mang' => 'VNPT',
            'goi_cuoc_mbps' => 300,
        ], $nha),
    ];
}

beforeEach(function (): void {
    config(['azinanet.api_key' => 'khoa-test-azinanet']);
});

test('api nhan luot co object nha thi tao ho so nha va gan nha_id, truong luot lay tu ho so', function (): void {
    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadCoNha())
        ->assertCreated();

    $nha = Nha::query()->where('ma_nha_may', 'uuid-nha-0001')->first();
    expect($nha)->not->toBeNull()
        ->and($nha->ten_nha)->toBe('Nha toi')
        ->and($nha->quan)->toBe('Quan 5');

    $luot = LuotDo::query()->find($response->json('id'));
    expect($luot->nha_id)->toBe($nha->id)
        // Payload luot khong co nha_mang/goi_cuoc/khu_vuc rieng -> lay tu ho so nha (nguon chuan)
        ->and($luot->nha_mang)->toBe('VNPT')
        ->and($luot->goi_cuoc_mbps)->toBe(300)
        ->and($luot->khu_vuc_hanh_chinh)->toBe('Phuong 1, Quan 5, TP. Ho Chi Minh');
});

test('gui lai cung ma_nha_may voi thong tin sua thi cap nhat ho so, khong tao nha trung', function (): void {
    $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadCoNha())
        ->assertCreated();

    $payloadSua = aznetPayloadCoNha(['ten_nha' => 'Nha toi (sua)', 'nha_mang' => 'Viettel', 'goi_cuoc_mbps' => 500]);
    $payloadSua['ten_khu'] = 'Nha toi (sua) - Phong ngu';
    $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', $payloadSua)
        ->assertCreated();

    expect(Nha::query()->count())->toBe(1);
    $nha = Nha::query()->first();
    expect($nha->ten_nha)->toBe('Nha toi (sua)')
        ->and($nha->nha_mang)->toBe('Viettel')
        ->and($nha->goi_cuoc_mbps)->toBe(500)
        ->and($nha->luotDo()->count())->toBe(2);
});

test('luot khong co object nha van nhan 201 nhu cu va khong gan nha', function (): void {
    $response = $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', ['ten_khu' => 'Phong khach', 'ping_tb_ms' => 9])
        ->assertCreated();

    $luot = LuotDo::query()->find($response->json('id'));
    expect($luot->nha_id)->toBeNull();
    expect(Nha::query()->count())->toBe(0);
});

test('trang nha hien danh sach kem so luot va trang chi tiet nha hien cac luot', function (): void {
    $this->withHeader('X-Api-Key', 'khoa-test-azinanet')
        ->postJson('/api/v1/luot-do', aznetPayloadCoNha())
        ->assertCreated();
    $nha = Nha::query()->firstOrFail();

    $user = User::factory()->create();
    $this->actingAs($user)->get(route('azinanet.nha.index'))
        ->assertOk()
        ->assertSee('Nha toi')
        ->assertSee('Quan 5');

    $this->actingAs($user)->get(route('azinanet.nha.show', $nha))
        ->assertOk()
        ->assertSee('Nha toi - Phong khach');
});

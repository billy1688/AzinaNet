<?php

namespace Tests\Feature\AzinaNet;

use App\Models\LuotDo;
use App\Models\MauDo;
use App\Models\User;
use App\Services\AzinaNet\DoLuong\BoDoDNS;
use App\Services\AzinaNet\DoLuong\BoDoPing;
use App\Services\AzinaNet\DoLuong\BoDoWifi;
use App\Services\AzinaNet\DoLuong\BoQuetThietBiLAN;
use App\Services\AzinaNet\DoLuong\ChayLenhHeThong;
use App\Services\AzinaNet\DoLuong\CongDoLuong;
use App\Services\AzinaNet\DoLuong\DanhSachBoDo;
use App\Services\AzinaNet\QuyTrinhDoWeb;
use RuntimeException;

/**
 * Ban gia cua ChayLenhHeThong: tra output mau theo moc tim trong dong lenh,
 * dung output dung dinh dang that cua ping / nmcli / dig / ip neigh tren Mint.
 */
class ChayLenhGia extends ChayLenhHeThong
{
    /**
     * @param  list<array{0: string, 1: string}>  $quyTac  Cap [moc tim, output] theo thu tu uu tien
     */
    public function __construct(private array $quyTac) {}

    public function chay(array $lenh, int $timeoutGiay = 120): array
    {
        $dongLenh = implode(' ', $lenh);
        foreach ($this->quyTac as [$moc, $ra]) {
            if (str_contains($dongLenh, $moc)) {
                return ['ma' => 0, 'ra' => $ra];
            }
        }

        return ['ma' => 0, 'ra' => ''];
    }

    public function chayShell(string $lenh, int $timeoutGiay = 120): array
    {
        return ['ma' => 0, 'ra' => ''];
    }
}

class BoDoGiaTot implements CongDoLuong
{
    public function tenPhan(): string
    {
        return 'gia_tot';
    }

    public function do(array $boiCanh): array
    {
        $mau = [];
        for ($i = 0; $i < 5; $i++) {
            $mau[] = [
                'thoi_diem' => now()->addSeconds($i)->format('Y-m-d H:i:s'),
                'ping_ms' => 10,
                'mat_goi' => false,
                'cuong_do_song_dbm' => -55,
                'toc_do_lien_ket_mbps' => null,
            ];
        }

        return ['dns_ms' => 42.0, 'mau_do' => $mau];
    }
}

class BoDoGiaLoi implements CongDoLuong
{
    public function tenPhan(): string
    {
        return 'gia_loi';
    }

    public function do(array $boiCanh): array
    {
        throw new RuntimeException('loi bo do gia');
    }
}

function chayLenhGiaMau(): ChayLenhGia
{
    $pingGateway = <<<'TXT'
        PING 192.168.0.1 (192.168.0.1) 56(84) bytes of data.
        64 bytes from 192.168.0.1: icmp_seq=1 ttl=64 time=3.97 ms
        no answer yet for icmp_seq=2
        64 bytes from 192.168.0.1: icmp_seq=3 ttl=64 time=2.55 ms

        --- 192.168.0.1 ping statistics ---
        3 packets transmitted, 2 received, 33.3333% packet loss, time 2003ms
        rtt min/avg/max/mdev = 2.548/3.260/3.967/0.709 ms
        TXT;
    $pingInternet = <<<'TXT'
        --- 1.1.1.1 ping statistics ---
        5 packets transmitted, 5 received, 0% packet loss, time 4005ms
        rtt min/avg/max/mdev = 33.970/36.773/40.530/2.761 ms
        TXT;
    $wifiList = <<<'TXT'
        *:VangTrang:AC\:A7\:F1\:45\:86\:D6:Infra:161:5805 MHz:52
         :SANHTRAN:DC\:F8\:B9\:E6\:3A\:DA:Infra:5:2432 MHz:35
         :Cho Con:20\:BE\:B4\:73\:82\:61:Infra:4:2427 MHz:37
        TXT;

    return new ChayLenhGia([
        ['ping -c 5 1.1.1.1', $pingInternet],
        ['ping', $pingGateway],
        ['dev wifi list', $wifiList],
        ['dev show', "IP4.DNS[1]:                             192.168.0.1\n"],
        ['dig @', ";; Query time: 30 msec\n"],
        ['neigh', "192.168.0.1 lladdr ac:a7:f1:45:86:d8 REACHABLE\n192.168.0.99 FAILED\n192.168.0.50 lladdr 11:22:33:44:55:66 STALE\n"],
    ]);
}

test('bo do ping parse dung dinh dang that, seq thieu la mat goi', function (): void {
    app()->instance(ChayLenhHeThong::class, chayLenhGiaMau());

    $ketQua = app(BoDoPing::class)->do(['thoi_luong_giay' => 3, 'gateway' => '192.168.0.1', 'interface' => 'wlp3s0']);

    expect($ketQua['mau_do'])->toHaveCount(3)
        ->and($ketQua['mau_do'][0]['ping_ms'])->toBe(3.97)
        ->and($ketQua['mau_do'][1]['mat_goi'])->toBeTrue()
        ->and($ketQua['mau_do'][1]['ping_ms'])->toBeNull()
        ->and($ketQua['mau_do'][2]['ping_ms'])->toBe(2.55)
        ->and($ketQua['ping_internet_ms'])->toBe(36.773);
});

test('bo do wifi parse dung dinh dang nmcli that', function (): void {
    $boDo = new BoDoWifi(chayLenhGiaMau());
    $ra = "*:VangTrang:AC\\:A7\\:F1\\:45\\:86\\:D6:Infra:161:5805 MHz:52\n"
        ." :SANHTRAN:DC\\:F8\\:B9\\:E6\\:3A\\:DA:Infra:5:2432 MHz:35\n"
        ." :Cho Con:20\\:BE\\:B4\\:73\\:82\\:61:Infra:4:2427 MHz:37\n";

    $phanTich = $boDo->phanTichDanhSachWifi($ra);

    expect($phanTich['dang_noi'])->not->toBeNull()
        ->and($phanTich['dang_noi']['ssid'])->toBe('VangTrang')
        ->and($phanTich['dang_noi']['bssid'])->toBe('AC:A7:F1:45:86:D6')
        ->and($phanTich['dang_noi']['kenh'])->toBe(161)
        ->and($phanTich['dang_noi']['bang_tan'])->toBe('5GHz')
        ->and($phanTich['dang_noi']['cuong_do_song_dbm'])->toBe(-74.0)
        ->and($phanTich['hang_xom'])->toHaveCount(2)
        ->and($phanTich['hang_xom'][0]['ssid'])->toBe('SANHTRAN');
});

test('bo do dns parse dig va resolver, do ra so trung binh', function (): void {
    app()->instance(ChayLenhHeThong::class, chayLenhGiaMau());
    $boDo = app(BoDoDNS::class);

    expect($boDo->phanTichDig(";; Query time: 30 msec\n"))->toBe(30.0)
        ->and($boDo->phanTichResolver("IP4.DNS[1]:   192.168.0.1\n"))->toBe('192.168.0.1');

    $ketQua = $boDo->do(['thoi_luong_giay' => 30, 'gateway' => '192.168.0.1', 'interface' => 'wlp3s0']);

    expect($ketQua['dns_ms'])->toBe(30.0)
        ->and($ketQua['dns_ung_vien_ms'])->toBe(30.0);
});

test('bo quet lan parse ip neigh, bo entry FAILED', function (): void {
    $boDo = new BoQuetThietBiLAN(chayLenhGiaMau());

    $thietBi = $boDo->phanTichNeigh("192.168.0.1 lladdr ac:a7:f1:45:86:d8 REACHABLE\n192.168.0.99 FAILED\n192.168.0.50 lladdr 11:22:33:44:55:66 STALE\n");

    expect($thietBi)->toHaveCount(2)
        ->and($thietBi[0]['dia_chi_ip'])->toBe('192.168.0.1')
        ->and($thietBi[0]['dia_chi_mac'])->toBe('ac:a7:f1:45:86:d8');
});

test('registry bo do: them bo do gia vao config thi phan cua no duoc gom, bo do loi bi cach ly', function (): void {
    config(['azinanet.bo_do' => [BoDoGiaTot::class, BoDoGiaLoi::class]]);

    expect(app(DanhSachBoDo::class)->tatCa())->toHaveCount(2);

    $luotDo = LuotDo::create([
        'ten_khu' => 'Tại máy Mint',
        'ten_thiet_bi' => 'Máy chủ Mint',
        'nguon_do' => 'web',
        'trang_thai' => 'dang_do',
        'bat_dau_luc' => now(),
    ]);

    $ketQua = app(QuyTrinhDoWeb::class)->thucHien($luotDo, 30);

    expect($ketQua->trang_thai)->toBe('hoan_thanh')
        ->and($ketQua->dns_ms)->toBe(42.0)
        ->and($ketQua->diem_on_dinh)->not->toBeNull()
        ->and(MauDo::where('luot_do_id', $luotDo->id)->count())->toBe(5);
});

test('luong web: post do tao luot nguon web, thuc hien xong co diem', function (): void {
    config(['azinanet.bo_do' => [BoDoGiaTot::class]]);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('azinanet.do-web.store'), [
        'ten_khu' => 'Tại máy Mint',
        'thoi_luong' => 30,
    ]);

    $luotDo = LuotDo::query()->orderByDesc('id')->first();
    expect($luotDo)->not->toBeNull()
        ->and($luotDo->nguon_do)->toBe('web')
        ->and($luotDo->trang_thai)->toBe('dang_do');
    $response->assertRedirect(route('azinanet.luot-do.show', $luotDo));

    $ketQua = app(QuyTrinhDoWeb::class)->thucHien($luotDo, 30);

    expect($ketQua->trang_thai)->toBe('hoan_thanh')
        ->and($ketQua->diem_on_dinh)->not->toBeNull();
});

<?php

use App\Services\AzinaNet\ChamDiem\ChamDiemDNS;
use App\Services\AzinaNet\ChamDiem\ChamDiemDoDaoDongPing;
use App\Services\AzinaNet\ChamDiem\ChamDiemJitter;
use App\Services\AzinaNet\ChamDiem\ChamDiemMatGoi;
use App\Services\AzinaNet\ChamDiem\ChamDiemPing;
use App\Services\AzinaNet\ChamDiem\ChamDiemSong;
use App\Services\AzinaNet\ChamDiem\ChamDiemTocDo;
use App\Services\AzinaNet\ChanDoan\ChanDoanDNS;
use App\Services\AzinaNet\ChanDoan\ChanDoanNhaMang;
use App\Services\AzinaNet\ChanDoan\ChanDoanThietBiDauCuoi;
use App\Services\AzinaNet\ChanDoan\ChanDoanWifiNha;
use App\Services\AzinaNet\DoLuong\BoDoDNS;
use App\Services\AzinaNet\DoLuong\BoDoPing;
use App\Services\AzinaNet\DoLuong\BoDoTocDo;
use App\Services\AzinaNet\DoLuong\BoDoTraceroute;
use App\Services\AzinaNet\DoLuong\BoDoWifi;
use App\Services\AzinaNet\DoLuong\BoQuetThietBiLAN;
use App\Services\AzinaNet\PhanTich\PhanTichBangTan;
use App\Services\AzinaNet\PhanTich\PhanTichDNS;
use App\Services\AzinaNet\PhanTich\PhanTichJitter;
use App\Services\AzinaNet\PhanTich\PhanTichKenhNghen;
use App\Services\AzinaNet\PhanTich\PhanTichMatGoi;
use App\Services\AzinaNet\PhanTich\PhanTichOnDinh;
use App\Services\AzinaNet\PhanTich\PhanTichSongYeu;

return [
    // Khoa API cho app dien thoai gui du lieu do (header X-Api-Key).
    'api_key' => env('AZINANET_API_KEY'),

    // Duong dan file APK cho tai tren web (cap nhat bang ./cap-nhat-apk.sh, khong commit file APK).
    'duong_dan_apk' => env('AZINANET_APK_PATH', storage_path('app/azinanet/AzinaNet.apk')),

    /*
     * Registry phan tich: moi phan la 1 class cai interface PhanTichPhan.
     * Them/bot mot khia canh phan tich = them/bot 1 dong o day + class moi,
     * khong sua class dieu phoi PhanTichGoiY.
     */
    'phan_tich' => [
        PhanTichOnDinh::class,
        PhanTichSongYeu::class,
        PhanTichKenhNghen::class,
        PhanTichJitter::class,
        PhanTichMatGoi::class,
        PhanTichDNS::class,
        PhanTichBangTan::class,
    ],

    /*
     * Registry cham diem on dinh: moi tieu chi la 1 class cai interface
     * ChamDiemPhan kem diem toi da cua no. Tong diem toi da cua cac tieu chi
     * AP DUNG duoc chuan hoa ve thang 100 (tieu chi khong ap dung bi loai
     * khoi mau so). Them/bot tieu chi = them/bot 1 dong o day + class moi.
     */
    'cham_diem' => [
        ['class' => ChamDiemPing::class, 'diem_toi_da' => 20],
        ['class' => ChamDiemDoDaoDongPing::class, 'diem_toi_da' => 15],
        ['class' => ChamDiemJitter::class, 'diem_toi_da' => 15],
        ['class' => ChamDiemMatGoi::class, 'diem_toi_da' => 20],
        ['class' => ChamDiemSong::class, 'diem_toi_da' => 15],
        ['class' => ChamDiemTocDo::class, 'diem_toi_da' => 10],
        ['class' => ChamDiemDNS::class, 'diem_toi_da' => 5],
    ],

    /*
     * Registry bo do (do tren web, may chu tu do): moi bo do la 1 class cai
     * interface CongDoLuong, chi do dung mot phan. Thu tu chay cua phien:
     * wifi -> ping -> traceroute -> dns -> toc do -> quet LAN.
     * Them/bot bo do = them/bot 1 dong o day + class moi,
     * khong sua class dieu phoi QuyTrinhDoWeb.
     */
    'bo_do' => [
        BoDoWifi::class,
        BoDoPing::class,
        BoDoTraceroute::class,
        BoDoDNS::class,
        BoDoTocDo::class,
        BoQuetThietBiLAN::class,
    ],

    /*
     * Registry chan doan 4 lop: moi lop nguyen nhan la 1 class cai interface
     * ChanDoanPhan (thiet bi dau cuoi / wifi trong nha / nha mang / dns-dich vu).
     * QuyTrinhChanDoan chi dieu phoi: chay tat ca, chon do tin cay cao nhat
     * lam ket luan chinh. Them/bot lop = them/bot 1 dong o day + class moi.
     */
    'chan_doan' => [
        ChanDoanThietBiDauCuoi::class,
        ChanDoanWifiNha::class,
        ChanDoanNhaMang::class,
        ChanDoanDNS::class,
    ],

    // Boi canh do tren web: gateway va card mang cua may chu Mint.
    'do_web' => [
        'gateway' => env('AZINANET_GATEWAY', '192.168.0.1'),
        'interface' => env('AZINANET_INTERFACE', 'wlp3s0'),
    ],
];

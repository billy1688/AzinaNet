<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Models\GoiYToiUu;
use App\Models\LuotDo;
use App\Services\AzinaNet\SoSanhKhuVuc;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Trang tong quan AzinaNet: xep hang khu vuc + luot do gan nhat + goi y moi nhat.
 */
class TongQuanController extends Controller
{
    /**
     * Thong tin ban app Android dang co tren may chu (de hien khoi tai app).
     *
     * @return array{co_ban: bool, dung_luong_mb: float|null, cap_nhat_luc: string|null}
     */
    private function thongTinBanApp(): array
    {
        $duongDan = (string) config('azinanet.duong_dan_apk');

        if (! is_file($duongDan)) {
            return ['co_ban' => false, 'dung_luong_mb' => null, 'cap_nhat_luc' => null];
        }

        return [
            'co_ban' => true,
            'dung_luong_mb' => round(filesize($duongDan) / 1048576, 1),
            'cap_nhat_luc' => Carbon::createFromTimestamp((int) filemtime($duongDan))->setTimezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y'),
        ];
    }

    public function index(SoSanhKhuVuc $soSanhKhuVuc): View
    {
        return view('azinanet.tong-quan', [
            'xepHangKhu' => $soSanhKhuVuc->xepHang(),
            'luotDoGanNhat' => LuotDo::query()->with('ketLuanChinh')->orderByDesc('id')->limit(10)->get(),
            'goiYMoiNhat' => GoiYToiUu::query()->orderByDesc('id')->limit(10)->get(),
            'banApp' => $this->thongTinBanApp(),
        ]);
    }
}

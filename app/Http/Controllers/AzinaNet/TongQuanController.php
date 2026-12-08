<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Models\GoiYToiUu;
use App\Models\LuotDo;
use App\Services\AzinaNet\SoSanhKhuVuc;
use Illuminate\View\View;

/**
 * Trang tong quan AzinaNet: xep hang khu vuc + luot do gan nhat + goi y moi nhat.
 */
class TongQuanController extends Controller
{
    public function index(SoSanhKhuVuc $soSanhKhuVuc): View
    {
        return view('azinanet.tong-quan', [
            'xepHangKhu' => $soSanhKhuVuc->xepHang(),
            'luotDoGanNhat' => LuotDo::query()->with('ketLuanChinh')->orderByDesc('id')->limit(10)->get(),
            'goiYMoiNhat' => GoiYToiUu::query()->orderByDesc('id')->limit(10)->get(),
        ]);
    }
}

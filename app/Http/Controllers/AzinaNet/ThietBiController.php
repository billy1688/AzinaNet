<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Models\ThietBiLAN;
use Illuminate\View\View;

/**
 * Danh sach thiet bi LAN da thay qua cac luot quet tu dien thoai.
 */
class ThietBiController extends Controller
{
    public function index(): View
    {
        return view('azinanet.thiet-bi.index', [
            'thietBi' => ThietBiLAN::query()->orderByDesc('lan_cuoi_thay_luc')->paginate(20),
        ]);
    }
}

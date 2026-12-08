<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Services\AzinaNet\QuyTrinhDoWeb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Khoi dong mot luot do ngay tren web: tao luot (trang thai dang_do) qua
 * QuyTrinhDoWeb roi chuyen ve trang chi tiet luot de theo doi ket qua.
 */
class DoWebController extends Controller
{
    public function store(Request $request, QuyTrinhDoWeb $quyTrinh): RedirectResponse
    {
        $duLieu = $request->validate([
            'ten_khu' => ['required', 'string', 'max:255'],
            'thoi_luong' => ['required', 'integer', 'in:30,60'],
            'khu_vuc_hanh_chinh' => ['nullable', 'string', 'max:255'],
        ]);

        $luotDo = $quyTrinh->batDau($duLieu['ten_khu'], (int) $duLieu['thoi_luong'], $duLieu['khu_vuc_hanh_chinh'] ?? null);

        return redirect()->route('azinanet.luot-do.show', $luotDo);
    }
}

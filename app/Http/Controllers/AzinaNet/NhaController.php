<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Models\Nha;
use Illuminate\View\View;

/**
 * Danh sach ho so nha/modem va cac luot do cua tung nha.
 * Ho so nha do app dien thoai gui kem luot do (updateOrCreate theo ma_nha_may),
 * web chi doc de xem + tong hop, khong tu tao du lieu nghiep vu.
 */
class NhaController extends Controller
{
    public function index(): View
    {
        return view('azinanet.nha.index', [
            'danhSachNha' => Nha::query()->withCount('luotDo')->orderBy('ten_nha')->paginate(20),
        ]);
    }

    public function show(Nha $nha): View
    {
        return view('azinanet.nha.show', [
            'nha' => $nha,
            'luotDo' => $nha->luotDo()->with('ketLuanChinh')->orderByDesc('id')->paginate(20),
        ]);
    }
}

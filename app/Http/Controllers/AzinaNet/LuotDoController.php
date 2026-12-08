<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Models\LuotDo;
use App\Services\AzinaNet\GhiLogLuotDo;
use Illuminate\View\View;

/**
 * Lich su luot do va chi tiet mot luot (thong so + mau do + hang xom + goi y
 * + chi tiet cham diem + log cua luot doc qua GhiLogLuotDo).
 */
class LuotDoController extends Controller
{
    public function index(): View
    {
        return view('azinanet.luot-do.index', [
            'luotDo' => LuotDo::query()->with('ketLuanChinh')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function show(LuotDo $luotDo, GhiLogLuotDo $ghiLog): View
    {
        $luotDo->load([
            'nha',
            'mauDo' => fn ($query) => $query->orderBy('thoi_diem'),
            'mangHangXom',
            'goiYToiUu',
            'diemThanhPhan',
            'ketLuanChanDoan' => fn ($query) => $query->orderByDesc('la_ket_luan_chinh')->orderByDesc('do_tin_cay'),
        ]);

        return view('azinanet.luot-do.show', [
            'luotDo' => $luotDo,
            'logLuotDo' => $ghiLog->doc($luotDo->id),
        ]);
    }
}

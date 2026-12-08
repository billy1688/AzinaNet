<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use App\Http\Requests\AzinaNet\NhanLuotDoRequest;
use App\Services\AzinaNet\QuyTrinhNhanLuotDo;
use Illuminate\Http\JsonResponse;

/**
 * API cho app dien thoai: kiem tra ket noi + nhan luot do.
 * Toan bo xu ly nghiep vu nam o QuyTrinhNhanLuotDo, controller chi nhan va tra.
 */
class LuotDoApiController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json(['ok' => true]);
    }

    public function store(NhanLuotDoRequest $request, QuyTrinhNhanLuotDo $quyTrinh): JsonResponse
    {
        $ketQua = $quyTrinh->nhan($request->validated());
        $trungLap = $ketQua['trung_lap'];

        return response()->json([
            'id' => $ketQua['luot_do']->id,
            'diem_on_dinh' => $ketQua['diem_on_dinh'],
            'so_goi_y' => $ketQua['so_goi_y'],
            'trung_lap' => $trungLap,
        ], $trungLap ? 200 : 201);
    }
}

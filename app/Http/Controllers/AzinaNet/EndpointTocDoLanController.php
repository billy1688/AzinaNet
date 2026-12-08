<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Endpoint do toc do ngay trong mang LAN, may chu Mint tu host:
 * app dien thoai (GD2) do toc do dien thoai <-> may chu de tach rieng
 * doan duong trong nha khoi doan Internet.
 * Ca ba route deu qua middleware khoa API (azinanet.api-key), khong ghi DB.
 */
class EndpointTocDoLanController extends Controller
{
    /** Dich vu con song: tra 204 rong de app do thoi gian phan hoi. */
    public function ping(): Response
    {
        return response()->noContent();
    }

    /** Tai xuong: stream dung so byte yeu cau (kep toi da 50MB). */
    public function down(Request $request): StreamedResponse
    {
        $soByte = (int) $request->query('bytes', '1000000');
        $soByte = max(0, min($soByte, 50_000_000));

        return response()->stream(function () use ($soByte): void {
            $khoi = str_repeat("\0", 65_536);
            $conLai = $soByte;
            while ($conLai > 0) {
                $n = min(65_536, $conLai);
                echo $n === 65_536 ? $khoi : substr($khoi, 0, $n);
                $conLai -= $n;
            }
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Length' => (string) $soByte,
        ]);
    }

    /** Tai len: nhan du lieu roi bo, tra ve so byte da nhan. */
    public function up(Request $request): JsonResponse
    {
        return response()->json(['nhan_bytes' => strlen($request->getContent())]);
    }
}

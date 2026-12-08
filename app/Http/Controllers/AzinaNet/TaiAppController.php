<?php

namespace App\Http\Controllers\AzinaNet;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Tai app Android (file APK) tu may chu ve dien thoai.
 * File nam tai config azinanet.duong_dan_apk (mac dinh storage/app/azinanet/AzinaNet.apk),
 * cap nhat bang script ./cap-nhat-apk.sh — file APK khong commit vao git.
 */
class TaiAppController extends Controller
{
    public function tai(): BinaryFileResponse|View
    {
        $duongDan = (string) config('azinanet.duong_dan_apk');

        if (! is_file($duongDan)) {
            return view('azinanet.tai-app');
        }

        return response()->download($duongDan, 'AzinaNet.apk', [
            'Content-Type' => 'application/vnd.android.package-archive',
        ]);
    }
}

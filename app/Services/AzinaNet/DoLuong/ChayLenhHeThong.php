<?php

namespace App\Services\AzinaNet\DoLuong;

use Symfony\Component\Process\Process;

/**
 * Class DUY NHAT duoc chay lenh he thong (ping / nmcli / dig / ip) cho lop do.
 *
 * Moi bo do chi goi qua class nay, khong tu exec/shell_exec o noi khac.
 * Nhan qua constructor nen test thay duoc bang ban gia tra output mau.
 * Lenh truyen dang mang argv (khong qua shell) nen khong can escape tung tham so.
 */
class ChayLenhHeThong
{
    /**
     * @param  list<string>  $lenh
     * @return array{ma: int, ra: string}
     */
    public function chay(array $lenh, int $timeoutGiay = 120): array
    {
        $process = new Process($lenh);
        $process->setTimeout($timeoutGiay);
        $process->run();

        return [
            'ma' => $process->getExitCode() ?? -1,
            'ra' => $process->getOutput().$process->getErrorOutput(),
        ];
    }

    /**
     * Chi dung cho lenh can shell that (vd vong lap ping sweep trong BoQuetThietBiLAN).
     * Noi dung lenh do class goi tu xay tu cau hinh noi bo, khong chua du lieu nguoi dung.
     *
     * @return array{ma: int, ra: string}
     */
    public function chayShell(string $lenh, int $timeoutGiay = 120): array
    {
        $process = Process::fromShellCommandline($lenh);
        $process->setTimeout($timeoutGiay);
        $process->run();

        return [
            'ma' => $process->getExitCode() ?? -1,
            'ra' => $process->getOutput().$process->getErrorOutput(),
        ];
    }
}

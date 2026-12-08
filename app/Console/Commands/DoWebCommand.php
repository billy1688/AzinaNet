<?php

namespace App\Console\Commands;

use App\Models\LuotDo;
use App\Services\AzinaNet\QuyTrinhDoWeb;
use Illuminate\Console\Command;

/**
 * Lenh chay nen cho mot luot do tren web: chi goi QuyTrinhDoWeb::thucHien.
 * QuyTrinhDoWeb::batDau tu khoi chay lenh nay tach khoi request web.
 */
class DoWebCommand extends Command
{
    protected $signature = 'azinanet:do-web {luotDoId} {thoiLuong=30}';

    protected $description = 'Thuc hien mot luot do tren web (may chu Mint tu do tai vi tri cua no)';

    public function handle(QuyTrinhDoWeb $quyTrinh): int
    {
        $luotDo = LuotDo::find((int) $this->argument('luotDoId'));
        if ($luotDo === null) {
            $this->error('Khong tim thay luot do #'.(int) $this->argument('luotDoId'));

            return self::FAILURE;
        }

        $quyTrinh->thucHien($luotDo, (int) $this->argument('thoiLuong'));

        return self::SUCCESS;
    }
}

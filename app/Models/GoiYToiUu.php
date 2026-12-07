<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mot goi y toi uu sinh ra tu phan tich mot luot do (hoac mot khu vuc).
 */
class GoiYToiUu extends Model
{
    public const MUC_THONG_TIN = 'thong_tin';

    public const MUC_CANH_BAO = 'canh_bao';

    public const MUC_NGHIEM_TRONG = 'nghiem_trong';

    protected $table = 'goi_y_toi_uu';

    protected $guarded = ['id'];

    /**
     * @return BelongsTo<LuotDo, $this>
     */
    public function luotDo(): BelongsTo
    {
        return $this->belongsTo(LuotDo::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mot mau do theo thoi gian trong mot luot do.
 *
 * @property int $id
 * @property int $luot_do_id
 * @property float|null $ping_ms
 * @property bool $mat_goi
 * @property float|null $cuong_do_song_dbm
 * @property float|null $toc_do_lien_ket_mbps
 */
class MauDo extends Model
{
    protected $table = 'mau_do';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'thoi_diem' => 'datetime',
            'ping_ms' => 'float',
            'mat_goi' => 'boolean',
            'cuong_do_song_dbm' => 'float',
            'toc_do_lien_ket_mbps' => 'float',
        ];
    }

    /**
     * @return BelongsTo<LuotDo, $this>
     */
    public function luotDo(): BelongsTo
    {
        return $this->belongsTo(LuotDo::class);
    }
}

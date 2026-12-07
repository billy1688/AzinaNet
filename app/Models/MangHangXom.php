<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mot mang Wi-Fi hang xom quet duoc trong mot luot do.
 */
class MangHangXom extends Model
{
    protected $table = 'mang_hang_xom';

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kenh' => 'integer',
            'cuong_do_song_dbm' => 'float',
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

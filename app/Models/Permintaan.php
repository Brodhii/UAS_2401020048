<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

#[Fillable(['kendaraan_id', 'catatan'])]
class Permintaan extends Model
{
    public $timestamps = false;

    public static function ajukan(User $pemohon, array $data): self
    {
        return DB::transaction(function () use ($pemohon, $data) {
            $permintaan = $pemohon->permintaans()->create($data);
            $permintaan->kode = sprintf('PJ%02d', $permintaan->id);
            $permintaan->save();

            return $permintaan;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }
}

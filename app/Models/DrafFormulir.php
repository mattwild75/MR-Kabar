<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Draf isian formulir milik satu pengguna (lihat DrafFormulirService).
 * Sengaja tidak diamati GlobalActivityLogger: draf tersimpan tiap beberapa
 * detik selama orang mengetik dan akan membanjiri log audit.
 *
 * @property int $id
 * @property int $user_id
 * @property string $kunci
 * @property array<string, mixed> $data
 * @property Carbon|null $diketik_pada
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class DrafFormulir extends Model
{
    protected $table = 'draf_formulir';

    protected $fillable = ['user_id', 'kunci', 'data', 'diketik_pada'];

    protected function casts(): array
    {
        return ['data' => 'array', 'diketik_pada' => 'datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

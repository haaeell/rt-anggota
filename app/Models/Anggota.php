<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = ['rt_id', 'koordinator_id', 'nama'];

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function koordinator(): BelongsTo
    {
        return $this->belongsTo(Koordinator::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Koordinator extends Model
{
    protected $table = 'koordinator';

    protected $fillable = ['rt_id', 'nama'];

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class)->orderBy('nama');
    }
}

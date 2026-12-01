<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Rt extends Model
{
    protected $fillable = ['nomor', 'keterangan', 'dpt', 'suara_lawan', 'share_token'];

    protected $hidden = ['share_token'];

    protected function casts(): array
    {
        return ['dpt' => 'integer', 'suara_lawan' => 'integer'];
    }

    public function daftarKoordinator(): HasMany
    {
        return $this->hasMany(Koordinator::class)->orderBy('nama');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class);
    }

    public function anggotaTanpaKoordinator(): HasMany
    {
        return $this->hasMany(Anggota::class)->whereNull('koordinator_id')->orderBy('nama');
    }

    public function getLabelAttribute(): string
    {
        $nomor = trim((string) $this->nomor);

        if (ctype_digit($nomor)) {
            return 'RT '.str_pad($nomor, 2, '0', STR_PAD_LEFT);
        }

        return 'RT '.$nomor;
    }

    public function ensureShareToken(): string
    {
        if (is_string($this->share_token) && $this->share_token !== '') {
            return $this->share_token;
        }

        do {
            $token = Str::random(48);
        } while (static::query()->where('share_token', $token)->exists());

        $this->forceFill(['share_token' => $token])->save();

        return $token;
    }

    public function regenerateShareToken(): string
    {
        do {
            $token = Str::random(48);
        } while (static::query()->where('share_token', $token)->exists());

        $this->forceFill(['share_token' => $token])->save();

        return $token;
    }
}

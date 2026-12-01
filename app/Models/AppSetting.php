<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function globalShareToken(): string
    {
        $token = static::get('global_share_token');
        if (is_string($token) && $token !== '') {
            return $token;
        }

        $token = Str::random(48);
        static::set('global_share_token', $token);

        return $token;
    }

    public static function regenerateGlobalShareToken(): string
    {
        $token = Str::random(48);
        static::set('global_share_token', $token);

        return $token;
    }
}

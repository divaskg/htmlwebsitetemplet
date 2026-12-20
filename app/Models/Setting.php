<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class Setting extends Model
{
    private const CACHE_KEY = 'settings.all';

    /** @var list<string> */
    protected $fillable = ['key', 'value', 'is_encrypted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_encrypted' => 'boolean'];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever(self::CACHE_KEY, fn (): array => self::query()
            ->get()
            ->mapWithKeys(fn (self $s): array => [
                $s->key => $s->value === null ? null : ($s->is_encrypted ? Crypt::decryptString($s->value) : $s->value),
            ])
            ->all());

        return $all[$key] ?? $default;
    }

    public static function put(string $key, ?string $value, bool $encrypted = false): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value !== null && $encrypted ? Crypt::encryptString($value) : $value,
                'is_encrypted' => $encrypted,
            ],
        );
        Cache::forget(self::CACHE_KEY);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value', 'label'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            if (! Schema::hasTable('app_settings')) {
                return $default;
            }
            $row = static::where('key', $key)->first();
            return $row !== null ? $row->value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function getInt(string $key, int $default): int
    {
        $val = static::getValue($key, $default);
        return is_numeric($val) ? (int) $val : $default;
    }

    public static function setValue(string $key, mixed $value, ?string $label = null): void
    {
        $payload = ['value' => (string) $value];
        if ($label !== null) {
            $payload['label'] = $label;
        }
        static::updateOrCreate(['key' => $key], $payload);
    }
}

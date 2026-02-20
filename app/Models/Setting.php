<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key): string|int
    {
        $value = self::query()->where('key', $key)->first()->value;

        return (is_numeric($value)) ? (int)$value : $value;
    }
}

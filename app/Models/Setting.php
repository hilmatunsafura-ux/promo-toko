<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function ambil(string $key, $default = null)
    {
        $v = static::where('key', $key)->value('value');
        return $v === null ? $default : $v;
    }

    public static function simpan(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }
}

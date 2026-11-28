<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ['nama', 'telepon', 'level'];

    public function orders() { return $this->hasMany(Order::class); }

    public function getIsVipAttribute(): bool
    {
        return $this->level === 'vip';
    }
}

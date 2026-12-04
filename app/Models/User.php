<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const PASSWORD_CHANGE_REQUIRED_CACHE_PREFIX = 'wikcup.player_password_change_required.';

    protected $table = 'ms_users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function player()
    {
        return $this->hasOne(Player::class, 'id_user', 'id_user');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPlayer(): bool
    {
        return $this->role === 'pemain';
    }

    public static function passwordChangeRequiredCacheKey($userId): string
    {
        return self::PASSWORD_CHANGE_REQUIRED_CACHE_PREFIX . $userId;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    // ERD tidak memiliki kolom remember_token
    protected $rememberTokenName = '';

    // role dan is_active sengaja tidak bisa diisi dari formulir
    protected $fillable = ['nama', 'username', 'email', 'password', 'foto', 'bio'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function ideas(): HasMany
    {
        return $this->hasMany(Idea::class, 'id_user');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notification::class, 'id_user');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'id_following', 'id_follower');
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'id_follower', 'id_following');
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class, 'id_user');
    }

    public function jumlahNotifBaru(): int
    {
        return $this->notifikasi()->where('is_read', false)->count();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function halamanUtama(): string
    {
        return $this->isAdmin() ? route('admin.dashboard') : route('member.dashboard');
    }
}

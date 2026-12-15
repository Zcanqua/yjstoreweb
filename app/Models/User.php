<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'phone',
        'favorite_game',
        'profile_photo_path',
    ];

    protected $hidden = [
        'name',
        'password',
        'remember_token',
        'transaction_pin_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',
        ];
    }

    public function setUsernameAttribute(string $value): void
    {
        $this->attributes['username'] = Str::lower(trim($value));
    }

    public static function generateUniqueUsername(string $preferred): string
    {
        $base = Str::slug($preferred, '_');
        $base = strlen($base) >= 3 ? substr($base, 0, 30) : 'user';
        $username = $base;
        $suffix = 2;

        while (static::where('username', $username)->exists()) {
            $suffixText = '_'.$suffix++;
            $username = substr($base, 0, 30 - strlen($suffixText)).$suffixText;
        }

        return $username;
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? Storage::disk('public')->url($this->profile_photo_path)
            : null;
    }
}

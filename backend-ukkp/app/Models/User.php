<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Role constants
    const ROLE_ADMIN = 'admin';
    const ROLE_GEMBALA = 'gembala';
    const ROLE_JEMAAT = 'jemaat';

    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'role',
        'no_telp',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'tanggal_join' => 'datetime',
    ];

    // Role checking functions
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGembala(): bool
    {
        return $this->role === self::ROLE_GEMBALA;
    }

    public function isJemaat(): bool
    {
        return $this->role === self::ROLE_JEMAAT;
    }

    /**
     * Check if the user has any of the given roles.
     *
     * @param array $roles
     * @return bool
     */
    public function hasAnyRole(array $roles): bool\r\n    {\r\n        return in_array($this->role, $roles);\r\n    }\n\n    // Relationships\n    public function khotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany\n    {\n        return $this->hasMany(Khotbah::class, 'id_user', 'id_user');\n    }\n\n    public function kesaksians(): \Illuminate\Database\Eloquent\Relations\HasMany\n    {\n        return $this->hasMany(Kesaksian::class, 'id_user', 'id_user');\n    }\n\n    public function doneKhotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany\n    {\n        return $this->hasMany(DoneKhotbah::class, 'id_user', 'id_user');\n    }\n\n    public function likes(): \Illuminate\Database\Eloquent\Relations\HasMany\n    {\n        return $this->hasMany(LikeKhotbah::class, 'id_user', 'id_user');\n    }\n\n    public function bookmarks(): \Illuminate\Database\Eloquent\Relations\HasMany\n    {\n        return $this->hasMany(BookmarkKhotbah::class, 'id_user', 'id_user');\n    }\n\n    public function validations(): \Illuminate\Database\Eloquent\Relations\HasMany\n    {\n        return $this->hasMany(RiwayatValidasi::class, 'id_validator', 'id_user');\n    }\n}

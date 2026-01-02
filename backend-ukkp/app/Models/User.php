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

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'role',
        'no_telp',
        'is_verified',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'tanggal_join' => 'datetime',
        'verified_at' => 'datetime',
        'is_verified' => 'boolean',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id_user';
    }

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
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    // Relationships
    public function khotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Khotbah::class, 'id_user', 'id_user');
    }

    public function kesaksians(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // Foreign key pada tabel kesaksians adalah id_user
        return $this->hasMany(Kesaksian::class, 'id_user', 'id_user');
    }

    public function doneKhotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // FK pada tabel selesai_khotbahs adalah id_user
        return $this->hasMany(DoneKhotbah::class, 'id_user', 'id_user');
    }

    public function likes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LikeKhotbah::class, 'id_user', 'id_user');
    }

    public function likeKhotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LikeKhotbah::class, 'id_user', 'id_user');
    }

    public function bookmarks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BookmarkKhotbah::class, 'id_user', 'id_user');
    }

    public function bookmarkKhotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BookmarkKhotbah::class, 'id_user', 'id_user');
    }

    public function validations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RiwayatValidasi::class, 'id_validator', 'id_user');
    }

    public function refleksis(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Refleksi::class, 'id_user', 'id_user');
    }

    public function likeKesaksians(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LikeKesaksian::class, 'id_user', 'id_user');
    }

    public function reviewKesaksians(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReviewKesaksian::class, 'id_user', 'id_user')
            ->whereNotNull('laporan');
    }

    // Helper untuk laporan kesaksian
    public function laporanKesaksians(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReviewKesaksian::class, 'id_user', 'id_user')
                    ->whereNotNull('laporan');
    }

    public function bagiKhotbahs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ShareKhotbah::class, 'id_user', 'id_user');
    }
}

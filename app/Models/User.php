<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Ambil semua permission (gabungan role + user)
    public function getAllPermissionsAttribute()
    {
        $rolePermissions = $this->role ? $this->role->permissions : collect();
        return $rolePermissions->merge($this->permissions)->unique('id');
    }

    // Cek apakah user punya permission tertentu
    public function hasPermission($permissionName)
    {
        return $this->all_permissions->contains('name', $permissionName);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permission');
    }
}

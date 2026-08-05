<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'tblUser';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'name',
        'username',
        'phone',
        'email',
        'pass',
        'picture',
        'level',
    ];

    protected $hidden = [
        'pass',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'pass' => 'hashed',
        ];
    }

    /**
     * Auth uses the custom "pass" column instead of "password".
     */
    public function getAuthPassword(): string
    {
        return $this->pass;
    }

    public function getAuthIdentifierName(): string
    {
        return 'ID';
    }

    public function isAdmin(): bool
    {
        return $this->level === 'admin';
    }

    public function isManager(): bool
    {
        return $this->level === 'manager';
    }

    public function isSales(): bool
    {
        return $this->level === 'sales';
    }

    public function isCustomer(): bool
    {
        return $this->level === 'customer';
    }

    public function hasLevel(array $levels): bool
    {
        return in_array($this->level, $levels, true);
    }
}

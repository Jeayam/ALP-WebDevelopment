<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'nickname',
    'phone',
    'grade',
    'birthday',
    'school',
    'dream',
    'avatar',
    'favorite_topics',
    'stars',
    'streak_days',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'birthday' => 'date',
            'favorite_topics' => 'array',
            'stars' => 'integer',
            'streak_days' => 'integer',
        ];
    }

    /**
     * Materials verified by this teacher/admin user.
     *
     * @return HasMany<Material, $this>
     */
    public function verifiedMaterials(): HasMany
    {
        return $this->hasMany(Material::class, 'verified_by');
    }

    /**
     * Scope query to users matching a specific role.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeWithRole(Builder $query, string $role): Builder
    {
        return $query->where('role', $role);
    }
}

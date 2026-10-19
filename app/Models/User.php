<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasUuids, Notifiable;

    /**
     * Mass Assignment Protection: Only these fields can be populated via the registration form.
     */
    protected $fillable = [
        'role_id',
        'email',
        'password',
        'status',
    ];

    /**
     * Hidden fields are never sent back to the Vue frontend inside JSON payloads.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Laravel automatically hashes the password when creating the user.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }
}

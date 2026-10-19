<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Profile extends Model
{
    use HasUuids;

    /**
     * Explicitly allows the demographic data and the interests array to be saved.
     */
    protected $fillable = [
        'user_id',
        'slug',
        'first_name',
        'last_name',
        'birthday',
        'account_type',
        'college_id',
        'industry',
        'interests',
        'avatar_url',
    ];

    /**
     * The interests column is a JSON text field in MySQL.
     * This cast tells Laravel to automatically serialize it to JSON when saving,
     * and deserialize it to a PHP array when pulling it for the Vue frontend.
     */
    protected function casts(): array
    {
        return [
            'birthday' => 'date',
            'interests' => 'array',
            'total_pagheras_points' => 'integer',
        ];
    }

    /**
     * Lifecycle Hooks: Executes automatically before a profile is saved to the database.
     */
    protected static function booted(): void
    {
        static::creating(function (Profile $profile) {
            // Generate base slug from the restored first and last name columns
            $baseString = "{$profile->first_name} {$profile->last_name}";
            $slug = Str::slug($baseString);
            $originalSlug = $slug;

            // Cybersecurity safeguard: Prevent URL routing collisions
            while (static::where('slug', $slug)->exists()) {
                $slug = "{$originalSlug}-" . strtolower(Str::random(4));
            }

            $profile->slug = $slug;
        });
    }

    /**
     * Route Model Binding: Instructs Laravel to use the slug for URLs (e.g., /@juan-dela-cruz)
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class);
    }
}

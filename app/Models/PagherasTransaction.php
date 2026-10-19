<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class PagherasTransaction extends Model
{
    use HasUuids;

    // Security: Structurally block updates to the ledger
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'description',
        'reference_id',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Whenever a new transaction is successfully created, automatically update the profile tally
        static::created(function (PagherasTransaction $transaction) {
            DB::transaction(function () use ($transaction) {
                // The sharedLock() prevents race conditions if a user clicks a button twice rapidly
                $profile = Profile::where('user_id', $transaction->user_id)->sharedLock()->first();

                if ($profile) {
                    $profile->total_pagheras_points += $transaction->amount;

                    // Security Safeguard: Prevent the total from dropping below zero
                    if ($profile->total_pagheras_points < 0) {
                        $profile->total_pagheras_points = 0;
                    }

                    $profile->save();
                }
            });
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

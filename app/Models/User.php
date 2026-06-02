<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Lab404\Impersonate\Models\Impersonate;
use Laravel\Cashier\Billable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, InteractsWithMedia, Notifiable, Impersonate, Billable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canImpersonate(): bool
    {
        return $this->hasRole('Administrator');
    }

    public function canBeImpersonated(): bool
    {
        return ! $this->hasRole('Administrator');
    }

    public function getCurrentPlan(): ?Plan
    {
        if ($this->hasRole('Administrator')) {
            return Plan::where('slug', 'enterprise')->first();
        }

        $subscription = $this->subscription('default');

        if ($subscription && $subscription->active()) {
            return Plan::where('stripe_price_id', $subscription->stripe_price)->first();
        }

        return Plan::where('slug', 'free')->first();
    }

    public function canAdd(string $resource): bool
    {
        if ($this->hasRole('Administrator')) {
            return true;
        }

        $plan = $this->getCurrentPlan();

        if (! $plan) {
            return false;
        }

        $limitField = "max_{$resource}";

        if ($plan->{$limitField} === null) {
            return true;
        }

        return 0 < $plan->{$limitField};
    }
}

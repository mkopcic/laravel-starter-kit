<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Lab404\Impersonate\Models\Impersonate;
use Laravel\Cashier\Billable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasMedia
{
    /** @use HasFactory<UserFactory> */
    use Billable, HasFactory, HasRoles, Impersonate, InteractsWithMedia, Notifiable;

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

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole('Administrator');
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

        return $plan->{$limitField} > 0;
    }
}

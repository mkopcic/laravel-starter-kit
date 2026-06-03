<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Plan extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('plan');
    }

    protected $fillable = [
        'name',
        'slug',
        'stripe_price_id',
        'price',
        'billing_period',
        'max_seats',
        'api_access',
        'priority_support',
        'whitelabel',
        'is_active',
        'description',
        'features',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'api_access' => 'boolean',
            'priority_support' => 'boolean',
            'whitelabel' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function isFree(): bool
    {
        return $this->slug === 'free';
    }

    public function isUnlimited(string $feature): bool
    {
        return is_null($this->{$feature});
    }

    public function hasFeature(string $feature): bool
    {
        return $this->{$feature} === true;
    }

    public function getLimit(string $feature): ?int
    {
        return $this->{$feature};
    }
}

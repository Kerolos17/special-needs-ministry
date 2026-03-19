<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'phone',
        'guardian_name',
        'guardian_phone',
        'guardian_relation',
        'address',
        'area',
        'city',
        'disability_type',
        'disability_details',
        'medical_needs',
        'family_info',
        'photo',
        'status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name.' '.$this->last_name;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function criticalCases(): HasMany
    {
        return $this->hasMany(CriticalCase::class);
    }

    public function scheduledVisits(): HasMany
    {
        return $this->hasMany(ScheduledVisit::class);
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        $phone = $this->guardian_phone ?: $this->phone;
        if (! $phone) {
            return null;
        }
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        return "https://wa.me/{$phone}";
    }

    public function getAgeAttribute(): ?int
    {
        if (! $this->date_of_birth) {
            return null;
        }

        return $this->date_of_birth->age;
    }

    public function hasUpcomingBirthday(int $days = 30): bool
    {
        if (! $this->date_of_birth) {
            return false;
        }
        $today = now();
        $birthday = $this->date_of_birth->copy()->year($today->year);
        if ($birthday->isPast()) {
            $birthday->addYear();
        }

        return $birthday->diffInDays($today) <= $days;
    }
}

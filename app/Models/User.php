<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function orders()
{
    return $this->hasManyThrough(
        Order::class,
        Client::class,
        'user_id',
        'client_id',
        'id',
        'id'
    );
}

public function invoices()
{
    return $this->hasManyThrough(
        Invoice::class,
        Client::class,
        'user_id',
        'client_id',
        'id',
        'id'
    );
}

    // A user may have a client profile.
    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    // Orders created by this user.
    public function createdOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'created_by');
    }

    // Production tasks assigned to this user.
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(ProductionTask::class, 'assigned_to');
    }

    // Designs uploaded by this user.
    public function uploadedDesigns(): HasMany
    {
        return $this->hasMany(Design::class, 'uploaded_by');
    }

    // Payments recorded by this user.
    public function recordedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'recorded_by');
    }

    // Materials usage records created by this user.
    public function recordedMaterialUsages(): HasMany
    {
        return $this->hasMany(MaterialUsage::class, 'recorded_by');
    }

    // Check user role.
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
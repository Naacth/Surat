<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_superadmin',
        'division',
        'position',
        'phone',
        'email_notifications',
        'avatar_path',
        'is_active',
        'last_seen'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'email_notifications' => 'boolean',
            'is_active' => 'boolean',
            'is_superadmin' => 'boolean',
            'last_seen' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function createdLetters()
    {
        return $this->hasMany(Letter::class, 'created_by');
    }

    public function assignedLetters()
    {
        return $this->hasMany(Letter::class, 'assigned_to');
    }

    public function dispositionsFrom()
    {
        return $this->hasMany(Disposition::class, 'from_user_id');
    }

    public function dispositionsTo()
    {
        return $this->hasMany(Disposition::class, 'to_user_id');
    }

    public function customNotifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'admin' && $this->is_superadmin === true;
    }

    public function isRegularAdmin()
    {
        return $this->role === 'admin' && $this->is_superadmin === false;
    }

    public function isPimpinan()
    {
        return $this->role === 'pimpinan';
    }

    public function isStaff()
    {
        return $this->role === 'staff';
    }

    public function isDirektur()
    {
        return $this->role === 'pimpinan' && $this->position === 'Direktur';
    }

    public function isKomisaris()
    {
        return $this->role === 'pimpinan' && $this->position === 'Komisaris';
    }

    public function isPenanggungJawab()
    {
        return $this->role === 'pimpinan' && $this->position === 'Penanggung Jawab';
    }

    public function chatsAsUser1()
    {
        return $this->hasMany(\App\Models\Chat::class, 'user1_id');
    }

    public function chatsAsUser2()
    {
        return $this->hasMany(\App\Models\Chat::class, 'user2_id');
    }

    public function allChats()
    {
        return \App\Models\Chat::where('user1_id', $this->id)
            ->orWhere('user2_id', $this->id)
            ->orderBy('last_message_at', 'desc');
    }

    public function sentMessages()
    {
        return $this->hasMany(\App\Models\Message::class, 'sender_id');
    }

    public function isOnline()
    {
        if (!$this->last_seen) {
            return false;
        }
        return $this->last_seen->gt(now()->subMinutes(5));
    }
}

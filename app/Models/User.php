<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'avatar',
        'role',
        'password',
        'level',
        'goal',
        'points',
        'reminder_enabled',
        'new_content_notified',
        'last_lesson_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'reminder_enabled' => 'boolean',
            'new_content_notified' => 'boolean',
        ];
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        return asset('storage/' . $this->avatar);
    }

    public function completedLessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_user')->withPivot('completed_at');
    }

    public function labs()
    {
        return $this->belongsToMany(Lab::class, 'lab_user')
            ->withPivot(['status', 'completed_steps'])
            ->withTimestamps();
    }

    public function activities()
    {
        return $this->hasMany(LearningActivity::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function chatThreads()
    {
        return $this->hasMany(ChatThread::class, 'user_id');
    }

    public function assignedThreads()
    {
        return $this->hasMany(ChatThread::class, 'instructor_id');
    }
}
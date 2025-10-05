<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_number',
        'letter_type',
        'subject',
        'content',
        'sender',
        'recipient',
        'date_received',
        'date_sent',
        'status',
        'priority',
        'file_path',
        'attachment_link',
        'created_by',
        'assigned_to',
        'division'
    ];

    protected $casts = [
        'date_received' => 'datetime',
        'date_sent' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function dispositions()
    {
        return $this->hasMany(Disposition::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
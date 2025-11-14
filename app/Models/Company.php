<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'email',
        'phone',
        'logo_path',
        'signature_path',
        'stamp_path',
        'is_active',
        'header_image_path',
        'letterhead_layout',
        'formal_letter_layout',
        'footer_info',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function letters()
    {
        return $this->hasMany(Letter::class);
    }
}



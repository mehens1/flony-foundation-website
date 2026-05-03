<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInformation extends Model
{
    use HasFactory;

    protected $table = 'company_information';

    protected $fillable = [
        'company_name',
        'email',
        'secondary_email',
        'phone',
        'secondary_phone',
        'whatsapp_number',
        'address',
        'office_hours',
        'map_url',
        'website_url',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'linkedin_url',
        'youtube_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactPageForm extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_CLOSED => 'Closed',
    ];

    protected $fillable = [
        'full_name',
        'email',
        'phone_number',
        'message',
        'status',
        'admin_notes',
        'ip_address',
        'user_agent',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'role',
        'action',
        'module',
        'record_id',
        'description',
        'activity_time',
        'ip_address',
    ];

    protected $casts = [
        'activity_time' => 'datetime',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    protected $fillable = [
        'admin_id',
        'actions',
        'status_code',
        'date',
        'ip_address',
        'city',
        'country',
    ];

    public $timestamps = false;
}

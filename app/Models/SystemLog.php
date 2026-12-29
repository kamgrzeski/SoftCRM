<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'actions',
        'status_code',
        'date',
        'ip_address',
        'city',
        'country',
    ];

    public string $ip = '66.249.69.115';

    public $timestamps = false;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $hostName = request()->getHttpHost();

        if (strpos($hostName, 'localhost') !== 0) {
            $this->ip = request()->ip();
        }
    }
}

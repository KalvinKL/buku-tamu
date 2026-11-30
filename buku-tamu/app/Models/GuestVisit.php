<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestVisit extends Model
{
    protected $fillable = [
        'name',
        'organization',
        'purpose',
        'message',
    ];
}

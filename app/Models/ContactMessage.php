<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'service', 'budget', 'message', 'ip', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'status'
    ];

    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }
}

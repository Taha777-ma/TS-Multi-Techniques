<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name', 'email', 'avatar', 'content', 'rating', 'status', 'order'
    ];

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}

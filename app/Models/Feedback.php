<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_request_id',
        'customer_id',
        'rating',
        'comments'
    ];

    // Feedback belongs to a service request
    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class, 'service_request_id');
    }

    // Feedback belongs to a customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
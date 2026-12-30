<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'category_id',
        'title',
        'description',
        'location',
        'priority',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'service_request_id');
    }

    public function feedback()
    {
        return $this->hasOne(Feedback::class, 'service_request_id');
    }
}

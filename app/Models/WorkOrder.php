<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_request_id',
        'technician_id',
        'assigned_by',
        'scheduled_date',
        'started_at',
        'completed_at',
        'status',
        'completion_notes'
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // Work order belongs to a service request
    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class, 'service_request_id');
    }

    // Work order belongs to a technician
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // Work order was assigned by a manager
    public function manager()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
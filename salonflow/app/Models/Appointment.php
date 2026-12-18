<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'salon_id', 'client_id', 'staff_profile_id', 'service_id', 'station_id',
        'service_name_snapshot', 'service_category_snapshot',
        'duration_minutes_snapshot', 'price_cents_snapshot',
        'start_at', 'end_at', 'status', 'notes',
    ];
    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function staff(): BelongsTo { return $this->belongsTo(StaffProfile::class, 'staff_profile_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function station(): BelongsTo { return $this->belongsTo(Station::class); }
}

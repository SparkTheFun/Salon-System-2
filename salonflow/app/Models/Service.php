<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    protected $fillable = ['salon_id', 'category', 'name', 'duration_minutes', 'price_cents', 'required_station_type', 'active'];
    protected $casts = ['active' => 'boolean'];
    public function staff(): BelongsToMany { return $this->belongsToMany(StaffProfile::class, 'staff_service'); }
}

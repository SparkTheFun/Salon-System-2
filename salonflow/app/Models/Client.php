<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = ['salon_id', 'name', 'email', 'phone', 'notes', 'preferences', 'consent_at'];
    protected $casts = ['preferences' => 'array', 'consent_at' => 'datetime'];
    public function salon(): BelongsTo { return $this->belongsTo(Salon::class); }
    public function appointments(): HasMany { return $this->hasMany(Appointment::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StaffProfile extends Model
{
    protected $fillable = ['salon_id', 'user_id', 'name', 'active'];
    protected $casts = ['active' => 'boolean'];
    public function services(): BelongsToMany { return $this->belongsToMany(Service::class, 'staff_service'); }
}

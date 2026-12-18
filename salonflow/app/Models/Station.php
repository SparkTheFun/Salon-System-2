<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable = ['salon_id', 'type', 'label', 'zone', 'capacity', 'active'];
    protected $casts = ['active' => 'boolean'];
}

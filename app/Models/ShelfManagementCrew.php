<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShelfManagementCrew extends Model
{
    protected $table = 'b0026_crew';

    protected $fillable = ['crew_name', 'role_title', 'hours_week', 'active_crew', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}

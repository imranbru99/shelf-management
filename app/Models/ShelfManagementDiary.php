<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShelfManagementDiary extends Model
{
    protected $table = 'b0026_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'follow_up_on', 'witness_name', 'attachment_ref'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}

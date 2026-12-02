<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShelfManagementParty extends Model
{
    protected $table = 'b0026_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'shopper_note', 'contact_name'];

    protected $casts = [];
}

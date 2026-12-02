<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShelfManagementSupply extends Model
{
    protected $table = 'b0026_supply';

    protected $fillable = ['supplier_name', 'item_name', 'contact_name', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}

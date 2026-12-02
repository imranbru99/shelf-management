<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShelfManagementRecord extends Model
{
    protected $table = 'b0026_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'channel_name', 'quantity_count'];

    protected $casts = ['shelf_price' => 'decimal:2'];
}

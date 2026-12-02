<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShelfManagementCash extends Model
{
    protected $table = 'b0026_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'paid_amount', 'reference_code', 'receipt_sent'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}

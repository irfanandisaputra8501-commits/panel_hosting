<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'account_name',
        'account_number',
        'qris_image',
        'qris_string',
        'is_active',
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}

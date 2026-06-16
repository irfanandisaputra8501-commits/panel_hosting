<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostingPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'price_monthly',
        'price_yearly',
        'storage',
        'storage_unit',
        'bandwidth',
        'duration',
        'description',
    ];

    public function calculatePrice($months)
    {
        $monthly = $this->price_monthly;
        $yearly = $this->price_yearly;

        if ($months == 1) return $monthly;
        if ($months == 12) return $yearly;

        // Calculate max discount percentage at 12 months
        $fullMonthlyPrice = $monthly * 12;
        if ($fullMonthlyPrice <= 0) return $monthly * $months;
        
        $maxDiscount = 1 - ($yearly / $fullMonthlyPrice);
        
        // Linear discount scaling: 0% at 1 month, maxDiscount at 12 months
        // currentDiscount = maxDiscount * (months - 1) / 11
        $currentDiscount = $maxDiscount * ($months - 1) / 11;
        
        $totalPrice = ($monthly * $months) * (1 - $currentDiscount);
        
        return round($totalPrice, 0);
    }

    public function hostings()
    {
        return $this->hasMany(Hosting::class, 'package_id');
    }
}

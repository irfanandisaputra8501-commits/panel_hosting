<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Hosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'invoice_id',
        'domain_input',
        'status',
        'duration_months',
        'start_date',
        'expired_date',
        'hosting_username',
        'hosting_password',
        'db_name',
        'db_username',
        'db_password',
        'login_url',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'expired_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(HostingPackage::class, 'package_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Setters for encryption
    public function setHostingPasswordAttribute($value)
    {
        $this->attributes['hosting_password'] = Crypt::encryptString($value);
    }

    public function getHostingPasswordAttribute($value)
    {
        try {
            return $value ? Crypt::decryptString($value) : null;
        } catch (\Exception $e) {
            return $value;
        }
    }

    public function setDbPasswordAttribute($value)
    {
        $this->attributes['db_password'] = Crypt::encryptString($value);
    }

    public function getDbPasswordAttribute($value)
    {
        try {
            return $value ? Crypt::decryptString($value) : null;
        } catch (\Exception $e) {
            return $value;
        }
    }
}

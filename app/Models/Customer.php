<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'package_name',
        'package_speed',
        'package_price',
        'status',
    ];

    protected $casts = [
        'package_price' => 'decimal:2',
    ];

    /**
     * Relasi ke invoices
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get formatted phone untuk WhatsApp
     */
    public function getWhatsappNumberAttribute()
    {
        // Hapus karakter non-numerik
        $phone = preg_replace('/[^0-9]/', '', $this->phone);
        
        // Jika dimulai dengan 0, ganti dengan 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        return $phone;
    }

    /**
     * Get formatted package info
     */
    public function getPackageInfoAttribute()
    {
        return $this->package_name . ' ' . $this->package_speed . 'Mbps';
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'vision',
        'mission',
        'history',
        'address',
        'phone',
        'email',
        'whatsapp',
    ];
    
    /**
     * Validation rules for company profile.
     */
    public static function validationRules(): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
        ];
    }

    /**
     * Get the company profile (singleton pattern).
     */
    public static function getProfile()
    {
        return self::first();
    }
}

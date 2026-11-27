<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'organization_id',
        'legal_name',
        'trade_name',
        'gstin',
        'pan',
        'cin',
        'email',
        'phone',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'state_code',
        'pincode',
        'country',
        'is_gst_registered',
        'is_composition_scheme',
        'currency',
        'currency_symbol',
        'logo_path',
        'signature_path',
        'invoice_settings',
        'is_active',
    ];

    protected $casts = [
        'is_gst_registered' => 'boolean',
        'is_composition_scheme' => 'boolean',
        'is_active' => 'boolean',
        'invoice_settings' => 'array',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function financialYears(): HasMany
    {
        return $this->hasMany(FinancialYear::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function parties(): HasMany
    {
        return $this->hasMany(Party::class);
    }
}

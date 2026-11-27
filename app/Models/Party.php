<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Party extends Model
{
    protected $fillable = [
        'company_id',
        'party_type',
        'name',
        'trade_name',
        'gstin',
        'pan',
        'gst_reg_type',
        'email',
        'phone',
        'mobile',
        'billing_address_line1',
        'billing_address_line2',
        'billing_city',
        'billing_state',
        'billing_state_code',
        'billing_pincode',
        'billing_country',
        'same_as_billing',
        'shipping_address_line1',
        'shipping_address_line2',
        'shipping_city',
        'shipping_state',
        'shipping_state_code',
        'shipping_pincode',
        'opening_balance',
        'opening_balance_type',
        'credit_limit',
        'credit_period_days',
        'current_balance',
        'bank_name',
        'bank_account_no',
        'bank_ifsc',
        'upi_id',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'credit_period_days' => 'integer',
        'same_as_billing' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}

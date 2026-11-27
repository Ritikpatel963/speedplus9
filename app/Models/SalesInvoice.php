<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesInvoice extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'financial_year_id',
        'party_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'invoice_type',
        'customer_name',
        'customer_phone',
        'customer_gstin',
        'place_of_supply_state',
        'place_of_supply_code',
        'is_inter_state',
        'billing_address',
        'shipping_address',
        'total_taxable_amount',
        'total_cgst_amount',
        'total_sgst_amount',
        'total_igst_amount',
        'total_cess_amount',
        'total_discount_amount',
        'round_off',
        'grand_total',
        'payment_mode',
        'paid_amount',
        'balance_amount',
        'payment_status',
        'status',
        'terms_and_conditions',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'is_inter_state' => 'boolean',
        'total_taxable_amount' => 'decimal:2',
        'total_cgst_amount' => 'decimal:2',
        'total_sgst_amount' => 'decimal:2',
        'total_igst_amount' => 'decimal:2',
        'total_cess_amount' => 'decimal:2',
        'total_discount_amount' => 'decimal:2',
        'round_off' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

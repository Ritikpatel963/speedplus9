<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'company_id',
        'category_id',
        'unit_id',
        'tax_slab_id',
        'name',
        'sku',
        'barcode',
        'hsn_sac_code',
        'item_type',
        'purchase_price',
        'sales_price',
        'mrp',
        'is_tax_inclusive',
        'track_inventory',
        'min_stock_level',
        'max_stock_level',
        'opening_stock',
        'opening_stock_rate',
        'has_batch',
        'has_expiry',
        'has_serial_number',
        'description',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sales_price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'is_tax_inclusive' => 'boolean',
        'track_inventory' => 'boolean',
        'has_batch' => 'boolean',
        'has_expiry' => 'boolean',
        'has_serial_number' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function taxSlab(): BelongsTo
    {
        return $this->belongsTo(TaxSlab::class);
    }
}

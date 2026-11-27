<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentSequence extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'document_type',
        'prefix',
        'current_number',
        'fiscal_year',
        'is_active',
    ];

    protected $casts = [
        'current_number' => 'integer',
        'is_active' => 'boolean',
    ];
}

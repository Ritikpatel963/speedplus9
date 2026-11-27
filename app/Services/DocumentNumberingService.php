<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DocumentNumberingService
{
    /**
     * Generate the next sequential document number.
     *
     * @param int $companyId
     * @param string $documentType ('tax_invoice', 'pos_bill', 'commercial_bill', 'bill_of_supply')
     * @param string $prefix
     * @param string $fiscalYear (e.g. '2026-27')
     * @param int|null $branchId
     * @return string
     */
    public function getNextNumber(
        int $companyId,
        string $documentType = 'tax_invoice',
        string $prefix = 'INV',
        string $fiscalYear = '2026-27',
        ?int $branchId = null
    ): string {
        return DB::transaction(function () use ($companyId, $documentType, $prefix, $fiscalYear, $branchId) {
            $sequence = DB::table('document_sequences')
                ->where('company_id', $companyId)
                ->where('document_type', $documentType)
                ->where('prefix', $prefix)
                ->where('fiscal_year', $fiscalYear)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                $id = DB::table('document_sequences')->insertGetId([
                    'company_id' => $companyId,
                    'branch_id' => $branchId,
                    'document_type' => $documentType,
                    'prefix' => $prefix,
                    'current_number' => 1,
                    'fiscal_year' => $fiscalYear,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $nextNum = 1;
            } else {
                $nextNum = $sequence->current_number + 1;
                DB::table('document_sequences')
                    ->where('id', $sequence->id)
                    ->update([
                        'current_number' => $nextNum,
                        'updated_at' => now(),
                    ]);
            }

            // Standard format: INV/2026-27/0001
            return sprintf('%s/%s/%04d', $prefix, $fiscalYear, $nextNum);
        });
    }
}

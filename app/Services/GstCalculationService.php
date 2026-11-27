<?php

namespace App\Services;

class GstCalculationService
{
    /**
     * Compute GST details for a single line item.
     *
     * @param float $quantity
     * @param float $rate
     * @param float $discountPercent
     * @param float $gstRate
     * @param string $companyStateCode (e.g. "27")
     * @param string $placeOfSupplyCode (e.g. "27")
     * @return array
     */
    public function calculateItem(
        float $quantity,
        float $rate,
        float $discountPercent,
        float $gstRate,
        string $companyStateCode,
        string $placeOfSupplyCode
    ): array {
        $grossAmount = round($quantity * $rate, 2);
        $discountAmount = round($grossAmount * ($discountPercent / 100), 2);
        $taxableAmount = round($grossAmount - $discountAmount, 2);

        $isInterState = ($companyStateCode !== $placeOfSupplyCode);

        $cgstRate = 0.00;
        $cgstAmount = 0.00;
        $sgstRate = 0.00;
        $sgstAmount = 0.00;
        $igstRate = 0.00;
        $igstAmount = 0.00;

        if ($gstRate > 0) {
            if ($isInterState) {
                $igstRate = $gstRate;
                $igstAmount = round(($taxableAmount * $igstRate) / 100, 2);
            } else {
                $cgstRate = round($gstRate / 2, 2);
                $sgstRate = round($gstRate / 2, 2);
                $cgstAmount = round(($taxableAmount * $cgstRate) / 100, 2);
                $sgstAmount = round(($taxableAmount * $sgstRate) / 100, 2);
            }
        }

        $totalGst = round($cgstAmount + $sgstAmount + $igstAmount, 2);
        $totalAmount = round($taxableAmount + $totalGst, 2);

        return [
            'gross_amount' => $grossAmount,
            'discount_amount' => $discountAmount,
            'taxable_amount' => $taxableAmount,
            'is_inter_state' => $isInterState,
            'gst_rate' => $gstRate,
            'cgst_rate' => $cgstRate,
            'cgst_amount' => $cgstAmount,
            'sgst_rate' => $sgstRate,
            'sgst_amount' => $sgstAmount,
            'igst_rate' => $igstRate,
            'igst_amount' => $igstAmount,
            'total_gst' => $totalGst,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Compute invoice level totals including round-off.
     *
     * @param array $calculatedItems
     * @return array
     */
    public function calculateInvoiceTotals(array $calculatedItems): array
    {
        $totalTaxable = 0.00;
        $totalCgst = 0.00;
        $totalSgst = 0.00;
        $totalIgst = 0.00;
        $totalDiscount = 0.00;

        foreach ($calculatedItems as $item) {
            $totalTaxable += $item['taxable_amount'];
            $totalCgst += $item['cgst_amount'];
            $totalSgst += $item['sgst_amount'];
            $totalIgst += $item['igst_amount'];
            $totalDiscount += $item['discount_amount'];
        }

        $totalGst = round($totalCgst + $totalSgst + $totalIgst, 2);
        $rawGrandTotal = round($totalTaxable + $totalGst, 2);

        // Standard Indian commercial round-off to nearest rupee
        $roundedGrandTotal = round($rawGrandTotal);
        $roundOff = round($roundedGrandTotal - $rawGrandTotal, 2);

        return [
            'total_taxable_amount' => round($totalTaxable, 2),
            'total_discount_amount' => round($totalDiscount, 2),
            'total_cgst_amount' => round($totalCgst, 2),
            'total_sgst_amount' => round($totalSgst, 2),
            'total_igst_amount' => round($totalIgst, 2),
            'total_gst_amount' => $totalGst,
            'round_off' => $roundOff,
            'grand_total' => $roundedGrandTotal,
        ];
    }
}

<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Sample KPIs reflecting Indian ERP workflow from the SRS specification
        $kpis = [
            'today_sales' => 48250.00,
            'today_sales_change' => '+14.5%',
            'month_sales' => 842600.00,
            'receivables' => 312450.00,
            'payables' => 178900.00,
            'cash_bank_balance' => 456200.00,
            'low_stock_count' => 6,
            'gst_liability_current' => 62450.00,
            'itc_available' => 38120.00,
        ];

        $recentInvoices = [
            [
                'invoice_no' => 'INV/2026-27/0142',
                'date' => '27 Nov 2026',
                'customer' => 'Shree Krishna Enterprises',
                'gstin' => '27AABCU9603R1ZM',
                'type' => 'GST Tax Invoice',
                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'taxable' => 34500.00,
                'gst' => 6210.00,
                'total' => 40710.00,
                'status' => 'Paid',
                'status_badge' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
            ],
            [
                'invoice_no' => 'INV/2026-27/0141',
                'date' => '27 Nov 2026',
                'customer' => 'Apex Retailers & Traders',
                'gstin' => '27AAGCA1234F1ZQ',
                'type' => 'GST Tax Invoice',
                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'taxable' => 12000.00,
                'gst' => 2160.00,
                'total' => 14160.00,
                'status' => 'Unpaid',
                'status_badge' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
            ],
            [
                'invoice_no' => 'COM/2026-27/0089',
                'date' => '26 Nov 2026',
                'customer' => 'Ramesh Kumar (Cash Sale)',
                'gstin' => 'URP (Unregistered)',
                'type' => 'Commercial Bill',
                'badge' => 'bg-sky-50 text-sky-700 border-sky-200',
                'taxable' => 2400.00,
                'gst' => 0.00,
                'total' => 2400.00,
                'status' => 'Paid',
                'status_badge' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
            ],
            [
                'invoice_no' => 'BOS/2026-27/0034',
                'date' => '26 Nov 2026',
                'customer' => 'Green Valley Organics',
                'gstin' => '27BBACU8842L1Z4',
                'type' => 'Bill of Supply',
                'badge' => 'bg-violet-50 text-violet-700 border-violet-200',
                'taxable' => 8900.00,
                'gst' => 0.00,
                'total' => 8900.00,
                'status' => 'Paid',
                'status_badge' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
            ],
            [
                'invoice_no' => 'INV/2026-27/0140',
                'date' => '25 Nov 2026',
                'customer' => 'Modern Hardware Hub',
                'gstin' => '27AAECP4589K1ZB',
                'type' => 'GST Tax Invoice',
                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'taxable' => 56000.00,
                'gst' => 10080.00,
                'total' => 66080.00,
                'status' => 'Partially Paid',
                'status_badge' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400',
            ],
        ];

        $lowStockItems = [
            ['name' => '1.5mm Copper Cable 90m', 'code' => 'ELC-CBL-015', 'stock' => 4, 'min' => 25, 'unit' => 'Rolls'],
            ['name' => 'LED Ceiling Downlight 12W', 'code' => 'LGT-DL-12W', 'stock' => 7, 'min' => 40, 'unit' => 'Pcs'],
            ['name' => 'Modular Switch 6A White', 'code' => 'SWT-6A-WH', 'stock' => 12, 'min' => 100, 'unit' => 'Pcs'],
            ['name' => 'MCB Single Pole 16A', 'code' => 'MCB-1P-16A', 'stock' => 3, 'min' => 20, 'unit' => 'Pcs'],
        ];

        return view('backend.dashboard.index', compact('kpis', 'recentInvoices', 'lowStockItems'));
    }
}

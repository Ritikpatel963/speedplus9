@extends('backend.layouts.app')

@section('title', 'Business Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Page Header / Quick Action Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Dashboard & Operations Overview</h2>
            <p class="text-xs text-slate-500">Real-time status of sales, inventory, party balances, and GST compliance.</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-medium text-slate-700 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Today (27 Nov 2026)</span>
            </button>
            <a href="#sales/pos" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-xs font-semibold text-white shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Fast POS Billing (F4)</span>
            </a>
        </div>
    </div>

    <!-- 4 Primary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Today's Sales -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Today's Total Sales</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono tracking-tight text-slate-900">₹{{ number_format($kpis['today_sales'], 2) }}</div>
                <div class="mt-1 flex items-center gap-1.5 text-xs">
                    <span class="text-emerald-600 font-semibold flex items-center">
                        <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        {{ $kpis['today_sales_change'] }}
                    </span>
                    <span class="text-slate-400">vs yesterday</span>
                </div>
            </div>
        </div>

        <!-- Month Sales -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Month's Sales (Nov 2026)</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono tracking-tight text-slate-900">₹{{ number_format($kpis['month_sales'], 2) }}</div>
                <div class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                    <span>Target: ₹12,00,000 (70.2%)</span>
                </div>
            </div>
        </div>

        <!-- Customer Receivables -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Debtors Receivables</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono tracking-tight text-slate-900">₹{{ number_format($kpis['receivables'], 2) }}</div>
                <div class="mt-1 flex items-center justify-between text-xs text-slate-500">
                    <span>Payables: ₹{{ number_format($kpis['payables'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Cash & Bank Liquidity -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Cash & Bank Balance</span>
                <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono tracking-tight text-teal-700">₹{{ number_format($kpis['cash_bank_balance'], 2) }}</div>
                <div class="mt-1 text-xs text-slate-500">Across 2 Accounts + Petty Cash</div>
            </div>
        </div>
    </div>

    <!-- GST Compliance & Low Stock Alert Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- GST Month Summary -->
        <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">GST Monthly Snapshot</h3>
                    <p class="text-[11px] text-slate-400">Period: November 2026 (Tax Return Ready)</p>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">GSTR-3B</span>
            </div>

            <div class="space-y-3">
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 font-medium">Output Tax (Sales Liability)</p>
                        <p class="text-base font-bold font-mono text-rose-600">₹{{ number_format($kpis['gst_liability_current'], 2) }}</p>
                    </div>
                    <span class="text-xs text-slate-400">CGST + SGST + IGST</span>
                </div>

                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 font-medium">Input Tax Credit (Purchases ITC)</p>
                        <p class="text-base font-bold font-mono text-emerald-600">₹{{ number_format($kpis['itc_available'], 2) }}</p>
                    </div>
                    <span class="text-xs text-slate-400">Claimable</span>
                </div>

                <div class="p-3 rounded-lg bg-indigo-50/60 border border-indigo-100 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-indigo-900 font-medium">Net Tax Payable (Cash Ledger)</p>
                        <p class="text-lg font-bold font-mono text-indigo-700">₹{{ number_format($kpis['gst_liability_current'] - $kpis['itc_available'], 2) }}</p>
                    </div>
                    <a href="#gst/gstr3b" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View Summary →</a>
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts Widget -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Critical Low Stock Alerts</h3>
                    <p class="text-[11px] text-slate-400">{{ count($lowStockItems) }} items below minimum threshold (Immediate re-order advised)</p>
                </div>
                <a href="#inventory/stock-summary" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">All Stock →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-100 font-medium">
                            <th class="pb-2">Item Name & SKU</th>
                            <th class="pb-2 text-right">Current Stock</th>
                            <th class="pb-2 text-right">Min Level</th>
                            <th class="pb-2 text-center">Status</th>
                            <th class="pb-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($lowStockItems as $item)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-2.5">
                                <p class="font-medium text-slate-800">{{ $item['name'] }}</p>
                                <p class="text-[10px] font-mono text-slate-400">{{ $item['code'] }}</p>
                            </td>
                            <td class="py-2.5 text-right font-mono font-bold text-rose-600">
                                {{ $item['stock'] }} {{ $item['unit'] }}
                            </td>
                            <td class="py-2.5 text-right font-mono text-slate-500">
                                {{ $item['min'] }} {{ $item['unit'] }}
                            </td>
                            <td class="py-2.5 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Critical</span>
                            </td>
                            <td class="py-2.5 text-right">
                                <a href="#purchases/orders/create" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">Order PO</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Sales Invoices & Commercial Transactions Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Recent Billing & Sales Invoices</h3>
                <p class="text-[11px] text-slate-400">Traceable GST Tax Invoices and Commercial Bills with real-time audit trail.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="#sales/invoices/create" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-xs font-medium text-white shadow-2xs transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>New Tax Invoice (F2)</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/70 text-slate-500 font-semibold border-b border-slate-200/70">
                    <tr>
                        <th class="py-3 px-4">Invoice # & Date</th>
                        <th class="py-3 px-4">Customer Details</th>
                        <th class="py-3 px-4">Document Type</th>
                        <th class="py-3 px-4 text-right">Taxable Amt</th>
                        <th class="py-3 px-4 text-right">GST Total</th>
                        <th class="py-3 px-4 text-right">Invoice Value</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Print & Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recentInvoices as $inv)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <p class="font-mono font-semibold text-slate-800">{{ $inv['invoice_no'] }}</p>
                            <p class="text-[10px] text-slate-400">{{ $inv['date'] }}</p>
                        </td>
                        <td class="py-3 px-4">
                            <p class="font-medium text-slate-900">{{ $inv['customer'] }}</p>
                            <p class="text-[10px] font-mono text-slate-500">{{ $inv['gstin'] }}</p>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium border {{ $inv['badge'] }}">
                                {{ $inv['type'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-slate-700">
                            ₹{{ number_format($inv['taxable'], 2) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-slate-700">
                            ₹{{ number_format($inv['gst'], 2) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                            ₹{{ number_format($inv['total'], 2) }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $inv['status_badge'] }}">
                                {{ $inv['status'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button title="Print A4 GST Invoice" class="p-1 rounded text-slate-500 hover:text-indigo-600 hover:bg-slate-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                </button>
                                <button title="View Details" class="p-1 rounded text-slate-500 hover:text-indigo-600 hover:bg-slate-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

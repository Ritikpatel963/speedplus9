@extends('backend.layouts.app')

@section('title', 'Sales Invoices')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Sales Invoices & Billing Register</h2>
            <p class="text-xs text-slate-500">Manage GST Tax Invoices, Bills of Supply, and Commercial documents.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.sales.pos') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 shadow-2xs">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>POS Quick Bill (F4)</span>
            </a>
            <a href="{{ route('admin.sales.invoices.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-xs font-semibold text-white shadow-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>+ Create Invoice (F2)</span>
            </a>
        </div>
    </div>

    <!-- 3 Summary Pills -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-medium text-slate-500">Total Billed Volume</span>
            <p class="text-xl font-bold font-mono text-slate-900 mt-1">₹{{ number_format($summary['total_sales'], 2) }}</p>
        </div>
        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-medium text-slate-500">Total GST Collected (Output)</span>
            <p class="text-xl font-bold font-mono text-indigo-600 mt-1">₹{{ number_format($summary['total_tax'], 2) }}</p>
        </div>
        <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-medium text-slate-500">Outstanding Balance</span>
            <p class="text-xl font-bold font-mono text-rose-600 mt-1">₹{{ number_format($summary['total_unpaid'], 2) }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
        <form method="GET" action="{{ route('admin.sales.invoices.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Invoice #, Customer or GSTIN..." 
                       class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-slate-50/50">
            </div>

            <div class="w-40">
                <select name="type" class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-slate-50/50">
                    <option value="">All Document Types</option>
                    <option value="tax_invoice" {{ request('type') == 'tax_invoice' ? 'selected' : '' }}>GST Tax Invoice</option>
                    <option value="bill_of_supply" {{ request('type') == 'bill_of_supply' ? 'selected' : '' }}>Bill of Supply</option>
                    <option value="commercial_bill" {{ request('type') == 'commercial_bill' ? 'selected' : '' }}>Commercial Bill</option>
                </select>
            </div>

            <div class="w-36">
                <select name="status" class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-slate-50/50">
                    <option value="">All Payment Status</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'type', 'status']))
                <a href="{{ route('admin.sales.invoices.index') }}" class="text-xs text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/70 text-slate-500 font-semibold border-b border-slate-200/70">
                    <tr>
                        <th class="py-3 px-4">Invoice # & Date</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Type</th>
                        <th class="py-3 px-4 text-right">Taxable</th>
                        <th class="py-3 px-4 text-right">GST Total</th>
                        <th class="py-3 px-4 text-right">Grand Total</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $inv)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <a href="{{ route('admin.sales.invoices.show', $inv->id) }}" class="font-mono font-semibold text-indigo-600 hover:text-indigo-800">
                                {{ $inv->invoice_number }}
                            </a>
                            <p class="text-[10px] text-slate-400">{{ $inv->invoice_date->format('d M Y') }}</p>
                        </td>
                        <td class="py-3 px-4">
                            <p class="font-medium text-slate-900">{{ $inv->customer_name }}</p>
                            @if($inv->customer_gstin)
                                <p class="text-[10px] font-mono text-slate-500">{{ $inv->customer_gstin }}</p>
                            @else
                                <span class="text-[10px] text-slate-400">Unregistered Consumer</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium border
                                {{ $inv->invoice_type === 'tax_invoice' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ ucwords(str_replace('_', ' ', $inv->invoice_type)) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-slate-700">₹{{ number_format($inv->total_taxable_amount, 2) }}</td>
                        <td class="py-3 px-4 text-right font-mono text-slate-700">₹{{ number_format($inv->total_cgst_amount + $inv->total_sgst_amount + $inv->total_igst_amount, 2) }}</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($inv->grand_total, 2) }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold 
                                {{ $inv->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($inv->payment_status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                {{ ucfirst($inv->payment_status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.sales.invoices.show', $inv->id) }}" class="p-1.5 rounded hover:bg-slate-100 text-slate-600 hover:text-indigo-600" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <a href="{{ route('admin.sales.invoices.print', $inv->id) }}" target="_blank" class="p-1.5 rounded hover:bg-slate-100 text-slate-600 hover:text-indigo-600" title="Print A4 GST Invoice">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400">
                            No sales invoices recorded yet. Click <strong>+ Create Invoice</strong> to generate your first invoice.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $invoices->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

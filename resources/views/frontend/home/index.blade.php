@extends('frontend.layouts.app')

@section('title', 'Industrial & Commercial Solutions')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50 py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 mb-6">
                <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                Official Commercial Portal
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                Quality Industrial Products & Integrated Commerce.
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                Supplying certified electrical, hardware, and engineering components across India with instant GST billing, traceable warranties, and seamless commercial trade.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="#track" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm shadow-md shadow-indigo-500/20 transition-all">
                    Track Invoice / Order
                </a>
                <a href="/admin/dashboard" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white border border-slate-200 hover:border-slate-300 text-slate-700 font-medium text-sm shadow-2xs hover:bg-slate-50 transition-all">
                    ERP Staff Dashboard &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features / What We Offer -->
<section id="services" class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Comprehensive Business Services</h2>
            <p class="mt-2 text-sm text-slate-500">Fast order dispatch, automated GST compliance, and certified supplies.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-sm transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900 mb-2">Wholesale Distribution</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Bulk supply of electrical, electronic, and hardware equipment with batch-tracked quality assurance and competitive trade discounts.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-sm transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900 mb-2">100% GST Compliant Billing</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Automated B2B e-invoices with valid HSN/SAC codes, instant PDF generation, and verified Input Tax Credit reconciliation.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-sm transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900 mb-2">Instant Dispatch & Support</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Multi-branch inventory allocation ensuring minimal turnaround time and real-time shipment updates.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Customer Bill & Invoice Verification Portal -->
<section id="track" class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm text-center">
            <span class="inline-block p-3 rounded-full bg-indigo-50 text-indigo-600 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </span>
            <h3 class="text-xl font-bold text-slate-900">Customer Invoice & Payment Lookup</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Enter your Invoice Number or registered Mobile/GSTIN to check bill status, ledger balance, or download signed copies.
            </p>

            <form class="mt-6 flex flex-col sm:flex-row gap-3 max-w-md mx-auto" onsubmit="event.preventDefault(); alert('Demo: Searching records for sample invoice INV/2026-27/0142');">
                <input type="text" placeholder="e.g. INV/2026-27/0142" class="flex-1 px-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-slate-50/50">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs transition-colors">
                    Search
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

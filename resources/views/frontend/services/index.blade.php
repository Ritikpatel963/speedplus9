@extends('frontend.layouts.app')

@section('title', 'Products & Services')

@section('content')
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 mb-4">
                What We Offer
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Products & Commercial Distribution
            </h1>
            <p class="mt-4 text-base text-slate-600 leading-relaxed">
                Wholesale, retail, and commercial supply chain with guaranteed quality and verified billing.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <h3 class="text-base font-semibold text-slate-900 mb-2">Electrical Cables & Wires</h3>
                <p class="text-xs text-slate-600 mb-4">FR, FRLS, and armored cables with copper/aluminum conductors for industrial and domestic wiring.</p>
                <span class="text-[11px] font-mono text-indigo-600 font-medium">HSN Code: 8544</span>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <h3 class="text-base font-semibold text-slate-900 mb-2">LED Lighting Solutions</h3>
                <p class="text-xs text-slate-600 mb-4">Commercial panel lights, industrial flood lights, downlights, and energy-saving fixtures.</p>
                <span class="text-[11px] font-mono text-indigo-600 font-medium">HSN Code: 9405</span>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <h3 class="text-base font-semibold text-slate-900 mb-2">Switchgears & Protection</h3>
                <p class="text-xs text-slate-600 mb-4">MCB, MCCB, RCCB, distribution boards, and industrial contactors.</p>
                <span class="text-[11px] font-mono text-indigo-600 font-medium">HSN Code: 8536</span>
            </div>
        </div>
    </div>
</section>
@endsection

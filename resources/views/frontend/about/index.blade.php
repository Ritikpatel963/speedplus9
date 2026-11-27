@extends('frontend.layouts.app')

@section('title', 'About Us')

@section('content')
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 mb-4">
                Company Profile
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                About Anjali Enterprises & Software Solutions
            </h1>
            <p class="mt-4 text-base text-slate-600 leading-relaxed">
                Founded with a mission to streamline Indian trade, manufacturing, and distribution through robust technology, reliable supply chains, and 100% tax-compliant digital accounting.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <div class="text-3xl font-extrabold text-indigo-600 mb-2">10+</div>
                <h3 class="text-base font-semibold text-slate-900 mb-1">Years of Industry Trust</h3>
                <p class="text-xs text-slate-600">Supplying electrical and industrial materials across Maharashtra and India.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <div class="text-3xl font-extrabold text-indigo-600 mb-2">100%</div>
                <h3 class="text-base font-semibold text-slate-900 mb-1">GST & E-Way Compliant</h3>
                <p class="text-xs text-slate-600">Legally verified invoices, automated input tax credit (ITC), and HSN tagging.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                <div class="text-3xl font-extrabold text-indigo-600 mb-2">2,500+</div>
                <h3 class="text-base font-semibold text-slate-900 mb-1">Satisfied Businesses</h3>
                <p class="text-xs text-slate-600">From local electrical contractors to large industrial fabrication units.</p>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('frontend.layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 mb-4">
                Get In Touch
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Contact Anjali Enterprises
            </h1>
            <p class="mt-4 text-base text-slate-600 leading-relaxed">
                Reach out for wholesale trade inquiries, bulk orders, and commercial billing assistance.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-4xl mx-auto">
            <div class="space-y-6">
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                    <h4 class="text-sm font-semibold text-slate-900 mb-1">Corporate & Showroom Office</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Plot No. 42, Industrial Area, Phase II, Near City Tower, Pune, Maharashtra - 411014
                    </p>
                    <p class="text-xs text-slate-500 font-mono mt-2">GSTIN: 27ABCDE1234F1Z5</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                    <h4 class="text-sm font-semibold text-slate-900 mb-1">Direct Communication</h4>
                    <p class="text-xs text-slate-600">Phone: +91 20 2589 4400 / +91 98220 12345</p>
                    <p class="text-xs text-slate-600">Email: sales@anjalienterprises.com</p>
                </div>
            </div>

            <form class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-4" onsubmit="event.preventDefault(); alert('Inquiry received. Our team will contact you shortly.');">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Your Name</label>
                    <input type="text" required placeholder="Enter full name" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Business Name / GSTIN (Optional)</label>
                    <input type="text" placeholder="e.g. 27AAAAA0000A1Z5" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mobile Number</label>
                    <input type="tel" required placeholder="+91 98765 43210" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Message / Product Requirement</label>
                    <textarea rows="3" placeholder="Describe items or quantities needed..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors">
                    Send Inquiry
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

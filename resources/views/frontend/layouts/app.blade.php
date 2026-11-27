<!DOCTYPE html>
<html lang="en" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Welcome') | Anjali Enterprises & Software Solutions</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', -apple-system, sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="h-full flex flex-col antialiased text-slate-800">
    
    <!-- Public Header -->
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-sm">
                    A
                </div>
                <div>
                    <span class="font-bold text-slate-900 tracking-tight text-base">Anjali Enterprises</span>
                    <span class="block text-[10px] text-slate-400 font-medium -mt-1">Business & Industrial Solutions</span>
                </div>
            </a>

            <!-- Nav Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="/" class="text-indigo-600 font-semibold">Home</a>
                <a href="#services" class="hover:text-indigo-600 transition-colors">Products & Services</a>
                <a href="#about" class="hover:text-indigo-600 transition-colors">About Us</a>
                <a href="#contact" class="hover:text-indigo-600 transition-colors">Contact</a>
                <a href="#track" class="hover:text-indigo-600 transition-colors">Track Invoice</a>
            </nav>

            <!-- Action CTA -->
            <div class="flex items-center gap-3">
                <a href="/admin/dashboard" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-xs transition-colors">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>ERP Staff Portal</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded bg-indigo-600 text-white font-bold text-xs flex items-center justify-center">A</div>
                    <span class="text-sm font-semibold text-white">Anjali Enterprises</span>
                </div>
                <p class="text-slate-400 leading-relaxed text-xs">
                    Leading industrial supply and business solutions partner across India. GST registered commercial partner.
                </p>
                <p class="text-[11px] text-slate-500 font-mono">GSTIN: 27ABCDE1234F1Z5</p>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-3">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="/" class="hover:text-white transition-colors">Home</a></li>
                    <li><a href="#services" class="hover:text-white transition-colors">Products & Catalog</a></li>
                    <li><a href="#about" class="hover:text-white transition-colors">Company Profile</a></li>
                    <li><a href="#track" class="hover:text-white transition-colors">Verify E-Invoice</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-3">Customer Support</h4>
                <ul class="space-y-2">
                    <li>Sales: sales@anjalienterprises.com</li>
                    <li>Billing: billing@anjalienterprises.com</li>
                    <li>Phone: +91 (020) 2589-4400</li>
                    <li>Office: Pune, Maharashtra, India</li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-3">Business ERP</h4>
                <p class="text-slate-400 mb-3 text-xs leading-relaxed">Authorized employees, billing operators, and accountants can access the enterprise panel.</p>
                <a href="/admin/dashboard" class="inline-flex items-center gap-2 text-indigo-400 hover:text-indigo-300 font-medium">
                    Open ERP Login &rarr;
                </a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-6 border-t border-slate-800 text-center text-slate-500 text-[11px]">
            &copy; 2026 Anjali Enterprises Pvt Ltd. All rights reserved. Powered by Bharat ERP Suite.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

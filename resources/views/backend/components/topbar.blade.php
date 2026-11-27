<!-- Topbar Component -->
<header class="h-16 bg-white border-b border-slate-200 px-4 md:px-6 flex items-center justify-between shrink-0 sticky top-0 z-20">
    
    <!-- Left Section: Mobile toggle, Company Switcher, Branch info -->
    <div class="flex items-center gap-3 md:gap-4">
        <!-- Mobile hamburger -->
        <button class="md:hidden p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        <!-- Company Switcher Dropdown -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:border-slate-300 bg-slate-50/70 hover:bg-slate-100 transition-colors text-left">
                <span class="w-6 h-6 rounded bg-indigo-600 text-white font-bold text-xs flex items-center justify-center">A</span>
                <div class="hidden sm:block">
                    <p class="text-xs font-semibold text-slate-800 leading-tight">Anjali Enterprises Ltd</p>
                    <p class="text-[10px] text-slate-500 leading-tight">GSTIN: 27ABCDE1234F1Z5</p>
                </div>
                <svg class="w-3.5 h-3.5 text-slate-400 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>

            <!-- Dropdown menu -->
            <div x-show="open" @click.away="open = false" x-cloak class="absolute left-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-slate-100 py-2 z-50 text-xs">
                <div class="px-3 py-1 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Switch Company</div>
                <a href="#" class="flex items-center gap-2.5 px-3 py-2 bg-indigo-50/60 text-indigo-900 font-medium">
                    <span class="w-5 h-5 rounded bg-indigo-600 text-white text-[10px] flex items-center justify-center font-bold">A</span>
                    <div class="truncate">
                        <p class="truncate font-semibold">Anjali Enterprises Ltd</p>
                        <p class="text-[10px] text-indigo-600">Active (HQ - Pune)</p>
                    </div>
                </a>
                <a href="#" class="flex items-center gap-2.5 px-3 py-2 hover:bg-slate-50 text-slate-700">
                    <span class="w-5 h-5 rounded bg-slate-400 text-white text-[10px] flex items-center justify-center font-bold">A</span>
                    <div class="truncate">
                        <p class="truncate font-semibold">Aman Software & Hardware</p>
                        <p class="text-[10px] text-slate-400">GST: 27AAGCA1234F1ZQ</p>
                    </div>
                </a>
                <div class="border-t border-slate-100 my-1"></div>
                <a href="#settings/company" class="flex items-center gap-2 px-3 py-1.5 text-slate-600 hover:text-indigo-600 hover:bg-slate-50">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>+ Create New Company</span>
                </a>
            </div>
        </div>

        <!-- Financial Year Pill -->
        <span class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            FY 2026-27 (Open)
        </span>
    </div>

    <!-- Center Section: Universal Search -->
    <div class="hidden md:flex items-center flex-1 max-w-md mx-6">
        <div class="relative w-full">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" placeholder="Search customer, invoice #, barcode or item... (Ctrl+K)" 
                   class="w-full pl-9 pr-14 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-slate-800 placeholder-slate-400">
            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                <kbd class="px-1.5 py-0.5 text-[10px] font-mono text-slate-400 bg-white border border-slate-200 rounded shadow-xs">Ctrl K</kbd>
            </div>
        </div>
    </div>

    <!-- Right Section: Quick Action Button, Notification, Profile -->
    <div class="flex items-center gap-2.5">
        
        <!-- Fast Transaction + Button -->
        <div x-data="{ actionOpen: false }" class="relative">
            <button @click="actionOpen = !actionOpen" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="hidden sm:inline">New Transaction</span>
            </button>

            <!-- Dropdown menu -->
            <div x-show="actionOpen" @click.away="actionOpen = false" x-cloak class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs">
                <a href="#sales/invoices/create" class="flex items-center justify-between px-3 py-2 hover:bg-slate-50 text-slate-700 hover:text-indigo-600 font-medium">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        GST Tax Invoice
                    </span>
                    <kbd class="text-[10px] font-mono bg-slate-100 text-slate-500 px-1 py-0.5 rounded border border-slate-200">F2</kbd>
                </a>
                <a href="#sales/pos" class="flex items-center justify-between px-3 py-2 hover:bg-slate-50 text-slate-700 hover:text-indigo-600 font-medium">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        POS Fast Billing
                    </span>
                    <kbd class="text-[10px] font-mono bg-slate-100 text-slate-500 px-1 py-0.5 rounded border border-slate-200">F4</kbd>
                </a>
                <a href="#purchases/bills/create" class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 text-slate-700 hover:text-indigo-600">
                    <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span>Inward Purchase Bill</span>
                </a>
                <a href="#accounting/receipts/create" class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 text-slate-700 hover:text-indigo-600">
                    <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Payment Receipt (Cash/Bank)</span>
                </a>
                <div class="border-t border-slate-100 my-1"></div>
                <a href="#inventory/products/create" class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 text-slate-700 hover:text-indigo-600">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span>+ Add New Product Master</span>
                </a>
            </div>
        </div>

        <!-- Notification Bell -->
        <button class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
        </button>

        <!-- User Profile Avatar -->
        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-sky-500 text-white text-xs font-semibold flex items-center justify-center shadow-xs">
                RK
            </div>
            <div class="hidden xl:block leading-tight text-left">
                <p class="text-xs font-medium text-slate-800">Ritik Kumar</p>
                <p class="text-[10px] text-slate-400">Super Administrator</p>
            </div>
        </div>
    </div>
</header>

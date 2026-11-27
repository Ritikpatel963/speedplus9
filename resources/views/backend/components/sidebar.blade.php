<!-- Sidebar Component -->
<aside class="w-64 bg-slate-900 border-r border-slate-800 text-slate-300 flex flex-col shrink-0 select-none transition-all duration-200">
    
    <!-- Logo & Business Identity -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800/80 bg-slate-950/40">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-gradient-to-tr from-indigo-600 to-sky-500 flex items-center justify-center text-white font-bold shadow-md shadow-indigo-500/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div>
                <h1 class="font-semibold text-white tracking-tight leading-none text-sm">Bharat ERP Suite</h1>
                <span class="text-[11px] text-slate-400 font-medium">Enterprise Web Panel</span>
            </div>
        </div>
        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-medium bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">v1.0</span>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5 scrollbar-thin scrollbar-thumb-slate-800">
        
        <!-- Dashboard -->
        <a href="/" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('/') ? 'bg-indigo-600 text-white shadow-sm' : 'hover:bg-slate-800/60 text-slate-300 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span>Dashboard</span>
        </a>

        <!-- Section: Commercial & Operations -->
        <div class="pt-3 pb-1 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Billing & Operations</div>

        <!-- Sales Navigation -->
        <div x-data="{ open: true }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Sales & Billing</span>
                </div>
                <svg :class="open ? 'rotate-90' : ''" class="w-3.5 h-3.5 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div x-show="open" class="pl-9 pr-2 space-y-1 text-xs">
                <a href="#sales-invoices" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">GST Tax Invoices</a>
                <a href="#pos-billing" class="flex items-center justify-between py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">
                    <span>POS Counter Billing</span>
                    <span class="text-[9px] bg-emerald-950 text-emerald-300 px-1 py-0.5 rounded font-mono border border-emerald-800">F4</span>
                </a>
                <a href="#commercial-bills" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Commercial Bills / BOS</a>
                <a href="#quotations" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Quotations & Estimates</a>
                <a href="#sales-returns" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Sales Returns & Credit Notes</a>
            </div>
        </div>

        <!-- Purchases Navigation -->
        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span>Purchases</span>
                </div>
                <svg :class="open ? 'rotate-90' : ''" class="w-3.5 h-3.5 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div x-show="open" class="pl-9 pr-2 space-y-1 text-xs">
                <a href="#purchase-bills" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Inward Purchase Bills</a>
                <a href="#purchase-orders" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Purchase Orders (PO)</a>
                <a href="#purchase-returns" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Purchase Returns & Debit Notes</a>
            </div>
        </div>

        <!-- Inventory Navigation -->
        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span>Inventory & Stock</span>
                </div>
                <svg :class="open ? 'rotate-90' : ''" class="w-3.5 h-3.5 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div x-show="open" class="pl-9 pr-2 space-y-1 text-xs">
                <a href="#items-catalog" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Item Masters & Barcodes</a>
                <a href="#categories-units" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Categories & Units</a>
                <a href="#stock-summary" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Stock Summary / Low Stock</a>
                <a href="#stock-ledger" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Item Stock Ledger</a>
                <a href="#stock-transfers" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Inter-Branch Transfers</a>
                <a href="#stock-adjustments" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Stock Adjustments</a>
            </div>
        </div>

        <!-- Parties (Customers & Suppliers) -->
        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Parties (Debtors/Creditors)</span>
                </div>
                <svg :class="open ? 'rotate-90' : ''" class="w-3.5 h-3.5 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div x-show="open" class="pl-9 pr-2 space-y-1 text-xs">
                <a href="#customers" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Customers (Sundry Debtors)</a>
                <a href="#suppliers" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Suppliers (Sundry Creditors)</a>
                <a href="#party-ledgers" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Party Statement / Aging</a>
            </div>
        </div>

        <!-- Section: Finance & Statutory -->
        <div class="pt-3 pb-1 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Accounting & Tax</div>

        <!-- Double-entry Accounting -->
        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-teal-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Accounting Ledgers</span>
                </div>
                <svg :class="open ? 'rotate-90' : ''" class="w-3.5 h-3.5 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div x-show="open" class="pl-9 pr-2 space-y-1 text-xs">
                <a href="#chart-of-accounts" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Chart of Accounts</a>
                <a href="#vouchers" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Journal & Contra Vouchers</a>
                <a href="#payment-receipts" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Payment Receipts & Outflows</a>
                <a href="#cash-bank" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Cash & Bank Books</a>
                <a href="#balance-sheet" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Balance Sheet & P&L</a>
            </div>
        </div>

        <!-- GST & Statutory Compliance -->
        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"></path></svg>
                    <span>GST & Tax Reports</span>
                </div>
                <svg :class="open ? 'rotate-90' : ''" class="w-3.5 h-3.5 transition-transform text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div x-show="open" class="pl-9 pr-2 space-y-1 text-xs">
                <a href="#gstr1-summary" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">GSTR-1 Outward Summary</a>
                <a href="#gstr3b-summary" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">GSTR-3B Tax Computation</a>
                <a href="#hsn-summary" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">HSN/SAC Summary</a>
                <a href="#gst-settings" class="block py-1.5 px-2 rounded hover:text-white hover:bg-slate-800/40 text-slate-400">Tax Slabs & GST Profile</a>
            </div>
        </div>

        <!-- Reports -->
        <a href="#reports" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
            <svg class="w-4 h-4 text-orange-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            <span>Reports & MIS</span>
        </a>

        <!-- Section: Administration -->
        <div class="pt-3 pb-1 px-3 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">System & Setup</div>

        <!-- Users & RBAC -->
        <a href="#users" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
            <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span>Users & Roles</span>
        </a>

        <!-- Settings -->
        <a href="#settings" class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg hover:bg-slate-800/60 transition-colors text-slate-300 hover:text-white">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span>Company Settings</span>
        </a>
    </nav>

    <!-- User / Profile card in sidebar -->
    <div class="p-3 border-t border-slate-800 bg-slate-950/60 flex items-center justify-between">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-amber-500 to-indigo-600 flex items-center justify-center text-white text-xs font-semibold shadow">
                RK
            </div>
            <div class="truncate">
                <p class="text-xs font-medium text-white truncate">Admin Operator</p>
                <p class="text-[10px] text-slate-400 truncate">Super Admin Role</p>
            </div>
        </div>
        <button title="Quick Lock / Logout" class="text-slate-400 hover:text-rose-400 p-1.5 rounded transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </button>
    </div>
</aside>

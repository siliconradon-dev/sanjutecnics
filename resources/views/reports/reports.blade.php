@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Reports</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Reports &amp; Analytics</h1>
        <p class="text-sm text-slate-400 mt-1">Generate stock valuation, sales, and expense reports.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if (has_permission(79))
            <a href="{{ url('sales/salesItems') }}" class="st-card">
                <i class="bi bi-graph-up-arrow st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-receipt-cutoff"></i></div>
                        <div><h3 class="st-card-title">Sales Report</h3><p class="st-card-subtitle">Invoice &amp; revenue breakdown</p></div>
                    </div>
                    <p class="st-card-desc">Inspect sales invoices, paid amounts, and due balances.</p>
                </div>
                <div class="st-card-btn">Open Sales Report <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(83))
            <a href="{{ url('reports/stockReports') }}" class="st-card">
                <i class="bi bi-boxes st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-bar-chart-fill"></i></div>
                        <div><h3 class="st-card-title">Item Stock Report</h3><p class="st-card-subtitle">Valuation &amp; movement</p></div>
                    </div>
                    <p class="st-card-desc">View starting stock, purchases, sold quantities, and total valuation.</p>
                </div>
                <div class="st-card-btn">Open Stock Report <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(81))
            <a href="{{ url('expenses/expensesList') }}" class="st-card">
                <i class="bi bi-wallet2 st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-rose-500/15 text-rose-400 border border-rose-500/25"><i class="bi bi-cash-stack"></i></div>
                        <div><h3 class="st-card-title">Expense Report</h3><p class="st-card-subtitle">Shop expenditure log</p></div>
                    </div>
                    <p class="st-card-desc">Audit shop expenses by date and category.</p>
                </div>
                <div class="st-card-btn">Open Expense Report <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif
    </div>
</div>

@include('layouts.footer')
</body>
</html>

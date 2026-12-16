@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Sales</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Sales Management</h1>
        <p class="text-sm text-slate-400 mt-1">Access POS billing, review sold items, and handle returns.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(has_permission(60))
            <a href="{{ url('sales/billing') }}" target="_blank" class="st-card">
                <i class="bi bi-receipt-cutoff st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-cart-check-fill"></i></div>
                        <div><h3 class="st-card-title">POS Billing</h3><p class="st-card-subtitle">Create customer invoices</p></div>
                    </div>
                    <p class="st-card-desc">Open the point-of-sale terminal to bill parts, accessories, and repairs.</p>
                </div>
                <div class="st-card-btn">Open POS Billing <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(62))
            <a href="{{ url('sales/salesItems') }}" class="st-card">
                <i class="bi bi-bag-check st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-receipt"></i></div>
                        <div><h3 class="st-card-title">Sales Invoices</h3><p class="st-card-subtitle">Completed transactions</p></div>
                    </div>
                    <p class="st-card-desc">Review all completed sales, payment statuses, and invoice details.</p>
                </div>
                <div class="st-card-btn">Open Sales Invoices <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(63))
            <a href="{{ url('sales/salesReturnList') }}" class="st-card">
                <i class="bi bi-arrow-return-left st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-amber-500/15 text-amber-400 border border-amber-500/25"><i class="bi bi-arrow-counterclockwise"></i></div>
                        <div><h3 class="st-card-title">Process Returns</h3><p class="st-card-subtitle">Return items from sales</p></div>
                    </div>
                    <p class="st-card-desc">Select an invoice to process item returns and restock inventory.</p>
                </div>
                <div class="st-card-btn">Open Returns <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(65))
            <a href="{{ url('sales/ReturnListView') }}" class="st-card">
                <i class="bi bi-journal-text st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-purple-500/15 text-purple-400 border border-purple-500/25"><i class="bi bi-card-checklist"></i></div>
                        <div><h3 class="st-card-title">Return History</h3><p class="st-card-subtitle">View returned items log</p></div>
                    </div>
                    <p class="st-card-desc">Audit all previously processed sales returns and quantities.</p>
                </div>
                <div class="st-card-btn">Open Return History <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif
    </div>
</div>

@include('layouts.footer')
</body>
</html>

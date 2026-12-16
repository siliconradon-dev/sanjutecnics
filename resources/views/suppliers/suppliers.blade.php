@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Suppliers</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Supplier Management</h1>
        <p class="text-sm text-slate-400 mt-1">Manage spare parts suppliers, vendors, and contact records.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(has_permission(44))
            <a href="{{ url('suppliers/addSupplier') }}" class="st-card">
                <i class="bi bi-building-add st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-plus-circle-fill"></i></div>
                        <div><h3 class="st-card-title">Add Supplier</h3><p class="st-card-subtitle">Register new vendor</p></div>
                    </div>
                    <p class="st-card-desc">Add a new parts supplier or distributor to your directory.</p>
                </div>
                <div class="st-card-btn">Open Add Supplier <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(45))
            <a href="{{ url('suppliers/supplierList') }}" class="st-card">
                <i class="bi bi-truck st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-amber-500/15 text-amber-400 border border-amber-500/25"><i class="bi bi-card-list"></i></div>
                        <div><h3 class="st-card-title">Supplier List</h3><p class="st-card-subtitle">View &amp; manage vendors</p></div>
                    </div>
                    <p class="st-card-desc">Review supplier details, status, and contact information.</p>
                </div>
                <div class="st-card-btn">Open Supplier List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(46))
            <a href="{{ url('suppliers/importSupplier') }}" class="st-card">
                <i class="bi bi-file-earmark-arrow-up st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-upload"></i></div>
                        <div><h3 class="st-card-title">Import Suppliers</h3><p class="st-card-subtitle">Bulk vendor upload</p></div>
                    </div>
                    <p class="st-card-desc">Import multiple supplier records from a spreadsheet.</p>
                </div>
                <div class="st-card-btn">Open Import Suppliers <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif
    </div>
</div>

@include('layouts.footer')
</body>
</html>

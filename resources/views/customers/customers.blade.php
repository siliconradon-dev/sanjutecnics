@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Customers</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Customer Management</h1>
        <p class="text-sm text-slate-400 mt-1">Manage customer profiles, contact numbers, and imports.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(has_permission(39))
            <a href="{{ url('customers/addCustomer') }}" class="st-card">
                <i class="bi bi-person-plus st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-person-plus-fill"></i></div>
                        <div><h3 class="st-card-title">Add Customer</h3><p class="st-card-subtitle">Register new customer</p></div>
                    </div>
                    <p class="st-card-desc">Add a new customer profile with mobile number and address details.</p>
                </div>
                <div class="st-card-btn">Open Add Customer <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(40))
            <a href="{{ url('customers/customerList') }}" class="st-card">
                <i class="bi bi-people st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-person-lines-fill"></i></div>
                        <div><h3 class="st-card-title">Customer List</h3><p class="st-card-subtitle">View &amp; update records</p></div>
                    </div>
                    <p class="st-card-desc">Search existing customers, check due balances, and edit profiles.</p>
                </div>
                <div class="st-card-btn">Open Customer List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(41))
            <a href="{{ url('customers/importCustomer') }}" class="st-card">
                <i class="bi bi-file-earmark-arrow-up st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-purple-500/15 text-purple-400 border border-purple-500/25"><i class="bi bi-upload"></i></div>
                        <div><h3 class="st-card-title">Import Customers</h3><p class="st-card-subtitle">Bulk import from file</p></div>
                    </div>
                    <p class="st-card-desc">Upload customer lists in bulk from spreadsheets.</p>
                </div>
                <div class="st-card-btn">Open Import Customers <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif
    </div>
</div>

@include('layouts.footer')
</body>
</html>

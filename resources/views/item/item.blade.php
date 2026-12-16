@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Items &amp; Parts</li>
        </ol>
    </nav>

    <div class="mb-6">@include('_message')</div>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Items &amp; Spare Parts</h1>
        <p class="text-sm text-slate-400 mt-1">Manage mobile accessories, spare parts, categories, and barcodes.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if (has_permission(49))
            <a href="{{ url('item/add_item') }}" class="st-card">
                <i class="bi bi-plus-square st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-plus-circle-fill"></i></div>
                        <div><h3 class="st-card-title">Add New Item</h3><p class="st-card-subtitle">Create part or accessory</p></div>
                    </div>
                    <p class="st-card-desc">Register new mobile spare parts, screens, batteries, or accessories with pricing.</p>
                </div>
                <div class="st-card-btn">Open Add Item <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(51))
            <a href="{{ url('item/item_list') }}" class="st-card">
                <i class="bi bi-list-ul st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-amber-500/15 text-amber-400 border border-amber-500/25"><i class="bi bi-box-seam-fill"></i></div>
                        <div><h3 class="st-card-title">Items List</h3><p class="st-card-subtitle">Browse &amp; edit catalog</p></div>
                    </div>
                    <p class="st-card-desc">View, search, update, and manage all items in your store catalog.</p>
                </div>
                <div class="st-card-btn">Open Items List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(50))
            <a href="{{ url('item/add_category') }}" class="st-card">
                <i class="bi bi-folder-plus st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-tags-fill"></i></div>
                        <div><h3 class="st-card-title">Add Category</h3><p class="st-card-subtitle">Organize product groups</p></div>
                    </div>
                    <p class="st-card-desc">Create new categories for mobile parts, chargers, cases, and displays.</p>
                </div>
                <div class="st-card-btn">Open Add Category <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(52))
            <a href="{{ url('item/category_list') }}" class="st-card">
                <i class="bi bi-collection st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-purple-500/15 text-purple-400 border border-purple-500/25"><i class="bi bi-grid-fill"></i></div>
                        <div><h3 class="st-card-title">Category List</h3><p class="st-card-subtitle">Manage item categories</p></div>
                    </div>
                    <p class="st-card-desc">Edit or remove existing item categories across your inventory.</p>
                </div>
                <div class="st-card-btn">Open Category List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(58))
            <a href="{{ url('item/importItem') }}" class="st-card">
                <i class="bi bi-file-earmark-arrow-up st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-cyan-500/15 text-cyan-400 border border-cyan-500/25"><i class="bi bi-upload"></i></div>
                        <div><h3 class="st-card-title">Import Items</h3><p class="st-card-subtitle">Bulk CSV/Excel upload</p></div>
                    </div>
                    <p class="st-card-desc">Import multiple spare parts and accessories in one batch.</p>
                </div>
                <div class="st-card-btn">Open Import Items <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        <a href="{{ url('item/genarateCode') }}" class="st-card">
            <i class="bi bi-qr-code st-watermark"></i>
            <div>
                <div class="st-card-header">
                    <div class="st-icon-badge bg-indigo-500/15 text-indigo-400 border border-indigo-500/25"><i class="bi bi-upc-scan"></i></div>
                    <div><h3 class="st-card-title">QR &amp; Barcodes</h3><p class="st-card-subtitle">Generate item labels</p></div>
                </div>
                <p class="st-card-desc">Generate and print QR/barcode labels for parts and accessories.</p>
            </div>
            <div class="st-card-btn">Open Code Generator <i class="bi bi-arrow-right"></i></div>
        </a>
    </div>
</div>

@include('layouts.footer')
</body>
</html>

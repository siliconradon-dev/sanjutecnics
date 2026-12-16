@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Expenses</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Expenses Management</h1>
        <p class="text-sm text-slate-400 mt-1">Track shop operating costs, bills, and expense categories.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(has_permission(70))
            <a href="{{ url('expenses/addExpense') }}" class="st-card">
                <i class="bi bi-cash-coin st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-rose-500/15 text-rose-400 border border-rose-500/25"><i class="bi bi-plus-circle-fill"></i></div>
                        <div><h3 class="st-card-title">Add Expense</h3><p class="st-card-subtitle">Record new expense</p></div>
                    </div>
                    <p class="st-card-desc">Log a new shop expense with category, amount, and date.</p>
                </div>
                <div class="st-card-btn">Open Add Expense <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(72))
            <a href="{{ url('expenses/expensesList') }}" class="st-card">
                <i class="bi bi-receipt st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-list-check"></i></div>
                        <div><h3 class="st-card-title">Expenses List</h3><p class="st-card-subtitle">View all recorded expenses</p></div>
                    </div>
                    <p class="st-card-desc">Review, filter, and edit recorded shop expenses.</p>
                </div>
                <div class="st-card-btn">Open Expenses List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(71))
            <a href="{{ url('expenses/addExpenseCategory') }}" class="st-card">
                <i class="bi bi-folder-plus st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-amber-500/15 text-amber-400 border border-amber-500/25"><i class="bi bi-tag-fill"></i></div>
                        <div><h3 class="st-card-title">Add Expense Category</h3><p class="st-card-subtitle">Create expense group</p></div>
                    </div>
                    <p class="st-card-desc">Define new categories such as Rent, Utilities, Tools, or Salaries.</p>
                </div>
                <div class="st-card-btn">Open Add Category <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(73))
            <a href="{{ url('expenses/expenseCategoryList') }}" class="st-card">
                <i class="bi bi-tags st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-purple-500/15 text-purple-400 border border-purple-500/25"><i class="bi bi-grid-fill"></i></div>
                        <div><h3 class="st-card-title">Expense Categories</h3><p class="st-card-subtitle">Manage categories</p></div>
                    </div>
                    <p class="st-card-desc">Edit or remove existing expense categories.</p>
                </div>
                <div class="st-card-btn">Open Category List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif
    </div>
</div>

@include('layouts.footer')
</body>
</html>

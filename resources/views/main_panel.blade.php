<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings[6]->value ?? 'SANJU TECHNICS' }} | Main Panel</title>
    <link rel="icon" href="{{ asset($settings[13]->value ?? 'Company Logo/sanju_technics_logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('styles/common.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/sanju-theme.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="flex flex-col min-h-screen text-slate-100">
    @php
        use Carbon\Carbon;
        $hour = Carbon::now()->format('H');
        if ($hour < 12) {
            $greeting = 'Morning';
        } elseif ($hour < 17) {
            $greeting = 'Afternoon';
        } else {
            $greeting = 'Evening';
        }
    @endphp

    <!-- Frosted Glass Top Navigation Bar -->
    <header class="w-full bg-[#111927]/75 backdrop-blur-xl border-b border-white/10 px-6 lg:px-10 py-3 flex items-center justify-between gap-4 sticky top-0 z-40 shadow-xl">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset($siteSetting->company_logo ?? 'Company Logo/sanju_technics_logo.jpg') }}"
                 alt="Sanju Technics Logo"
                 class="h-12 w-12 rounded-full object-cover ring-2 ring-sky-400/70 shadow-lg shadow-sky-500/25">
            <div>
                <h1 class="text-lg font-extrabold tracking-wide text-white leading-tight">
                    <span class="text-sky-400">SANJU</span> TECHNICS
                </h1>
                <p class="text-xs text-slate-400">Your every mobile.. &bull; Repair &amp; POS</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @include('layouts.widgets')

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout"
                    class="px-3.5 py-2 rounded-xl st-glass-pill text-rose-400 hover:bg-rose-500/25 hover:text-white flex items-center gap-2 text-xs font-semibold transition-all">
                    <i class="bi bi-box-arrow-right text-sm"></i>
                    <span class="hidden sm:inline">Logout</span>
                </button>
            </form>
        </div>
    </header>

    <!-- Alerts -->
    <div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-3">
        @if ($errors->any())
            <div class="alert-message st-glass px-4 py-3 text-sm text-rose-300 border-rose-500/40 rounded-2xl mb-4">
                <strong class="font-bold">Error:</strong>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert-message st-glass px-4 py-3 text-sm text-emerald-300 border-emerald-500/40 rounded-2xl mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-message st-glass px-4 py-3 text-sm text-rose-300 border-rose-500/40 rounded-2xl mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Main Frosted Glass Container -->
    <main class="flex-grow max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center">
        <div class="st-glass rounded-3xl p-4 sm:p-6 flex gap-5 w-full">
            <!-- Left Glass Quick-Nav Rail (Desktop) -->
            <aside class="hidden lg:flex flex-col items-center justify-between py-2 pr-4 border-r border-white/10">
                <div class="flex flex-col gap-3">
                    <a href="/dashboard" title="Control Panel"
                        class="w-11 h-11 rounded-full bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-lg shadow-sky-500/30">
                        <i class="bi bi-grid-fill"></i>
                    </a>
                    <a href="{{ route('watch-repair.index') }}" title="Mobile Repair"
                        class="w-11 h-11 rounded-full st-glass-pill text-slate-300 hover:text-sky-400 flex items-center justify-center">
                        <i class="bi bi-tools"></i>
                    </a>
                    @if (has_permission(91))
                        <a href="{{ url('sales/billing') }}" target="_blank" title="POS Billing"
                            class="w-11 h-11 rounded-full st-glass-pill text-slate-300 hover:text-emerald-400 flex items-center justify-center">
                            <i class="bi bi-cart-check-fill"></i>
                        </a>
                    @endif
                    @if (has_permission(17))
                        <a href="{{ url('dash/dash') }}" title="Dashboard"
                            class="w-11 h-11 rounded-full st-glass-pill text-slate-300 hover:text-sky-400 flex items-center justify-center">
                            <i class="bi bi-speedometer2"></i>
                        </a>
                    @endif
                    @if (has_permission(20))
                        <a href="{{ url('stock/stock') }}" title="Inventory & Stock"
                            class="w-11 h-11 rounded-full st-glass-pill text-slate-300 hover:text-indigo-400 flex items-center justify-center">
                            <i class="bi bi-boxes"></i>
                        </a>
                    @endif
                </div>

                <div class="flex flex-col gap-3">
                    @if (has_permission(27))
                        <a href="{{ url('settings/settings') }}" title="Settings"
                            class="w-11 h-11 rounded-full st-glass-pill text-slate-300 hover:text-white flex items-center justify-center">
                            <i class="bi bi-gear-fill"></i>
                        </a>
                    @endif
                </div>
            </aside>

            <!-- Content Area -->
            <div class="flex-1">
                <div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl lg:text-2xl font-bold text-white tracking-tight">
                            {{ $greeting }}, {{ Auth::user()->name ?? 'Admin' }}!
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Manage mobile repairs, spare parts, POS billing, and shop operations.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full st-glass-pill text-xs text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                        SANJU TECHNICS &bull; Online
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    @if (has_permission(17))
                        <a href="{{ url('dash/dash') }}" class="st-card">
                            <i class="bi bi-speedometer2 st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-sky-500/20 text-sky-400 border border-sky-400/30">
                                        <i class="bi bi-speedometer2"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Dashboard</h3>
                                        <p class="st-card-subtitle">Analytics, sales &amp; repair overview</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">View daily revenue, repair job progress, stock alerts, and monthly charts.</p>
                            </div>
                            <div class="st-card-btn">Open Dashboard <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    <a href="{{ route('watch-repair.index') }}" class="st-card">
                        <i class="bi bi-phone-flip st-watermark"></i>
                        <div>
                            <div class="st-card-header">
                                <div class="st-icon-badge bg-cyan-500/20 text-cyan-400 border border-cyan-400/30">
                                    <i class="bi bi-tools"></i>
                                </div>
                                <div>
                                    <h3 class="st-card-title">Mobile Repair</h3>
                                    <p class="st-card-subtitle">Repair jobs, diagnostics &amp; parts</p>
                                </div>
                            </div>
                            <p class="st-card-desc">Create repair tickets, track status, manage phone brands &amp; components, and print job bills.</p>
                        </div>
                        <div class="st-card-btn">Open Mobile Repair <i class="bi bi-arrow-right"></i></div>
                    </a>

                    @if (has_permission(91))
                        <a href="{{ url('sales/billing') }}" target="_blank" class="st-card">
                            <i class="bi bi-receipt-cutoff st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-emerald-500/20 text-emerald-400 border border-emerald-400/30">
                                        <i class="bi bi-cart-check-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">POS Billing</h3>
                                        <p class="st-card-subtitle">Fast checkout &amp; invoice printing</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Process customer sales, apply discounts, hold orders, and print thermal receipts.</p>
                            </div>
                            <div class="st-card-btn">Open POS Billing <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(19))
                        <a href="{{ url('item/item') }}" class="st-card">
                            <i class="bi bi-box-seam st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-amber-500/20 text-amber-400 border border-amber-400/30">
                                        <i class="bi bi-cpu-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Items &amp; Parts</h3>
                                        <p class="st-card-subtitle">Spare parts, accessories &amp; categories</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Add mobile accessories, spare parts, categories, barcodes, and bulk imports.</p>
                            </div>
                            <div class="st-card-btn">Open Items &amp; Parts <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(20))
                        <a href="{{ url('stock/stock') }}" class="st-card">
                            <i class="bi bi-boxes st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-indigo-500/20 text-indigo-400 border border-indigo-400/30">
                                        <i class="bi bi-archive-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Inventory &amp; Stock</h3>
                                        <p class="st-card-subtitle">Track stock levels &amp; adjustments</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Review current stock quantities, update incoming stock, and monitor low stock.</p>
                            </div>
                            <div class="st-card-btn">Open Stock <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(21))
                        <a href="{{ url('sales/sales') }}" class="st-card">
                            <i class="bi bi-graph-up-arrow st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-teal-500/20 text-teal-400 border border-teal-400/30">
                                        <i class="bi bi-bag-check-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Sales &amp; Returns</h3>
                                        <p class="st-card-subtitle">Sales history, returns &amp; dues</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Inspect completed invoices, process item returns, and manage due payments.</p>
                            </div>
                            <div class="st-card-btn">Open Sales <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(23))
                        <a href="{{ url('customers/customers') }}" class="st-card">
                            <i class="bi bi-people st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-pink-500/20 text-pink-400 border border-pink-400/30">
                                        <i class="bi bi-person-lines-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Customers</h3>
                                        <p class="st-card-subtitle">Customer directory &amp; balances</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Register new customers, view contact details, and manage customer records.</p>
                            </div>
                            <div class="st-card-btn">Open Customers <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(24))
                        <a href="{{ url('suppliers/suppliers') }}" class="st-card">
                            <i class="bi bi-truck st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-blue-500/20 text-blue-400 border border-blue-400/30">
                                        <i class="bi bi-truck"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Suppliers</h3>
                                        <p class="st-card-subtitle">Parts vendors &amp; distributors</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Manage business partners, supplier contacts, and vendor imports.</p>
                            </div>
                            <div class="st-card-btn">Open Suppliers <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(25))
                        <a href="{{ url('expenses/expenses') }}" class="st-card">
                            <i class="bi bi-wallet2 st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-rose-500/20 text-rose-400 border border-rose-400/30">
                                        <i class="bi bi-cash-stack"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Expenses</h3>
                                        <p class="st-card-subtitle">Shop bills &amp; expense categories</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Record daily shop expenses, utility bills, and manage expense categories.</p>
                            </div>
                            <div class="st-card-btn">Open Expenses <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(22))
                        <a href="{{ url('users/users') }}" class="st-card">
                            <i class="bi bi-shield-lock st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-purple-500/20 text-purple-400 border border-purple-400/30">
                                        <i class="bi bi-person-badge-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Users &amp; Roles</h3>
                                        <p class="st-card-subtitle">Staff accounts &amp; permissions</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Manage technicians, cashiers, user roles, and access permissions.</p>
                            </div>
                            <div class="st-card-btn">Open Users <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(26))
                        <a href="{{ url('reports/reports') }}" class="st-card">
                            <i class="bi bi-file-earmark-bar-graph st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-orange-500/20 text-orange-400 border border-orange-400/30">
                                        <i class="bi bi-bar-chart-line-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Reports</h3>
                                        <p class="st-card-subtitle">Stock valuation &amp; sales reports</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Generate stock valuation summaries, sales breakdowns, and exportable reports.</p>
                            </div>
                            <div class="st-card-btn">Open Reports <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(94))
                        <a href="{{ url('branch-mgmt/branch-mgmt') }}" class="st-card">
                            <i class="bi bi-diagram-3 st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-lime-500/20 text-lime-400 border border-lime-400/30">
                                        <i class="bi bi-shop-window"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Branches</h3>
                                        <p class="st-card-subtitle">Shop branches &amp; locations</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Configure and manage store branches and location details.</p>
                            </div>
                            <div class="st-card-btn">Open Branches <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif

                    @if (has_permission(27))
                        <a href="{{ url('settings/settings') }}" class="st-card">
                            <i class="bi bi-gear st-watermark"></i>
                            <div>
                                <div class="st-card-header">
                                    <div class="st-icon-badge bg-slate-500/25 text-slate-200 border border-slate-400/30">
                                        <i class="bi bi-sliders"></i>
                                    </div>
                                    <div>
                                        <h3 class="st-card-title">Settings</h3>
                                        <p class="st-card-subtitle">Shop profile, theme &amp; security</p>
                                    </div>
                                </div>
                                <p class="st-card-desc">Update shop name, logo, appearance, and account password settings.</p>
                            </div>
                            <div class="st-card-btn">Open Settings <i class="bi bi-arrow-right"></i></div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelectorAll('.alert-message').forEach(alert => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                });
            }, 4000);
        });
    </script>
</body>

</html>

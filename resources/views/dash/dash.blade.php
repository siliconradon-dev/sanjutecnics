@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-4">
    <!-- Breadcrumbs -->
    <nav class="flex items-center justify-between" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li class="inline-flex items-center gap-2">
                <a href="/dashboard" class="hover:text-sky-400 transition-colors flex items-center gap-1.5">
                    <i class="bi bi-house-door-fill text-sky-400"></i>
                    Main Panel
                </a>
            </li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Dashboard</li>
        </ol>
        <a href="{{ route('watch-repair.index') }}"
           class="px-4 py-2 rounded-lg bg-sky-500 hover:bg-sky-400 text-white text-xs font-semibold transition-all flex items-center gap-2 shadow-md shadow-sky-500/20">
            <i class="bi bi-plus-circle"></i>
            New Mobile Repair
        </a>
    </nav>

    <!-- Financial KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-5 flex items-center gap-4 hover:border-sky-500/50 transition-all">
            <div class="w-12 h-12 rounded-xl bg-sky-500/15 text-sky-400 border border-sky-500/25 flex items-center justify-center text-xl">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Total Sales Amount</p>
                <h3 class="text-xl font-bold text-white mt-0.5">Rs. {{ number_format($totalSales, 2) }}</h3>
            </div>
        </div>

        <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-5 flex items-center gap-4 hover:border-sky-500/50 transition-all">
            <div class="w-12 h-12 rounded-xl bg-amber-500/15 text-amber-400 border border-amber-500/25 flex items-center justify-center text-xl">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Total Sales Due</p>
                <h3 class="text-xl font-bold text-white mt-0.5">Rs. {{ number_format($totalDue, 2) }}</h3>
            </div>
        </div>

        <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-5 flex items-center gap-4 hover:border-sky-500/50 transition-all">
            <div class="w-12 h-12 rounded-xl bg-rose-500/15 text-rose-400 border border-rose-500/25 flex items-center justify-center text-xl">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Total Expenses Amount</p>
                <h3 class="text-xl font-bold text-white mt-0.5">Rs. {{ number_format($totalExpenses, 2) }}</h3>
            </div>
        </div>

        <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-5 flex items-center gap-4 hover:border-sky-500/50 transition-all">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/25 flex items-center justify-center text-xl">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Today Total Sales</p>
                <h3 class="text-xl font-bold text-white mt-0.5">Rs. {{ number_format($todaySales, 2) }}</h3>
            </div>
        </div>

        <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-5 flex items-center gap-4 hover:border-sky-500/50 transition-all">
            <div class="w-12 h-12 rounded-xl bg-orange-500/15 text-orange-400 border border-orange-500/25 flex items-center justify-center text-xl">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Today Total Expenses</p>
                <h3 class="text-xl font-bold text-white mt-0.5">Rs. {{ number_format($todayExpenses, 2) }}</h3>
            </div>
        </div>

        <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-5 flex items-center gap-4 hover:border-sky-500/50 transition-all">
            <div class="w-12 h-12 rounded-xl bg-cyan-500/15 text-cyan-400 border border-cyan-500/25 flex items-center justify-center text-xl">
                <i class="bi bi-tools"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Mobile Repair Jobs ({{ $pendingRepairs ?? 0 }} Pending)</p>
                <h3 class="text-xl font-bold text-white mt-0.5">{{ $repairCount ?? 0 }} <span class="text-xs font-normal text-emerald-400">({{ $completedRepairs ?? 0 }} Done)</span></h3>
            </div>
        </div>
    </div>

    <!-- Entity Counts Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-[#1a2230] border border-[#2a3444] rounded-xl p-5">
        <div class="flex items-center gap-4 lg:border-r border-[#2a3444] lg:pr-4">
            <div class="w-11 h-11 rounded-lg bg-pink-500/15 text-pink-400 flex items-center justify-center text-xl">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Customers</p>
                <h4 class="text-2xl font-bold text-white">{{ $customerCount }}</h4>
            </div>
        </div>

        <div class="flex items-center gap-4 lg:border-r border-[#2a3444] lg:pr-4">
            <div class="w-11 h-11 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center text-xl">
                <i class="bi bi-truck"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Suppliers</p>
                <h4 class="text-2xl font-bold text-white">{{ $supplierCount }}</h4>
            </div>
        </div>

        <div class="flex items-center gap-4 lg:border-r border-[#2a3444] lg:pr-4">
            <div class="w-11 h-11 rounded-lg bg-indigo-500/15 text-indigo-400 flex items-center justify-center text-xl">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Items &amp; Parts</p>
                <h4 class="text-2xl font-bold text-white">{{ $itemCount }}</h4>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-lg bg-teal-500/15 text-teal-400 flex items-center justify-center text-xl">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400">Sales Invoices</p>
                <h4 class="text-2xl font-bold text-white">{{ $invoiceCount }}</h4>
            </div>
        </div>
    </div>

    <!-- Chart + Stock Alert Toggle -->
    <div class="bg-[#1a2230] border border-[#2a3444] rounded-xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-lg font-bold text-white">Performance &amp; Inventory</h2>
            <div class="inline-flex rounded-lg bg-[#0f141c] p-1 border border-[#2a3444]">
                <button id="chartBtn" class="px-4 py-1.5 rounded-md text-xs font-semibold bg-sky-500 text-white transition-all">
                    Sales Chart
                </button>
                <button id="tableBtn" class="px-4 py-1.5 rounded-md text-xs font-semibold text-slate-300 hover:text-white transition-all">
                    Stock Alert
                </button>
            </div>
        </div>

        <!-- Chart -->
        <div id="chart" class="w-full">
            <div id="labels-chart" class="w-full"></div>
        </div>

        <!-- Stock Alert Table -->
        <div id="table" class="hidden max-h-[340px] overflow-y-auto rounded-lg border border-[#2a3444]">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-[#141b26] text-sky-400 sticky top-0">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Item Name</th>
                        <th class="px-6 py-3">Current Stock</th>
                        <th class="px-6 py-3">Minimum Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php
                            $isLow = $item->quantity <= ($item->minimum_qty ?? 0);
                        @endphp
                        <tr class="{{ $isLow ? 'bg-red-100' : '' }}">
                            <td class="px-6 py-3">{{ $loop->iteration }}</td>
                            <td class="px-6 py-3 font-medium">{{ $item->item_name }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isLow ? 'bg-rose-500/20 text-rose-300' : 'bg-emerald-500/20 text-emerald-300' }}">
                                    {{ $item->quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-3">{{ $item->minimum_qty ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-slate-400">No items found in inventory.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('layouts.footer')

<script>
    const chartBtn = document.getElementById("chartBtn");
    const tableBtn = document.getElementById("tableBtn");
    const chart = document.getElementById("chart");
    const table = document.getElementById("table");

    chartBtn.addEventListener("click", () => {
        chartBtn.classList.add("bg-sky-500", "text-white");
        chartBtn.classList.remove("text-slate-300");
        tableBtn.classList.remove("bg-sky-500", "text-white");
        tableBtn.classList.add("text-slate-300");
        chart.classList.remove("hidden");
        table.classList.add("hidden");
    });

    tableBtn.addEventListener("click", () => {
        tableBtn.classList.add("bg-sky-500", "text-white");
        tableBtn.classList.remove("text-slate-300");
        chartBtn.classList.remove("bg-sky-500", "text-white");
        chartBtn.classList.add("text-slate-300");
        table.classList.remove("hidden");
        chart.classList.add("hidden");
    });

    const monthlySalesData = @json($monthlySales);

    const options = {
        chart: {
            height: 300,
            type: "area",
            fontFamily: "Inter, sans-serif",
            toolbar: { show: false },
            background: "transparent",
        },
        theme: { mode: "dark" },
        xaxis: {
            categories: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
            labels: { style: { colors: '#94a3b8', fontSize: '12px' } },
            axisBorder: { color: '#2a3444' },
            axisTicks: { color: '#2a3444' },
        },
        yaxis: {
            labels: {
                style: { colors: '#94a3b8', fontSize: '12px' },
                formatter: (value) => 'Rs. ' + value.toLocaleString()
            }
        },
        grid: {
            borderColor: '#2a3444',
            strokeDashArray: 4,
        },
        series: [{
            name: "Monthly Sales",
            data: monthlySalesData,
            color: "#0ea5e9",
        }],
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [0, 100]
            }
        },
        dataLabels: { enabled: false },
        stroke: { curve: "smooth", width: 3 },
        tooltip: { theme: "dark" }
    };

    if (document.getElementById("labels-chart") && typeof ApexCharts !== 'undefined') {
        const apexChart = new ApexCharts(document.getElementById("labels-chart"), options);
        apexChart.render();
    }
</script>
</body>
</html>

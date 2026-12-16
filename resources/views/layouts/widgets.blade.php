@php
    $pendingRepairCount = 0;
    $lowStockCount = 0;
    try {
        $pendingRepairCount = \App\Models\WatchRepair::where('status', 'Pending')->count();
        $lowStockCount = \App\Models\Item::whereColumn('quantity', '<=', 'minimum_qty')->count();
    } catch (\Throwable $e) {
        // Ignore if tables unavailable
    }
    $totalAlerts = $pendingRepairCount + $lowStockCount;
@endphp

<div class="flex items-center gap-2.5 flex-wrap">
    <!-- Live Time Clock Pill -->
    <div class="st-glass-pill px-3 py-1.5 rounded-xl flex items-center gap-2 text-xs">
        <i class="bi bi-clock text-sky-400"></i>
        <div class="leading-tight">
            <div id="st-live-clock" class="font-bold text-white tracking-wide">--:--:--</div>
            <div id="st-live-date" class="text-[10px] text-slate-400">---</div>
        </div>
    </div>

    <!-- Weather Pill -->
    <div class="st-glass-pill px-3 py-1.5 rounded-xl hidden sm:flex items-center gap-2 text-xs" title="Local Weather">
        <i id="st-weather-icon" class="bi bi-cloud-sun-fill text-amber-400 text-sm"></i>
        <div class="leading-tight">
            <div id="st-weather-temp" class="font-bold text-white">29°C</div>
            <div id="st-weather-desc" class="text-[10px] text-slate-400">Colombo</div>
        </div>
    </div>

    <!-- Alert Bell + Glassy Alert Box -->
    <div class="relative">
        <button type="button" id="st-alert-btn" onclick="toggleStAlertBox()"
            class="st-raw-btn relative w-10 h-10 rounded-xl st-glass-pill flex items-center justify-center text-slate-200 hover:text-sky-400 hover:border-sky-400/50 transition-all"
            title="System Alerts">
            <i class="bi bi-bell-fill text-base"></i>
            @if ($totalAlerts > 0)
                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center shadow-lg shadow-rose-500/40">
                    {{ $totalAlerts > 99 ? '99+' : $totalAlerts }}
                </span>
            @else
                <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-emerald-400"></span>
            @endif
        </button>

        <!-- Glassy Alert Box Dropdown -->
        <div id="st-alert-box"
            class="hidden absolute right-0 mt-3 w-80 rounded-2xl bg-[#162032]/90 backdrop-blur-2xl border border-white/15 shadow-2xl p-4 z-50">
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-white/10">
                <div class="flex items-center gap-2">
                    <i class="bi bi-bell-fill text-sky-400"></i>
                    <span class="text-sm font-bold text-white">System Alerts</span>
                </div>
                <span class="text-[11px] px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-300 border border-sky-400/30">
                    {{ $totalAlerts }} Active
                </span>
            </div>

            <div class="space-y-2.5 text-xs">
                <a href="{{ route('watch-repair.index', ['status' => 'Pending']) }}"
                   class="flex items-center justify-between p-2.5 rounded-xl bg-white/5 hover:bg-sky-500/15 border border-white/10 transition-all">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center">
                            <i class="bi bi-tools"></i>
                        </span>
                        <div>
                            <div class="font-semibold text-white">Pending Mobile Repairs</div>
                            <div class="text-slate-400 text-[11px]">Jobs waiting for completion</div>
                        </div>
                    </div>
                    <span class="font-bold text-amber-400 text-sm">{{ $pendingRepairCount }}</span>
                </a>

                <a href="{{ url('stock/stock') }}"
                   class="flex items-center justify-between p-2.5 rounded-xl bg-white/5 hover:bg-sky-500/15 border border-white/10 transition-all">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-rose-500/20 text-rose-400 flex items-center justify-center">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </span>
                        <div>
                            <div class="font-semibold text-white">Low Stock Items</div>
                            <div class="text-slate-400 text-[11px]">Parts at or below minimum qty</div>
                        </div>
                    </div>
                    <span class="font-bold text-rose-400 text-sm">{{ $lowStockCount }}</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        function updateClock() {
            const now = new Date();
            const clockEl = document.getElementById('st-live-clock');
            const dateEl = document.getElementById('st-live-date');
            if (clockEl) {
                clockEl.textContent = now.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }
            if (dateEl) {
                dateEl.textContent = now.toLocaleDateString([], {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric'
                });
            }
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Weather lookup (Colombo default, non-blocking)
        const weatherTemp = document.getElementById('st-weather-temp');
        const weatherDesc = document.getElementById('st-weather-desc');
        const weatherIcon = document.getElementById('st-weather-icon');
        if (weatherTemp && typeof fetch === 'function') {
            fetch('https://api.open-meteo.com/v1/forecast?latitude=6.9271&longitude=79.8612&current_weather=true')
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (!data || !data.current_weather) return;
                    const temp = Math.round(data.current_weather.temperature);
                    const code = data.current_weather.weathercode;
                    weatherTemp.textContent = temp + '°C';
                    let label = 'Clear';
                    let iconClass = 'bi bi-sun-fill text-amber-400 text-sm';
                    if (code >= 51 && code <= 82) {
                        label = 'Rainy';
                        iconClass = 'bi bi-cloud-rain-fill text-sky-400 text-sm';
                    } else if (code >= 1 && code <= 48) {
                        label = 'Cloudy';
                        iconClass = 'bi bi-cloud-sun-fill text-amber-400 text-sm';
                    } else if (code >= 95) {
                        label = 'Storm';
                        iconClass = 'bi bi-cloud-lightning-rain-fill text-indigo-400 text-sm';
                    }
                    weatherDesc.textContent = 'LK • ' + label;
                    weatherIcon.className = iconClass;
                })
                .catch(() => {});
        }
    })();

    function toggleStAlertBox() {
        const box = document.getElementById('st-alert-box');
        if (box) box.classList.toggle('hidden');
    }

    document.addEventListener('click', function (e) {
        const box = document.getElementById('st-alert-box');
        const btn = document.getElementById('st-alert-btn');
        if (box && btn && !box.contains(e.target) && !btn.contains(e.target)) {
            box.classList.add('hidden');
        }
    });
</script>

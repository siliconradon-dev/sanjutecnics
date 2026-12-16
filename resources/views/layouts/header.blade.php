<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $settings[6]->value ?? 'SANJU TECHNICS' }} | Mobile Repair & POS</title>
    <link rel="icon" href="{{ asset($settings[13]->value ?? 'Company Logo/sanju_technics_logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('styles/common.css') }}" />
    <link rel="stylesheet" href="{{ asset('styles/sanju-theme.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .clicked {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.9), rgba(37, 99, 235, 0.95)) !important;
            color: white !important;
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(8, 13, 20, 0.88);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        #custom-alert {
            display: none;
        }
        #custom-alert.show {
            display: flex;
        }
        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(255, 255, 255, 0.12);
            border-top-color: #0ea5e9;
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        p.text-sm.leading-5.text-gray-700 {
            padding-right: 10px;
        }
    </style>
</head>
<script>
    let allData = [];
</script>
<body class="min-h-dvh flex flex-col text-slate-100">
    @php
        use Carbon\Carbon;
        $hour = Carbon::now()->format('H');
        if ($hour < 12) {
            $greeting = 'Good Morning!';
        } elseif ($hour < 17) {
            $greeting = 'Good Afternoon!';
        } else {
            $greeting = 'Good Evening!';
        }
    @endphp

    <header class="w-full bg-[#111927]/75 backdrop-blur-xl border-b border-white/10 px-6 lg:px-10 py-3 flex items-center justify-between gap-4 sticky top-0 z-40 shadow-xl">
        <div class="flex items-center gap-3">
            <button onclick="history.go(-1);" title="Go Back"
                class="w-10 h-10 rounded-xl st-glass-pill text-sky-400 hover:bg-sky-500/25 hover:text-white flex items-center justify-center transition-all">
                <i class="bi bi-chevron-left text-lg"></i>
            </button>
            <button onclick="window.location.href = '/dashboard';"
                class="px-3.5 py-2 rounded-xl st-glass-pill text-slate-200 hover:bg-sky-500/25 hover:text-white flex items-center gap-2 text-sm font-medium transition-all">
                <i class="bi bi-grid-1x2-fill text-sky-400"></i>
                <span class="hidden sm:inline">Main Panel</span>
            </button>
        </div>

        <a href="/dashboard" class="flex items-center gap-3 group">
            <img src="{{ asset($siteSetting->company_logo ?? 'Company Logo/sanju_technics_logo.jpg') }}"
                alt="Sanju Technics"
                class="h-11 w-11 rounded-full object-cover ring-2 ring-sky-400/70 shadow-md shadow-sky-500/25 group-hover:scale-105 transition-transform">
            <div class="hidden lg:flex flex-col">
                <span class="text-sm font-extrabold tracking-wide text-white">
                    <span class="text-sky-400">SANJU</span> TECHNICS
                </span>
                <span class="text-[11px] text-slate-400 tracking-wider">Your every mobile..</span>
            </div>
        </a>

        <div class="flex items-center gap-3">
            @include('layouts.widgets')

            <div class="hidden xl:flex flex-col items-end text-right pl-2 border-l border-white/10">
                <span class="text-xs font-semibold text-white">{{ $greeting }}</span>
                <span class="text-[11px] text-slate-400">{{ Auth::user()->name ?? ($siteSetting->site_name ?? 'SANJU TECHNICS') }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout"
                    class="w-10 h-10 rounded-xl st-glass-pill text-rose-400 hover:bg-rose-500/25 hover:text-white flex items-center justify-center transition-all">
                    <i class="bi bi-box-arrow-right text-lg"></i>
                </button>
            </form>
        </div>
    </header>

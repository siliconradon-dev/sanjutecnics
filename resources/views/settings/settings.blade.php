@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Settings</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">System Settings</h1>
        <p class="text-sm text-slate-400 mt-1">Configure shop branding, appearance, branches, and security.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(has_permission(68))
            <a href="{{ url('settings/siteSettings') }}" class="st-card">
                <i class="bi bi-shop st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-building-gear"></i></div>
                        <div><h3 class="st-card-title">Site Settings</h3><p class="st-card-subtitle">Shop name, contact &amp; logo</p></div>
                    </div>
                    <p class="st-card-desc">Update Sanju Technics shop title, contact number, and company logo.</p>
                </div>
                <div class="st-card-btn">Open Site Settings <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if (has_permission(82))
            <a href="{{ url('settings/changeSite') }}" class="st-card">
                <i class="bi bi-palette st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-cyan-500/15 text-cyan-400 border border-cyan-500/25"><i class="bi bi-palette-fill"></i></div>
                        <div><h3 class="st-card-title">Theme &amp; Preferences</h3><p class="st-card-subtitle">Colors, URLs &amp; icons</p></div>
                    </div>
                    <p class="st-card-desc">Customize header/footer colors, company address, and login theme.</p>
                </div>
                <div class="st-card-btn">Open Theme Settings <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(69))
            <a href="{{ url('settings/changePassword') }}" class="st-card">
                <i class="bi bi-shield-lock st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-amber-500/15 text-amber-400 border border-amber-500/25"><i class="bi bi-key-fill"></i></div>
                        <div><h3 class="st-card-title">Change Password</h3><p class="st-card-subtitle">Account security</p></div>
                    </div>
                    <p class="st-card-desc">Update your login password to keep your account secure.</p>
                </div>
                <div class="st-card-btn">Open Change Password <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        <a href="{{ url('settings/addBranch') }}" class="st-card">
            <i class="bi bi-diagram-3 st-watermark"></i>
            <div>
                <div class="st-card-header">
                    <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-shop-window"></i></div>
                    <div><h3 class="st-card-title">Add Branch</h3><p class="st-card-subtitle">Store locations</p></div>
                </div>
                <p class="st-card-desc">Configure branch details for your mobile repair shop.</p>
            </div>
            <div class="st-card-btn">Open Add Branch <i class="bi bi-arrow-right"></i></div>
        </a>
    </div>
</div>

@include('layouts.footer')
</body>
</html>

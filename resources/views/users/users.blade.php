@include('layouts.header')

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 flex-grow">
    <nav class="flex items-center justify-between mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 text-sm text-slate-400">
            <li><a href="/dashboard" class="hover:text-sky-400 flex items-center gap-1.5"><i class="bi bi-house-door-fill text-sky-400"></i> Main Panel</a></li>
            <li><i class="bi bi-chevron-right text-xs text-slate-600"></i></li>
            <li class="text-white font-medium">Users &amp; Roles</li>
        </ol>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Users &amp; Access Control</h1>
        <p class="text-sm text-slate-400 mt-1">Manage staff accounts, roles, and system permissions.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if(has_permission(29))
            <a href="{{ url('users/addUsers') }}" class="st-card">
                <i class="bi bi-person-plus st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-sky-500/15 text-sky-400 border border-sky-500/25"><i class="bi bi-person-plus-fill"></i></div>
                        <div><h3 class="st-card-title">Add User</h3><p class="st-card-subtitle">Create staff account</p></div>
                    </div>
                    <p class="st-card-desc">Add a new technician, cashier, or manager account.</p>
                </div>
                <div class="st-card-btn">Open Add User <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(32))
            <a href="{{ url('users/usersList') }}" class="st-card">
                <i class="bi bi-people st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/25"><i class="bi bi-person-lines-fill"></i></div>
                        <div><h3 class="st-card-title">Users List</h3><p class="st-card-subtitle">Manage staff accounts</p></div>
                    </div>
                    <p class="st-card-desc">View, edit, or toggle active status of system users.</p>
                </div>
                <div class="st-card-btn">Open Users List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(30))
            <a href="{{ url('users/addRole') }}" class="st-card">
                <i class="bi bi-shield-plus st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-purple-500/15 text-purple-400 border border-purple-500/25"><i class="bi bi-shield-fill-plus"></i></div>
                        <div><h3 class="st-card-title">Add Role</h3><p class="st-card-subtitle">Create access role</p></div>
                    </div>
                    <p class="st-card-desc">Define a new role and assign module permissions.</p>
                </div>
                <div class="st-card-btn">Open Add Role <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(33))
            <a href="{{ url('users/rolesList') }}" class="st-card">
                <i class="bi bi-shield-check st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-indigo-500/15 text-indigo-400 border border-indigo-500/25"><i class="bi bi-shield-lock-fill"></i></div>
                        <div><h3 class="st-card-title">Roles List</h3><p class="st-card-subtitle">Configure role permissions</p></div>
                    </div>
                    <p class="st-card-desc">Inspect and update existing user roles and permissions.</p>
                </div>
                <div class="st-card-btn">Open Roles List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(31))
            <a href="{{ url('users/addPermission') }}" class="st-card">
                <i class="bi bi-key st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-amber-500/15 text-amber-400 border border-amber-500/25"><i class="bi bi-key-fill"></i></div>
                        <div><h3 class="st-card-title">Add Permission</h3><p class="st-card-subtitle">Register permission</p></div>
                    </div>
                    <p class="st-card-desc">Create a new granular permission key.</p>
                </div>
                <div class="st-card-btn">Open Add Permission <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif

        @if(has_permission(34))
            <a href="{{ url('users/permissionList') }}" class="st-card">
                <i class="bi bi-list-check st-watermark"></i>
                <div>
                    <div class="st-card-header">
                        <div class="st-icon-badge bg-cyan-500/15 text-cyan-400 border border-cyan-500/25"><i class="bi bi-card-checklist"></i></div>
                        <div><h3 class="st-card-title">Permissions List</h3><p class="st-card-subtitle">View all permissions</p></div>
                    </div>
                    <p class="st-card-desc">Browse and manage registered system permissions.</p>
                </div>
                <div class="st-card-btn">Open Permissions List <i class="bi bi-arrow-right"></i></div>
            </a>
        @endif
    </div>
</div>

@include('layouts.footer')
</body>
</html>

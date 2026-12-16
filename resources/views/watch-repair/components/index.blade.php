{{-- filepath: resources/views/watch-repair/components/index.blade.php --}}
@include('layouts.header')
<div class="h-5/6 max-lg:h-fit flex flex-col grow">
    <!-- Breadcrumbs -->
    <div class="px-12 py-5 max-sm:px-6">
        <nav class="flex max-md:flex-col" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse w-full">
                <li class="inline-flex items-center">
                    <p class="inline-flex items-center text-sm font-medium text-gray-700">
                        <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                        </svg>
                        Main Panel
                    </p>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <a href="{{ route('watch-repair.index') }}"
                            class="text-sm font-medium text-gray-700 ms-1 md:ms-2 hover:text-blue-600">Mobile Repair</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">{{ $title }}</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Component Type Selector -->
    <div class="px-12 py-5 max-sm:px-6">
        <div class="bg-white p-4 rounded-lg shadow-md border">
            <h2 class="text-lg font-semibold mb-4 text-gray-800">Manage Mobile Repair Components</h2>
            <div class="flex flex-wrap gap-2 mb-4">
                <a href="{{ route('watch-components.index', ['component_type' => 'battery']) }}"
                    class="px-4 py-2 rounded-lg {{ $componentType == 'battery' ? 'bg-sky-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Battery Types
                </a>
                <a href="{{ route('watch-components.index', ['component_type' => 'movement']) }}"
                    class="px-4 py-2 rounded-lg {{ $componentType == 'movement' ? 'bg-sky-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Display / Screen Types
                </a>
                <a href="{{ route('watch-components.index', ['component_type' => 'circuit']) }}"
                    class="px-4 py-2 rounded-lg {{ $componentType == 'circuit' ? 'bg-sky-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    IC / Board Types
                </a>
                <a href="{{ route('watch-components.index', ['component_type' => 'coil']) }}"
                    class="px-4 py-2 rounded-lg {{ $componentType == 'coil' ? 'bg-sky-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Flex / Coil Types
                </a>
                <a href="{{ route('watch-components.index', ['component_type' => 'strap']) }}"
                    class="px-4 py-2 rounded-lg {{ $componentType == 'strap' ? 'bg-sky-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Back Glass / Frame Types
                </a>

                <a href="{{ route('watch-components.index', ['component_type' => 'brand']) }}"
                    class="px-4 py-2 rounded-lg {{ $componentType == 'brand' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Phone Brands
                </a>
            </div>
        </div>
    </div>

    <!-- Add New Component Form -->
    <div class="px-12 py-5 max-sm:px-6">
        <div class="bg-white p-6 rounded-lg shadow-md border">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Add New {{ ucfirst($componentType) }} Type</h3>

            <!-- Success/Error Messages -->
            @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('watch-components.store') }}">
                @csrf
                <input type="hidden" name="component_type" value="{{ $componentType }}">

                <div class="flex items-end gap-4">
                    <div class="flex-1">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{
                            ucfirst($componentType) }} Type Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter {{ $componentType }} type name">
                    </div>
                    <div>
                        <button type="submit"
                            class="px-6 py-2 bg-[{{ $settings[7]->value ?? '#3B82F6' }}] text-white rounded-lg hover:opacity-90">
                            Add {{ ucfirst($componentType) }} Type
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Search and Filter Controls -->
    <div class="px-12 py-5 max-sm:px-6">
        <form method="GET" action="{{ route('watch-components.index') }}"
            class="flex flex-wrap items-center justify-between w-full gap-3 max-md:flex-col">
            <input type="hidden" name="component_type" value="{{ $componentType }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search {{ $componentType }} types..."
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block py-3 px-2.5 w-[300px] max-md:w-full" />

            <div class="flex items-center space-x-3 max-md:w-full">
                <label for="per_page" class="text-sm text-nowrap m-0">Per page</label>
                <input type="number" name="per_page" value="{{ $perPage }}" min="1"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg py-3 px-2.5 max-md:w-full"
                    placeholder="30" />
                <button type="submit"
                    class="py-3 px-5 bg-[{{ $settings[7]->value ?? '#3B82F6' }}] text-white rounded-lg text-sm max-md:w-full">Search</button>
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="flex flex-col flex-grow px-12 py-5 overflow-y-auto bg-white max-sm:px-6 min-h-[300px]">
        <div class="relative overflow-x-auto max-h-[600px]">
            <table id="componentsTable" class="w-full text-sm text-left text-gray-500 border-collapse rtl:text-right">
                <thead class="text-xs text-white uppercase bg-[{{ $settings[7]->value ?? '#3B82F6' }}]">
                    <tr>
                        <th scope="col" class="px-4 py-2 rounded-tl-lg">#</th>
                        <th scope="col" class="px-4 py-2">{{ ucfirst($componentType) }} Type Name</th>
                        <th scope="col" class="px-4 py-2">Created Date</th>
                        <th scope="col" class="px-4 py-2 rounded-tr-lg">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($components as $key => $component)
                    <tr class="text-black bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-2 font-medium">{{ $components->firstItem() + $key }}</td>
                        <td class="px-4 py-2 font-semibold">{{ $component->name }}</td>
                        <td class="px-4 py-2">{{ $component->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2">
                            <div class="flex flex-wrap gap-2">
                                <button
                                    onclick="editComponent({{ $component->id }}, '{{ $component->name }}', '{{ $componentType }}')"
                                    class="px-2 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</button>
                                <form method="POST" action="{{ route('watch-components.destroy', $component->id) }}"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="component_type" value="{{ $componentType }}">
                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this {{ $componentType }} type?')"
                                        class="px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No {{ $componentType }} types found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination controls -->
            <div class="flex justify-center md:justify-end items-center gap-2 mt-4">
                {{ $components->links() }}
            </div>
        </div>
    </div>

    @include('layouts.footer')
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Edit Component Type</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="component_type" id="edit_component_type">

                <div class="mb-4">
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Component Type Name
                        <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 bg-[{{ $settings[7]->value ?? '#3B82F6' }}] text-white rounded-lg hover:opacity-90">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Edit component function
    function editComponent(id, name, componentType) {
        document.getElementById('editForm').action = `/watch-components/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_component_type').value = componentType;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Auto-hide messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-section, .bg-green-100, .bg-red-100');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
</script>
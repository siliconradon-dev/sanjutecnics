@include('layouts.header')
<div class="h-5/6 max-lg:h-fit flex flex-col grow">
    <!-- Breadcrumbs -->
    <div class="px-12 py-5 max-sm:px-6">
        <nav class="flex max-md:flex-col" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse w-full">
                <li class="inline-flex items-center">
                    <a href="{{ route('watch-repair.index') }}"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                        </svg>
                        Mobile Repair
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Edit Job</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Edit Form Section -->
    <div class="px-12 py-5 max-sm:px-6">
        <div class="bg-white p-6 rounded-lg shadow-md border">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Edit Mobile Repair Job - {{ $watchRepair->job_no }}</h2>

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

            <form method="POST" action="{{ route('watch-repair.update', $watchRepair) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <!-- Job Number -->
                    <div>
                        <label for="job_no" class="block text-sm font-medium text-gray-700 mb-2">Job No <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="job_no" id="job_no" value="{{ old('job_no', $watchRepair->job_no) }}"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Customer Name -->
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Customer Name
                            <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name" id="customer_name"
                            value="{{ old('customer_name', $watchRepair->customer_name) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Customer Mobile -->
                    <div>
                        <label for="customer_mobile" class="block text-sm font-medium text-gray-700 mb-2">Customer
                            Mobile <span class="text-red-500">*</span></label>
                        <div class="flex gap-2 custom-select max-lg:flex-col">
                            <input type="text" name="customer_mobile" id="customer_mobile"
                                value="{{ old('customer_mobile', $watchRepair->customer_mobile) }}" required
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter mobile number">
                            <select id="customer_select" onchange="selectExistingCustomer()" class="hidden">
                                <option value="">Select Existing Customer</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->contact_number }}"
                                    data-name="{{ $customer->customer_name }}" {{ $customer->contact_number ==
                                    $watchRepair->customer_mobile ? 'selected' : '' }}>
                                    {{ $customer->customer_name }} - {{ $customer->contact_number }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <small class="text-gray-500 text-xs mt-1">Enter mobile number or select from existing
                            customers</small>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <!-- Item Description -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="item_description" class="block text-sm font-medium text-gray-700">Item
                                Description <span class="text-red-500">*</span></label>
                            <button type="button" onclick="openBrandModal()"
                                class="px-2 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Add Brand
                            </button>
                        </div>
                        <textarea name="item_description" id="item_description" rows="3" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('item_description', $watchRepair->item_description) }}</textarea>
                    </div>

                    <!-- Repair Description -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="repair_description" class="block text-sm font-medium text-gray-700">Repair
                                Description <span class="text-red-500">*</span></label>
                            <button type="button" onclick="openComponentModal('repair')"
                                class="px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Add Component
                            </button>
                        </div>
                        <textarea name="repair_description" id="repair_description" rows="3" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('repair_description', $watchRepair->repair_description) }}</textarea>
                    </div>
                </div>

                <!-- Image Upload Field -->
                <div class="mb-4">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Upload Image</label>

                    @if($watchRepair->image)
                    <div class="mb-2">
                        <img id="imageThumb" src="{{ asset($watchRepair->image) }}" alt="Current Image"
                            class="w-32 h-32 object-cover rounded border">
                        <p class="text-xs text-gray-500 mt-1">Current image (will be replaced if you upload a new one)
                        </p>
                    </div>
                    @endif

                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <small class="text-gray-500 text-xs mt-1">Accepted formats: JPG, PNG, GIF (Max: 2MB)</small>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <!-- Job Fee -->
                    <div>
                        <label for="job_fee" class="block text-sm font-medium text-gray-700 mb-2">Job Fee <span
                                class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="job_fee" id="job_fee" min="0"
                            value="{{ old('job_fee', $watchRepair->job_fee) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Advance Fee -->
                    <div>
                        <label for="advance_fee" class="block text-sm font-medium text-gray-700 mb-2">Advance
                            Fee</label>
                        <input type="number" step="0.01" name="advance_fee" id="advance_fee" min="0"
                            value="{{ old('advance_fee', $watchRepair->advance_fee) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status <span
                                class="text-red-500">*</span></label>
                        <select name="status" id="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="Pending" {{ old('status', $watchRepair->status) == 'Pending' ? 'selected' :
                                '' }}>Pending</option>
                            <option value="Complete" {{ old('status', $watchRepair->status) == 'Complete' ? 'selected' :
                                '' }}>Complete</option>
                            <option value="Impossible" {{ old('status', $watchRepair->status) == 'Impossible' ?
                                'selected' : '' }}>Impossible</option>
                        </select>
                    </div>

                    <!-- Completion Date -->
                    <div>
                        <label for="completion_date" class="block text-sm font-medium text-gray-700 mb-2">Completion
                            Date</label>
                        <input type="date" name="completion_date" id="completion_date"
                            value="{{ old('completion_date', $watchRepair->completion_date ? $watchRepair->completion_date->format('Y-m-d') : '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="flex justify-between max-md:flex-col max-md:space-y-3">
                    <a href="{{ route('watch-repair.index') }}"
                        class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 text-center">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-[{{ $settings[7]->value}}] text-white rounded-lg hover:bg-blue-700">
                        Update Repair Job
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="flex-grow"></div>

    @include('layouts.footer')
</div>

@include('watch-repair.components.logic')

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="../../../scripts/common.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/2.3.4/purify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('imageThumb');
            img.src = e.target.result;
            img.style.display = 'block';
            img.classList.add('w-32', 'h-32', 'object-cover', 'rounded', 'border', 'mt-2');
        };
        if (file) {
            reader.readAsDataURL(file);
        }
    });

    // Auto-hide messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);

    // Customer data for auto-fill
    const customers = @json($customers);

    // Function to select existing customer from dropdown
    function selectExistingCustomer() {
        const select = document.getElementById('customer_select');
        const nameInput = document.getElementById('customer_name');
        const mobileInput = document.getElementById('customer_mobile');
        
        if (select.value) {
            mobileInput.value = select.value;
            const selectedOption = select.options[select.selectedIndex];
            nameInput.value = selectedOption.dataset.name;
        }
    }

    // Auto-fill customer name when mobile number is entered
    document.getElementById('customer_mobile').addEventListener('input', function() {
        const mobile = this.value.trim();
        const nameInput = document.getElementById('customer_name');
        
        if (mobile.length >= 10) { // Check when mobile has at least 10 digits
            const customer = customers.find(c => c.contact_number === mobile);
            if (customer) {
                nameInput.value = customer.customer_name;
                nameInput.style.backgroundColor = '#e6f7ff'; // Light blue background
                nameInput.title = 'Existing customer found';
            } else {
                nameInput.style.backgroundColor = '#fff2e6'; // Light orange background
                nameInput.title = 'New customer will be created';
            }
        } else {
            nameInput.style.backgroundColor = '';
            nameInput.title = '';
        }
    });

    // Reset customer select when manual input is changed
    document.getElementById('customer_mobile').addEventListener('input', function() {
        if (this.value !== document.getElementById('customer_select').value) {
            document.getElementById('customer_select').value = '';
        }
    });
</script>
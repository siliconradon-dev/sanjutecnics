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
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Mobile Repair</p>
                    </div>
                </li>
            </ol>
            <!-- Buttons -->
            <div class="flex flex-wrap justify-end max-md:justify-center w-full gap-2 px-6 py-3 max-sm:px-6">
                <a href="{{ route('watch-components.index') }}" target="_blank"
                    class="px-3 py-2 text-xs text-white bg-purple-600 rounded-lg max-sm:px-2 max-sm:py-1 hover:bg-purple-700">
                    Manage Components
                </a>
                <button id="copyButton"
                    class="px-3 py-2 text-xs text-white bg-black rounded-lg max-sm:px-2 max-sm:py-1">Copy</button>
                <button class="px-3 py-2 text-xs text-white bg-black rounded-lg max-sm:px-2 max-sm:py-1"
                    onclick="exportTableToCSV('repairTable.csv')">CSV</button>
                <button class="px-3 py-2 text-xs text-white bg-black rounded-lg max-sm:px-2 max-sm:py-1"
                    onclick="exportTableToExcel('repairTable.xlsx')">Excel</button>
                <button class="px-3 py-2 text-xs text-white bg-black rounded-lg max-sm:px-2 max-sm:py-1"
                    onclick="exportTableToPDF()">PDF</button>
            </div>
        </nav>
    </div>

    <!-- Form Section -->
    <div class="px-12 py-5 max-sm:px-6">
        <div class="bg-white p-6 rounded-lg shadow-md border">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">New Mobile Repair Job</h2>

            <!-- Success/Error Messages -->
            @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 alert-section border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 alert-section text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('watch-repair.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                    <!-- Job Number -->
                    <div>
                        <label for="job_no" class="block text-sm font-medium text-gray-700 mb-2">Job No</label>
                        <input type="text" name="job_no" id="job_no" value="{{ old('job_no') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Leave empty for auto-generation">
                    </div>

                    <!-- Customer Name -->
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Customer Name
                            <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Customer Mobile -->
                    <div>
                        <label for="customer_mobile" class="block text-sm font-medium text-gray-700 mb-2">Customer
                            Mobile <span class="text-red-500">*</span></label>
                        <div class="flex gap-2 custom-select max-lg:flex-col">
                            <input type="text" name="customer_mobile" id="customer_mobile"
                                value="{{ old('customer_mobile') }}" required
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter mobile number">
                            <select id="customer_select" onchange="selectExistingCustomer()" class="hidden">
                                <option value="">Select Existing Customer</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->contact_number }}"
                                    data-name="{{ $customer->customer_name }}">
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
                            <div class="flex gap-2">
                                <button type="button" onclick="openBrandModal()"
                                    class="px-2 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Add Brand
                                </button>
                                {{-- <button type="button" onclick="openComponentModal('item')"
                                    class="px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Add Component
                                </button> --}}
                            </div>
                        </div>
                        <textarea name="item_description" id="item_description" rows="3" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('item_description') }}</textarea>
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
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('repair_description') }}</textarea>
                    </div>
                </div>

                <!-- Image Upload Field -->
                <div class="mb-4">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Upload Image
                        (Optional)</label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <img id="imageThumb" src="" alt="">
                    <small class="text-gray-500 text-xs mt-1">Accepted formats: JPG, PNG, GIF (Max: 2MB)</small>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <!-- Job Fee -->
                    <div>
                        <label for="job_fee" class="block text-sm font-medium text-gray-700 mb-2">Job Fee</label>
                        <input type="number" step="0.01" name="job_fee" id="job_fee" value="{{ old('job_fee', 0) }}"
                            min="0" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Advance Fee -->
                    <div>
                        <label for="advance_fee" class="block text-sm font-medium text-gray-700 mb-2">Advance
                            Fee</label>
                        <input type="number" step="0.01" name="advance_fee" id="advance_fee"
                            value="{{ old('advance_fee', 0) }}" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status <span
                                class="text-red-500">*</span></label>
                        <select name="status" id="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="Pending" {{ old('status')=='Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Complete" {{ old('status')=='Complete' ? 'selected' : '' }}>Complete</option>
                            <option value="Impossible" {{ old('status')=='Impossible' ? 'selected' : '' }}>Impossible
                            </option>
                        </select>
                    </div>

                    <!-- Completion Date -->
                    <div>
                        <label for="completion_date" class="block text-sm font-medium text-gray-700 mb-2">Completion
                            Date</label>
                        <input type="date" name="completion_date" id="completion_date"
                            value="{{ old('completion_date') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-6 py-2 bg-[{{ $settings[7]->value ?? '#0ea5e9' }}] text-white rounded-lg hover:bg-blue-700">
                        Add Repair Job
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search and Filter Controls -->
    <div class="px-12 py-5 max-sm:px-6">
        <form method="GET" action="{{ route('watch-repair.index') }}"
            class="flex flex-wrap items-center justify-between w-full gap-3 max-md:flex-col">
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Search by job no, customer name, mobile..."
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block py-3 px-2.5 w-[300px] max-md:w-full" />

            <div class="flex items-center space-x-3 max-md:w-full">
                <select name="status"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg py-3 px-2.5">
                    <option value="">All Status</option>
                    <option value="Pending" {{ $selectedStatus=='Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Complete" {{ $selectedStatus=='Complete' ? 'selected' : '' }}>Complete</option>
                    <option value="Impossible" {{ $selectedStatus=='Impossible' ? 'selected' : '' }}>Impossible</option>
                </select>

                <label for="per_page" class="text-sm text-nowrap m-0">Per page</label>
                <input type="number" name="per_page" value="{{ $perPage }}" min="1"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg py-3 px-2.5 max-md:w-full"
                    placeholder="30" />
                <button type="submit"
                    class="py-3 px-5 bg-[{{ $settings[7]->value ?? '#0ea5e9' }}] text-white rounded-lg text-sm max-md:w-full">Search</button>
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="flex flex-col flex-grow px-12 py-5 overflow-y-auto bg-white max-sm:px-6 min-h-[300px]">
        <div class="relative overflow-x-auto max-h-[600px]">
            <table id="repairTable" class="w-full text-sm text-left text-gray-500 border-collapse rtl:text-right">
                <thead class="text-xs text-white uppercase bg-[{{ $settings[7]->value}}]">
                    <tr>
                        <th scope="col" class="px-4 py-2 rounded-tl-lg">#</th>
                        <th scope="col" class="px-4 py-2">Job No</th>
                        <th scope="col" class="px-4 py-2">Customer</th>
                        <th scope="col" class="px-4 py-2">Mobile</th>
                        <th scope="col" class="px-4 py-2">Item</th>
                        <th scope="col" class="px-4 py-2">Job Fee</th>
                        <th scope="col" class="px-4 py-2">Advance</th>
                        <th scope="col" class="px-4 py-2">Balance</th>
                        <th scope="col" class="px-4 py-2">Status</th>
                        <th scope="col" class="px-4 py-2">Start Date</th>
                        <th scope="col" class="px-4 py-2 rounded-tr-lg">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($repairs as $key => $repair)
                    <tr class="text-black bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-2 font-medium">{{ $repairs->firstItem() + $key }}</td>
                        <td class="px-4 py-2 font-semibold text-blue-600">{{ $repair->job_no }}</td>
                        <td class="px-4 py-2">{{ $repair->customer_name }}</td>
                        <td class="px-4 py-2">{{ $repair->customer_mobile }}</td>
                        <td class="px-4 py-2">{{ Str::limit($repair->item_description, 30) }}</td>
                        <td class="px-4 py-2">{{ number_format($repair->job_fee, 2) }}</td>
                        <td class="px-4 py-2">{{ number_format($repair->advance_fee, 2) }}</td>
                        <td class="px-4 py-2">{{ number_format($repair->remaining_balance, 2) }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 text-xs rounded-full {{ $repair->status_badge_color }}">
                                {{ $repair->status }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $repair->start_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-2">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('watch-repair.show', $repair) }}"
                                    class="px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600">View</a>
                                <a href="{{ route('watch-repair.edit', $repair) }}"
                                    class="px-2 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                                <button onclick="generateCustomerBill({{ json_encode($repair) }})"
                                    class="px-2 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600">Bill</button>
                                <button onclick="generateJobTag({{ json_encode($repair) }})"
                                    class="px-2 py-1 text-xs bg-purple-500 text-white rounded hover:bg-purple-600">Tag</button>
                                @if($repair->status !== 'Returned')
                                <form method="POST" action="{{ route('watch-repair.markAsReturned', $repair) }}"
                                    class="inline">
                                    @csrf
                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to mark this repair job as returned?');"
                                        class="px-2 py-1 text-xs bg-teal-500 text-white rounded hover:bg-teal-600">Mark
                                        Returned</button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('watch-repair.destroy', $repair) }}"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this repair job?');"
                                        class="px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="px-4 py-8 text-center text-gray-500">No repair jobs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination controls -->
            <div class="flex justify-center md:justify-end items-center gap-2 mt-4">
                {{ $repairs->links() }}
            </div>
        </div>
    </div>

    @include('layouts.footer')
</div>

@include('watch-repair.components.logic')

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="../../../scripts/common.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/2.3.4/purify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Handle Mark Returned button with SweetAlert2
    // document.addEventListener('click', function(e) {
    //     // Check if clicked element is a submit button in markAsReturned form
    //     if (e.target.type === 'submit' && e.target.closest('form[action*="markAsReturned"]')) {
    //         e.preventDefault();
            
    //         Swal.fire({
    //             title: 'Mark as Returned?',
    //             text: 'This will mark the item as fully paid and returned to customer.',
    //             icon: 'warning',
    //             showCancelButton: true,
    //             confirmButtonColor: '#14b8a6',
    //             cancelButtonColor: '#6b7280',
    //             confirmButtonText: 'Yes, mark as returned',
    //             cancelButtonText: 'Cancel'
    //         }).then((result) => {
    //             if (result.isConfirmed) {
    //                 form.submit();
    //             }
    //         });
    //     }
        
    //     // Check if clicked element is a submit button in destroy form
    //     if (e.target.type === 'submit' && e.target.closest('form[action*="destroy"]')) {
    //         e.preventDefault();
            
    //         Swal.fire({
    //             title: 'Delete Repair Job?',
    //             text: 'Are you sure you want to delete this repair job? This action cannot be undone.',
    //             icon: 'warning',
    //             showCancelButton: true,
    //             confirmButtonColor: '#ef4444',
    //             cancelButtonColor: '#6b7280',
    //             confirmButtonText: 'Yes, delete it',
    //             cancelButtonText: 'Cancel'
    //         }).then((result) => {
    //             if (result.isConfirmed) {
    //                 form.submit();
    //             }
    //         });
    //     }
    // });

    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const thumb = document.getElementById('imageThumb');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                thumb.src = e.target.result;
                thumb.style.maxWidth = '150px';
                thumb.style.maxHeight = '150px';
                thumb.style.marginTop = '10px';
            }
            reader.readAsDataURL(file);
        } else {
            thumb.src = '';
        }
    });

    // Copy table data
    document.getElementById('copyButton').addEventListener('click', function() {
        const table = document.getElementById('repairTable');
        let data = '';

        for (let i = 0; i < table.rows.length; i++) {
            let row = table.rows[i];
            let rowData = [];

            for (let j = 0; j < row.cells.length - 1; j++) { // Exclude actions column
                rowData.push(row.cells[j].innerText.trim());
            }
            data += rowData.join('\t') + '\n';
        }

        navigator.clipboard.writeText(data).then(() => {
            alert('Table data copied to clipboard!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    });

    // Export functions
    function exportTableToCSV(filename) {
        const rows = document.querySelectorAll("#repairTable tr");
        let csvContent = "";

        rows.forEach(row => {
            const cols = Array.from(row.querySelectorAll("th, td"));
            const rowContent = cols
                .slice(0, -1) // Exclude actions column
                .map(col => col.textContent.trim())
                .join(",");
            csvContent += rowContent + "\n";
        });

        const blob = new Blob([csvContent], { type: "text/csv" });
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function exportTableToExcel(filename) {
        const table = document.getElementById("repairTable");
        const clonedTable = table.cloneNode(true);

        // Remove actions column
        const rows = clonedTable.rows;
        for (let i = 0; i < rows.length; i++) {
            rows[i].deleteCell(-1);
        }

        const worksheet = XLSX.utils.table_to_sheet(clonedTable);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, "MobileRepairs");
        XLSX.writeFile(workbook, filename);
    }

    function exportTableToPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        const table = document.getElementById('repairTable');
        const rows = [];
        const tableRows = table.querySelectorAll('tr');

        tableRows.forEach((row) => {
            const cols = row.querySelectorAll('td, th');
            const rowData = [];

            cols.forEach((col, index) => {
                if (index !== cols.length - 1) { // Skip actions column
                    rowData.push(col.innerText);
                }
            });

            if (rowData.length > 0) {
                rows.push(rowData);
            }
        });

        doc.autoTable({
            head: [rows[0]],
            body: rows.slice(1),
        });

        doc.save('mobile-repairs.pdf');
    }

    // Auto-hide messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-section');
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
                nameInput.style.backgroundColor = 'rgba(14, 165, 233, 0.18)';
                nameInput.title = 'Existing customer found';
            } else {
                nameInput.style.backgroundColor = 'rgba(245, 158, 11, 0.18)';
                nameInput.title = 'New customer will be created';
            }
        } else {
            nameInput.style.backgroundColor = '';
            nameInput.title = '';
        }
    });

    // Reset customer select when manual input is changed
    document.getElementById('customer_mobile').addEventListener('input', function() {
        document.getElementById('customer_select').value = '';
    });
</script>

{{-- Include the bill generation component --}}
@include('watch-repair.bill-component')
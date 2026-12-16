@include('layouts.header')
<div class="flex flex-col flex-grow max-lg:h-fit">
    <!--breadcrumbs-->
    <div class="px-12 pt-5 max-sm:px-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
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
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Edit Product</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!--main panel-->
    <div class="p-6">
        <div class="flex flex-col border-2 h-full rounded-lg p-6">
            <form action="{{ route('update_product', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label for="item_name" class="block mb-2 text-sm font-medium text-black">Product Name</label>
                        <input type="text" id="item_name" name="name" value="{{ old('name', $product->name) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Product name" required />
                    </div>
                    <div>
                        <label for="price" class="block mb-2 text-sm font-medium text-black">Price</label>
                        <input type="number" id="price" min="0" step="0.01" name="price"
                            value="{{ old('price', $product->price) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Price" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="description" class="block mb-2 text-sm font-medium text-black">Description</label>
                    <textarea id="description" name="desc"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Description" rows="3">{{ old('desc', $product->description) }}</textarea>
                </div>
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label for="cost" class="block mb-2 text-sm font-medium text-black">Cost</label>
                        <input type="number" id="cost" min="0" name="cost" value="{{ old('cost', $product->cost) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Cost" required />
                    </div>
                    <!--custom select-->
                    {{-- <div class="custom-select space-y-1 pt-0">
                        <label class="text-sm font-medium text-gray-700 mt-0">Category</label>
                        <select id="category_insert" name="category"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 hidden">
                            <option value="statue" {{ $product->category == "statue" ? 'selected' : '' }}>Statue</option>
                            <option value="flower" {{ $product->category == "flower" ? 'selected' : '' }}>Flower</option>
                        </select>
                    </div> --}}
                    <!--custom select-->
                    <div class="custom-select space-y-1 pt-0">
                        <div class="flex justify-between">
                            <label class="text-sm font-medium text-gray-700 mt-0">Category</label>
                            <button type="button" class="bg-blue-500 text-white rounded px-3 py-0"
                                onclick="openModal();">+</button>
                        </div>

                        <select id="category_insert" name="category"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 hidden">
                            <option value="">Please select a category</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->categories }}" {{ $product->category == $category->categories ? 'selected' : '' }}>
                                {{ $category->categories }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid gap-6 mb-6 md:grid-cols-1">
                    <div class="hidden">
                        <label for="quantity" class="block mb-2 text-sm font-medium text-black">Quantity</label>
                        <input type="number" id="quantity" min="0" name="qty"
                            value="{{ old('qty', $product->quantity) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Quantity" required />
                    </div>
                    <div>
                        <label for="min_quantity" class="block mb-2 text-sm font-medium text-black">Minimum
                            Quantity</label>
                        <input type="number" id="min_quantity" min="0" name="min_qty"
                            value="{{ old('min_qty', $product->min_quantity) }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Minimum Quantity" required />
                    </div>
                </div>
                <div class="grid sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-black">Current Image</label>
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-32 object-contain border border-gray-300 rounded-lg mb-4">
                    </div>
                    <div class="w-full mb-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-black">New Image</label>
                        <label for="dropzone-file"
                            class="flex flex-col items-center justify-center w-full flex-grow border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                            <div class="flex flex-col items-center justify-center pt-5 pb-4">
                                <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                </svg>
                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Add image </span>here
                                </p>
                                <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                            </div>
                            <input id="dropzone-file" type="file" name="image" class="hidden" />
                        </label>
                    </div>
                </div>
                <div class="flex justify-center items-center w-full gap-4 p-4">
                    <button type="submit" class="py-3 px-6 bg-blue-600 text-white rounded-lg">Save</button>
                    <button type="reset" class="py-3 px-6 bg-black text-white rounded-lg">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <div class="flex-grow"></div>
    @include('layouts.footer')
</div>

<!-- Modal for creating cats -->
<div id="create-cat-modal" class="fixed inset-0 flex items-center justify-center hidden bg-gray-800 bg-opacity-50">
    <div class="p-6 bg-white rounded-lg shadow-lg w-96">
        <h2 class="mb-4 text-xl font-semibold">Create New Category</h2>
        <input type="text" id="create-cat-input" class="w-full p-2 mb-4 border rounded"
            placeholder="Enter a category name" />
        <p id="create-cat-error" class="hidden mt-1 text-xs text-red-500">Category name is required!</p>
        <div class="flex justify-end space-x-2">
            <button id="cancel-create-cat" onclick="closeModal();" class="px-4 py-2 text-gray-700 bg-gray-300 rounded">
                Cancel
            </button>
            <button id="save-create-cat" class="px-4 py-2 text-white bg-blue-500 rounded">
                Save
            </button>
        </div>
    </div>
</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="../../../scripts/common.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.19/jspdf.plugin.autotable.min.js"></script>

<script>
    const modal = document.getElementById('create-cat-modal');
    const catNameInput = document.getElementById('create-cat-input');

    // Function to open the modal
    function openModal() {
        modal.classList.remove('hidden'); // Show the modal
        catNameInput.value = ''; // Clear the input field
        catNameInput.focus(); // Focus on the input field
    }

    // Function to close the modal
    function closeModal() {
        modal.classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const saveButton = document.getElementById('save-create-cat'); // Save button
        const catNameInput = document.getElementById('create-cat-input'); // Input field for category name
        const modal = document.getElementById('create-cat-modal'); // Modal element

        // Event listener for Save button
        saveButton.addEventListener('click', function() {
            const catName = catNameInput.value.trim();

            if (!catName) {
                return;
            }

            // Retrieve items from localStorage
            const items_data = JSON.parse(localStorage.getItem('items')) || [];

            // Construct the category object
            const category = {
                categories: catName,
                description: "No description",
            };
            
            // Send the category data to the server
            fetch('{{ route('add_category') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify(category),
                })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then((data) => {
                    console.log('Response from server:', data);
                    if (data.success) {
                        alert('Category saved successfully!');
                        window.location.reload(); // Refresh the page on success
                    } else {
                        alert(data.message || 'Failed to save category.');
                    }
                })
                .catch((error) => {
                    console.error('Error while saving category:', error);
                    alert('An error occurred while saving the category.');
                });

            // Close the modal
            closeModal();
        });
    });
</script>

</html>
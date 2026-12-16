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
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Create Fruit</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!--main panel-->
    <div class="p-6">
        <div class="flex flex-col border-2 h-full rounded-lg p-6">
            <form action="{{ route('store_fruit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-6 mb-6 md:grid-cols-3">
                    <div>
                        <label for="item_name" class="block mb-2 text-sm font-medium text-black">Fruit Name</label>
                        <input type="text" id="item_name" name="name"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Fruit name" required />
                    </div>
                    <div>
                        <label for="price" class="block mb-2 text-sm font-medium text-black">Price</label>
                        <input type="number" id="price" min="0" step="0.01" name="price"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Price" required />
                    </div>
                    <!--custom select-->
                    <div class="custom-select space-y-1 pt-0">
                        <label class="text-sm font-medium text-gray-700 mt-0">Category</label>
                        <select id="category_insert" name="category"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 hidden">
                            <option value="tropical">Tropical</option>
                            <option value="citrus">Citrus</option>
                            <option value="berries">Berries</option>
                            <option value="stone-fruits">Stone Fruits</option>
                            <option value="melons">Melons</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="description" class="block mb-2 text-sm font-medium text-black">Description</label>
                    <textarea id="description" name="desc"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Description" rows="3"></textarea>
                </div>
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label for="quantity" class="block mb-2 text-sm font-medium text-black">Quantity</label>
                        <input type="number" id="quantity" min="0" name="qty"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Quantity" required />
                    </div>
                    <div>
                        <label for="min_quantity" class="block mb-2 text-sm font-medium text-black">Minimum
                            Quantity</label>
                        <input type="number" id="min_quantity" min="0" name="min_qty"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Minimum Quantity" required />
                    </div>
                </div>
                <div class="flex items-center justify-center w-full mb-6">
                    <label for="dropzone-file"
                        class="flex flex-col items-center justify-center w-full flex-grow border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Add image </span>here</p>
                            <p class="text-xs text-gray-500">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                        </div>
                        <input id="dropzone-file" type="file" name="image" class="hidden" />
                    </label>
                </div>
                <div class="flex justify-center items-center w-full gap-4 p-4">
                    <button type="submit" class="py-3 px-6 bg-blue-600 text-white rounded-lg">Save</button>
                    <button type="reset" class="py-3 px-6 bg-black text-white rounded-lg">Reset</button>
                </div>
            </form>
        </div>
        <!--table-->
        <div class="overflow-x-auto mt-6">
            <table id="fruitsTable" class="w-full text-sm text-left text-gray-500 rtl:text-right">
                <thead class="text-xs text-white uppercase bg-[{{ $settings[7]->value }}]">
                    <tr>
                        <th scope="col" class="px-4 py-2 rounded-tl-lg">#</th>
                        <th scope="col" class="px-4 py-2">Fruit Name</th>
                        <th scope="col" class="px-4 py-2">Price</th>
                        <th scope="col" class="px-4 py-2">Category</th>
                        <th scope="col" class="px-4 py-2">Description</th>
                        <th scope="col" class="px-4 py-2">Qty</th>
                        <th scope="col" class="px-4 py-2">Min Qty</th>
                        <th scope="col" class="px-4 py-2">Image</th>
                        <th scope="col" class="px-4 py-2 rounded-tr-lg">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fruits as $key => $fruit)
                    <tr class="text-black bg-white border border-gray-200">
                        <td scope="row" class="px-4 py-2 font-medium whitespace-nowrap">{{ $key + 1 }}</td>
                        <td class="px-4 py-2">{{ $fruit->name }}</td>
                        <td class="px-4 py-2">{{ $fruit->price }}</td>
                        <td class="px-4 py-2">{{ $fruit->category }}</td>
                        <td class="px-4 py-2">{{ $fruit->description }}</td>
                        <td class="px-4 py-2">{{ $fruit->quantity }}</td>
                        <td class="px-4 py-2">{{ $fruit->min_quantity }}</td>
                        <td class="px-4 py-2">
                            @if($fruit->image)
                            <img src="{{ asset($fruit->image) }}" alt="{{ $fruit->name }}"
                                class="w-16 h-16 object-cover border border-gray-300 rounded-lg">
                            @else
                            <span class="text-gray-400">No image</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <div class="inline-flex">
                                <a href="{{ url('fruit-mgmt/edit-fruit/' . $fruit->id) }}"
                                    class="p-2 border border-gray-300 rounded-md bg-orange-400 text-white"><i
                                        class="bi bi-pencil-square"></i></a>
                                <button class="ml-2 p-2 text-white border-2 rounded-lg qr-code-btn {{ $fruit->status == 'active' ? 'bg-green-600' : 'bg-black' }}"
                                    data-item-code="{{ $fruit->id }}" onclick="toggleStatus(this)">
                                    {{ $fruit->status == 'active' ? 'Active' : 'Inactive' }}
                                </button>
                                <!--delet btn (hidden)-->
                                <form action="{{ url('fruit-mgmt/delete/' . $fruit->id) }}" method="POST"
                                    class="flex ml-2 hidden">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 text-white bg-red-600 border border-gray-300 rounded-md">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center text-black bg-white border border-gray-200">
                            No fruits found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <div class="flex-grow"></div>
    @include('layouts.footer')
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
    // status changing
    function toggleStatus(button) {
        const code = button.getAttribute('data-item-code');

        fetch("{{ route('toggle_fruit_status') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: JSON.stringify({ code }),
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update button text and color dynamically
                button.textContent = data.status === 'active' ? 'Active' : 'Inactive';
                button.classList.toggle('bg-green-600', data.status === 'active');
                button.classList.toggle('bg-black', data.status !== 'active');
            } else {
                alert(data.message || 'Failed to update status');
            }
        })
        .catch(error => {
            console.error(error);
            alert('Error toggling status');
        });
    }
</script>
</html>
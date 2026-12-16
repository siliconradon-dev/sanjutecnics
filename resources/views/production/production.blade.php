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
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Production</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!--main panel-->
    <div class="p-6">
        <!-- Add Production Item Form -->
        <div class="">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold mb-4">Add New Production Item</h2>
                <form id="productForm" method="POST" action="{{ route('production.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="branchName" class="block text-sm font-medium text-gray-700 mb-1">Production Item
                            Name *</label>
                        <input type="text" id="branchName" name="name" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Enter item name">
                    </div>
                    <div class="mb-4">
                        <label for="branchWeight" class="block text-sm font-medium text-gray-700 mb-1">Weight (kgs)
                            *</label>
                        <input type="number" id="branchWeight" min="0" step="0.01" required name="weight"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Enter weight in kgs">
                    </div>
                    <div class="mb-4">
                        <label for="branchImage" class="block text-sm font-medium text-gray-700 mb-1">Image *</label>
                        <input type="file" id="branchImage" accept="image/*" required name="image"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full">
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="reset"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">Reset</button>
                        <button type="submit"
                            class="px-6 py-2 bg-[{{ $settings[7]->value }}] text-white rounded-lg hover:bg-opacity-90">Add
                            Production Item</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Production Items Table -->
        <div class="pt-5 overflow-y-auto bg-white flex flex-col">
            <div class="relative overflow-x-auto">
                <table id="branchsTable" class="w-full text-sm text-left rtl:text-right text-gray-500">
                    <thead class="text-xs text-white uppercase bg-[{{ $settings[7]->value }}]">
                        <tr>
                            <th scope="col" class="px-6 py-3 rounded-tl-lg">ID</th>
                            <th scope="col" class="px-6 py-3">Name</th>
                            <th scope="col" class="px-6 py-3">Weight (kgs)</th>
                            <th scope="col" class="px-6 py-3">Image</th>
                            <th scope="col" class="px-6 py-3 rounded-tr-lg">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr class="bg-white border-2 text-black">
                            <td class="px-6 py-4">{{ $item->id }}</td>
                            <td class="px-6 py-4 font-medium">{{ $item->name }}</td>
                            <td class="px-6 py-4">{{ $item->weight }}</td>
                            <td class="px-6 py-4">
                                @if($item->image)
                                <img src="/{{ $item->image }}" alt="{{ $item->name }}"
                                    class="w-12 h-12 object-cover rounded" />
                                @else
                                <img src="../../images/common/thumb.svg" alt="{{ $item->name }}"
                                    class="w-12 h-12 object-cover rounded" />
                                @endif
                            </td>
                            <td class="px-6 py-4 flex gap-2">
                                <a href="{{ route('production.edit', $item->id) }}"
                                    class="p-2 border rounded-lg hover:bg-gray-100"><i class="bi bi-pencil-fill"></i></a>
                                <button onclick="deleteItem({{ $item->id }})"
                                    class="p-2 border rounded-lg hover:bg-gray-100"><i class="bi bi-trash-fill"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-2 text-center text-black bg-white border border-gray-200">
                                No items found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
    function deleteItem(id) {
        if (!confirm('Delete this item?')) return;
        fetch(`/production/delete/${id}`, {
            method: "DELETE",
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            location.reload();
        });
    }
</script>


</html>
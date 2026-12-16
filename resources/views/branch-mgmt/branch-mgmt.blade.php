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
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Create Branch</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!--main panel-->
    <div class="p-6">
        <div class="flex flex-col border-2 h-full rounded-lg p-6">
            <form action="{{ route('store_branch') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="item_name" class="block mb-2 text-sm font-medium text-black">Branch Name</label>
                    <input type="text" id="item_name" name="name"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Branch name" required />
                </div>
                <div class="flex justify-center items-center w-full gap-4 p-4">
                    <button type="submit" class="py-3 px-6 bg-blue-600 text-white rounded-lg">Save</button>
                    <button type="reset" class="py-3 px-6 bg-black text-white rounded-lg">Reset</button>
                </div>
            </form>
        </div>
        <!--table-->
        <div class="overflow-x-auto mt-6">
            <table id="branchTable" class="w-full text-sm text-left text-gray-500 rtl:text-right">
                <thead class="text-xs text-white uppercase bg-[{{ $settings[7]->value }}]">
                    <tr>
                        <th scope="col" class="px-4 py-2 rounded-tl-lg">ID</th>
                        <th scope="col" class="px-4 py-2">Branch Name</th>
                        <th scope="col" class="px-4 py-2 rounded-tr-lg">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($branches as $key => $branch)
                    <tr class="text-black bg-white border border-gray-200">
                        <td scope="row" class="px-4 py-2 font-medium whitespace-nowrap">{{ $branch->id }}</td>
                        <td class="px-4 py-2">{{ $branch->name }}</td>
                        <td class="px-4 py-2">
                            <div class=" inline-flex">
                                <a href="{{ url('branch-mgmt/edit-branch/' . $branch->id) }}"
                                    class="p-2 border border-gray-300 rounded-md bg-orange-400 text-white"><i
                                        class="bi bi-pencil-square"></i></a>
                                <!--delet btn (hidden)-->
                                <form action="{{ url('branch-mgmt/delete-branch/' . $branch->id) }}" method="POST"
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
                            No branches found.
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


</html>
@include('layouts.header')
<div class="flex flex-col flex-grow">
    <!--breadcrumbs-->
    <div class="px-12 py-5 max-sm:px-6">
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
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Stock</p>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Update Stock</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
    <!--main panel-->
    <div class="p-6">
        <div class="flex flex-col flex-grow h-full p-6 border-2 rounded-lg">
            <form method="POST" action="{{ url('stock/updateStock') }}">
                @csrf

                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <input type="hidden" name="item_type" value="{{ $type }}">

                {{-- Validation Errors Summary --}}
                @if ($errors->any())
                <div class="relative px-4 py-3 mb-4 text-red-700 border border-red-400 rounded bg-red-50" role="alert">
                    <strong class="font-bold">Oops! There were some errors with your submission:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                @endif

                {{-- Success Message --}}
                @if (session('success'))
                <div class="relative px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>

                @endif

                {{-- Error Message --}}
                @if (session('error'))
                <div class="relative px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>

                @endif

                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-black ">Item Name</label>
                        <input type="text" value="{{ $item->item_name }}"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            readonly>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-black ">Item Code</label>
                        <input type="text" value="{{ $item->item_code ? $item->item_code : $item->id }}"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            readonly>
                    </div>
                </div>
                <div class="grid gap-6 mb-6 md:grid-cols-2">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-black ">Minimum Quantity</label>
                        <input type="text" value="{{ $item->minimum_qty ? $item->minimum_qty : 1 }}"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            readonly>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-black ">Current Quantity</label>
                        <input type="text" value="{{ $item->quantity }}"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            readonly>
                    </div>
                </div>
                <div class="grid gap-6 mb-6 md:grid-cols-3">
                    <div>
                        <label for="quantity" class="block mb-2 text-sm font-medium text-black">Stock quantity</label>
                        <input id="quantity" name="quantity" type="text"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Enter quantity" required>
                    </div>
                    <div>
                        <label for="note" class="block mb-2 text-sm font-medium text-black">Note</label>
                        <input id="note" name="note" type="text"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="Enter note" required>
                    </div>
                    {{-- <div>
                        <label class="block mb-2 text-sm font-medium text-black">Signature</label>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="openDrawingPanel()"
                                class="px-4 py-2 bg-blue-500 text-white rounded">Draw Signature</button>
                            <input type="hidden" name="signature" id="signatureInput">
                            <span id="signatureStatus" class="text-xs text-green-600"></span>
                        </div>
                    </div> --}}
                </div>
                <div class="flex items-center justify-center w-full gap-4 max-sm:flex-col max-sm:p-0">
                    <button type="submit"
                        class="py-3 px-6 bg-[#029ED9] text-white rounded-lg max-sm:py-1 max-sm:px-3 max-sm:w-full">Add</button>
                    <button type="reset"
                        class="px-6 py-3 text-white bg-black rounded-lg max-sm:py-1 max-sm:px-3 max-sm:w-full">Reset</button>
                    <button type="button"
                        class="px-6 py-3 text-white bg-red-600 rounded-lg max-sm:py-1 max-sm:px-3 max-sm:w-full"
                        onclick="window.location.href='/stock/stock'">Cancel</button>
                </div>
            </Form>
        </div>
    </div>

    <!--table from flowbite-->
    <div class="px-6 mb-6">
    <div class="relative overflow-x-auto">
        <table id="suppliersTable" class="w-full text-sm text-left text-gray-500 rtl:text-right">
            <thead class="text-xs text-white uppercase bg-[{{ $settings[7]->value}}]">
                <tr>
                    <th scope="col" class="px-6 py-3 rounded-tl-lg">#</th>
                    <th scope="col" class="px-6 py-3 ">Item Code</th>
                    <th scope="col" class="px-6 py-3">Item Name</th>
                    <th scope="col" class="px-6 py-3">Quantity</th>
                    <th scope="col" class="px-6 py-3">Note</th>
                    {{-- <th scope="col" class="px-6 py-3">Signature</th> --}}
                    <th scope="col" class="px-6 py-3">Created At</th>
                    <th scope="col" class="px-6 py-3 rounded-tr-lg">Actions</th>

                </tr>
            </thead>
            <tbody>
                @forelse ($stockUpdates as $key => $stockUpdate)
                <tr class="text-black bg-white border-2">
                    <td scope="row" class="px-6 py-4 font-medium whitespace-nowrap">{{ $key + 1 }}</td>
                    <td class="px-6 py-4">{{ $item->item_code ? $item->item_code : $item->id }}</td>
                    <td class="px-6 py-4">{{ $item->item_name }}</td>
                    <td class="px-6 py-4">{{ $stockUpdate->stock }}</td>
                    <td class="px-6 py-4">{{ $stockUpdate->note }}</td>
                    {{-- <td class="px-6 py-4">
                        @if($stockUpdate->signature)
                            <img src="{{ asset($stockUpdate->signature) }}" alt="Signature"
                                class="w-12 h-12 border bg-contain rounded">
                        @else
                            <span class="text-gray-400">No signature</span>
                        @endif
                    </td> --}}
                    <td class="px-6 py-4">{{ $stockUpdate->created_at }}</td>
                    <td class="px-6 py-4">
                            <button
                                onclick="openUpdateModal({{ $stockUpdate->id }}, {{ $stockUpdate->stock }}, '{{ $stockUpdate->note }}')"
                                class="px-3 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                Update Qty
                            </button>
                        </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center">No stock update history available for regular items. Stock updates are logged in the system log files.</td>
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
<!-- Update Stock Quantity Modal -->
<div id="updateStockModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Update Stock Quantity</h2>
            <button onclick="closeUpdateModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        
        <form method="POST" action="{{ route('stock.updateQuantity') }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="stock_update_id" id="update_stock_id">
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            <input type="hidden" name="item_type" value="{{ $type }}">
            
            <div class="mb-4">
                <label for="update_quantity" class="block mb-2 text-sm font-medium text-gray-700">New Quantity</label>
                <input type="number" name="quantity" id="update_quantity" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                       required>
                <p class="mt-1 text-xs text-gray-500">Current quantity will be adjusted by the difference</p>
            </div>

            <div class="mb-4">
                <label for="update_note" class="block mb-2 text-sm font-medium text-gray-700">Note (Read-only)</label>
                <input type="text" id="update_note" readonly
                       class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
            </div>
            
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeUpdateModal()" 
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUpdateModal(stockUpdateId, currentQty, note) {
        document.getElementById('update_stock_id').value = stockUpdateId;
        document.getElementById('update_quantity').value = currentQty;
        document.getElementById('update_note').value = note;
        document.getElementById('updateStockModal').classList.remove('hidden');
    }

    function closeUpdateModal() {
        document.getElementById('updateStockModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('updateStockModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeUpdateModal();
        }
    });
</script>
<!-- Signature Drawing Popup -->
<div id="popup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-xl font-bold">Draw Signature</h2>
            <button onclick="closePopup()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <canvas id="drawCanvas" class="w-full h-64 bg-white border-b border-gray-200 cursor-crosshair"></canvas>
        <div class="flex p-4 space-x-2">
            <button onclick="setMode('black')" class="px-4 py-2 bg-black text-white rounded">Draw</button>
            <button onclick="setMode('white')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded">Erase</button>
            <button onclick="clearCanvas()" class="px-4 py-2 bg-red-500 text-white rounded">Clear</button>
            <button onclick="saveAsJPG()" class="px-4 py-2 bg-blue-500 text-white rounded ml-auto">Save as JPG</button>
        </div>
    </div>
</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="../../../scripts/common.js"></script>

<script>
    // Canvas Setup
    const canvas = document.getElementById('drawCanvas');
    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let currentColor = 'black';
    let currentWidth = 3;

    // Initialize Canvas with proper scaling
    function initCanvas() {
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * window.devicePixelRatio;
        canvas.height = rect.height * window.devicePixelRatio;

        // Scale context to match CSS size
        ctx.scale(window.devicePixelRatio, window.devicePixelRatio);

        ctx.strokeStyle = currentColor;
        ctx.lineWidth = currentWidth;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
    }

    // Get accurate mouse/touch position
    function getPosition(e) {
        const rect = canvas.getBoundingClientRect();
        return {
            x: (e.clientX - rect.left),
            y: (e.clientY - rect.top)
        };
    }

    // Drawing Functions
    function startDrawing(e) {
        isDrawing = true;
        const pos = getPosition(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        draw(e); // Start drawing immediately
    }

    function draw(e) {
        if (!isDrawing) return;
        const pos = getPosition(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function stopDrawing() {
        isDrawing = false;
    }

    // Mode Controls
    function setMode(color) {
        currentColor = color;
        currentWidth = color === 'black' ? 3 : 10;
        ctx.strokeStyle = currentColor;
        ctx.lineWidth = currentWidth;
    }

    function clearCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    // Event Listeners
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseout', stopDrawing);

    // Touch Support
    canvas.addEventListener('touchstart', (e) => {
        e.preventDefault();
        startDrawing(e.touches[0]);
    });

    canvas.addEventListener('touchmove', (e) => {
        e.preventDefault();
        draw(e.touches[0]);
    });

    canvas.addEventListener('touchend', stopDrawing);

    // Initialize
    window.addEventListener('load', () => {
        initCanvas();
        // Auto-open for testing (remove in production)
        // document.getElementById('popup').classList.remove('hidden');
    });

    function closePopup() {
        document.getElementById('popup').classList.add('hidden');
    }

    // Modified saveAsJPG to store in hidden input
    function saveAsJPG() {
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;
        const tempCtx = tempCanvas.getContext('2d');
        tempCtx.fillStyle = 'white';
        tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
        tempCtx.drawImage(canvas, 0, 0);
        const dataUrl = tempCanvas.toDataURL('image/jpeg', 0.92);

        // Store in hidden input
        document.getElementById('signatureInput').value = dataUrl;
        document.getElementById('signatureStatus').textContent = "Signature saved!";
        closePopup();
    }

    // Show popup when button clicked
    function openDrawingPanel() {
        document.getElementById('popup').classList.remove('hidden');
        setTimeout(initCanvas, 10); // Wait for popup to render, then init canvas
    }
</script>

<script>
    // Auto-hide alert messages after 4 seconds
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            const alerts = document.querySelectorAll('.relative[role="alert"]');
            alerts.forEach(alert => alert.style.display = 'none');
        }, 4000); // 4000 milliseconds = 4 seconds
    });

</script>

</html>
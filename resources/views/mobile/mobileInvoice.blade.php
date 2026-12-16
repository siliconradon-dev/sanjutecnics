<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body class="flex items-center justify-center min-h-screen p-4 bg-gray-100">
    <div class="w-full max-w-4xl overflow-hidden bg-white rounded-lg shadow-lg">
        <!-- Invoice Header -->
        <div class="p-12 text-white bg-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">INVOICE</h1>
                    <p class="text-gray-300">Invoice - {{ $order->invoice_number }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold">Udarata Computers</p>
                    <p>229/4, Colombo Road,</p>
                    <p>Pilimathalawa</p>
                </div>
            </div>
            <!-- Download Button -->
            <button id="downloadButton" class="px-4 py-2 mt-4 text-white bg-blue-500 rounded hover:bg-blue-600">Download Invoice</button>
        </div>

        <!-- Customer Information -->
        <div class="p-8 border-b">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h2 class="mb-2 font-semibold text-gray-600">Bill To:</h2>
                    <p id="customerName" class="font-medium">{{ $order->name }}</p>
                    <p id="customerEmail">{{ $order->email }}</p>
                    <p id="customerPhone">{{ $order->number }}</p>
                    <p id="customerAddress">{{ $order->address }}</p>
                    <p>Sri Lanka</p>
                </div>
                <div class="text-right">
                    <h2 class="mb-2 font-semibold text-gray-600">Invoice Details:</h2>
                    <p><span class="font-medium">Date Issued:</span> {{ \Carbon\Carbon::now()->format('F d, Y') }}</p>
                    <p><span class="font-medium">Due Date:</span> {{ \Carbon\Carbon::now()->addDays(15)->format('F d, Y') }}</p>
                    <p><span class="font-medium">Payment Terms:</span> Net 15</p>
                </div>

            </div>
        </div>

        <!-- Product Table -->
        <div class="p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">IMEI</th>
                        <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">ITEM NAME</th>
                        <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">COLOR</th>
                        <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">STORAGE</th>
                        <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">RAM</th>
                        <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">PRICE</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-4 py-4 text-sm font-medium text-gray-900 whitespace-nowrap">{{ $order->mobileImei->imei_number }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $order->mobileImei->mobileItem->name }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $order->mobileImei->mobileItem->color->name ?? 'N/A' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $order->mobileImei->mobileItem->storage->name ?? 'N/A' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $order->mobileImei->mobileItem->ram->name ?? 'N/A' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 whitespace-nowrap">Rs. {{ number_format($order->mobileImei->mobileItem->mrp_price, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="p-8 bg-gray-50">
            <div class="flex justify-end">
                <div class="w-full">
                    <div class="flex justify-between py-2 border-b">
                        <span class="font-medium">Subtotal:</span>
                        <span>Rs. {{ number_format($order->mobileImei->mobileItem->mrp_price, 2) }}</span>
                    </div>

                    <div class="flex justify-between py-2 border-b">
                        <span class="font-medium">Shipping:</span>
                        <span>Rs. 500</span>
                    </div>
                    <div class="flex justify-between py-3 text-lg font-bold">
                        <span>Total:</span>
                        <span>Rs. {{ number_format($order->mobileImei->mobileItem->mrp_price  + 500, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Information and Notes -->
        <div class="p-12 border-t">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h3 class="mb-2 font-semibold">Payment Information:</h3>
                    <p>Bank: BOC</p>
                    <p>Account Name: Udarata Computers</p>
                    <p>Account Number: XXXX-XXXX-XXXX-1234</p>
                    <p>IFSC Code: GLOB0001234</p>
                </div>
                <div>
                    <h3 class="mb-2 font-semibold">Notes:</h3>
                    <p class="text-justify text-gray-600">Thank you for your business. Please make payment by the due date. For any queries regarding this invoice, please contact our support team at support@udaratacomputers.com or call +94 (77) 987-6543.</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-8 text-sm text-center text-white bg-gray-800">
            <p>This is a computer-generated invoice and does not require a signature.</p>
        </div>
    </div>
</body>
</html>


<script>
document.getElementById('downloadButton').addEventListener('click', function() {
    const element = document.querySelector('body > div'); // Select the invoice div

    // Hide the download button before generating the PDF
    document.getElementById('downloadButton').style.display = 'none';

    // Options for html2pdf
    const options = {
        margin:       0.2,
        filename:     'invoice.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // Generate PDF and download
    html2pdf().from(element).set(options).save().then(function() {
        // Show the download button again after the PDF has been generated
        document.getElementById('downloadButton').style.display = 'block';
    });
});

</script>

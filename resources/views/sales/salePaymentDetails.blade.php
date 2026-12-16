@include('layouts.header')
<div class="flex flex-col flex-grow">
    <!--breadcrumbs-->
    <div class="px-12 py-5 max-sm:px-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <p class="inline-flex items-center text-sm font-medium text-gray-700">
                        <svg class="w-3 h-3 me-2.5" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0
                            1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0
                            0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0
                            0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0
                            0 0 1.414-1.414Z" />
                        </svg>
                        Main Panel
                    </p>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Sales</p>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Sales Details</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Payment Details -->
    <div class="px-12 py-6 max-sm:px-6">
        <div class="p-8 mx-auto bg-white shadow-xl rounded-2xl max-w-7xl">
            <div class="flex justify-between mb-6">
                <h1 class="text-3xl font-semibold text-gray-800">Payment Details</h1>
                <button onclick="openPDF({{ $payment->id }})"
                    class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none">
                    Print Receipt
                </button>
            </div>

            <!-- Sale Info -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
                <div class="space-y-4">
                    <h2 class="text-lg font-medium text-gray-700">Sale Information</h2>
                    <p><strong>Sale Code:</strong> {{ $payment->sale->sales_code }}</p>
                    <p><strong>Sale ID:</strong> {{ $payment->sale->id }}</p>
                    <p><strong>Customer:</strong> {{ $payment->sale->customer->customer_name }}</p>
                    <p><strong>Sales Person:</strong> {{ $payment->user->name }}</p>
                    <p><strong>Payment ID:</strong> {{ $payment->id }}</p>
                    <p><strong>Date:</strong> {{ $payment->created_at->format('d M Y') }}</p>
                </div>
                <div class="space-y-4">
                    <h2 class="text-lg font-medium text-gray-700">Payment Summary</h2>
                    <p><strong>Original Amount:</strong> {{ number_format($stats['original_amount'], 2) }}</p>
                    <p><strong>Total Paid:</strong> {{ number_format($stats['total_paid'], 2) }}</p>
                    <p><strong>Remaining Due:</strong> {{ number_format($stats['remaining_due'], 2) }}</p>
                    <p><strong>Status:</strong>
                        <span class="{{ $stats['remaining_due'] <= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $payment->payment_status }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Purchased Items -->
            <div class="mt-6">
                <h2 class="mb-4 text-lg font-medium text-gray-700">Purchased Items</h2>
                <div class="overflow-x-auto shadow-sm rounded-xl">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Item</th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Quantity
                                </th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Returns</th>
                                <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($payment->sale->salesItems as $item)
                                <tr class="hover:bg-gray-100">
                                    <td class="px-6 py-4">{{ $item->item->item_name }}</td>
                                    <td class="px-6 py-4">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4">{{ $item->return_quantity ?? 0 }}</td>
                                    <td class="px-6 py-4">{{ $item->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Due Payments -->
            @if ($duePayments->count() > 0)
                <div class="mt-6">
                    <h2 class="mb-4 text-lg font-medium text-gray-700">Due Payment History</h2>
                    <div class="overflow-x-auto shadow-sm rounded-xl">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Date
                                    </th>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Amount
                                    </th>
                                    <th class="px-6 py-3 text-xs font-medium text-left text-gray-500 uppercase">Type
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($duePayments as $duePayment)
                                    <tr class="hover:bg-gray-100">
                                        <td class="px-6 py-4">{{ $duePayment->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4">{{ number_format($duePayment->amount_paid, 2) }}</td>
                                        <td class="px-6 py-4">
                                            @if ($duePayment->payment_type === 'CHEQUE')
                                                {{ $duePayment->payment_type }}
                                                <div class="text-xs text-gray-500">
                                                    Cheque No: {{ $duePayment->cheque_number }} <br>
                                                    Date: {{ $duePayment->cheque_date }}
                                                </div>
                                            @else
                                                {{ $duePayment->payment_type }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- jsPDF --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script>
    window.receiptData = @json($receiptData);

    function safeNumber(value) {
        return (typeof value === "number" && !isNaN(value)) ? value : 0;
    }

    function openPDF(paymentId) {
        const { jsPDF } = window.jspdf;

        const PAGE_CONFIG = {
            width: 75,
            margins: { left: 1, right: 1 },
            spacing: { lineHeight: 4, sectionGap: 8 }
        };

        // Retrieve dynamic data
        const items        = receiptData.items || [];
        const pricingType  = receiptData.pricingType || 'retail';
        const saleCode     = receiptData.saleCode || 'SALE-XXXX';
        const dueAmount    = safeNumber(parseFloat(receiptData.dueAmount));
        const paidAmount   = safeNumber(parseFloat(receiptData.paidAmount));
        const change_return_amount   = safeNumber(parseFloat(receiptData.change_return_amount));
        const received_amount   = safeNumber(parseFloat(receiptData.received_amount));
        const paymentType  = receiptData.paymentType || 'UNKNOWN';
        const customerName = receiptData.customerName || 'Customer';
        const userName     = receiptData.userName || 'Cashier';
        const discount     = safeNumber(parseFloat(receiptData.discount));
        const total        = safeNumber(parseFloat(receiptData.total));
        const settings     = @json($settings);

        const splitTextIntoLines = (text, maxWidth) => {
            const words = (text || '').split(' ');
            const lines = [];
            let currentLine = words[0] || '';
            for (let i = 1; i < words.length; i++) {
                const word = words[i];
                const testLine = currentLine + ' ' + word;
                const testWidth = testLine.length * 0.5;
                if (testWidth <= maxWidth) currentLine = testLine;
                else { lines.push(currentLine); currentLine = word; }
            }
            lines.push(currentLine);
            return lines;
        };

        // Count total lines to calculate PDF height
        let totalNameLines = 0, totalDescriptionLines = 0;
        items.forEach(item => {
            totalNameLines += splitTextIntoLines(item.item_name?.toUpperCase() || '', 15).length;
            totalDescriptionLines += splitTextIntoLines(item.item_description || '', 25).length;
        });

        const calculateTotalHeight = () => {
            const headerHeight = 40;
            const itemGap = 1;
            const nameHeight = totalNameLines * (PAGE_CONFIG.spacing.lineHeight - 0.9);
            const descHeight = totalDescriptionLines * (PAGE_CONFIG.spacing.lineHeight - 0.9);
            const itemsHeight = items.length * (PAGE_CONFIG.spacing.lineHeight + itemGap);
            const summaryHeight = 30;
            const footerHeight = 100; // Increased for notes
            const padding = 1;
            return headerHeight + nameHeight + descHeight + itemsHeight + summaryHeight + footerHeight + padding;
        };

        const doc = new jsPDF({ unit: 'mm', format: [PAGE_CONFIG.width, calculateTotalHeight()] });
        const centerText = (text, y) => doc.text(text, PAGE_CONFIG.width / 2, y, { align: 'center' });

        let currentY = 10;
        doc.setFont('helvetica', 'bold'); doc.setFontSize(12);
        centerText(settings[6]?.value || "Company Name", currentY);

        doc.setFont('helvetica', 'normal'); doc.setFontSize(8);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('{{ $settings[9]->value }}', currentY);

        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText(`${settings[10]?.value || ''} / ${settings[11]?.value || ''}`, currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText(settings[12]?.value || '', currentY);

        currentY += 5;
        centerText(`SALE CODE: ${saleCode}`, currentY);
        currentY += 5;

        const now = new Date();
        const reducedGap = PAGE_CONFIG.spacing.lineHeight;
        centerText('============================================', currentY);
        currentY += reducedGap;

        doc.text('DATE:', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text(now.toISOString().split('T')[0], PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('TIME:', PAGE_CONFIG.margins.left + 46, currentY);
        doc.text(now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }), PAGE_CONFIG.margins.left + 56, currentY);

        currentY += reducedGap;
        doc.text('CUS:', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text(customerName.substring(0, 18).toUpperCase(), PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('PTYPE:', PAGE_CONFIG.margins.left + 46, currentY);
        doc.text(paymentType.toUpperCase(), PAGE_CONFIG.margins.left + 56, currentY);

        currentY += reducedGap;
        doc.text('USER:', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text(userName.substring(0, 18).toUpperCase(), PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('STYPE:', PAGE_CONFIG.margins.left + 46, currentY);
        doc.text((pricingType === 'wholesale' ? 'Wholesale' : 'Retail').toUpperCase(), PAGE_CONFIG.margins.left + 56, currentY);

        currentY += reducedGap;
        centerText('============================================', currentY);

        // Items Header
        currentY += PAGE_CONFIG.spacing.lineHeight * 2;
        doc.setFont('helvetica', 'bold');
        doc.text('#', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text('ITEM', PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('QTY', PAGE_CONFIG.margins.left + 26, currentY);
        doc.text('PRICE', PAGE_CONFIG.width - 26, currentY, { align: 'right' });
        doc.text('AMOUNT', PAGE_CONFIG.width - 7, currentY, { align: 'right' });
        currentY += PAGE_CONFIG.spacing.lineHeight;

        // Item rows
        doc.setFont('helvetica', 'normal'); let rawTotal = 0, totalDiscount = 0, grandTotal = 0;
        items.slice().reverse().forEach((item, index) => {
            const price = pricingType === 'wholesale' ? item.wholesale_price : item.retail_price;
            const quantity = safeNumber(item.addQuantity);
            const itemSubtotal = price * quantity;
            const itemDiscount = safeNumber(item.discount) * quantity;
            const itemTotal = itemSubtotal - itemDiscount;

            rawTotal += itemSubtotal; totalDiscount += itemDiscount; grandTotal += itemTotal;

            doc.setFontSize(9); doc.text(`${index + 1})`, PAGE_CONFIG.margins.left + 1, currentY);
            doc.setFont('helvetica', 'bold');
            const nameLines = splitTextIntoLines(item.item_name?.toUpperCase() || '', 15);
            nameLines.forEach(line => { doc.text(line, PAGE_CONFIG.margins.left + 10, currentY); currentY += PAGE_CONFIG.spacing.lineHeight - 0.9; });

            doc.setFont('helvetica', 'normal'); doc.setFontSize(6);
            const descLines = splitTextIntoLines(item.item_description || '', 25);
            descLines.forEach(line => { doc.text(line, PAGE_CONFIG.margins.left + 10, currentY); currentY += PAGE_CONFIG.spacing.lineHeight - 0.9; });

            currentY += 2; doc.setFontSize(9);
            doc.text(item.item_code || '', PAGE_CONFIG.margins.left + 10, currentY);
            doc.text(quantity.toString(), PAGE_CONFIG.margins.left + 28, currentY);
            doc.text(price.toFixed(2), PAGE_CONFIG.width - 26, currentY, { align: 'right' });
            doc.text(itemTotal.toFixed(2), PAGE_CONFIG.width - 7, currentY, { align: 'right' });
            currentY += PAGE_CONFIG.spacing.lineHeight + 2;
        });

        doc.setFontSize(9); centerText('============================================', currentY); currentY += PAGE_CONFIG.spacing.lineHeight;

        const summaryItems = [
            ['TOTAL', rawTotal.toFixed(2)],
            ['DISCOUNT', totalDiscount.toFixed(2)],
            ['NET TOTAL', grandTotal.toFixed(2)],
            ['RECEIVED', received_amount.toFixed(2)],
            ['PAID', paidAmount.toFixed(2)],
            ['CHANGE', change_return_amount.toFixed(2)],
            ['TOTAL DUE', dueAmount.toFixed(2)]
        ];

        summaryItems.forEach(([label, value]) => {
            doc.setFont(label === 'NET TOTAL' ? 'helvetica' : 'normal', label === 'NET TOTAL' ? 'bold' : 'normal');
            doc.text(label, PAGE_CONFIG.margins.left, currentY);
            doc.text(':', PAGE_CONFIG.margins.left + 23, currentY);
            doc.text(value, PAGE_CONFIG.width - 7, currentY, { align: 'right' });
            currentY += PAGE_CONFIG.spacing.lineHeight;
        });

        doc.setFont('helvetica', 'bold'); doc.setFontSize(7);
        centerText('======== THANK YOU! VISIT AGAIN ========', currentY); currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('# Any inquiries, feedback: 0779693080', currentY); currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('-------------------------------------------------------------------------------------', currentY); currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('Powered by Silicon Radon Networks (Pvt) Ltd.', currentY);

        // Open PDF
        const pdfBlob = doc.output('blob');
        const pdfUrl = URL.createObjectURL(pdfBlob);
        window.open(pdfUrl, '_blank');
    }
</script>

@include('layouts.footer')

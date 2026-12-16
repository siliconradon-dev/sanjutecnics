<?php
$logoPath = public_path('images/logo-bw.png');
$logoBase64 = '';
if (file_exists($logoPath)) {
    $logoData = base64_encode(file_get_contents($logoPath));
    $logoBase64 = 'data:image/png;base64,' . $logoData;
}
?>

<script>
    window.ACTUAL_LOGO_BASE64 = "{{ $logoBase64 ?? '' }}";
</script>

<script>
    function openPDF(paymentId) {
        const {
            jsPDF
        } = window.jspdf;

        const PAGE_CONFIG = {
            width: 75,
            margins: {
                left: 1,
                right: 1
            },
            spacing: {
                lineHeight: 4,
                sectionGap: 8
            },
            columns: {
                quantity: 30,
                amount: 46
            }
        };

        const LOGO_CONFIG = {
            base64Image: window.ACTUAL_LOGO_BASE64 || '',
            width: 20,
            height: 15,
            x: (PAGE_CONFIG.width / 2) - (20 / 2)
        };

        // Retrieve data
        const items = JSON.parse(localStorage.getItem('items')) || [];
        const pricingType = localStorage.getItem('key-selectedPriceType') || 'retail';
        const saleCode = localStorage.getItem('sale_code') || 'SALE-XXXX';
        const dueAmount = parseFloat(localStorage.getItem('due_amount')) || 0.00;
        const paidAmount = parseFloat(localStorage.getItem('paid_amount')) || 0.00;
        const paymentType = localStorage.getItem('payment_type') || 'UNKNOWN';
        const customerName = localStorage.getItem('customer_name') || 'Customer';
        const userName = localStorage.getItem('user_name') || 'Cashier';
        const discount = parseFloat(localStorage.getItem('discount')) || 0.00;
        const total = parseFloat(localStorage.getItem('sub_total')) || 0.00;

        // ===================================================
        // *** KEY UPDATE: Retrieve Bag Charge Value ***
        // ===================================================
        const bagCharge = parseFloat(document.getElementById('bag_charge')?.value || 0.00);

        const receivedAmount = parseFloat(localStorage.getItem('received_amount')) || 0.00;
        const changeReturn = receivedAmount - paidAmount;
        const pointsRedeemedValue = parseFloat(document.getElementById('p_points')?.value || 0.00);
        const pointsEarned = parseInt(document.getElementById('l_points')?.value || 0);

        // Utility: Split long text into lines
        const splitTextIntoLines = (text, maxWidth) => {
            const words = text.split(' ');
            const lines = [];
            let currentLine = words[0];
            for (let i = 1; i < words.length; i++) {
                const word = words[i];
                const testLine = currentLine + ' ' + word;
                const testWidth = testLine.length * 0.5;
                if (testWidth <= maxWidth) {
                    currentLine = testLine;
                } else {
                    lines.push(currentLine);
                    currentLine = word;
                }
            }
            lines.push(currentLine);
            return lines;
        };

        // Count total name & description lines BEFORE creating PDF
        let totalNameLines = 0;
        let totalDescriptionLines = 0;

        [...items].reverse().forEach(item => {
            const nameLines = splitTextIntoLines(item.item_name.toUpperCase(), 15);
            totalNameLines += nameLines.length;

            const descLines = splitTextIntoLines(item.item_description, 25);
            totalDescriptionLines += descLines.length;
        });

        // Calculate dynamic PDF height with new elements
        const calculateTotalHeight = () => {
            const headerHeight = 50;
            const itemGap = 1;
            const nameHeight = totalNameLines * (PAGE_CONFIG.spacing.lineHeight - 0.9);
            const descHeight = totalDescriptionLines * (PAGE_CONFIG.spacing.lineHeight - 0.9);
            const itemsHeight = items.length * (PAGE_CONFIG.spacing.lineHeight + itemGap);

            // Standard summary lines: Total, Discount, Net Total, Received, Paid, Total Due
            let summaryLines = 6;

            // Add lines for new fields if they have a non-zero value
            if (bagCharge > 0) summaryLines++; // Bag Charge
            if (pointsRedeemedValue > 0) summaryLines++; // Payment in Points
            if (changeReturn > 0) summaryLines++; // Change Return
            if (pointsEarned > 0) summaryLines++; // Points Added

            const summaryHeight = summaryLines * PAGE_CONFIG.spacing.lineHeight;
            const footerHeight = 68;
            const padding = 1;

            return headerHeight + nameHeight + descHeight + itemsHeight + summaryHeight + footerHeight + padding;
        };

        const doc = new jsPDF({
            unit: 'mm',
            format: [PAGE_CONFIG.width, calculateTotalHeight()]
        });

        const centerText = (text, y) => {
            doc.text(text, PAGE_CONFIG.width / 2, y, {
                align: 'center'
            });
        };

        // --- DRAWING STARTS HERE ---
        let currentY = 5;

        // 1. ADD LOGO (UNCOMMENTED)
        if (LOGO_CONFIG.base64Image) {
            doc.addImage(
                LOGO_CONFIG.base64Image,
                'PNG',
                LOGO_CONFIG.x,
                currentY,
                LOGO_CONFIG.width,
                LOGO_CONFIG.height
            );
            currentY += LOGO_CONFIG.height + 5;
        } else {
            currentY = 10;
        }

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(12);
        centerText('{{ $settings[6]->value }}', currentY);

        doc.setFontSize(10);
        currentY += 2;
        doc.setFont('helvetica', 'normal');

        doc.setFontSize(8);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('{{ $settings[9]->value }}', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight + 1;

        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        centerText('{{ $settings[10]->value }} / {{ $settings[11]->value }}', currentY);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(8);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('{{ $settings[12]->value }}', currentY);

        currentY += 5;
        centerText(`SALE CODE: ${saleCode}`, currentY);
        currentY += 5;

        const now = new Date();
        const reducedGap = PAGE_CONFIG.spacing.lineHeight;
        centerText('============================================', currentY);
        currentY += reducedGap;

        doc.text('DATE:', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text(now.toISOString().split('T')[0], PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('TIME    :', PAGE_CONFIG.margins.left + 46, currentY);
        doc.text(now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        }), PAGE_CONFIG.margins.left + 56, currentY);

        currentY += reducedGap;
        doc.text('CUS  :', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text(customerName.substring(0, 18).toUpperCase(), PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('PTYPE:', PAGE_CONFIG.margins.left + 46, currentY);
        doc.text(paymentType.toUpperCase(), PAGE_CONFIG.margins.left + 56, currentY);

        currentY += reducedGap;
        doc.text('USER:', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text(userName.substring(0, 18).toUpperCase(), PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('STYPE:', PAGE_CONFIG.margins.left + 46, currentY);
        doc.text((pricingType === 'wholesale' ? 'Wholesale' : 'Retail').toUpperCase(), PAGE_CONFIG.margins.left + 56,
            currentY);

        currentY += reducedGap;
        centerText('============================================', currentY);

        // Items Header
        currentY += PAGE_CONFIG.spacing.lineHeight * 2;
        doc.setFont('helvetica', 'bold');
        doc.text('#', PAGE_CONFIG.margins.left + 1, currentY);
        doc.text('ITEM', PAGE_CONFIG.margins.left + 10, currentY);
        doc.text('QTY', PAGE_CONFIG.margins.left + 26, currentY);
        doc.text('PRICE', PAGE_CONFIG.width - 26, currentY, {
            align: 'right'
        });
        doc.text('AMOUNT', PAGE_CONFIG.width - 7, currentY, {
            align: 'right'
        });
        currentY += PAGE_CONFIG.spacing.lineHeight;

        // Item rows
        currentY += PAGE_CONFIG.spacing.lineHeight;
        doc.setFont('helvetica', 'normal');
        let rawItemTotal = 0; // Total before any discount
        let totalDiscount = 0;
        let netItemTotal = 0; // Total after discount, before bag charge

        [...items].reverse().forEach((item, index) => {
            const price = pricingType === 'wholesale' ? item.wholesale_price : item.retail_price;
            const itemSubtotal = price * item.addQuantity;
            const itemDiscount = (item.discount || 0) * item.addQuantity;
            const itemTotal = itemSubtotal - itemDiscount;

            rawItemTotal += itemSubtotal;
            totalDiscount += itemDiscount;
            netItemTotal += itemTotal; // Sum of discounted item totals

            doc.setFontSize(9);
            doc.text(`${index + 1})`, PAGE_CONFIG.margins.left + 1, currentY);
            doc.setFont('helvetica', 'bold');
            const nameLines = splitTextIntoLines(item.item_name.toUpperCase(), 15);
            doc.text(nameLines[0], PAGE_CONFIG.margins.left + 10, currentY);
            currentY += PAGE_CONFIG.spacing.lineHeight;

            for (let i = 1; i < nameLines.length; i++) {
                doc.text(nameLines[i], PAGE_CONFIG.margins.left + 10, currentY);
                currentY += PAGE_CONFIG.spacing.lineHeight - 0.9;
            }

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(6);
            const descLines = splitTextIntoLines(item.item_description, 25);
            doc.text(descLines[0], PAGE_CONFIG.margins.left + 10, currentY);
            currentY += PAGE_CONFIG.spacing.lineHeight - 0.9;
            for (let i = 1; i < descLines.length; i++) {
                doc.text(descLines[i], PAGE_CONFIG.margins.left + 10, currentY);
                currentY += PAGE_CONFIG.spacing.lineHeight - 0.9;
            }

            currentY += PAGE_CONFIG.spacing.lineHeight - 2;
            doc.setFontSize(9);
            doc.text(item.item_code, PAGE_CONFIG.margins.left + 10, currentY);
            doc.text(item.addQuantity.toString(), PAGE_CONFIG.margins.left + 28, currentY);
            doc.text(price.toString(), PAGE_CONFIG.width - 26, currentY, {
                align: 'right'
            });
            doc.text(itemTotal.toFixed(2), PAGE_CONFIG.width - 7, currentY, {
                align: 'right'
            });

            currentY += PAGE_CONFIG.spacing.lineHeight + 2;
        });

        // Final Grand Total for the bill (after discount + bag charge)
        const finalBillTotal = netItemTotal + bagCharge;

        doc.setFontSize(9);
        centerText('============================================', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;

        const summaryItems = [
            ['TOTAL', rawItemTotal.toFixed(2)],
            ['DISCOUNT', totalDiscount.toFixed(2)],
        ];

        // Add Bag Charge if applicable
        if (bagCharge > 0) {
            summaryItems.push(['BAG CHARGE', bagCharge.toFixed(2)]);
        }

        // Add Net Total and Payment info
        summaryItems.push(
            ['NET TOTAL', finalBillTotal.toFixed(2)],
            ['RECEIVED', receivedAmount.toFixed(2)],
            ['PAID', paidAmount.toFixed(2)],
        );

        // Add "Payment in Points" if applicable
        if (pointsRedeemedValue > 0) {
            summaryItems.push(['PAYMENT IN PTS', pointsRedeemedValue.toFixed(2)]);
        }

        // Add "CHANGE" if applicable.
        if (changeReturn > 0) {
            summaryItems.push(['CHANGE', changeReturn.toFixed(2)]);
        }

        // Add "TOTAL DUE"
        summaryItems.push(['TOTAL DUE', dueAmount.toFixed(2)]);

        // Process and print all summary items
        summaryItems.forEach(([label, value]) => {
            doc.setFont(label === 'NET TOTAL' ? 'helvetica' : 'normal', label === 'NET TOTAL' ? 'bold' :
                'normal');
            doc.text(label, PAGE_CONFIG.margins.left, currentY);
            doc.text(':', PAGE_CONFIG.margins.left + 23, currentY);
            doc.text(value, PAGE_CONFIG.width - 7, currentY, {
                align: 'right'
            });
            currentY += PAGE_CONFIG.spacing.lineHeight;
        });

        // Display Loyalty Points Added
        if (pointsEarned > 0) {
            doc.setFont('helvetica', 'bold');
            doc.text('POINTS ADDED', PAGE_CONFIG.margins.left, currentY);
            doc.text(':', PAGE_CONFIG.margins.left + 23, currentY);
            doc.text(pointsEarned.toString(), PAGE_CONFIG.width - 7, currentY, {
                align: 'right'
            });
            currentY += PAGE_CONFIG.spacing.lineHeight;
        }

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(7);
        centerText('======== THANK YOU! VISIT AGAIN ========', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('# No warranty.', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('# We are not responsible for colour changes after purchased.', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('# Bill must be produced for claims....', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText('-------------------------------------------------------------------------------------', currentY);
        currentY += PAGE_CONFIG.spacing.lineHeight;
        centerText(`Powered by Silicon Radon Networks (Pvt) Ltd.`, currentY);

        // Generate & open PDF
        const pdfBlob = doc.output('blob');
        const pdfUrl = URL.createObjectURL(pdfBlob);
        window.open(pdfUrl, '_blank');
    }
</script>
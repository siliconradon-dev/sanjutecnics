{{-- Watch Repair Bill Component --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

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
    // Utility function to split text into lines
    function splitText(text, maxLength) {
        const words = text.split(' ');
        const lines = [];
        let currentLine = '';

        words.forEach(word => {
            if ((currentLine + word).length <= maxLength) {
                currentLine += (currentLine ? ' ' : '') + word;
            } else {
                if (currentLine) lines.push(currentLine);
                currentLine = word;
            }
        });
        
        if (currentLine) lines.push(currentLine);
        return lines;
    }

    // Customer Bill Generator
    function generateCustomerBill(repair) {
        const { jsPDF } = window.jspdf;
        
        const PAGE_CONFIG = {
            width: 75,
            margins: { left: 1, right: 1 },
            spacing: { lineHeight: 4, sectionGap: 6 }
        };

        const LOGO_CONFIG = {
            base64Image: window.ACTUAL_LOGO_BASE64 || '',
            width: 20,
            height: 15,
            x: (PAGE_CONFIG.width / 2) - (20 / 2)
        };

        // Calculate dynamic height based on content
        const calculateCustomerBillHeight = () => {
            const headerHeight = 20; // Company info + title + separators
            const basicJobDetailsHeight = 28; // Job No, Date, Customer, Mobile, Status (7 lines * 4mm)
            
            // Calculate text lines for item and repair descriptions
            const itemLines = splitText(repair.item_description, 35);
            const repairLines = splitText(repair.repair_description, 35);
            const descriptionHeight = (itemLines.length + repairLines.length + 2) * 4; // +2 for labels
            
            const paymentDetailsHeight = 30; // Fee, Advance, Balance + separator
            const footerHeight = 20; // Thank you message + spacing
            const minHeight = 100; // Minimum height for professional look
            const padding = 0; // Extra padding for safety
            
            const calculatedHeight = headerHeight + basicJobDetailsHeight + descriptionHeight + paymentDetailsHeight + footerHeight + padding;
            return Math.max(calculatedHeight, minHeight);
        };

        const doc = new jsPDF({
            unit: 'mm',
            format: [PAGE_CONFIG.width, calculateCustomerBillHeight()]
        });

        const centerText = (text, y, fontSize = 8) => {
            doc.setFontSize(fontSize);
            doc.text(text, PAGE_CONFIG.width / 2, y, { align: 'center' });
        };

        const leftText = (text, x, y, fontSize = 8) => {
            doc.setFontSize(fontSize);
            doc.text(text, x, y);
        };

        const rightText = (text, x, y, fontSize = 8) => {
            doc.setFontSize(fontSize);
            doc.text(text, x, y, { align: 'right' });
        };

        let currentY = 5;

        // Add Logo
        if (LOGO_CONFIG.base64Image) {
            doc.addImage(LOGO_CONFIG.base64Image, 'PNG', LOGO_CONFIG.x, currentY, LOGO_CONFIG.width, LOGO_CONFIG.height);
            currentY += LOGO_CONFIG.height + 3;
        } else {
            currentY = 8;
        }

        // Company Header
        doc.setFont('helvetica', 'bold');
        centerText('{{ $settings[6]->value ?? "Watch Repair Shop" }}', currentY, 12);
        currentY += 5;
        
        doc.setFont('helvetica', 'normal');
        centerText('{{ $settings[9]->value ?? "Kandy" }}', currentY, 8);
        currentY += 4;
        
        doc.setFont('helvetica', 'bold');
        centerText('{{ $settings[10]->value ?? "000-000-0000" }} / {{ $settings[11]->value ?? "000-000-0000" }}', currentY, 9);
        currentY += 4;
        
        doc.setFont('helvetica', 'normal');
        centerText('{{ $settings[12]->value ?? "email@example.com" }}', currentY, 8);
        currentY += 6;

        // Bill Title
        doc.setFont('helvetica', 'bold');
        centerText('WATCH REPAIR RECEIPT', currentY, 10);
        currentY += 6;

        // Separator
        centerText('========================================================================================================================', currentY);
        currentY += 5;

        // Job Details
        doc.setFont('helvetica', 'normal');
        leftText('Job No:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText(repair.job_no, PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;

        leftText('Date:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText(new Date(repair.start_date).toLocaleDateString(), PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;

        leftText('Customer:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText(repair.customer_name.substring(0, 20), PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;

        leftText('Mobile:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText(repair.customer_mobile, PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;

        leftText('Item:', PAGE_CONFIG.margins.left, currentY, 8);
        const itemLines = splitText(repair.item_description, 35);
        rightText(itemLines[0], PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;
        
        for (let i = 1; i < itemLines.length; i++) {
            rightText(itemLines[i], PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
            currentY += 4;
        }

        leftText('Repair:', PAGE_CONFIG.margins.left, currentY, 8);
        const repairLines = splitText(repair.repair_description, 35);
        rightText(repairLines[0], PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;
        
        for (let i = 1; i < repairLines.length; i++) {
            rightText(repairLines[i], PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
            currentY += 4;
        }

        leftText('Status:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText(repair.status, PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 6;

        // Payment Details
        centerText('------------------------------------------------------------------------------------------------------------------------', currentY);
        currentY += 4;

        leftText('Job Fee:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText('Rs. ' + parseFloat(repair.job_fee).toFixed(2), PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;

        leftText('Advance:', PAGE_CONFIG.margins.left, currentY, 8);
        rightText('Rs. ' + parseFloat(repair.advance_fee).toFixed(2), PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 8);
        currentY += 4;

        doc.setFont('helvetica', 'bold');
        leftText('Balance:', PAGE_CONFIG.margins.left, currentY, 9);
        rightText('Rs. ' + (parseFloat(repair.job_fee) - parseFloat(repair.advance_fee)).toFixed(2), PAGE_CONFIG.width - PAGE_CONFIG.margins.right, currentY, 9);
        currentY += 6;

        // Footer
        doc.setFont('helvetica', 'normal');
        centerText('Thank You for Your Business!', currentY, 8);
        currentY += 4;
        centerText('Keep this receipt for warranty claims.', currentY, 7);

        // Generate PDF
        const pdfBlob = doc.output('blob');
        const pdfUrl = URL.createObjectURL(pdfBlob);
        window.open(pdfUrl, '_blank');
    }

    // Job Tag Generator (for attaching to the watch)
    function generateJobTag(repair) {
        const { jsPDF } = window.jspdf;
        
        const PAGE_CONFIG = {
            width: 60,
            margins: { left: 1, right: 1 },
            spacing: { lineHeight: 3.5 }
        };

        // Calculate dynamic height for tag based on content
        const calculateTagHeight = () => {
            const headerHeight = 5; // Title + border + spacing
            const basicInfoHeight = 24; // Job No, Date, Customer, Mobile (6 lines * 4mm)
            
            // Calculate text lines for descriptions
            const itemLines = splitText(repair.item_description, 25);
            const repairLines = splitText(repair.repair_description, 25);
            const descriptionHeight = (itemLines.length + repairLines.length + 4) * 3; // +4 for labels and spacing
            
            const feeStatusHeight = 15; // Fee + Status lines + spacing
            const footerHeight = 12; // Keep with item message
            const minHeight = 60; // Minimum height for tag
            const padding = 0; // Extra padding for safety
            
            const calculatedHeight = headerHeight + basicInfoHeight + descriptionHeight + feeStatusHeight + footerHeight + padding;
            return Math.max(calculatedHeight, minHeight);
        };

        const doc = new jsPDF({
            unit: 'mm',
            format: [PAGE_CONFIG.width, calculateTagHeight()]
        });

        const centerText = (text, y, fontSize = 8) => {
            doc.setFontSize(fontSize);
            doc.text(text, PAGE_CONFIG.width / 2, y, { align: 'center' });
        };

        const leftText = (text, x, y, fontSize = 8) => {
            doc.setFontSize(fontSize);
            doc.text(text, x, y);
        };

        let currentY = 5;

        // Tag Header
        doc.setFont('helvetica', 'bold');
        centerText('{{ $settings[6]->value ?? "WATCH REPAIR" }}', currentY, 10);
        currentY += 4;
        
        doc.setFont('helvetica', 'normal');
        centerText('REPAIR TAG', currentY, 8);
        currentY += 5;

        // Border line
        centerText('==========================================================================================', currentY, 8);
        currentY += 4;

        // Job Information
        doc.setFont('helvetica', 'bold');
        leftText('JOB NO: ' + repair.job_no, PAGE_CONFIG.margins.left, currentY, 9);
        currentY += 4;

        doc.setFont('helvetica', 'normal');
        leftText('Date: ' + new Date(repair.start_date).toLocaleDateString(), PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 4;

        leftText('Customer:', PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 3;
        leftText(repair.customer_name, PAGE_CONFIG.margins.left + 2, currentY, 8);
        currentY += 4;

        leftText('Mobile: ' + repair.customer_mobile, PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 4;

        leftText('Item:', PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 3;
        const itemLines = splitText(repair.item_description, 25);
        itemLines.forEach(line => {
            leftText(line, PAGE_CONFIG.margins.left + 2, currentY, 7);
            currentY += 3;
        });
        currentY += 1;

        leftText('Repair:', PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 3;
        const repairLines = splitText(repair.repair_description, 25);
        repairLines.forEach(line => {
            leftText(line, PAGE_CONFIG.margins.left + 2, currentY, 7);
            currentY += 3;
        });
        currentY += 2;

        // Important info
        doc.setFont('helvetica', 'bold');
        leftText('Fee: Rs. ' + parseFloat(repair.job_fee).toFixed(2), PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 4;

        leftText('Status: ' + repair.status, PAGE_CONFIG.margins.left, currentY, 8);
        currentY += 6;

        // Footer
        doc.setFont('helvetica', 'normal');
        centerText('Keep with item at all times', currentY, 6);

        // Generate PDF
        const pdfBlob = doc.output('blob');
        const pdfUrl = URL.createObjectURL(pdfBlob);
        window.open(pdfUrl, '_blank');
    }
</script>

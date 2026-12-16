<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Card Print</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@3.9.4/dist/full.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.4.4/build/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .print-target,
            .print-target * {
                visibility: visible;
            }

            .print-target {
                position: absolute;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
                margin: 0;
                padding: 0;
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>

@php
    // get extraText from address bar extraText query param
    $extraText = request()->query('extraText', '');
@endphp

<body class="flex items-center justify-center min-h-screen">

    <div class="print-target w-[3.5cm] h-[2cm]  bg-white flex flex-col items-center justify-center text-black "
        style="border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <div class="items-center justify-center w-full flex flex-col" style="z-index: 1000">
            <div class="w-[3.9cm] flex flex-col items-center justify-center">
                <p class="text-center" style="font-size: 3.5mm;font-weight: bold; line-height: 3mm;">
                    {{ \Illuminate\Support\Str::limit(strip_tags($item->item_name), 15) }}</p>
            </div>
            <div class="flex p-0 m-0">
            <p id="extraTxt" class="m-0 p-0" style="font-size: 3mm;font-weight: light">
                {{ $extraText }}
            </p>
            &nbsp;
            <p class="text-end m-0 p-0" style="font-size: 3mm;font-weight: bold;">Rs.{{ $item->retail_price }}</p>
            </div>
        </div>
        <div class="flex flex-col items-center justify-center w-full  m-[-1mm]">
            <div class="w-5/6 flex items-center justify-center ">
                <img id="barcodeImage" src="" alt="Barcode" class="object-fill w-full h-full">
            </div>
            {{-- <p id="itemCodeText" class="text-center  m-[-1.5mm] " style="font-size: 2mm;font-weight: bold">
                {{ $item->item_code }}</p> --}}
        </div>
    </div>

    <script>
        window.appBaseURL = "{{ env('APP_URL_QR') }}";
        const baseURL = window.appBaseURL + "/ItemDetails/";

        const itemCode = "{{ $item->item_code }}";
        const qrLink = baseURL + itemCode;

        // Generate QR Code
        QRCode.toDataURL(qrLink, {
            width: 50,
            height: 50
        }, function(error, url) {
            if (!error) {
                document.getElementById("qrImage").src = url;
            }
        });

        // Generate Barcode
        const barcodeCanvas = document.createElement("canvas");
        JsBarcode(barcodeCanvas, itemCode, {
            format: "CODE128",
            width: 2,
            height: 40,
            displayValue: false
        });

        // Convert Barcode canvas to image
        document.getElementById("barcodeImage").src = barcodeCanvas.toDataURL("image/png");

        // Auto print after a short delay
        setTimeout(() => {
            window.print();
        }, 500);
    </script>

</body>

</html>

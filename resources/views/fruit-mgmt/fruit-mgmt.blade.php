@include('layouts.header')
<div class="flex-grow flex flex-col items-center">
    <!--breadcrumbs-->
    <div class="w-full px-12 py-5 max-sm:px-6">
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
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">
                            Fruit Management
                        </p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
    <!--Button container-->
    <div class="grid h-full p-6 w-fit place-items-center">
        <!--buttons-->
        <div class="grid gap-6">
            <div
                class="grid grid-cols-3 place-items-center max-[375px]:grid-cols-1 max-[768px]:grid-cols-2 place-content-center [375px]:justify-items-center h-full gap-6 text-white 2xl:scale-[110%]">

                @if(has_permission(91))
                <a href="{{ asset('sales/billing')}}">
                    <div
                        class="w-[200px] max-lg:w-[150px]  border-2 border-[{{ $settings[7]->value}}] h-[200px] max-lg:h-[150px]  bg-[{{ $settings[7]->value}}] text-white rounded-lg flex flex-col gap-3 justify-center items-center hover:scale-90 transition-all cursor-pointer">
                        <div class="w-10 h-10"
                            style="background: url('../../images/main-panel/btn-icons/installment.svg')no-repeat;background-size: cover;">
                        </div>
                        <p class="text-center max-sm:text-sm">POS</p>
                    </div>
                </a>
                @endif

                <a href="{{ asset('fruit-mgmt/qr-bar')}}">
                    <div
                        class="w-[200px] max-lg:w-[150px]  border-2 border-[{{ $settings[7]->value}}] h-[200px] max-lg:h-[150px]  bg-[{{ $settings[7]->value}}] text-white rounded-lg flex flex-col gap-3 justify-center items-center hover:scale-90 transition-all cursor-pointer">
                        <div class="w-10 h-10"
                            style="background: url('{{ asset('images/main-panel/btn-icons/dash.svg') }}')no-repeat;background-size: cover;">
                        </div>
                        <p class="text-center max-sm:text-sm">Generate QR/Barcode</p>
                    </div>
                </a>

                @if(has_permission(96))
                <a href="{{ asset('fruit-mgmt/create-fruit')}}">
                    <div
                        class="w-[200px] max-lg:w-[150px]  border-2 border-[{{ $settings[7]->value}}] h-[200px] max-lg:h-[150px]  bg-[{{ $settings[7]->value}}] text-white rounded-lg flex flex-col gap-3 justify-center items-center hover:scale-90 transition-all cursor-pointer">
                        <div class="w-10 h-10"
                            style="background: url('{{ asset('images/fruit-mgmt/icon.png') }}')no-repeat;background-size: cover;">
                        </div>
                        <p class="text-center max-sm:text-sm">Create Fruit</p>
                    </div>
                </a>
                @endif

                @if(has_permission(97))
                <a href="{{ asset('fruit-mgmt/create-basket')}}">
                    <div
                        class="w-[200px] max-lg:w-[150px]  border-2 border-[{{ $settings[7]->value}}] h-[200px] max-lg:h-[150px]  bg-[{{ $settings[7]->value}}] text-white rounded-lg flex flex-col gap-3 justify-center items-center hover:scale-90 transition-all cursor-pointer">
                        <div class="w-10 h-10"
                            style="background: url('{{ asset('images/fruit-mgmt/icon.png') }}')no-repeat;background-size: cover;">
                        </div>
                        <p class="text-center max-sm:text-sm">Create Basket</p>
                    </div>
                </a>
                @endif

                @if(has_permission(97))
                <a href="{{ asset('fruit-mgmt/view-baskets')}}">
                    <div
                        class="w-[200px] max-lg:w-[150px]  border-2 border-[{{ $settings[7]->value}}] h-[200px] max-lg:h-[150px]  bg-[{{ $settings[7]->value}}] text-white rounded-lg flex flex-col gap-3 justify-center items-center hover:scale-90 transition-all cursor-pointer">
                        <div class="w-10 h-10"
                            style="background: url('{{ asset('images/fruit-mgmt/icon.png') }}')no-repeat;background-size: cover;">
                        </div>
                        <p class="text-center max-sm:text-sm">View Baskets</p>
                    </div>
                </a>
                @endif

            </div>
        </div>
    </div>
</div>
</body>
<div class="flex-grow"></div>
@include('layouts.footer')

<script>
    function locatePanelItem(panelItem) {
        window.location.href = "../../main-panel/suppliers/" + panelItem;
    }
</script>

</html>
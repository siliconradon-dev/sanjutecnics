@include('layouts.header')
<div class="h-5/6 max-lg:h-fit flex flex-col grow">
    <!-- Breadcrumbs -->
    <div class="px-12 py-5 max-sm:px-6">
        <nav class="flex max-md:flex-col" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse w-full">
                <li class="inline-flex items-center">
                    <a href="{{ route('watch-repair.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                        </svg>
                        Mobile Repair
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Job Details</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Job Details -->
    <div class="px-12 py-5 max-sm:px-6">
        <div class="bg-white p-6 rounded-lg shadow-md border">
            <div class="flex max-md:flex-col justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Job Details - {{ $watchRepair->job_no }}</h2>
                <div class="flex flex-wrap space-x-2 max-md:mt-4">
                    <button onclick="generateCustomerBill({{ json_encode($watchRepair) }})" 
                            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Customer Bill</button>
                    <button onclick="generateJobTag({{ json_encode($watchRepair) }})" 
                            class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">Job Tag</button>
                    <a href="{{ route('watch-repair.edit', $watchRepair) }}" 
                       class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Edit</a>
                    <a href="{{ route('watch-repair.index') }}" 
                       class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Back to List</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Customer Information -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700">Customer Information</h3>
                    <div class="space-y-2">
                        <div>
                            <span class="font-medium text-gray-600">Name:</span>
                            <span class="ml-2">{{ $watchRepair->customer_name }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Mobile:</span>
                            <span class="ml-2">{{ $watchRepair->customer_mobile }}</span>
                        </div>
                    </div>
                </div>

                <!-- Job Information -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700">Job Information</h3>
                    <div class="space-y-2">
                        <div>
                            <span class="font-medium text-gray-600">Job No:</span>
                            <span class="ml-2 font-semibold text-blue-600">{{ $watchRepair->job_no }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Status:</span>
                            <span class="ml-2 px-2 py-1 text-xs rounded-full {{ $watchRepair->status_badge_color }}">
                                {{ $watchRepair->status }}
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Start Date:</span>
                            <span class="ml-2">{{ $watchRepair->start_date->format('Y-m-d') }}</span>
                        </div>
                        @if($watchRepair->completion_date)
                        <div>
                            <span class="font-medium text-gray-600">Completion Date:</span>
                            <span class="ml-2">{{ $watchRepair->completion_date->format('Y-m-d') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Item Description -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700">Item Description</h3>
                    <p class="text-gray-800">{{ $watchRepair->item_description }}</p>
                </div>

                <!-- Repair Description -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700">Repair Description</h3>
                    <p class="text-gray-800">{{ $watchRepair->repair_description }}</p>
                </div>

                <!-- Financial Information -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700">Financial Details</h3>
                    <div class="space-y-2">
                        <div>
                            <span class="font-medium text-gray-600">Job Fee:</span>
                            <span class="ml-2 font-semibold text-green-600">Rs. {{ number_format($watchRepair->job_fee, 2) }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Advance Paid:</span>
                            <span class="ml-2">Rs. {{ number_format($watchRepair->advance_fee, 2) }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Remaining Balance:</span>
                            <span class="ml-2 font-semibold {{ $watchRepair->remaining_balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                Rs. {{ number_format($watchRepair->remaining_balance, 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Created By -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700">Additional Information</h3>
                    <div class="space-y-2">
                        <div>
                            <span class="font-medium text-gray-600">Created By:</span>
                            <span class="ml-2">{{ $watchRepair->createdBy->name ?? 'Unknown' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Created At:</span>
                            <span class="ml-2">{{ $watchRepair->created_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-600">Last Updated:</span>
                            <span class="ml-2">{{ $watchRepair->updated_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($watchRepair->remaining_balance > 0)
            <div class="mt-6 p-4 bg-yellow-50 border border-yellow-300 rounded-lg">
                <p class="text-yellow-800">
                    <strong>Note:</strong> There is a remaining balance of Rs. {{ number_format($watchRepair->remaining_balance, 2) }} to be collected.
                </p>
            </div>
            @endif
        </div>
    </div>

    <div class="flex-grow"></div>

    @include('layouts.footer')
</div>

{{-- Include the bill generation component --}}
@include('watch-repair.bill-component')

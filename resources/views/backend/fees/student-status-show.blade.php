@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Fee Status: {{ $student->name }}</h2>
            <p class="text-sm text-gray-500 mt-1">Class: <span class="font-semibold">{{ $student->class->class_name ?? '-' }}</span></p>
        </div>
        <div class="flex flex-wrap items-center">
            <a href="{{ Auth::user()->hasRole('Student') ? route('home') : route('admin.fee-status') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded p-6 border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm uppercase">Total Fees</h3>
            <p class="text-2xl font-bold text-gray-700 mt-2">Rs. {{ number_format($totalFees, 2) }}</p>
        </div>
        <div class="bg-white rounded p-6 border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm uppercase">Total Paid</h3>
            <p class="text-2xl font-bold text-green-600 mt-2">Rs. {{ number_format($totalPaid, 2) }}</p>
        </div>
        <div class="bg-white rounded p-6 border-l-4 border-red-500">
            <h3 class="text-gray-500 text-sm uppercase">Total Due</h3>
            <p class="text-2xl font-bold text-red-600 mt-2">Rs. {{ number_format($totalDue, 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded mb-6">
        <h3 class="text-gray-700 uppercase font-bold px-6 pt-6 pb-0">Fee Breakdown</h3>
        <div class="w-full mt-4">
            <div class="flex items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr">
                <div class="w-3/12 px-4 py-3">Fee Type</div>
                <div class="w-2/12 px-4 py-3">Total</div>
                <div class="w-2/12 px-4 py-3">Paid</div>
                <div class="w-2/12 px-4 py-3">Due</div>
                <div class="w-2/12 px-4 py-3">Status</div>
                <div class="w-1/12 px-4 py-3">Due Date</div>
            </div>
            @forelse ($feeStatus as $item)
                <div class="flex items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                    <div class="w-3/12 px-4 py-3 text-sm font-semibold">{{ $item['fee_structure']->fee_type }}</div>
                    <div class="w-2/12 px-4 py-3 text-sm">Rs. {{ number_format($item['total_amount'], 2) }}</div>
                    <div class="w-2/12 px-4 py-3 text-sm text-green-600 font-semibold">Rs. {{ number_format($item['total_paid'], 2) }}</div>
                    <div class="w-2/12 px-4 py-3 text-sm {{ $item['due'] > 0 ? 'text-red-600 font-semibold' : '' }}">Rs. {{ number_format($item['due'], 2) }}</div>
                    <div class="w-2/12 px-4 py-3">
                        @if($item['status'] == 'paid')
                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Paid</span>
                        @elseif($item['status'] == 'partial')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded">Partial</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">Unpaid</span>
                        @endif
                    </div>
                    <div class="w-1/12 px-4 py-3 text-sm">{{ $item['fee_structure']->due_date ?? '-' }}</div>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-gray-500">No fee structures defined for this class.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded border-b-4 border-gray-300">
        <h3 class="text-gray-700 uppercase font-bold px-6 pt-6 pb-0">Payment History</h3>
        <div class="flex items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr mt-4">
            <div class="w-2/12 px-4 py-3">Date</div>
            <div class="w-3/12 px-4 py-3">Fee Type</div>
            <div class="w-2/12 px-4 py-3">Amount Paid</div>
            <div class="w-2/12 px-4 py-3">Method</div>
            <div class="w-2/12 px-4 py-3">Receipt</div>
            <div class="w-1/12 px-4 py-3">Remarks</div>
        </div>
        @forelse ($payments as $payment)
            <div class="flex items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                <div class="w-2/12 px-4 py-3 text-sm">{{ $payment->payment_date }}</div>
                <div class="w-3/12 px-4 py-3 text-sm font-semibold">{{ $payment->feeStructure->fee_type }}</div>
                <div class="w-2/12 px-4 py-3 text-sm text-green-600 font-semibold">Rs. {{ number_format($payment->amount_paid, 2) }}</div>
                <div class="w-2/12 px-4 py-3 text-sm capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $payment->receipt_number ?? '-' }}</div>
                <div class="w-1/12 px-4 py-3 text-sm text-gray-600">{{ $payment->remarks ?? '-' }}</div>
            </div>
        @empty
            <div class="px-4 py-6 text-center text-gray-500">No payment records found.</div>
        @endforelse
    </div>
@endsection

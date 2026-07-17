@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Fee Payments</h2></div>
        <div class="flex items-center gap-2">
            @role('Admin')
            <a href="{{ route('admin.fee-payment.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Record Payment</span>
            </a>
            @endrole
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('admin.fee-payment.index') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Class</label>
                <select name="class_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Fee Type</label>
                <select name="fee_type" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    @foreach ($feeTypes as $type)
                        <option value="{{ $type }}" {{ request('fee_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="block bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
            </div>
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="block bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
            </div>
            <div class="pt-5">
                <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Filter</button>
                <a href="{{ route('admin.fee-payment.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded border-b-4 border-gray-300">
        <div class="flex items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr">
            <div class="w-2/12 px-4 py-3">Student</div>
            <div class="w-1/12 px-4 py-3">Class</div>
            <div class="w-2/12 px-4 py-3">Fee Type</div>
            <div class="w-1/12 px-4 py-3">Amount</div>
            <div class="w-1/12 px-4 py-3">Paid</div>
            <div class="w-2/12 px-4 py-3">Date</div>
            <div class="w-1/12 px-4 py-3">Method</div>
            <div class="w-1/12 px-4 py-3">Receipt</div>
            <div class="w-1/12 px-4 py-3 text-right">Action</div>
        </div>
        @forelse ($payments as $payment)
            <div class="flex items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                <div class="w-2/12 px-4 py-3 text-sm font-semibold">{{ $payment->student->name }}</div>
                <div class="w-1/12 px-4 py-3 text-sm">{{ $payment->feeStructure->class->class_name }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $payment->feeStructure->fee_type }}</div>
                <div class="w-1/12 px-4 py-3 text-sm">Rs. {{ number_format($payment->feeStructure->amount, 2) }}</div>
                <div class="w-1/12 px-4 py-3 text-sm font-semibold text-green-600">Rs. {{ number_format($payment->amount_paid, 2) }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $payment->payment_date }}</div>
                <div class="w-1/12 px-4 py-3 text-sm capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</div>
                <div class="w-1/12 px-4 py-3 text-sm">{{ $payment->receipt_number ?? '-' }}</div>
                <div class="w-1/12 flex items-center justify-end px-3">
                    @role('Admin')
                    <form action="{{ route('admin.fee-payment.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Delete this payment record?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-gray-600 block p-1 border border-gray-600 rounded-sm">
                            <svg class="h-3 w-3 fill-current text-gray-100" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M432 32H312l-9.4-18.7A24 24 0 0 0 281.1 0H166.8a23.72 23.72 0 0 0-21.4 13.3L136 32H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16zM53.2 467a48 48 0 0 0 47.9 45h245.8a48 48 0 0 0 47.9-45L416 128H32z"/></svg>
                        </button>
                    </form>
                    @endrole
                </div>
            </div>
        @empty
            <div class="px-4 py-6 text-center text-gray-500">No payments found.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
@endsection

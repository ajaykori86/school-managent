@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Student Fee Status</h2></div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(Auth::user()->hasRole('Admin'))
    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('admin.fee-status') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Class</label>
                <select name="class_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-5">
                <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Filter</button>
                <a href="{{ route('admin.fee-status') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white rounded border-b-4 border-gray-300">
        <div class="flex items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr">
            <div class="w-3/12 px-4 py-3">Student Name</div>
            <div class="w-2/12 px-4 py-3">Class</div>
            <div class="w-2/12 px-4 py-3">Total Fee</div>
            <div class="w-2/12 px-4 py-3">Paid</div>
            <div class="w-2/12 px-4 py-3">Due</div>
            <div class="w-1/12 px-4 py-3">Status</div>
            <div class="w-1/12 px-4 py-3 text-right">Action</div>
        </div>
        @forelse ($students as $student)
            @php
                $totalFee = $student->feePayments->sum('feeStructure.amount');
                $totalPaid = $student->feePayments->sum('amount_paid');
                $due = $totalFee - $totalPaid;
            @endphp
            <div class="flex items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                <div class="w-3/12 px-4 py-3 text-sm font-semibold">{{ $student->name }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $student->class->class_name ?? '-' }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">Rs. {{ number_format($totalFee, 2) }}</div>
                <div class="w-2/12 px-4 py-3 text-sm text-green-600 font-semibold">Rs. {{ number_format($totalPaid, 2) }}</div>
                <div class="w-2/12 px-4 py-3 text-sm {{ $due > 0 ? 'text-red-600 font-semibold' : '' }}">Rs. {{ number_format(max(0, $due), 2) }}</div>
                <div class="w-1/12 px-4 py-3">
                    @if($due <= 0 && $totalFee > 0)
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Paid</span>
                    @elseif($totalPaid > 0)
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded">Partial</span>
                    @elseif($totalFee > 0)
                        <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">Unpaid</span>
                    @else
                        <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2 py-1 rounded">No Fee</span>
                    @endif
                </div>
                <div class="w-1/12 flex items-center justify-end px-3">
                    <a href="{{ route('admin.fee-status.show', $student->id) }}" class="text-blue-600 hover:text-blue-800">
                        <svg class="h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm115.7 272l-176 101.3c-11.3 6.5-25.7-1.5-25.7-14.7V181.3c0-13.3 14.4-21.2 25.7-14.7l176 101.3c11.3 6.5 11.3 23 0 29.4z"/></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="px-4 py-6 text-center text-gray-500">No students found.</div>
        @endforelse
    </div>
@endsection

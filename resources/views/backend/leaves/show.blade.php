@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Leave Application Details</h2></div>
        <div>
            <a href="{{ route('leave.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>
    <div class="w-full bg-white rounded p-6">
        <div class="mb-4"><strong>Applied by:</strong> {{ $leave->user->name }}</div>
        <div class="mb-4"><strong>Date Applied:</strong> {{ $leave->created_at->format('d M Y') }}</div>
        <div class="mb-4"><strong>From:</strong> {{ $leave->from_date }}</div>
        <div class="mb-4"><strong>To:</strong> {{ $leave->to_date }}</div>
        <div class="mb-4"><strong>Reason:</strong> {{ $leave->reason }}</div>
        <div class="mb-4"><strong>Description:</strong></div>
        <div class="bg-gray-100 p-4 rounded mb-4">{{ $leave->description ?? '-' }}</div>
        <div class="mb-4">
            <strong>Status:</strong>
            @if($leave->status == 'pending')
                <span class="text-xs text-white bg-yellow-500 px-2 py-1 rounded">Pending</span>
            @elseif($leave->status == 'approved')
                <span class="text-xs text-white bg-green-500 px-2 py-1 rounded">Approved</span>
            @else
                <span class="text-xs text-white bg-red-500 px-2 py-1 rounded">Rejected</span>
            @endif
        </div>
        @if($leave->approver)
            <div class="mb-4"><strong>Reviewed by:</strong> {{ $leave->approver->name }}</div>
        @endif

        @if(auth()->user()->hasRole('Admin') && $leave->status == 'pending')
            <div class="flex gap-2 mt-6">
                <form action="{{ route('leave.approve', $leave->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Approve</button>
                </form>
                <form action="{{ route('leave.reject', $leave->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Reject</button>
                </form>
            </div>
        @endif
    </div>
@endsection

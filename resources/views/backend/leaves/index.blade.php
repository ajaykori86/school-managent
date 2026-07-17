@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">My Leave Applications</h2></div>
        <div class="flex items-center gap-2">
            <a href="{{ route('leave.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Apply Leave</span>
            </a>
        </div>
    </div>

    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('leave.index') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Status</label>
                <select name="status" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="pt-5">
                <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Filter</button>
                <a href="{{ route('leave.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded border-b-4 border-gray-300">
        <div class="flex flex-wrap items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr">
            <div class="w-2/12 px-4 py-3">Applied</div>
            <div class="w-1/12 px-4 py-3">From</div>
            <div class="w-1/12 px-4 py-3">To</div>
            <div class="w-2/12 px-4 py-3">Reason</div>
            <div class="w-3/12 px-4 py-3">Description</div>
            <div class="w-1/12 px-4 py-3">Status</div>
            <div class="w-2/12 px-4 py-3 text-right">Action</div>
        </div>
        @forelse ($leaves as $leave)
            <div class="flex flex-wrap items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                <div class="w-2/12 px-4 py-3 text-sm">{{ $leave->created_at->format('d M Y') }}</div>
                <div class="w-1/12 px-4 py-3 text-sm font-semibold">{{ $leave->from_date }}</div>
                <div class="w-1/12 px-4 py-3 text-sm font-semibold">{{ $leave->to_date }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $leave->reason }}</div>
                <div class="w-3/12 px-4 py-3 text-sm text-gray-600">{{ Str::limit($leave->description ?? '-', 40) }}</div>
                <div class="w-1/12 px-4 py-3 text-sm">
                    @if($leave->status == 'pending')
                        <span class="text-xs text-white bg-yellow-500 px-2 py-1 rounded">Pending</span>
                    @elseif($leave->status == 'approved')
                        <span class="text-xs text-white bg-green-500 px-2 py-1 rounded">Approved</span>
                    @else
                        <span class="text-xs text-white bg-red-500 px-2 py-1 rounded">Rejected</span>
                    @endif
                </div>
                <div class="w-2/12 flex items-center justify-end px-3 gap-2">
                    <a href="{{ route('leave.show', $leave->id) }}" class="text-blue-500 text-sm">View</a>
                    @if(auth()->user()->hasRole('Admin') && $leave->status == 'pending')
                        <form action="{{ route('leave.approve', $leave->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-green-500 text-sm">Approve</button>
                        </form>
                        <form action="{{ route('leave.reject', $leave->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 text-sm">Reject</button>
                        </form>
                    @endif
                    @if(auth()->user()->hasRole('Admin'))
                        <form action="{{ route('leave.destroy', $leave->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="px-4 py-6 text-center text-gray-500">No leave applications found.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $leaves->links() }}</div>
@endsection

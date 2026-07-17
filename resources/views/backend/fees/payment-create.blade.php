@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Record Fee Payment</h2></div>
        <div>
            <a href="{{ route('admin.fee-payment.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>
    <div class="w-full mt-8 bg-white rounded">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mx-6 mt-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.fee-payment.store') }}" method="POST" class="px-6 py-8">
            @csrf
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Class</label>
                    <select name="class_id_filter" id="classSelect" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                        <option value="">--Select Class First--</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Student</label>
                    <select name="student_id" id="studentSelect" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        <option value="">--Select Student--</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" data-class="{{ $student->class_id }}" {{ old('student_id', $selectedStudent?->id) == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Fee Type</label>
                    <select name="fee_structure_id" id="feeTypeSelect" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        <option value="">--Select Fee Type--</option>
                        @foreach ($feeStructures as $fs)
                            <option value="{{ $fs->id }}" data-amount="{{ $fs->amount }}" {{ old('fee_structure_id') == $fs->id ? 'selected' : '' }}>{{ $fs->fee_type }} (Rs. {{ number_format($fs->amount, 2) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Fee Amount</label>
                    <input type="text" id="feeAmount" readonly class="bg-gray-100 border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight" placeholder="Select fee type">
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Amount to Pay (Rs.)</label>
                    <input type="number" name="amount_paid" value="{{ old('amount_paid') }}" step="0.01" min="0.01" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Payment Method</label>
                    <select name="payment_method" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="online">Online</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Receipt Number</label>
                    <input type="text" name="receipt_number" value="{{ old('receipt_number') }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-gray-500 font-bold mb-2">Remarks</label>
                <input type="text" name="remarks" value="{{ old('remarks') }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
            </div>
            <div class="mt-6">
                <button type="submit" class="shadow bg-blue-500 hover:bg-blue-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded">Save Payment</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('classSelect').addEventListener('change', function() {
            var classId = this.value;
            var studentSelect = document.getElementById('studentSelect');
            var feeTypeSelect = document.getElementById('feeTypeSelect');

            studentSelect.innerHTML = '<option value="">--Loading--</option>';
            feeTypeSelect.innerHTML = '<option value="">--Select Fee Type--</option>';

            if (!classId) {
                studentSelect.innerHTML = '<option value="">--Select Student--</option>';
                return;
            }

            @php $studentJs = $students->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'class_id' => $s->class_id]); @endphp
            var allStudents = @json($studentJs);
            var filtered = allStudents.filter(function(s) { return s.class_id == classId; });

            studentSelect.innerHTML = '<option value="">--Select Student--</option>';
            filtered.forEach(function(s) {
                studentSelect.innerHTML += '<option value="' + s.id + '">' + s.name + '</option>';
            });

            @php $feeJs = $feeStructures->map(fn($f) => ['id' => $f->id, 'fee_type' => $f->fee_type, 'amount' => $f->amount, 'class_id' => $f->class_id]); @endphp
            var allFees = @json($feeJs);
            var filteredFees = allFees.filter(function(f) { return f.class_id == classId; });

            feeTypeSelect.innerHTML = '<option value="">--Select Fee Type--</option>';
            filteredFees.forEach(function(f) {
                feeTypeSelect.innerHTML += '<option value="' + f.id + '" data-amount="' + f.amount + '">' + f.fee_type + ' (Rs. ' + parseFloat(f.amount).toLocaleString() + ')</option>';
            });
        });

        document.getElementById('feeTypeSelect').addEventListener('change', function() {
            var selected = this.options[this.selectedIndex];
            var amount = selected.getAttribute('data-amount');
            document.getElementById('feeAmount').value = amount ? 'Rs. ' + parseFloat(amount).toLocaleString(undefined, {minimumFractionDigits: 2}) : '';
        });
    </script>
@endsection

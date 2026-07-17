<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\FeePayment;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class FeePaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = FeePayment::with(['student', 'feeStructure.class', 'creator']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }
        if ($request->filled('fee_type')) {
            $query->whereHas('feeStructure', function ($q) use ($request) {
                $q->where('fee_type', $request->fee_type);
            });
        }
        if ($request->filled('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        $payments = $query->latest('payment_date')->paginate(15);
        $classes = Grade::latest()->get();
        $feeTypes = FeeStructure::distinct()->pluck('fee_type');

        return view('backend.fees.payment-index', compact('payments', 'classes', 'feeTypes'));
    }

    public function create(Request $request)
    {
        $classes = Grade::latest()->get();
        $students = collect();
        $feeStructures = collect();
        $selectedStudent = null;
        $selectedClass = null;

        if ($request->filled('student_id')) {
            $selectedStudent = Student::with(['class'])->find($request->student_id);
        }
        if ($request->filled('class_id')) {
            $selectedClass = $request->class_id;
            $students = Student::where('class_id', $request->class_id)->orderBy('name')->get();
            $feeStructures = FeeStructure::where('class_id', $request->class_id)->get();
        }

        return view('backend.fees.payment-create', compact('classes', 'students', 'feeStructures', 'selectedStudent', 'selectedClass'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'      => 'required|numeric',
            'fee_structure_id' => 'required|numeric',
            'amount_paid'     => 'required|numeric|min:0.01',
            'payment_date'    => 'required|date',
            'payment_method'  => 'required|in:cash,bank_transfer,online,cheque',
            'receipt_number'  => 'nullable|string|max:255',
            'remarks'         => 'nullable|string|max:500',
        ]);

        $feeStructure = FeeStructure::findOrFail($request->fee_structure_id);
        $totalPaid = FeePayment::where('student_id', $request->student_id)
            ->where('fee_structure_id', $request->fee_structure_id)
            ->sum('amount_paid');

        if (($totalPaid + $request->amount_paid) > $feeStructure->amount) {
            return back()->withErrors(['amount_paid' => 'Total payment (existing Rs. ' . number_format($totalPaid, 2) . ' + this Rs. ' . number_format($request->amount_paid, 2) . ') exceeds fee amount of Rs. ' . number_format($feeStructure->amount, 2) . '.'])->withInput();
        }

        FeePayment::create([
            'student_id'      => $request->student_id,
            'fee_structure_id' => $request->fee_structure_id,
            'amount_paid'     => $request->amount_paid,
            'payment_date'    => $request->payment_date,
            'payment_method'  => $request->payment_method,
            'receipt_number'  => $request->receipt_number,
            'remarks'         => $request->remarks,
            'created_by'      => auth()->id(),
        ]);

        return redirect()->route('admin.fee-payment.index')->with('success', 'Payment recorded successfully.');
    }

    public function studentStatus(Request $request)
    {
        $query = Student::with(['class', 'feePayments.feeStructure']);

        if (auth()->user()->hasRole('Student')) {
            $student = auth()->user()->student;
            if ($student) {
                return $this->showStudentStatus($student);
            }
        }

        if (auth()->user()->hasRole('Parent')) {
            $parent = auth()->user()->parent;
            if ($parent) {
                $students = Student::where('parent_id', $parent->id)->with(['class', 'feePayments.feeStructure'])->get();
                $classes = Grade::latest()->get();
                return view('backend.fees.student-status-list', compact('students', 'classes'));
            }
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('student_id')) {
            $query->where('id', $request->student_id);
        }

        $students = $query->orderBy('name')->get();
        $classes = Grade::latest()->get();

        return view('backend.fees.student-status-list', compact('students', 'classes'));
    }

    public function showStudentStatus(Student $student)
    {
        $student->load(['class', 'feePayments.feeStructure']);

        $feeStructures = FeeStructure::where('class_id', $student->class_id)->get();

        $feeStatus = $feeStructures->map(function ($fs) use ($student) {
            $totalPaid = $student->feePayments
                ->where('fee_structure_id', $fs->id)
                ->sum('amount_paid');
            $due = $fs->amount - $totalPaid;

            return [
                'fee_structure' => $fs,
                'total_amount' => $fs->amount,
                'total_paid' => $totalPaid,
                'due' => max(0, $due),
                'status' => $due <= 0 ? 'paid' : ($totalPaid > 0 ? 'partial' : 'unpaid'),
            ];
        });

        $totalFees = $feeStatus->sum('total_amount');
        $totalPaid = $feeStatus->sum('total_paid');
        $totalDue = $feeStatus->sum('due');

        $payments = $student->feePayments()->with(['feeStructure.class', 'creator'])->latest('payment_date')->get();

        return view('backend.fees.student-status-show', compact('student', 'feeStatus', 'totalFees', 'totalPaid', 'totalDue', 'payments'));
    }

    public function destroy(FeePayment $feePayment)
    {
        $feePayment->delete();

        return back()->with('success', 'Payment record deleted successfully.');
    }
}

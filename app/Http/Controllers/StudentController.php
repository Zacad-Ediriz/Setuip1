<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\School;
use Illuminate\Support\Facades\Auth;


class StudentController extends Controller
{
     public function index()
    {
        $students = Student::with('school')->latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $schools = School::pluck('name', 'id');
        return view('students.form', ['student' => new Student(), 'schools' => $schools]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['created_by'] = Auth::id();
        Student::create($data);
        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function edit(Student $student)
    {
        $schools = School::pluck('name', 'id');
        return view('students.form', compact('student', 'schools'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validateData($request);
        $data['updated_by'] = Auth::id();
        $student->update($data);
        return redirect()->route('students.index')->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('success', 'Student deleted.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'required|date',
            'caste' => 'nullable|string|max:100',
            'disability_status' => 'boolean',
            'image_path' => 'nullable|string|max:255',
            'fingerprint_data' => 'nullable|string',
            'payment_amount' => 'numeric|min:0',
            'payment_status' => 'required|in:paid,unpaid',
            'graduated' => 'boolean',
        ]);
    }
}

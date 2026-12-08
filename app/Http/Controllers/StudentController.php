<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student list page
    public function index()
    {
        return view('student.list');
    }

    // Fetch, search and paginate students
    public function data(Request $request)
    {
        $search = trim($request->input('search', ''));

        $students = Student::query()
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->paginate(10);

        return response()->json([
            'students' => $students->items(),
            'current_page' => $students->currentPage(),
            'last_page' => $students->lastPage(),
            'total' => $students->total(),
        ]);
    }

    // Show student creation form
    public function create()
    {
        return view('student.create');
    }

    // Store a new student
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // Display a single student
    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    // Show student editing form
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    // Update an existing student
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student));

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ];
    }
}

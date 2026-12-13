<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}

// use App\Models\Course;
// use App\Models\student;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Redirect;
// use Illuminate\Validation\Rule;

// class StudentController extends Controller

// {
//     public function index()
//     {
//         $students = student::with('course')->latest()->get();
//         return view('students.index', compact('students'));
//     }
//     public function create()
//     {
//         $courses = course::orderby('title')->get();
//         return view('students.create', compact('courses'));
//     }
//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'name'    => ['required', 'string', 'max:255'],
//             'email'   => ['required', 'email', 'max:255', 'unique:students,email'],
//             'phone'   => ['required', 'string', 'max:30'],
//             'course_id' => ['required', 'exists:courses,id'],
//         ]);
//         student::create($validated);
//         return \redirect()->route('students.index')
//             ->with('success', 'student registered successfully.');
//     }
//     public function edit(student $student)
//     {
//         $courses = course::orderby('title')->get();
//         return view('students.edit', compact('student', 'courses'));
//     }
//     public function update(Request $request, Student $student)
//     {
//         $validated = $request->validate([
//             'name'      => ['required', 'string', 'max:255'],
//             'email'     => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student->id)],
//             'phone'     => ['required', 'string', 'max:30'],
//             'course_id' => ['required', 'exists:courses,id'],
//         ]);

//         $student->update($validated);

//         return redirect()->route('students.index')
//             ->with('success', 'Student updated successfully.');
//     }

//     public function destroy(Student $student)
//     {
//         $student->delete();

//         return redirect()->route('students.index')
//             ->with('success', 'Student deleted successfully.');
//     }
// }

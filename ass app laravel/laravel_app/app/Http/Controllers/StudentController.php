<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courses = course::orderBy('title')->get();
        $students = student::with('course')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('course_id'), function ($query) use ($request) {
                $query->where('course_id', $request->course_id);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('students.index', compact('students', 'courses'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = course::orderBy('title')->get();
        return view('students.create', compact('courses'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'course_id' => ['exists:courses,id'],
        ]);

        Student::create($validated);
        return redirect()
            ->route('students.index')
            ->with('success', 'student registered successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        $student->load('course');
        return view('student.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        $courses = course::orderBy('title')->get();
        return view('students.edit', compact('student', 'courses'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')
                ->ignore($student->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'course_id' => ['required', 'integer', 'exists:courses,id']
        ]);
        $student->updated($validated);
        return redirect()
            ->route('students.index');
        // ->with('success', 'student updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        $student->delete();
        return redirect()
            ->route('students.index')
            ->with('success', 'student deleted successfully.');
    }
}

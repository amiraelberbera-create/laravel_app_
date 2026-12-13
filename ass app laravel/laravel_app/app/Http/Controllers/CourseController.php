<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = course::all();
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'      => ['required', 'numeric', 'min:0'],
            'duration'   => ['required', 'integer', 'min:1'],
        ]);
        course::create($validated);
        return \redirect()->route('courses.index')
            ->with('success', 'course added successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(course $course)
    {
        $course->load('students');
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, course $course)
    {
        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'      => ['required', 'numeric', 'min:0'],
            'duration'   => ['required', 'integer', 'min:1'],

        ]);
        $course->update($validated);
        return redirect()->route('courses.index')
            ->with('success', 'course updated successfuly.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(course $course)
    {
        $course->delete();
        return Redirect()
            ->route('courses.index')
            ->with('success', 'course delete successfuly.');
    }
}

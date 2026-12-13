@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>students</h2>
    <a href="{{route('students.create')}}" class="btn btn-primary">Register Student</a>
</div>

<form method="GET" action="{{route('students.index')}}" class="row g-2 mb-3  bg-white p-3 rounded ">
    <div class="col-md-4">
        <input type="text" name="search" value="{{request('search')}}" class="form-control" placeholder="search by studeent  name....">
    </div>
    <div class="col-md-4">
        <select name="Course_id" class="form-select">
            <option value="">ALL Courses</option>
            @foreach($courses as $course)
            <option value="{{$course->id}}"
                {{request ('course_id') == $course -> id ? 'selected' : ''}}>
                {{ $course->title}}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-dark w-100">Filter</button>
        <a href="{{route('students.index')}}" class="btn btn-outline-secondary">Reset</a>

    </div>
</form>
<table class="table-bordered bg-white">
    <thead>
        <tr>
            <th>name</th>
            <th>email</th>
            <th>phone</th>
            <th>course</th>
            <th>actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $student)
        <tr>
            <td>{{$student-> name}}</td>
            <td>{{$student-> email}}</td>
            <td>{{$student-> phone ?? '-'}}</td>
            <td>{{$student-> course->title}}</td>
            <td class="d-flex gap-2">
                <a href="{{route('students.edit',$student)}}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{route('students.destroy',$student)}}" method="post" onsubmi"
                    return confirm('Delelte this student?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No students found.></td>
        </tr>
        @endforelse
    </tbody>
</table>
{{$students->links()}}
@endsection

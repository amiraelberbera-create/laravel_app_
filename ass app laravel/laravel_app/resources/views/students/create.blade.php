@extends('layouts.app')
@section('content')
<h2 class="mb-3">Register New student</h2>
<form action="{{route('students.store')}}" method="POST" class="card  p-4 bg-with  shadow-sm">
    @csrf
    <div class="mb-3">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" value="{{old('name')}}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" value="{{old('email')}}" class="form-control" required></input>
    </div>

    <div class="mb-3">
        <label class="form-label">phone *</label>
        <input type="text" name="phone" value="{{old('phone')}}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label"> course *</label>
        <select name="course_id" class="form-select" required>
            <option value="">-- select a course --</option>
            @foreach($courses as $course)
            <option value="{{$course->id}}"
                @selected(old('course_id')==$course->id)>
                {{$course->title}}
            </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">save student</button>
</form>

@endsection
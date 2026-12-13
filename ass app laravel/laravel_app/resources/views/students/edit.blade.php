@extends('layouts.app')
@section('content')
<h2 class="mb-3">Edit student</h2>
<form action="{{route('students.update',$student)}}" method="POST" class="card  p-4 bg-with ">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label"> Name *</label>
        <input type="text" name="name" value="{{old('name',$student->name)}}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" value="{{old('email',$student->email)}}" class="form-control" required></input>
    </div>
    <div class="mb-3">
        <label class="form-label">phone *</label>
        <input type="text" name="phone" value="{{old('phone',$student->phone)}}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">course *</label>
        <input type="text" name="phone" value="{{old('course,$student->course)}}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label"> course *</label>
        <select name="course_id"> class="form-select" required>
            @foreach($courses as $course)
            <option value="{{$course->id}}"
                @selected(old('course_id',$student->course_id)==$course->id)>
                {{$course->title}}
            </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">update student</button>
    <a href="{{route('students.index')}}" class="btn btn-secondary">cancel</a>
</form>
@endsection
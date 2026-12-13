@extends('layouts.app')
@section('content')

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h2>{{$student->title}}</h2>
        <p class="text-muted">{{$student->course ?? 'No course provided.'}}</p>

    </div>
</div>

<h4>registered students({{$course->students->count()}})</h4>
<ul class="list-group mb-3">
    @forelse($student->courses as $course)
    <li class="list-group-item">{{$student->name}} - {{$student->email}}</li>
    @empty
    <li class="list-group-item"> No registered in this course yet.</li>
    @end forelse
</ul>
<a href="{{route ('students.index')}}" class="btn btn-secondary">Back </a>
@endif
@endsection
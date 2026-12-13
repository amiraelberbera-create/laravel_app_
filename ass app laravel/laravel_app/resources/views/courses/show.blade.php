@extends('layouts.app')
@section('content')

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h2>{{$course->title}}</h2>
        <p class="text-muted">{{$course->description ?? 'No description provided.'}}</p>
        <p><strong>price :</strong> ${{number_format($course->price,2)}}</p>
        <p>{{$course->description}}</p>
        <p class="mb-1"><strong>price :</strong> ${{number_format($course->price,2)}}</p>
        <p class="mb-0"><strong>description :</strong> {{($course->description )}}hours</p>
    </div>
</div>

<h4>registered students({{$course->students->count()}})</h4>
<ul class="list-group mb-3">
    @forelse($course->students as $student)
    <li class="list-group-item">{{$student->name}} - {{$student->email}}</li>
    @empty
    <li class="list-group-item"> No registered in this course yet.</li>
    @end forelse
</ul>
<a href="{{route ('courses.index')}}" class="btn btn-secondary">Back to courses</a>
@endif
@endsection
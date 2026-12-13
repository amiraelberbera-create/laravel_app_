<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الكورسات</title>
    <link rel="stylesheet" href="htts://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light p-4">
    <div class="container">
        <h2 class="mb-4">الكورسات المتاحة</h2>
        @if($courses->isEmpty())
        <div class="alert alert-info">لا توجد كورسات مسجلة حاليا</div>
        @else
        <table class="table table-bordered bg-wite">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم الكورس</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td>{{$course->id}}</td>
                    <td>{{$course->name ?? $course->title}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

</body>

</html>


@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-btween align-item-center mb-3">
    <h2>courses</h2>
    <a href="{{route('courses.create')}}" class="btn btn-primary"> + Add courses </a>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>title</th>
            <th>price</th>
            <th>duration</th>
            <th>registered students</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($courses as $course)
        <tr>
            <td><a href="{{route('courses.show',$course)}}">{{$course->title}}</a></td>
            <td>${{number_format($course->price,2)}}</td>
            <td>{{$course->duration}}hours</td>
            <td>{{$course->students_count}}</td>
            <td class="d-flex gap-2">
                <a href="{{route('courses.show',$course)}}" class="btn btn-info btn-sm">Details</a>
                <a href="{{route('courses.edit',$course)}}" class="btn btn-warning btn-sm">Edit</a></a>
                <form action="{{route('courses.destroy',$course)}}" method="post" onsubmit="return confirm('Delete this course?');">

                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan='5' class="text-center">No courses found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
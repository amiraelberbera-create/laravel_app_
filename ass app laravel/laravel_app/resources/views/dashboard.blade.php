@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard</h2>
<class="row">
    <div class="col-md-6">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Courses</h5>
                <p class="card-text fs-2">{{$totalcourses}}</p>
                <div class=" card-title mb-3">
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total students</h5>
                    <p class="card-text fs-2">{{$totalstudents}}</p>
                </div>
            </div>
        </div>
    </div>
    @endsection
@extends('layouts.app')
@section('content')
<h2>Add course</h2>
<form action="{{route('courses.store')}}" method="post" class="bg-with p-4 rounded shadow-sm">
    @csrf
    <div class="mb-3">
        <label class="form-label">title *</label>
        <input type="text" name="title" class="form-control" value="{{old('title')}}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">description *</label>
        <textarea type="text" name="description" class="form-control" row="3" value="{{old('description')}}"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">price *</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{'price',0}}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">duration (Hours) *</label>
        <input type="number" min="1" name="duration" class="form-control" value="{{old('duration')}}" required>
    </div>

    <button type="submit" class="btn btn-primary">save course</button>
    <a href="{{route('courses.index')}}" class="btn btn-secondary">cancel</a>
</form>
@endsection

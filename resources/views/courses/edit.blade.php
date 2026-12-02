@extends('layouts.site')
@section('content')
<h2>Edit Course</h2>
<form action="{{ route('courses.update', $course) }}" method="POST">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $course->title) }}"></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $course->description) }}</textarea></div>
  <div class="mb-3"><label class="form-label">Seats</label>
    <input type="number" name="seats" class="form-control" value="{{ old('seats', $course->seats) }}"></div>
  <button class="btn btn-success">Update</button>
</form>
@endsection
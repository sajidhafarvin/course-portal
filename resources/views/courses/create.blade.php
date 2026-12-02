@extends('layouts.site')
@section('content')
<h2>Add Course</h2>
<form action="{{ route('courses.store') }}" method="POST">
  @csrf
  <div class="mb-3"><label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title') }}"></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
  <div class="mb-3"><label class="form-label">Seats</label>
    <input type="number" name="seats" class="form-control" value="{{ old('seats', 30) }}"></div>
  <button class="btn btn-success">Save</button>
</form>
@endsection
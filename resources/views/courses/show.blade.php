@extends('layouts.site')
@section('content')
<h2>{{ $course->title }}</h2>
<p>{{ $course->description }}</p>
<p><strong>Seats:</strong> {{ $course->seats }}</p>

<h4 class="mt-4">Register</h4>
<form action="{{ route('registrations.store', $course) }}" method="POST">
  @csrf
  <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}"></div>
  <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}"></div>
  <div class="mb-3"><input type="text" name="phone" class="form-control" placeholder="Phone" value="{{ old('phone') }}"></div>
  <button class="btn btn-primary">Register</button>
</form>
@endsection
@extends('layouts.site')
@section('content')
<h2>Available Courses</h2>
<input type="text" id="search" class="form-control mb-3" placeholder="Search courses...">

<div class="row" id="courseList">
@forelse($courses as $course)
  <div class="col-12 col-md-4 mb-3 course-card">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">{{ $course->title }}</h5>
        <p class="card-text">{{ Str::limit($course->description, 80) }}</p>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-primary btn-sm">View / Register</a>
        @auth
          <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Delete this course?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
          </form>
        @endauth
      </div>
    </div>
  </div>
@empty
  <p>No courses yet.</p>
@endforelse
</div>
@endsection

@push('scripts')
<script>
document.getElementById('search').addEventListener('input', function () {
  const q = this.value.toLowerCase();
  document.querySelectorAll('.course-card').forEach(card => {
    card.style.display = card.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});
</script>
@endpush
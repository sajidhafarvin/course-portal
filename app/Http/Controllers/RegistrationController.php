<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email',
                Rule::unique('registrations', 'email')->where('course_id', $course->id)],
            'phone' => 'required|string|max:20',
        ], [
            'email.unique' => 'Indha email already indha course-ku register aayiduchu.',
        ]);

        $course->registrations()->create($data);
        return back()->with('success', 'Registration successful!');
    }
}
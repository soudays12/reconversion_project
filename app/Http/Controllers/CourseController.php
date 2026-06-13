<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::active()->latest()->paginate(12);
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function byCategory($category)
    {
        $courses = Course::byCategory($category)->active()->paginate(12);
        return view('courses.index', compact('courses', 'category'));
    }

    public function enroll(Request $request, Course $course)
    {
        if (!$course->isAvailable()) {
            return back()->with('error', 'Cette formation n\'a plus de places disponibles.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'motivation' => 'nullable|string'
        ]);

        $enrollment = CourseEnrollment::create([
            ...$validated,
            'course_id' => $course->id,
            'user_id' => auth()->id(),
            'enrolled_at' => now(),
            'status' => 'enrolled'
        ]);

        $course->increment('current_participants');

        return redirect()->route('courses.enrollment-confirmation', $enrollment)
                       ->with('success', 'Inscription confirmée avec succès!');
    }

    public function enrollmentConfirmation(CourseEnrollment $enrollment)
    {
        return view('courses.enrollment-confirmation', compact('enrollment'));
    }

    public function enrollmentIndex()
    {
        $enrollments = auth()->user()->enrollments()->with('course')->paginate(10);
        return view('courses.enrollments', compact('enrollments'));
    }
}

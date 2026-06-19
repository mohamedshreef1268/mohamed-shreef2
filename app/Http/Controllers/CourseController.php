<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Courses/Index', [
            'courses' => Course::with('instructor')
                ->where('is_published', true)
                ->latest()
                ->get(),
        ]);
    }

    public function show(Course $course): Response
    {
        return Inertia::render('Courses/Show', [
            'course' => $course->load('instructor', 'lessons'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course = $request->user()->courses()->create([
            ...$data,
            'slug' => Str::slug($data['title']).'-'.Str::random(5),
        ]);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course created successfully.');
    }
}

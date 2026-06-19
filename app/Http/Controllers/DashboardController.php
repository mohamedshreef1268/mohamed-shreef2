<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $user = auth()->user();

        return Inertia::render('Dashboard', [
            'enrolledCourses' => $user->enrollments()->with('course')->get(),
            'createdCourses' => $user->hasRole('instructor') || $user->hasRole('admin')
                ? $user->courses()->withCount('students')->get()
                : [],
        ]);
    }
}

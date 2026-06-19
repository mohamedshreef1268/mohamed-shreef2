<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Foundation roles for the LMS
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $instructor = Role::firstOrCreate(['name' => 'instructor']);
        $student = Role::firstOrCreate(['name' => 'student']);

        $adminUser = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@iwlms.test',
        ]);
        $adminUser->assignRole($admin);

        $instructorUser = User::factory()->create([
            'name' => 'Ahmed Sultan',
            'email' => 'instructor@iwlms.test',
        ]);
        $instructorUser->assignRole($instructor);

        $studentUser = User::factory()->create([
            'name' => 'Student Demo',
            'email' => 'student@iwlms.test',
        ]);
        $studentUser->assignRole($student);

        $course = Course::create([
            'instructor_id' => $instructorUser->id,
            'title' => 'Building the Foundation with AI',
            'slug' => 'building-the-foundation-with-ai',
            'description' => 'Session 1 of the Interactive Web Workshops: setting up Laravel, Inertia, Vue and an AI-powered LMS foundation.',
            'is_published' => true,
        ]);

        $course->lessons()->create([
            'title' => 'Introduction & Environment Setup',
            'content' => 'Installing PHP, Composer, Node.js and setting up the Laravel + Breeze + Inertia + Vue project.',
            'order' => 1,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'ITT101', 'name' => 'IT Essentials', 'credits' => 3, 'prerequisites' => null, 'description' => 'The very basics of IT at UCC that everyone should be in'],
            ['code' => 'ITT307', 'name' => 'Internet Authoring II', 'credits' => 3, 'prerequisites' => 'ITT101', 'description' => 'The course that we are currently doing'],
            ['code' => 'ITT201', 'name' => 'Data Communications & Networks', 'credits' => 3, 'prerequisites' => 'ITT101', 'description' => 'Learn about networking and how it is associated with a companies'],
            ['code' => 'ITT100', 'name' => 'Discovering AI', 'credits' => 1, 'prerequisites' => null, 'description' => 'Learn how to use AI in your courses responsibly'],
            ['code' => 'COM202', 'name' => 'Community Experience', 'credits' => 1, 'prerequisites' => null, 'description' => 'Mix and mingle make connections and grow together'],
            ['code' => 'ITT107', 'name' => 'Introduction to Programming', 'credits' => 3, 'prerequisites' => null, 'description' => 'Learn the fundamentals of programming and problem solving'],
            ['code' => 'ITT102', 'name' => 'Database Management', 'credits' => 3, 'prerequisites' => null, 'description' => 'Understand how to design, create and manage databases'],
            ['code' => 'ITT103', 'name' => 'Web Development', 'credits' => 3, 'prerequisites' => 'ITT101', 'description' => 'Learn how to build dynamic and responsive websites'],
            ['code' => 'ITT104', 'name' => 'Cybersecurity Basics', 'credits' => 2, 'prerequisites' => null, 'description' => 'Explore cybersecurity principles and online safety practices'],
            ['code' => 'ITT105', 'name' => 'Cloud Computing', 'credits' => 3, 'prerequisites' => 'ITT102', 'description' => 'Learn about cloud platforms, services and deployment'],
        ];

        // Updating by course code keeps repeated seeding safe and preserves unique codes.
        foreach ($courses as $course) {
            Course::updateOrCreate(['code' => $course['code']], $course);
        }
    }
}

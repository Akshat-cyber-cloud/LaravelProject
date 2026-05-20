<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::create([
            'name' => 'Mathematics Foundations',
            'description' => 'Algebra, Geometry, Trigonometry and Statistics core concepts.',
            'grade' => 'Class 10',
            'subject' => 'Mathematics',
            'thumbnail_gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'svg_icon' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        ]);

        Course::create([
            'name' => 'Science Mastery',
            'description' => 'Physics, Chemistry and Biology comprehensive core learning.',
            'grade' => 'Class 10',
            'subject' => 'Science',
            'thumbnail_gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
            'svg_icon' => '<path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>',
        ]);

        Course::create([
            'name' => 'Coding Bootcamp',
            'description' => 'Algorithms, logic building and problem solving with Python.',
            'grade' => 'Class 10',
            'subject' => 'Coding',
            'thumbnail_gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
            'svg_icon' => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        ]);
    }
}

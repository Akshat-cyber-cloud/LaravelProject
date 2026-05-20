<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\StudentActivity;
use Illuminate\Support\Facades\Hash;

class RiskScoreSeeder extends Seeder
{
    /**
     * Run the database seeds to populate 3 distinct cognitive student profiles.
     */
    public function run(): void
    {
        // ─── Create 3 Baseline Tests ─────────────────────────────────────────
        $mathTest1 = Test::create([
            'title' => 'Algebra Baseline Assessment',
            'subject' => 'Mathematics',
            'total_questions' => 5,
            'class_avg_time' => 120,
            'test_date' => now()->subDays(15),
        ]);

        $scienceTest1 = Test::create([
            'title' => 'Force & Motion Baseline',
            'subject' => 'Science',
            'total_questions' => 5,
            'class_avg_time' => 120,
            'test_date' => now()->subDays(10),
        ]);

        $codingTest1 = Test::create([
            'title' => 'Python Control Flow',
            'subject' => 'Coding',
            'total_questions' => 5,
            'class_avg_time' => 120,
            'test_date' => now()->subDays(5),
        ]);

        // ─── Create Assignments ──────────────────────────────────────────────
        $assign1 = Assignment::create([
            'title' => 'Equations Worksheet',
            'subject' => 'Mathematics',
            'due_date' => now()->subDays(8),
        ]);

        $assign2 = Assignment::create([
            'title' => 'Newton Laws Lab Report',
            'subject' => 'Science',
            'due_date' => now()->subDays(3),
        ]);

        $assign3 = Assignment::create([
            'title' => 'Loops & Logic Syntax Code',
            'subject' => 'Coding',
            'due_date' => now()->addDays(2),
        ]);


        // ═════════════════════════════════════════════════════════════════════
        // PROFILE 1: AMIT SHARMA (Slow Learner, Risk Score ~79)
        // ═════════════════════════════════════════════════════════════════════
        $amit = User::create([
            'name' => 'Amit Sharma',
            'email' => 'amit@learnbridge.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'onboarding_completed' => true,
            'grade' => 'Class 10',
            'preferred_language' => 'Hindi',
            'subject_interests' => 'Mathematics, Science',
            'learning_style' => 'Visual',
            'attention_span_preference' => 'Short Videos (3-5 mins)',
            'tech_comfort' => 'Beginner',
        ]);

        // Test Results (Low Accuracy, Slow Speed, Negative Trend)
        TestResult::create([
            'user_id' => $amit->id,
            'test_id' => $mathTest1->id,
            'correct_answers' => 2,
            'total_questions' => 5,
            'time_taken' => 220, // class avg: 120 (extremely slow)
            'score_percent' => 40,
        ]);

        TestResult::create([
            'user_id' => $amit->id,
            'test_id' => $scienceTest1->id,
            'correct_answers' => 1,
            'total_questions' => 5,
            'time_taken' => 240, // class avg: 120 (extremely slow)
            'score_percent' => 20,
        ]);

        TestResult::create([
            'user_id' => $amit->id,
            'test_id' => $codingTest1->id,
            'correct_answers' => 1,
            'total_questions' => 5,
            'time_taken' => 260, // class avg: 120 (extremely slow)
            'score_percent' => 20,
        ]);

        // Assignment Submissions (Missed several assignments)
        AssignmentSubmission::create([
            'assignment_id' => $assign1->id,
            'user_id' => $amit->id,
            'status' => 'missed',
            'submitted_at' => null,
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $assign2->id,
            'user_id' => $amit->id,
            'status' => 'missed',
            'submitted_at' => null,
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $assign3->id,
            'user_id' => $amit->id,
            'status' => 'pending',
            'submitted_at' => null,
        ]);

        // Activity (Very low activity)
        StudentActivity::create([
            'user_id' => $amit->id,
            'type' => 'onboarding',
            'description' => 'Successfully completed baseline onboarding diagnostic.',
        ]);


        // ═════════════════════════════════════════════════════════════════════
        // PROFILE 2: PRIYA PATEL (Needs Attention, Risk Score ~46)
        // ═════════════════════════════════════════════════════════════════════
        $priya = User::create([
            'name' => 'Priya Patel',
            'email' => 'priya@learnbridge.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'onboarding_completed' => true,
            'grade' => 'Class 10',
            'preferred_language' => 'English',
            'subject_interests' => 'Science, Coding',
            'learning_style' => 'Kinesthetic',
            'attention_span_preference' => 'Detailed Lectures (20-30 mins)',
            'tech_comfort' => 'Intermediate',
        ]);

        // Test Results (Moderate Accuracy, Fluctuating Marks, Moderate Speed)
        TestResult::create([
            'user_id' => $priya->id,
            'test_id' => $mathTest1->id,
            'correct_answers' => 4,
            'total_questions' => 5,
            'time_taken' => 140, // class avg: 120
            'score_percent' => 80,
        ]);

        TestResult::create([
            'user_id' => $priya->id,
            'test_id' => $scienceTest1->id,
            'correct_answers' => 1,
            'total_questions' => 5,
            'time_taken' => 150, // class avg: 120
            'score_percent' => 20, // extreme fluctuation!
        ]);

        TestResult::create([
            'user_id' => $priya->id,
            'test_id' => $codingTest1->id,
            'correct_answers' => 3,
            'total_questions' => 5,
            'time_taken' => 130, // class avg: 120
            'score_percent' => 60,
        ]);

        // Assignment Submissions (Missed 1 assignment)
        AssignmentSubmission::create([
            'assignment_id' => $assign1->id,
            'user_id' => $priya->id,
            'status' => 'completed',
            'submitted_at' => now()->subDays(6),
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $assign2->id,
            'user_id' => $priya->id,
            'status' => 'missed',
            'submitted_at' => null,
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $assign3->id,
            'user_id' => $priya->id,
            'status' => 'pending',
            'submitted_at' => null,
        ]);

        // Activities (Moderate Activity)
        StudentActivity::create([
            'user_id' => $priya->id,
            'type' => 'onboarding',
            'description' => 'Successfully completed baseline onboarding diagnostic.',
        ]);
        StudentActivity::create([
            'user_id' => $priya->id,
            'type' => 'practice',
            'description' => 'Completed 5 practice questions in Physics Force.',
        ]);


        // ═════════════════════════════════════════════════════════════════════
        // PROFILE 3: RAHUL VERMA (Normal / Excelling, Risk Score ~10)
        // ═════════════════════════════════════════════════════════════════════
        $rahul = User::create([
            'name' => 'Rahul Verma',
            'email' => 'rahul@learnbridge.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'onboarding_completed' => true,
            'grade' => 'Class 9',
            'preferred_language' => 'English',
            'subject_interests' => 'Mathematics, Coding, Languages',
            'learning_style' => 'Reading',
            'attention_span_preference' => 'Detailed Lectures (20-30 mins)',
            'tech_comfort' => 'Advanced',
        ]);

        // Test Results (High Accuracy, Fast Solving Pace, Positive Trend)
        TestResult::create([
            'user_id' => $rahul->id,
            'test_id' => $mathTest1->id,
            'correct_answers' => 4,
            'total_questions' => 5,
            'time_taken' => 80, // class avg: 120 (fast)
            'score_percent' => 80,
        ]);

        TestResult::create([
            'user_id' => $rahul->id,
            'test_id' => $scienceTest1->id,
            'correct_answers' => 5,
            'total_questions' => 5,
            'time_taken' => 75, // class avg: 120 (fast)
            'score_percent' => 100,
        ]);

        TestResult::create([
            'user_id' => $rahul->id,
            'test_id' => $codingTest1->id,
            'correct_answers' => 5,
            'total_questions' => 5,
            'time_taken' => 70, // class avg: 120 (fast)
            'score_percent' => 100,
        ]);

        // Assignment Submissions (All completed, no missed)
        AssignmentSubmission::create([
            'assignment_id' => $assign1->id,
            'user_id' => $rahul->id,
            'status' => 'completed',
            'submitted_at' => now()->subDays(7),
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $assign2->id,
            'user_id' => $rahul->id,
            'status' => 'completed',
            'submitted_at' => now()->subDays(2),
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $assign3->id,
            'user_id' => $rahul->id,
            'status' => 'completed',
            'submitted_at' => now()->addMinutes(3),
        ]);

        // Activities (High engagement & logins)
        StudentActivity::create([
            'user_id' => $rahul->id,
            'type' => 'onboarding',
            'description' => 'Successfully completed baseline onboarding diagnostic.',
        ]);
        for ($i = 1; $i <= 8; $i++) {
            StudentActivity::create([
                'user_id' => $rahul->id,
                'type' => 'navigation',
                'description' => 'Visited dashboard segment ' . $i,
            ]);
        }
    }
}

<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

// Create a new fresh user
$email = 'onboard_test_' . time() . '@gmail.com';
$user = User::create([
    'name' => 'Test Onboard User',
    'email' => $email,
    'password' => Hash::make('password123'),
    'role' => 'student',
]);

Auth::login($user);

$controller = new App\Http\Controllers\OnboardingController();
$request = Illuminate\Http\Request::create('/onboarding/submit', 'POST', [
    'who_are_you' => 'school_student',
    'domain' => 'General Science',
    'grade' => 'Beginner/Foundation',
    'preferred_language' => 'English',
    'subject_interests' => ['Mathematics', 'Physics'],
    'diagnosed_difficulties' => null,
    'learning_style' => 'Visual',
    'attention_span_preference' => 'Short Videos (3-5 mins)',
    'tech_comfort' => 'Intermediate',
    'test_results' => [
        'Mathematics' => ['correct' => 3, 'total' => 5, 'time_taken' => 120],
        'Physics' => ['correct' => 4, 'total' => 5, 'time_taken' => 110]
    ]
]);

$response = $controller->submit($request);
echo "Response status: " . $response->getStatusCode() . "\n";
echo "Response content: " . $response->getContent() . "\n";

// Refresh user
$user->refresh();
echo "Saved Subject Interests in DB: " . $user->subject_interests . "\n";
echo "Onboarding Completed: " . ($user->onboarding_completed ? 'Yes' : 'No') . "\n";

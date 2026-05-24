<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;

$user = User::where('email', 'aman123@gmail.com')->first();
Auth::login($user);

// Render the dashboard view
$response = view('dashboard', [
    'riskProfile' => \App\Services\RiskScoreService::calculateForUser($user),
    'demoStudents' => User::where('role', 'student')->get(),
    'courses' => collect([
        (object)[
            'subject' => 'Physics',
            'name' => 'Advanced Physics Principles',
            'progress' => 100
        ],
        (object)[
            'subject' => 'Biology',
            'name' => 'Genetics & Cellular Biology',
            'progress' => 100
        ]
    ]), // simulate the courses returned by the controller
    'weeks' => [],
    'totalActivitiesCount' => 0,
    'recentUpdates' => [],
    'dailyTasks' => []
])->render();

// Check if Physics and Biology are in the HTML
if (strpos($response, 'Advanced Physics Principles') !== false) {
    echo "Physics course found in HTML!\n";
} else {
    echo "Physics course NOT found in HTML!\n";
}

if (strpos($response, 'Genetics & Cellular Biology') !== false) {
    echo "Biology course found in HTML!\n";
} else {
    echo "Biology course NOT found in HTML!\n";
}

if (strpos($response, 'Molecular Chemistry Lab') !== false) {
    echo "Chemistry course found in HTML!\n";
} else {
    echo "Chemistry course NOT found in HTML!\n";
}

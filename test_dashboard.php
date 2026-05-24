<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

function simulateDashboardFor($email) {
    $user = App\Models\User::where('email', $email)->first();
    if (!$user) {
        echo "User with email $email not found.\n";
        return;
    }
    
    // Log in the user
    Auth::login($user);
    
    // Call AuthController@dashboard logic
    $controller = new App\Http\Controllers\AuthController();
    $request = Illuminate\Http\Request::create('/dashboard', 'GET');
    
    // We can call the dashboard method directly
    $view = $controller->dashboard($request);
    
    echo "=====================================\n";
    echo "Simulating Dashboard for: " . $user->name . " (" . $user->email . ")\n";
    echo "User Subject Interests in DB: " . $user->subject_interests . "\n";
    echo "Courses returned to View:\n";
    
    $courses = $view->getData()['courses'] ?? [];
    foreach ($courses as $course) {
        echo "  - Course Subject: " . $course->subject . "\n";
        echo "    Course Name: " . $course->name . "\n";
        echo "    Progress: " . $course->progress . "%\n";
    }
    echo "=====================================\n\n";
}

simulateDashboardFor('aman123@gmail.com');
simulateDashboardFor('aksha00t@gmail.com');
simulateDashboardFor('aman@gmail.com');
simulateDashboardFor('aman10@gmail.com');

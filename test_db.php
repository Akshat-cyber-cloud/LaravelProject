<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (App\Models\User::all() as $u) {
    echo "Name: " . $u->name . "\n";
    echo "Email: " . $u->email . "\n";
    echo "Role: " . $u->role . "\n";
    echo "Onboarding Completed: " . ($u->onboarding_completed ? 'Yes' : 'No') . "\n";
    echo "Subject Interests: " . $u->subject_interests . "\n";
    echo "Who Are You: " . $u->who_are_you . "\n";
    echo "Domain: " . $u->domain . "\n\n";
}

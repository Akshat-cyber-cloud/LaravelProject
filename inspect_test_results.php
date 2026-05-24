<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TestResult;
use App\Models\Test;
use App\Models\User;

echo "--- Tests ---\n";
foreach (Test::all() as $t) {
    echo "ID: " . $t->id . " | Subject: " . $t->subject . " | Title: " . $t->title . "\n";
}

echo "\n--- Test Results ---\n";
foreach (TestResult::all() as $tr) {
    $user = User::find($tr->user_id);
    $test = Test::find($tr->test_id);
    echo "User: " . ($user ? $user->name . " (" . $user->email . ")" : "Unknown") . " | Test Subject: " . ($test ? $test->subject : "Unknown") . " | Score: " . $tr->score_percent . "%\n";
}

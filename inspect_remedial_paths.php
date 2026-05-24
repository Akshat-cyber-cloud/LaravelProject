<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\RemedialPath;
use App\Models\User;

$paths = RemedialPath::all();
echo "Total remedial paths: " . $paths->count() . "\n";
foreach ($paths as $p) {
    $user = User::find($p->user_id);
    echo "Path ID: " . $p->id . "\n";
    echo "User: " . ($user ? $user->name . " (" . $user->email . ")" : "Unknown") . "\n";
    echo "Risk Score: " . $p->risk_score_at_generation . "\n";
    echo "Learning Style: " . $p->learning_style . "\n";
    echo "Path Subject Interests: " . ($p->path_data['overview'] ?? 'No overview') . "\n\n";
}

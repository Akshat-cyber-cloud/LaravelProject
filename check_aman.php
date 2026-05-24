<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (App\Models\User::where('name', 'Aman Singh')->get() as $u) {
    echo "Email: " . $u->email . "\n";
    echo "Created At: " . $u->created_at . "\n";
    echo "Updated At: " . $u->updated_at . "\n";
    echo "Subject Interests: " . $u->subject_interests . "\n\n";
}

<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$courses = App\Models\Course::all();
echo "Total courses in DB: " . $courses->count() . "\n";
foreach ($courses as $c) {
    echo "ID: " . $c->id . "\n";
    echo "Subject: " . $c->subject . "\n";
    echo "Name: " . $c->name . "\n";
    echo "Description: " . $c->description . "\n\n";
}

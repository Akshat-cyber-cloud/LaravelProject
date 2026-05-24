<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $mongo = DB::connection('mongodb');
    $db = $mongo->getMongoDB();
    
    echo "Collections and document counts:\n";
    foreach ($db->listCollections() as $collectionInfo) {
        $name = $collectionInfo->getName();
        $count = $db->selectCollection($name)->countDocuments();
        echo "  - $name: $count\n";
    }
} catch (\Exception $e) {
    echo "Error connecting to MongoDB: " . $e->getMessage() . "\n";
}

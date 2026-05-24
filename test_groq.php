<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controller = new App\Http\Controllers\OnboardingController();
$request = Illuminate\Http\Request::create('/onboarding/generate-questions', 'POST', [
    'who_are_you' => 'school_student',
    'domain' => 'General Science',
    'subjects' => ['Mathematics', 'Physics']
]);

$response = $controller->generateQuestions($request);
echo "Response status: " . $response->getStatusCode() . "\n";
echo "Response content:\n";
$data = json_decode($response->getContent(), true);
echo "Source: " . ($data['source'] ?? 'unknown') . "\n";
if (isset($data['questions'])) {
    foreach ($data['questions'] as $index => $q) {
        echo "Question " . ($index + 1) . " Subject: " . $q['subject'] . "\n";
        echo "Text: " . $q['question_text'] . "\n\n";
    }
} else {
    print_r($data);
}

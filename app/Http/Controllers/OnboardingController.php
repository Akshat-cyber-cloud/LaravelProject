<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Test;
use App\Models\TestResult;
use App\Models\StudentActivity;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    /**
     * Show the onboarding diagnostic wizard.
     */
    public function show()
    {
        return view('auth.onboarding');
    }

    /**
     * Handle the completed onboarding diagnostics submission.
     */
    public function submit(Request $request)
    {
        $user = Auth::user();

        // 1. Validate incoming profile & learning quiz data
        $validated = $request->validate([
            // Stage 1
            'who_are_you' => ['required', 'string'],
            'domain' => ['required', 'string'],
            'grade' => ['required', 'string'],
            'preferred_language' => ['required', 'string'],
            'subject_interests' => ['required', 'array'],
            'diagnosed_difficulties' => ['nullable', 'string'],

            // Stage 2
            'learning_style' => ['required', 'string'],
            'attention_span_preference' => ['required', 'string'],
            'tech_comfort' => ['required', 'string'],

            // Stage 3 (Baseline Assessment Results array)
            'test_results' => ['required', 'array'],
        ]);

        // 2. Persist profile info to User
        $user->update([
            'who_are_you' => $validated['who_are_you'],
            'domain' => $validated['domain'],
            'grade' => $validated['grade'],
            'preferred_language' => $validated['preferred_language'],
            'subject_interests' => implode(', ', $validated['subject_interests']),
            'diagnosed_difficulties' => $validated['diagnosed_difficulties'] ?? null,
            'learning_style' => $validated['learning_style'],
            'attention_span_preference' => $validated['attention_span_preference'],
            'tech_comfort' => $validated['tech_comfort'],
            'onboarding_completed' => true, // Onboarding completes!
        ]);

        // 3. Hydrate live quiz data from Stage 3
        // We expect an array like: 
        // [
        //   'math' => ['correct' => X, 'total' => Y, 'time_taken' => Z],
        //   'science' => ['correct' => A, 'total' => B, 'time_taken' => C],
        //   'coding' => ['correct' => D, 'total' => E, 'time_taken' => F]
        // ]
        foreach ($validated['test_results'] as $subject => $data) {
            // Find or create a matching test template
            $test = Test::firstOrCreate(
                ['subject' => ucfirst($subject)],
                [
                    'title' => 'Baseline Assessment: ' . ucfirst($subject),
                    'total_questions' => $data['total'] ?? 5,
                    'class_avg_time' => 120, // 2 minutes class average
                    'test_date' => now(),
                ]
            );

            // Insert authentic TestResult for this student using their exact solving speeds!
            TestResult::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'test_id' => $test->id,
                ],
                [
                    'correct_answers' => $data['correct'] ?? 0,
                    'total_questions' => $data['total'] ?? 5,
                    'time_taken' => $data['time_taken'] ?? 150, // in seconds
                    'score_percent' => (($data['correct'] ?? 0) / ($data['total'] ?? 5)) * 100,
                ]
            );
        }

        // 4. Log student activity event
        StudentActivity::create([
            'user_id' => $user->id,
            'type' => 'onboarding',
            'description' => 'Successfully completed baseline onboarding diagnostic.',
        ]);

        return response()->json([
            'success' => true,
            'redirect' => route('dashboard'),
        ]);
    }

    /**
     * Generate dynamic assessment questions matching selected domain and subjects using Groq API or Fallback.
     */
    public function generateQuestions(Request $request)
    {
        $request->validate([
            'who_are_you' => ['required', 'string'],
            'domain' => ['required', 'string'],
            'subjects' => ['required', 'array', 'min:1'],
        ]);

        $whoAreYou = $request->input('who_are_you');
        $domain = $request->input('domain');
        $subjects = $request->input('subjects');
        $subjectsList = implode(', ', $subjects);

        $apiKey = env('GROQ_API_KEY');

        if (!empty($apiKey)) {
            try {
                $prompt = "You are a professional pedagogical AI. Generate a dynamic diagnostic quiz for a student who identifies as a '{$whoAreYou}' in the domain/stream '{$domain}' studying the following subjects: {$subjectsList}.
                
                Generate exactly 10 multiple choice questions (with 4 options: A, B, C, D) matching these subjects. Ensure the questions test core diagnostic understanding, ranging from foundational concepts to mid-level problem-solving.
                
                Generate a custom JSON object matching this schema:
                {
                  \"questions\": [
                    {
                      \"id\": \"q_1\",
                      \"subject\": \"Name of the subject this question belongs to\",
                      \"question_text\": \"The clear question statement\",
                      \"options\": {
                        \"A\": \"Option A description\",
                        \"B\": \"Option B description\",
                        \"C\": \"Option C description\",
                        \"D\": \"Option D description\"
                      },
                      \"correct_option\": \"A\"
                    }
                  ]
                }
                
                Generate EXACTLY 10 questions total in the 'questions' array. Ensure correct_option is one of \"A\", \"B\", \"C\", \"D\". Output ONLY valid JSON.";

                $response = \Illuminate\Support\Facades\Http::withToken($apiKey)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => [
                            ['role' => 'system', 'content' => 'You are an educational AI that outputs strict JSON questions.'],
                            ['role' => 'user', 'content' => $prompt]
                        ],
                        'response_format' => ['type' => 'json_object'],
                        'temperature' => 0.4,
                    ]);

                if ($response->successful()) {
                    $json = $response->json();
                    $content = $json['choices'][0]['message']['content'] ?? '';
                    $data = json_decode($content, true);

                    if (is_array($data) && isset($data['questions']) && count($data['questions']) >= 10) {
                        return response()->json([
                            'success' => true,
                            'source' => 'groq',
                            'questions' => array_slice($data['questions'], 0, 10)
                        ]);
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Groq onboarding question generation failed: ' . $e->getMessage() . '. Falling back.');
            }
        }

        // Fallback to high-fidelity subjects-matched local questions
        $questions = $this->generateFallbackQuestions($whoAreYou, $domain, $subjects);

        return response()->json([
            'success' => true,
            'source' => 'fallback',
            'questions' => $questions
        ]);
    }

    /**
     * Fallback high-fidelity question generator matching custom subjects.
     */
    private function generateFallbackQuestions($whoAreYou, $domain, $subjects)
    {
        $pool = [
            'Mathematics' => [
                ['question_text' => 'If 3x + 12 = 30, what is the value of x?', 'options' => ['A' => 'x = 4', 'B' => 'x = 6', 'C' => 'x = 8', 'D' => 'x = 10'], 'correct_option' => 'B'],
                ['question_text' => 'What is the sum of angles in a triangle?', 'options' => ['A' => '90 degrees', 'B' => '180 degrees', 'C' => '270 degrees', 'D' => '360 degrees'], 'correct_option' => 'B'],
                ['question_text' => 'Calculate: 7% of 500.', 'options' => ['A' => '35', 'B' => '50', 'C' => '15', 'D' => '70'], 'correct_option' => 'A']
            ],
            'Calculus' => [
                ['question_text' => 'What is the derivative of f(x) = x^2 - 5x + 6?', 'options' => ['A' => '2x - 5', 'B' => 'x - 5', 'C' => '2x', 'D' => '5x'], 'correct_option' => 'A'],
                ['question_text' => 'The integral of cos(x) dx is equal to:', 'options' => ['A' => 'sin(x) + C', 'B' => '-sin(x) + C', 'C' => 'cos(x) + C', 'D' => 'tan(x) + C'], 'correct_option' => 'A']
            ],
            'Science' => [
                ['question_text' => 'Which of the following forces holds the planets in orbit around the Sun?', 'options' => ['A' => 'Friction', 'B' => 'Gravitational', 'C' => 'Electrostatic', 'D' => 'Magnetic'], 'correct_option' => 'B'],
                ['question_text' => 'What is the chemical symbol for Gold?', 'options' => ['A' => 'Gd', 'B' => 'Go', 'C' => 'Au', 'D' => 'Ag'], 'correct_option' => 'C']
            ],
            'Physics' => [
                ['question_text' => 'What is the speed of light in a vacuum?', 'options' => ['A' => '300,000 km/s', 'B' => '150,000 km/s', 'C' => '500,000 km/s', 'D' => '1,000,000 km/s'], 'correct_option' => 'A']
            ],
            'Chemistry' => [
                ['question_text' => 'What is the pH level of pure distilled water?', 'options' => ['A' => '5', 'B' => '7', 'C' => '9', 'D' => '14'], 'correct_option' => 'B']
            ],
            'Biology' => [
                ['question_text' => 'Which organelle is famously known as the powerhouse of the cell?', 'options' => ['A' => 'Nucleus', 'B' => 'Ribosome', 'C' => 'Mitochondria', 'D' => 'Chloroplast'], 'correct_option' => 'C']
            ],
            'Coding' => [
                ['question_text' => 'In Python, which keyword is used to define a custom function?', 'options' => ['A' => 'func', 'B' => 'def', 'C' => 'function', 'D' => 'define'], 'correct_option' => 'B'],
                ['question_text' => 'What is the index of the first element in a standard array?', 'options' => ['A' => '0', 'B' => '1', 'C' => '-1', 'D' => 'Depends on length'], 'correct_option' => 'A'],
                ['question_text' => 'Which HTML element holds the visible content of a page?', 'options' => ['A' => '<head>', 'B' => '<body>', 'C' => '<meta>', 'D' => '<title>'], 'correct_option' => 'B']
            ],
            'Programming' => [
                ['question_text' => 'What does CPU stand for?', 'options' => ['A' => 'Central Processing Unit', 'B' => 'Computer Personal Unit', 'C' => 'Central Print Utility', 'D' => 'Control Program Unit'], 'correct_option' => 'A']
            ],
            'Economics' => [
                ['question_text' => 'If supply decreases and demand remains constant, what generally happens to equilibrium price?', 'options' => ['A' => 'Decreases', 'B' => 'Increases', 'C' => 'Stays same', 'D' => 'Fluctuates randomly'], 'correct_option' => 'B']
            ],
            'Aptitude' => [
                ['question_text' => 'Complete the pattern: 3, 6, 12, 24, ?', 'options' => ['A' => '30', 'B' => '36', 'C' => '48', 'D' => '60'], 'correct_option' => 'C'],
                ['question_text' => 'If a train travels 120 miles in 2 hours, what is its average speed?', 'options' => ['A' => '50 mph', 'B' => '60 mph', 'C' => '70 mph', 'D' => '80 mph'], 'correct_option' => 'B']
            ]
        ];

        $selectedQuestions = [];
        $index = 1;

        // Loop through chosen subjects and select matching questions
        foreach ($subjects as $subjectName) {
            $key = ucfirst($subjectName);
            // Search pool keys containing subject
            $matchedKey = 'Aptitude';
            foreach (array_keys($pool) as $poolKey) {
                if (stripos($poolKey, $key) !== false || stripos($key, $poolKey) !== false) {
                    $matchedKey = $poolKey;
                    break;
                }
            }

            if (isset($pool[$matchedKey])) {
                // Pick a random question from that pool key
                $qData = $pool[$matchedKey][array_rand($pool[$matchedKey])];
                $selectedQuestions[] = [
                    'id' => 'q_' . $index,
                    'subject' => $matchedKey,
                    'question_text' => $qData['question_text'],
                    'options' => $qData['options'],
                    'correct_option' => $qData['correct_option']
                ];
                $index++;
                if (count($selectedQuestions) >= 10) break;
            }
        }

        // Fill remaining questions with Aptitude questions if we need 10
        while (count($selectedQuestions) < 10) {
            $qData = $pool['Aptitude'][array_rand($pool['Aptitude'])];
            // We need to pad to 10. If we run out of unique questions, we must duplicate.
            $selectedQuestions[] = [
                'id' => 'q_' . $index,
                'subject' => 'Aptitude',
                'question_text' => $qData['question_text'] . ' (Variation ' . $index . ')',
                'options' => $qData['options'],
                'correct_option' => $qData['correct_option']
            ];
            $index++;
        }

        return $selectedQuestions;
    }
}

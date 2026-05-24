<?php

namespace App\Services;

use App\Models\User;
use App\Models\RemedialPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RemedialPathService
{
    /**
     * Generate and store a personalized remedial path for a user.
     */
    public static function generateForUser(User $user): RemedialPath
    {
        // 1. Calculate the current learning risk metrics
        $riskProfile = RiskScoreService::calculateForUser($user);
        $riskScore = $riskProfile['score'];

        $learningStyle = $user->learning_style ?? 'Visual';
        $attentionSpan = $user->attention_span_preference ?? 'Short Videos (3-5 mins)';
        $techComfort = $user->tech_comfort ?? 'Intermediate';
        $grade = $user->grade ?? 'Class 10';
        $subjectInterests = $user->subject_interests ?? 'Mathematics';

        $apiKey = env('GROQ_API_KEY');

        if (!empty($apiKey)) {
            try {
                // Compile dynamic system prompts detailing exact user signals
                $prompt = "You are a professional pedagogical AI specializing in remedial education. Create a personalized learning roadmap for a student.
                
                Student Profile:
                - Name: {$user->name}
                - Grade: {$grade}
                - Primary Weak Subject Area: {$subjectInterests}
                - Core Learning Style: {$learningStyle}
                - Preferred Attention Span/Media Format: {$attentionSpan}
                - Tech Comfort Level: {$techComfort}
                
                Current Risk Profile:
                - Risk Score: {$riskScore}/100 ({$riskProfile['classification']})
                - Assessment Accuracy: {$riskProfile['metrics']['accuracy']}%
                - Hesitation Factor: {$riskProfile['metrics']['time_factor']}x class average time taken per question
                
                Generate a custom JSON object matching this schema:
                {
                  \"overview\": \"A high-quality 2-3 sentence overview explaining why this study path has been compiled, referencing their learning style ({$learningStyle}) and addressing their specific risk signals (like solving pace or test score accuracies).\",
                  \"remedial_steps\": [
                    {
                      \"id\": \"step_1\",
                      \"day\": \"Day 1\",
                      \"title\": \"A short, punchy action title matching the concept breakdown.\",
                      \"description\": \"Tailored guidance. For a Visual learner, describe animations/visual diagrams. For Kinesthetic, specify action/building/writing. If attention span is short, break instructions down into small chunks.\",
                      \"resource_type\": \"One of: video, interactive, reading, practice\",
                      \"resource_url\": \"Descriptive search term or conceptual YouTube/LearnBridge resource tag.\",
                      \"estimated_minutes\": 15,
                      \"quiz_questions\": [
                        {
                          \"question_text\": \"A conceptual multiple choice question testing this step's specific content.\",
                          \"options\": [
                            \"Option A text\",
                            \"Option B text\",
                            \"Option C text\",
                            \"Option D text\"
                          ],
                          \"correct_option\": 0
                        }
                      ]
                    }
                  ],
                  \"mentor_tips\": [
                    \"A specific tip for the mentor/teacher helping this student (e.g. how to address hesitation or keep them engaged based on their profile).\"
                  ]
                }
                
                Generate EXACTLY 4 steps in the 'remedial_steps' array spanning Day 1 to Day 4, with EXACTLY 3 quiz_questions per step. Ensure correct_option is the 0-based index of the correct answer in the options array. Ensure the quiz questions are dynamically varied and relevant to the step's subject matter.";

                // Send live request to Groq JSON Mode endpoint
                $response = Http::withToken($apiKey)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => [
                            ['role' => 'system', 'content' => 'You are an educational AI that outputs strict JSON plans.'],
                            ['role' => 'user', 'content' => $prompt]
                        ],
                        'response_format' => ['type' => 'json_object'],
                        'temperature' => 0.2,
                    ]);

                if ($response->successful()) {
                    $json = $response->json();
                    $content = $json['choices'][0]['message']['content'] ?? '';
                    $pathData = json_decode($content, true);

                    if (is_array($pathData) && isset($pathData['remedial_steps'])) {
                        // Successfully decoded live AI response
                        return RemedialPath::create([
                            'user_id' => $user->id,
                            'risk_score_at_generation' => $riskScore,
                            'learning_style' => $learningStyle,
                            'path_data' => $pathData,
                            'completed_steps' => []
                        ]);
                    }
                }
                
                Log::warning('Groq API response structure did not match expectations. Falling back to high-fidelity mock generator.');
            } catch (\Exception $e) {
                Log::error('Groq connection error: ' . $e->getMessage() . '. Falling back to high-fidelity mock generator.');
            }
        }

        // 3. High-Fidelity Mock Generator Fallback (Guarantees immediate testing capability!)
        $mockData = self::generateMockPath($user, $riskProfile);

        return RemedialPath::create([
            'user_id' => $user->id,
            'risk_score_at_generation' => $riskScore,
            'learning_style' => $learningStyle,
            'path_data' => $mockData,
            'completed_steps' => []
        ]);
    }

    /**
     * High-fidelity custom static generator mapping to the student's exact style/metrics.
     */
    private static function generateMockPath(User $user, array $riskProfile): array
    {
        $style = $user->learning_style ?? 'Visual';
        $subject = $user->subject_interests ?? 'Mathematics';
        $accuracy = $riskProfile['metrics']['accuracy'] ?? 50;
        
        $overview = "We've compiled this tailored path because your assessment accuracy in {$subject} is currently at {$accuracy}%, and we detected slight hesitation indicators. Since you are a {$style} learner, this track presents key lessons using high-retention media formatted to fit your preferred pacing.";

        $steps = [];

        if ($style === 'Visual') {
            $steps = [
                [
                    'id' => 'step_1',
                    'day' => 'Day 1',
                    'title' => 'Animated Concept Decoding',
                    'description' => "Watch a colored flowchart breakdown of core {$subject} principles. Focus on how equations translate into visual coordinates or diagrams rather than plain text formulas.",
                    'resource_type' => 'video',
                    'resource_url' => "LearnBridge Dynamic Visual Guide: {$subject}",
                    'estimated_minutes' => 12,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 1)
                ],
                [
                    'id' => 'step_2',
                    'day' => 'Day 2',
                    'title' => 'Interactive Graph Mapping',
                    'description' => "Use the interactive slider tools to manipulate parameters on digital graphs. Watch variables react in real time to resolve processing delays.",
                    'resource_type' => 'interactive',
                    'resource_url' => "Interactive GeoGebra Canvas for {$subject}",
                    'estimated_minutes' => 15,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 2)
                ],
                [
                    'id' => 'step_3',
                    'day' => 'Day 3',
                    'title' => 'Visual Memory Check',
                    'description' => "Solve 5 practice problems using color-coded hint cards to lock in speed. Drag and drop terms instead of typing coordinates.",
                    'resource_type' => 'practice',
                    'resource_url' => "Remedial Skill Drill: Level 1",
                    'estimated_minutes' => 10,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 3)
                ],
                [
                    'id' => 'step_4',
                    'day' => 'Day 4',
                    'title' => 'Concept Mapping Summary',
                    'description' => "Complete a visual card match representing the overall relations. You can sketch/take pictures of physical notes to upload to your mentor.",
                    'resource_type' => 'practice',
                    'resource_url' => "Final Milestone Assessment",
                    'estimated_minutes' => 18,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 4)
                ]
            ];
        } elseif ($style === 'Kinesthetic') {
            $steps = [
                [
                    'id' => 'step_1',
                    'day' => 'Day 1',
                    'title' => 'Hands-on Variable Mapping',
                    'description' => "Draw the {$subject} problem patterns on physical paper using colored markers. The act of drafting variables helps lock in retention.",
                    'resource_type' => 'practice',
                    'resource_url' => "Tactile Workspace: Paper Modeling",
                    'estimated_minutes' => 15,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 1)
                ],
                [
                    'id' => 'step_2',
                    'day' => 'Day 2',
                    'title' => 'Dynamic Slider Scenarios',
                    'description' => "Interact with active digital models. Click, hold, and drag physical components to see mathematical outcomes and adjust speeds.",
                    'resource_type' => 'interactive',
                    'resource_url' => "LearnBridge Tactile Sandbox",
                    'estimated_minutes' => 20,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 2)
                ],
                [
                    'id' => 'step_3',
                    'day' => 'Day 3',
                    'title' => 'Tactile Problem Drills',
                    'description' => "Execute 5 quick-response drills. Write answers down on scrap paper before typing them to eliminate hesitation blocks.",
                    'resource_type' => 'practice',
                    'resource_url' => "Hands-on Exercise Block A",
                    'estimated_minutes' => 12,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 3)
                ],
                [
                    'id' => 'step_4',
                    'day' => 'Day 4',
                    'title' => 'Practical Application Bridge',
                    'description' => "Solve a real-world word problem scenario. Draft the formulas manually to demonstrate deep relational mastery to your mentor.",
                    'resource_type' => 'practice',
                    'resource_url' => "Tactile Math Mastery Check",
                    'estimated_minutes' => 15,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 4)
                ]
            ];
        } else { // Auditory or Verbal / Text-Heavy
            $steps = [
                [
                    'id' => 'step_1',
                    'day' => 'Day 1',
                    'title' => 'Audio Concept Explainer',
                    'description' => "Listen to the detailed audio breakdowns of {$subject} fundamentals. Note down key audio analogies and mnemonics.",
                    'resource_type' => 'video',
                    'resource_url' => "LearnBridge Audio Podcast: {$subject}",
                    'estimated_minutes' => 10,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 1)
                ],
                [
                    'id' => 'step_2',
                    'day' => 'Day 2',
                    'title' => 'Structured Reading Segment',
                    'description' => "Read a clean, premium summary segment breaking down the core formulas and historical contexts to solidify understanding.",
                    'resource_type' => 'reading',
                    'resource_url' => "Remedial Study Notes Handbook",
                    'estimated_minutes' => 15,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 2)
                ],
                [
                    'id' => 'step_3',
                    'day' => 'Day 3',
                    'title' => 'Verbal Explanation Practice',
                    'description' => "Solve 5 practice equations. Whisper the solving steps out loud to yourself as you write them to reinforce speed and precision.",
                    'resource_type' => 'practice',
                    'resource_url' => "Self-Explanation Quiz Module",
                    'estimated_minutes' => 12,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 3)
                ],
                [
                    'id' => 'step_4',
                    'day' => 'Day 4',
                    'title' => 'Synthesized Mastery Review',
                    'description' => "Write a 3-sentence summary of the concept in your own words to submit to your mentor, completing the learning path.",
                    'resource_type' => 'practice',
                    'resource_url' => "Sober Verbal Assessment Check",
                    'estimated_minutes' => 15,
                    'quiz_questions' => self::generateMockQuizQuestions($subject, 4)
                ]
            ];
        }

        $mentorTips = [
            "Encourage {$user->name} to take brief breaks if they experience solver fatigue (aligning with attention preferences).",
            "Leverage tactile or visual analogies when checking in during weekly sessions.",
            "If they show processing delay, do not rush responses; celebrate accuracy over raw velocity."
        ];

        return [
            'overview' => $overview,
            'remedial_steps' => $steps,
            'mentor_tips' => $mentorTips
        ];
    }

    /**
     * Generate dynamic mock quiz questions per subject and day.
     */
    private static function generateMockQuizQuestions(string $subject, int $dayNum): array
    {
        $pool = [
            'Mathematics' => [
                [
                    ['q' => 'If a triangle has angles 50° and 60°, what is the third angle?', 'opts' => ['30°', '70°', '80°', '90°'], 'ans' => 1],
                    ['q' => 'Solve: 5x - 7 = 18.', 'opts' => ['x = 3', 'x = 4', 'x = 5', 'x = 6'], 'ans' => 2],
                    ['q' => 'What is the value of 2^5?', 'opts' => ['16', '32', '64', '128'], 'ans' => 1]
                ],
                [
                    ['q' => 'Which of these is a prime number?', 'opts' => ['15', '21', '29', '33'], 'ans' => 2],
                    ['q' => 'Solve for y: 3y + 9 = y + 17.', 'opts' => ['y = 2', 'y = 4', 'y = 6', 'y = 8'], 'ans' => 1],
                    ['q' => 'What is the square root of 225?', 'opts' => ['13', '15', '17', '19'], 'ans' => 1]
                ],
                [
                    ['q' => 'Calculate the area of a rectangle with length 8 and width 5.', 'opts' => ['13', '26', '40', '80'], 'ans' => 2],
                    ['q' => 'If x/4 = 7, then x = ?', 'opts' => ['11', '14', '28', '35'], 'ans' => 2],
                    ['q' => 'What is the sum of the first five prime numbers?', 'opts' => ['17', '18', '28', '41'], 'ans' => 2]
                ],
                [
                    ['q' => 'A coin is flipped twice. What is the probability of getting two heads?', 'opts' => ['1/4', '1/2', '3/4', '1'], 'ans' => 0],
                    ['q' => 'What is the slope of the line y = -3x + 8?', 'opts' => ['3', '-3', '8', '-8'], 'ans' => 1],
                    ['q' => 'Solve: 2(x + 3) = 14.', 'opts' => ['x = 4', 'x = 5', 'x = 8', 'x = 10'], 'ans' => 0]
                ]
            ],
            'Calculus' => [
                [
                    ['q' => 'Derivative of f(x) = 5x^3 is:', 'opts' => ['15x^2', '5x^2', '15x', '15'], 'ans' => 0],
                    ['q' => 'Limit of 1/x as x approaches infinity is:', 'opts' => ['0', '1', 'Infinity', 'Undefined'], 'ans' => 0],
                    ['q' => 'The product rule states that (uv)\' is:', 'opts' => ['u\'v\'', 'uv\' + vu\'', 'uv\' - vu\'', 'u\'v + uv\''], 'ans' => 3]
                ],
                [
                    ['q' => 'Derivative of sin(x) is:', 'opts' => ['cos(x)', '-cos(x)', 'sin(x)', '-sin(x)'], 'ans' => 0],
                    ['q' => 'The integral of e^x dx is:', 'opts' => ['e^x + C', 'xe^(x-1) + C', 'ln(x) + C', 'e^x'], 'ans' => 0],
                    ['q' => 'The chain rule is used for:', 'opts' => ['Composite functions', 'Products of functions', 'Quotients of functions', 'Constant functions'], 'ans' => 0]
                ],
                [
                    ['q' => 'If f\'(x) > 0 on an interval, the function is:', 'opts' => ['Increasing', 'Decreasing', 'Constant', 'Concave down'], 'ans' => 0],
                    ['q' => 'Derivative of ln(x) is:', 'opts' => ['1/x', 'e^x', '1', 'x'], 'ans' => 0],
                    ['q' => 'A critical point occurs where the derivative is:', 'opts' => ['Zero or undefined', 'Always positive', 'Always negative', 'Constant'], 'ans' => 0]
                ],
                [
                    ['q' => 'What is the second derivative of f(x) = x^3?', 'opts' => ['3x^2', '6x', '6', '0'], 'ans' => 1],
                    ['q' => 'The integral of 2x dx from 0 to 3 is:', 'opts' => ['3', '6', '9', '18'], 'ans' => 2],
                    ['q' => 'If f\'\'(x) > 0, the graph of f(x) is:', 'opts' => ['Concave up', 'Concave down', 'Linear', 'Decreasing'], 'ans' => 0]
                ]
            ],
            'Science' => [
                [
                    ['q' => 'What is the main gas found in the air we breathe?', 'opts' => ['Oxygen', 'Carbon Dioxide', 'Nitrogen', 'Hydrogen'], 'ans' => 2],
                    ['q' => 'Which planet is closest to the Sun?', 'opts' => ['Venus', 'Mercury', 'Earth', 'Mars'], 'ans' => 1],
                    ['q' => 'What state of matter has a definite volume but no definite shape?', 'opts' => ['Solid', 'Liquid', 'Gas', 'Plasma'], 'ans' => 1]
                ],
                [
                    ['q' => 'What is the chemical formula for water?', 'opts' => ['CO2', 'NaCl', 'H2O', 'O2'], 'ans' => 2],
                    ['q' => 'Which light color has the longest wavelength?', 'opts' => ['Red', 'Blue', 'Green', 'Violet'], 'ans' => 0],
                    ['q' => 'What is the unit of electric resistance?', 'opts' => ['Ampere', 'Volt', 'Ohm', 'Watt'], 'ans' => 2]
                ],
                [
                    ['q' => 'What type of energy is stored in a battery?', 'opts' => ['Thermal', 'Chemical', 'Kinetic', 'Nuclear'], 'ans' => 1],
                    ['q' => 'Which element has the atomic number 1?', 'opts' => ['Helium', 'Hydrogen', 'Oxygen', 'Carbon'], 'ans' => 1],
                    ['q' => 'What is the boiling point of pure water in Celsius?', 'opts' => ['50°C', '80°C', '100°C', '120°C'], 'ans' => 2]
                ],
                [
                    ['q' => 'What is the center of an atom called?', 'opts' => ['Proton', 'Electron', 'Nucleus', 'Neutron'], 'ans' => 2],
                    ['q' => 'Sound waves travel fastest in which medium?', 'opts' => ['Vacuum', 'Air', 'Water', 'Solids'], 'ans' => 3],
                    ['q' => 'Which gas do plants absorb during photosynthesis?', 'opts' => ['Oxygen', 'Carbon Dioxide', 'Nitrogen', 'Helium'], 'ans' => 1]
                ]
            ],
            'Default' => [
                [
                    ['q' => 'Calculate: 15% of 200.', 'opts' => ['15', '20', '30', '40'], 'ans' => 2],
                    ['q' => 'Choose the synonym for "Vast".', 'opts' => ['Tiny', 'Huge', 'Narrow', 'Close'], 'ans' => 1],
                    ['q' => 'What is the next number: 2, 4, 8, 16, ?', 'opts' => ['20', '24', '32', '48'], 'ans' => 2]
                ],
                [
                    ['q' => 'Which country is home to the Kangaroo?', 'opts' => ['Austria', 'Australia', 'South Africa', 'India'], 'ans' => 1],
                    ['q' => 'What is 100 divided by 4?', 'opts' => ['20', '25', '30', '40'], 'ans' => 1],
                    ['q' => 'Which of these is NOT a primary color?', 'opts' => ['Red', 'Blue', 'Yellow', 'Green'], 'ans' => 3]
                ],
                [
                    ['q' => 'What is the largest ocean on Earth?', 'opts' => ['Atlantic', 'Indian', 'Pacific', 'Arctic'], 'ans' => 2],
                    ['q' => 'Solve: 12 + 4 * 3.', 'opts' => ['48', '24', '16', '36'], 'ans' => 1],
                    ['q' => 'Which of these is a gas giant planet?', 'opts' => ['Earth', 'Mars', 'Jupiter', 'Mercury'], 'ans' => 2]
                ],
                [
                    ['q' => 'How many days are in a leap year?', 'opts' => ['364', '365', '366', '367'], 'ans' => 2],
                    ['q' => 'Select the odd one out.', 'opts' => ['Apple', 'Carrot', 'Banana', 'Orange'], 'ans' => 1],
                    ['q' => 'What is the capital of France?', 'opts' => ['Berlin', 'Madrid', 'Paris', 'Rome'], 'ans' => 2]
                ]
            ]
        ];

        $matchedSubject = 'Default';
        foreach (array_keys($pool) as $poolSubject) {
            if (stripos($subject, $poolSubject) !== false || stripos($poolSubject, $subject) !== false) {
                $matchedSubject = $poolSubject;
                break;
            }
        }

        $dayIndex = ($dayNum - 1) % 4;
        $questionsSet = $pool[$matchedSubject][$dayIndex] ?? $pool['Default'][$dayIndex];

        $formatted = [];
        foreach ($questionsSet as $index => $q) {
            $text = $q['q'];
            $opts = $q['opts'];
            $ansIdx = $q['ans'];

            // Introduce variations on regenerate
            if (str_contains($text, '5x - 7 = 18')) {
                $text = 'Solve: 5x - 12 = ' . (13 + rand(-3, 3) * 5) . '.'; // Randomize numbers slightly
            } elseif (str_contains($text, '3y + 9 = y + 17')) {
                $text = 'Solve for y: 3y + 11 = y + ' . (19 + rand(-2, 2) * 2) . '.';
            } elseif (str_contains($text, 'length 8 and width 5')) {
                $len = rand(6, 12);
                $wid = rand(4, 9);
                $area = $len * $wid;
                $text = "Calculate the area of a rectangle with length {$len} and width {$wid}.";
                $opts = [ (string)($area - 5), (string)($area + 10), (string)$area, (string)($area * 2) ];
                $ansIdx = 2;
            } elseif (str_contains($text, '15% of 200')) {
                $pct = rand(2, 6) * 5;
                $val = ($pct / 100) * 200;
                $text = "Calculate: {$pct}% of 200.";
                $opts = [ (string)($val - 5), (string)($val + 5), (string)$val, (string)($val + 15) ];
                $ansIdx = 2;
            } elseif (str_contains($text, '12 + 4 * 3')) {
                $v1 = rand(5, 15);
                $v2 = rand(2, 6);
                $v3 = rand(2, 5);
                $ans = $v1 + $v2 * $v3;
                $text = "Solve: {$v1} + {$v2} * {$v3}.";
                $opts = [ (string)($ans * 2), (string)$ans, (string)($ans - 4), (string)($ans + 8) ];
                $ansIdx = 1;
            }

            $formatted[] = [
                'question_text' => $text,
                'options' => $opts,
                'correct_option' => $ansIdx
            ];
        }

        return $formatted;
    }
}

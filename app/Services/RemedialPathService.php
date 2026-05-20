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
                      \"estimated_minutes\": 15
                    }
                  ],
                  \"mentor_tips\": [
                    \"A specific tip for the mentor/teacher helping this student (e.g. how to address hesitation or keep them engaged based on their profile).\"
                  ]
                }
                
                Generate EXACTLY 4 steps in the 'remedial_steps' array spanning Day 1 to Day 4.";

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
                    'estimated_minutes' => 12
                ],
                [
                    'id' => 'step_2',
                    'day' => 'Day 2',
                    'title' => 'Interactive Graph Mapping',
                    'description' => "Use the interactive slider tools to manipulate parameters on digital graphs. Watch variables react in real time to resolve processing delays.",
                    'resource_type' => 'interactive',
                    'resource_url' => "Interactive GeoGebra Canvas for {$subject}",
                    'estimated_minutes' => 15
                ],
                [
                    'id' => 'step_3',
                    'day' => 'Day 3',
                    'title' => 'Visual Memory Check',
                    'description' => "Solve 5 practice problems using color-coded hint cards to lock in speed. Drag and drop terms instead of typing coordinates.",
                    'resource_type' => 'practice',
                    'resource_url' => "Remedial Skill Drill: Level 1",
                    'estimated_minutes' => 10
                ],
                [
                    'id' => 'step_4',
                    'day' => 'Day 4',
                    'title' => 'Concept Mapping Summary',
                    'description' => "Complete a visual card match representing the overall relations. You can sketch/take pictures of physical notes to upload to your mentor.",
                    'resource_type' => 'practice',
                    'resource_url' => "Final Milestone Assessment",
                    'estimated_minutes' => 18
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
                    'estimated_minutes' => 15
                ],
                [
                    'id' => 'step_2',
                    'day' => 'Day 2',
                    'title' => 'Dynamic Slider Scenarios',
                    'description' => "Interact with active digital models. Click, hold, and drag physical components to see mathematical outcomes and adjust speeds.",
                    'resource_type' => 'interactive',
                    'resource_url' => "LearnBridge Tactile Sandbox",
                    'estimated_minutes' => 20
                ],
                [
                    'id' => 'step_3',
                    'day' => 'Day 3',
                    'title' => 'Tactile Problem Drills',
                    'description' => "Execute 5 quick-response drills. Write answers down on scrap paper before typing them to eliminate hesitation blocks.",
                    'resource_type' => 'practice',
                    'resource_url' => "Hands-on Exercise Block A",
                    'estimated_minutes' => 12
                ],
                [
                    'id' => 'step_4',
                    'day' => 'Day 4',
                    'title' => 'Practical Application Bridge',
                    'description' => "Solve a real-world word problem scenario. Draft the formulas manually to demonstrate deep relational mastery to your mentor.",
                    'resource_type' => 'practice',
                    'resource_url' => "Tactile Math Mastery Check",
                    'estimated_minutes' => 15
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
                    'estimated_minutes' => 10
                ],
                [
                    'id' => 'step_2',
                    'day' => 'Day 2',
                    'title' => 'Structured Reading Segment',
                    'description' => "Read a clean, premium summary segment breaking down the core formulas and historical contexts to solidify understanding.",
                    'resource_type' => 'reading',
                    'resource_url' => "Remedial Study Notes Handbook",
                    'estimated_minutes' => 15
                ],
                [
                    'id' => 'step_3',
                    'day' => 'Day 3',
                    'title' => 'Verbal Explanation Practice',
                    'description' => "Solve 5 practice equations. Whisper the solving steps out loud to yourself as you write them to reinforce speed and precision.",
                    'resource_type' => 'practice',
                    'resource_url' => "Self-Explanation Quiz Module",
                    'estimated_minutes' => 12
                ],
                [
                    'id' => 'step_4',
                    'day' => 'Day 4',
                    'title' => 'Synthesized Mastery Review',
                    'description' => "Write a 3-sentence summary of the concept in your own words to submit to your mentor, completing the learning path.",
                    'resource_type' => 'practice',
                    'resource_url' => "Sober Verbal Assessment Check",
                    'estimated_minutes' => 15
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
}

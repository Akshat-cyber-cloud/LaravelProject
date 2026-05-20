<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FocusLoungeController extends Controller
{
    /**
     * Display the Cozy Focus Lounge dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Log focus lounge entry
        StudentActivity::create([
            'user_id' => $user->id,
            'type' => 'focus_lounge_entered',
            'description' => 'Entered the Cozy AI Focus Lounge to study ' . ($user->subject_interests ?? 'Mathematics') . '.'
        ]);

        return view('focus-lounge.index', [
            'user' => $user,
            'learningStyle' => $user->learning_style ?? 'Visual',
            'subject' => $user->subject_interests ?? 'Mathematics',
        ]);
    }

    /**
     * Handle chat messages and get replies from Groq or high-fidelity fallback.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string'],
            'history' => ['nullable', 'array']
        ]);

        $user = Auth::user();
        $message = $request->input('message');
        $history = $request->input('history', []);
        
        $learningStyle = $user->learning_style ?? 'Visual';
        $subject = $user->subject_interests ?? 'Mathematics';

        // Select Cozy Coach Profile based on VARK Learning Style
        $coach = $this->getCoachProfile($learningStyle);

        // Try Live Groq API first
        $apiKey = env('GROQ_API_KEY');
        if (!empty($apiKey)) {
            try {
                $messages = [
                    [
                        'role' => 'system',
                        'content' => "You are {$coach['name']}, a highly personal and supportive AI Tutor specializing in {$learningStyle} learning style instruction inside the LearnBridge Focus Lounge.
                        Your student's name is {$user->name}, and their active weak focus domain is {$subject}.
                        
                        Personality and Tone Guidelines:
                        - Name: {$coach['name']}
                        - Tone: {$coach['tone']}
                        - Core Style Strategy: {$coach['strategy']}
                        - Keep the atmosphere cozy, encouraging, and focused. Reference elements of focus comfort (e.g., taking deep breaths, having a hot drink, checking in on the Pomodoro timer).
                        
                        You MUST return a JSON response matching exactly this schema:
                        {
                          \"reply\": \"Your main friendly text reply. Use Markdown for styling, lists, or mathematical formulas where appropriate.\",
                          \"notes\": [
                            {
                              \"type\": \"note\" or \"code\" or \"formula\",
                              \"title\": \"A short title for this margin card\",
                              \"content\": \"The core detail, code snippet, definition, or formula. This will be automatically injected into the student's floating margin notepad!\"
                            }
                          ]
                        }
                        
                        Always strive to output at least 1 relevant note card in the 'notes' array if they ask something educational or conceptual. Limit notes array to max 2 items."
                    ]
                ];

                // Append last 6 chat history messages for context
                $slicedHistory = array_slice($history, -6);
                foreach ($slicedHistory as $h) {
                    $messages[] = [
                        'role' => $h['sender'] === 'user' ? 'user' : 'assistant',
                        'content' => $h['text']
                    ];
                }

                // Add current message
                $messages[] = ['role' => 'user', 'content' => $message];

                $response = Http::withToken($apiKey)
                    ->timeout(8)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => $messages,
                        'response_format' => ['type' => 'json_object'],
                        'temperature' => 0.7,
                    ]);

                if ($response->successful()) {
                    $json = $response->json();
                    $content = $json['choices'][0]['message']['content'] ?? '';
                    $decoded = json_decode($content, true);

                    if (is_array($decoded) && isset($decoded['reply'])) {
                        return response()->json([
                            'success' => true,
                            'reply' => $decoded['reply'],
                            'notes' => $decoded['notes'] ?? [],
                            'coach' => $coach['name']
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::error('Focus Lounge Groq Chat failed: ' . $e->getMessage() . '. Loading high-fidelity mock fallback.');
            }
        }

        // High-fidelity fallback simulated VARK coach responder
        $simulated = $this->generateSimulatedResponse($learningStyle, $subject, $message, $history);
        
        return response()->json([
            'success' => true,
            'reply' => $simulated['reply'],
            'notes' => $simulated['notes'],
            'coach' => $coach['name']
        ]);
    }

    /**
     * Get the matched VARK coach metadata.
     */
    private function getCoachProfile(string $style): array
    {
        switch ($style) {
            case 'Visual':
                return [
                    'name' => 'Aria',
                    'title' => 'Visual Concept Map Maker',
                    'tone' => 'Warm, descriptive, and highly visual. Uses visual metaphors, tree-mappings, and graphical analogies.',
                    'strategy' => 'Explain structural relationships. Paint a picture with text and break concepts into high-contrast outlines.',
                    'avatar' => '👁️'
                ];
            case 'Auditory':
                return [
                    'name' => 'Liam',
                    'title' => 'Acoustic Explainer & Podcaster',
                    'tone' => 'Conversational, rhythmic, and supportive. Sounds like a co-host explaining a key intuition.',
                    'strategy' => 'Formulate descriptions as dialogues or spoken rhythms. Ask them to read key things aloud or listen to the pacing.',
                    'avatar' => '🎧'
                ];
            case 'Reading':
                return [
                    'name' => 'Maya',
                    'title' => 'Textbook Summarizer & Analyst',
                    'tone' => 'Structured, precise, and academic. Uses bullet points, clear definitions, and cheat sheets.',
                    'strategy' => 'Deliver summaries, bullet lists of definitions, and formulas ready for copy-pasting to a notepad.',
                    'avatar' => '📖'
                ];
            case 'Kinesthetic':
            default:
                return [
                    'name' => 'Kai',
                    'title' => 'Interactive Compiler & Graph Wizard',
                    'tone' => 'Action-oriented, game-like, and tactile. Asks them to drag virtual levers or execute codes.',
                    'strategy' => 'Provide code sandboxes, numerical variables, or sliders coordinate changes to explain parameters.',
                    'avatar' => '🛠️'
                ];
        }
    }

    /**
     * Simulate high-fidelity, VARK-specific interactive dialogue answers based on message keywords.
     */
    private function generateSimulatedResponse(string $style, string $subject, string $message, array $history = []): array
    {
        $msg = strtolower($message);
        $reply = "";
        $notes = [];

        // Check if there is any history to detect topic context for follow-up prompts
        $historyText = '';
        foreach (array_slice($history, -5) as $h) {
            $historyText .= ' ' . strtolower($h['text'] ?? '');
        }

        // Smart priority-based topic resolution
        $topic = null;
        
        // 1. Resolve highly specific topics from active message
        if (preg_match('/(fibonacci|fib|sequence)/i', $msg)) {
            $topic = 'fibonacci';
        } elseif (preg_match('/(derivative|integral|calculus|rate\s*of\s*change|limit)/i', $msg)) {
            $topic = 'derivative';
        } elseif (preg_match('/(slope|intercept|graph|y\s*=\s*mx|line)/i', $msg)) {
            $topic = 'slope';
        } elseif (preg_match('/(for|while|compile|array|sandbox|loops)/i', $msg)) {
            // Specific loop triggers
            $topic = 'loop';
        }

        // 2. If no topic resolved from active message, check past history for any established specific context
        if (!$topic) {
            if (preg_match('/(fibonacci|fib|sequence)/i', $historyText)) {
                $topic = 'fibonacci';
            } elseif (preg_match('/(derivative|integral|calculus|rate\s*of\s*change|limit)/i', $historyText)) {
                $topic = 'derivative';
            } elseif (preg_match('/(slope|intercept|graph|y\s*=\s*mx|line)/i', $historyText)) {
                $topic = 'slope';
            } elseif (preg_match('/(for|while|compile|array|sandbox|loops)/i', $historyText)) {
                $topic = 'loop';
            }
        }

        // 3. Fallback to general loops if user says "code" or "loop" and we still don't have an active topic
        if (!$topic && preg_match('/(code|loop)/i', $msg)) {
            $topic = 'loop';
        }

        if ($style === 'Visual') {
            if ($topic === 'fibonacci') {
                $reply = "Let's visualize the Fibonacci sequence as a growing set of square blocks. Imagine laying down two $1 \\times 1$ squares side-by-side. Next to them, place a $2 \\times 2$ square, then a $3 \\times 3$, a $5 \\times 5$, and a $8 \\times 8$ square! When you draw a smooth curve connecting the opposite corners of these squares, you get the beautiful **Golden Spiral** found everywhere in nature!\n\nHere is the clean Java implementation of the Fibonacci algorithm, showing an iterative approach with our visual window.";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Java Fibonacci Code',
                    'content' => "public class Fibonacci {\n    public static void printFibonacci(int count) {\n        int a = 0, b = 1;\n        System.out.print(a + \" \" + b);\n        for (int i = 2; i < count; i++) {\n            int next = a + b;\n            System.out.print(\" \" + next);\n            a = b;\n            b = next;\n        }\n    }\n}"
                ];
            } elseif ($topic === 'slope') {
                $reply = "A slope (\$m\$) represents the *steepness* of a line, similar to a physical ramp. Imagine a graph where:\n\n* **Positive Slope (\$m > 0\$)**: A line climbing up from left to right.\n* **Negative Slope (\$m < 0\$)**: A line falling down from left to right.\n* **Zero Slope (\$m = 0\$)**: A flat, horizontal line.\n\nTake a sip of your tea, look at the canvas graph, and let's map out how a coordinate system helps you *see* rates of change!";
                $notes[] = [
                    'type' => 'formula',
                    'title' => 'The Linear Formula',
                    'content' => "y = mx + c\nWhere:\n- m = Slope (steepness factor)\n- c = Y-Intercept (vertical starting intersection point)"
                ];
            } elseif ($topic === 'derivative') {
                $reply = "Let's visualize a curve as a series of tiny, straight line segments. A **derivative** is simply the slope of the *tangent line* touching just a single point on that curve!\n\n* Imagine a roller-coaster tracking a curved hill: at any split-second, the direction your seat points is the *instantaneous rate of change* (the derivative)!\n\nDoes that help you picture it? Let's jot this down in your margin notes!";
                $notes[] = [
                    'type' => 'note',
                    'title' => 'Derivative Visual Definition',
                    'content' => "The derivative at point P represents the exact slope of the straight tangent line passing through P, showing direction and speed of growth."
                ];
            } elseif ($topic === 'loop') {
                $reply = "Let's draw a visual loop. Imagine a Ferris wheel. Every rotation is an iteration of your index code variable (\$i\$).\n\n* **Initialization**: The wheel starts at station (\$i = 1\$).\n* **Condition Check**: Keep spinning while the total rotation count is less than 5 (\$i <= 5\$).\n* **Increment**: Add one spin after every loop cycle (\$i++\$).\n\nHere is a visual map of how loops execute inside a sandbox compiler!";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Visual Loop Outline',
                    'content' => "for (int i = 1; i <= 5; i++) {\n  System.out.println(\"Rotation: \" + i);\n}"
                ];
            } else {
                $reply = "Welcome back to the Visual Focus Lounge, my friend! I am Aria, your visual concept mentor. Let's make your study session peaceful and beautiful. Tell me, what math or programming concept should we map out in our notes together today?";
                $notes[] = [
                    'type' => 'note',
                    'title' => 'Cozy Visual Focus Tip',
                    'content' => "Rest your eyes for 30 seconds every 20 minutes (20-20-20 rule) to maintain high visual focus!"
                ];
            }
        } elseif ($style === 'Kinesthetic') {
            if ($topic === 'fibonacci') {
                $reply = "Fibonacci is a stepping-stone workout! Stand on step 0. Your next step size is the sum of your current step and your previous step. Let's walk it physically:\n* **Step 0**: 0\n* **Step 1**: 1\n* **Step 2**: 0 + 1 = 1\n* **Step 3**: 1 + 1 = 2\n* **Step 4**: 1 + 2 = 3\n* **Step 5**: 2 + 3 = 5\n\nLet's test this in a Java code block! You can track the variables `prev1` and `prev2` sliding forward in memory like a dual-slider mechanism.";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Kinesthetic Java Fibonacci',
                    'content' => "public class FibonacciSimulator {\n    public static int getFibonacci(int n) {\n        if (n <= 1) return n;\n        int prev2 = 0; // step n-2\n        int prev1 = 1; // step n-1\n        int current = 0;\n        for (int i = 2; i <= n; i++) {\n            current = prev1 + prev2; // slide window\n            prev2 = prev1;\n            prev1 = current;\n        }\n        return current;\n    }\n}"
                ];
            } elseif ($topic === 'slope') {
                $reply = "Slope (\$m\$) is pure physical action! Think of pushing a boulder up a ramp. A high positive slope (\$m = 3\$) requires a massive push because it goes up steeply. A zero slope (\$m = 0\$) is like rolling it along a flat sidewalk.\n\nLet's test this in code: if you change the \$x\$ coordinate, how much does \$y\$ jump? Let's calculate the delta!";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Slope Delta Calculator',
                    'content' => "public class SlopeCalculator {\n    public static double getSlope(double x1, double y1, double x2, double y2) {\n        return (y2 - y1) / (x2 - x1);\n    }\n}"
                ];
            } elseif ($topic === 'derivative') {
                $reply = "A derivative isn't just static math—it is a live *speedometer*! Think of driving your car. The odometer records total distance, but your speedometer tells you your speed at that exact, microsecond instant (\$ds/dt\$).\n\nTo calculate it, we take the target distance traveled over a split second (\$dt \\to 0\$). Let's write a simple simulator snippet for a moving particle!";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Speed Simulation',
                    'content' => "double t = 2.0; // seconds\ndouble dt = 0.0001; // tiny delta\n// equation: s = t^2\njava.util.function.Function<Double, Double> pos = (time) -> time * time;\ndouble speed = (pos.apply(t + dt) - pos.apply(t)) / dt;\nSystem.out.println(\"Live Speed: \" + speed); // ~4.0"
                ];
            } elseif ($topic === 'loop') {
                $reply = "Let's get our hands dirty in the sandbox compiler terminal! A `for` loop is a physical conveyor belt. The conveyor belt has boxes labeled \$1, 2, 3, 4, 5\$.\n\nYour instruction is: *'For every box, open it and inspect the variable.'* Let's execute this conveyor belt in the Matrix Sandbox console below!";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Tactile Loop Sandbox',
                    'content' => "int sum = 0;\nfor (int i = 1; i <= 5; i++) {\n  sum += i;\n}\nSystem.out.println(\"Accumulated Box Sum: \" + sum); // 15"
                ];
            } else {
                $reply = "Hey there, absolute builder! Kai here, your compiler and graph coach. Grab your coffee, set your Pomodoro timer to start, and let's construct some codes or drag math parameters to see how variables interact! What are we coding or graphing?";
                $notes[] = [
                    'type' => 'note',
                    'title' => 'Kinesthetic Focus Tip',
                    'content' => "Start the Pomodoro timer, stretch your hands, and write down one coding task to complete during this 25-minute block."
                ];
            }
        } elseif ($style === 'Auditory') {
            if ($topic === 'fibonacci') {
                $reply = "Let's listen to the rhythmic clap pattern of the Fibonacci sequence. Imagine a beat that builds upon itself:\n* *Clap 1* (0)\n* *Clap 2* (1)\n* *Clap 3* (1)\n* *Clap 4* (2) — double clap!\n* *Clap 5* (3) — triple tempo!\n* *Clap 6* (5) — rapid syncopated rhythm!\n\nEach new beat length is the exact sum of the duration of the previous two beats. Let's translate this rhythmic tempo into clean Java syntax for your study guide!";
                $notes[] = [
                    'type' => 'formula',
                    'title' => 'Rhythmic Fibonacci Formula',
                    'content' => "// Recurrence Relation: F(n) = F(n-1) + F(n-2)\n// Java Recursive Implementation:\npublic class AuditoryFibonacci {\n    public static int fib(int n) {\n        if (n <= 1) return n;\n        return fib(n - 1) + fib(n - 2); // two echoes summing up\n    }\n}"
                ];
            } elseif ($topic === 'slope') {
                $reply = "Let's listen to the rhythm of slope and intercept. Picture a podcast dialogue:\n\n* **Tutor**: \"If I increase the value of \$m\$, does the line sound like a rising scale or a flat hum?\"\n* **Student**: \"It sounds like a sharp rise, climbing rapidly!\"\n* **Tutor**: \"Exactly! And the intercept (\$c\$) is your pitch key—shifting the entire scale up or down without changing the slope.\"\n\nLet's write this equation down in our cassette logs!";
                $notes[] = [
                    'type' => 'formula',
                    'title' => 'Vocal Slope Formula',
                    'content' => "Slope (m) = Change in y / Change in x\nOften vocalized as: 'Rise over Run'"
                ];
            } elseif ($topic === 'derivative') {
                $reply = "Imagine a metronome ticking at a constant pace. That constant tick is a linear rate of change. But what if the ticks start accelerating rapidly, like a beat dropping? The **derivative** is the tempo of the metronome at a single, absolute heartbeat!\n\nListen to the rate of change. It tells you exactly how fast the tempo is growing at any single instant. Let's record this beat!";
                $notes[] = [
                    'type' => 'note',
                    'title' => 'Tempo Rate Definition',
                    'content' => "Derivative = The instantaneous tempo (speed) of a changing system at one precise beat, represented by the limit delta limit."
                ];
            } elseif ($topic === 'loop') {
                $reply = "A loop is like a musical chorus repeating. \n\n* **Tutor**: \"How many times does the chorus repeat?\"\n* **Student**: \"Exactly 5 times.\"\n* **Tutor**: \"Yes, the counter variable (\$i\$) is the conductor keeping beat: 1, 2, 3, 4, 5. Then the conductor raises their hand and the music stops!\"\n\nLet's map out the script for this loop conductor!";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Rhythmic Loop Conductor',
                    'content' => "int repeats = 0;\nwhile (repeats < 5) {\n  repeats++;\n  System.out.println(\"Beat repeat: \" + repeats);\n}"
                ];
            } else {
                $reply = "Welcome to the Acoustic Focus Room! Liam here, your co-host and acoustic mentor. Let's start the ambient sound beats (Lofi or Rain) to drown out external noise. What concept should we discuss and record in our margin notepad today?";
                $notes[] = [
                    'type' => 'note',
                    'title' => 'Acoustic Study Tip',
                    'content' => "Turn on the Lofi Audio Track in the left sidebar to block background noise and improve comprehension pacing."
                ];
            }
        } else { // Reading/Writing style
            if ($topic === 'fibonacci') {
                $reply = "Here is the analytical breakdown of the **Fibonacci Sequence** and its mathematical recurrence relations for your notes:\n\n* **Definition**: A sequence where each number is the sum of the two preceding ones, starting from 0 and 1.\n* **Recurrence Relation**: \$F_n = F_{n-1} + F_{n-2}\$ with seed values \$F_0 = 0, F_1 = 1\$.\n* **Golden Ratio Limit**: As \$n\$ approaches infinity, the ratio \$\\frac{F_n}{F_{n-1}}\$ converges to the Golden Ratio (\$\\phi \\approx 1.618\$).\n\nHere is the standard Java class to generate this sequence analytically for your cheat sheets.";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Analytical Java Fibonacci',
                    'content' => "public class FibonacciSeries {\n    public static void main(String[] args) {\n        int limit = 10;\n        long[] series = new long[limit];\n        series[0] = 0;\n        series[1] = 1;\n        for (int i = 2; i < limit; i++) {\n            series[i] = series[i-1] + series[i-2];\n        }\n    }\n}"
                ];
            } elseif ($topic === 'slope') {
                $reply = "Here is the structured breakdown of the linear equation \$y = mx + c\$ for your cheat sheets:\n\n1. **Slope (\$m\$)**: The steepness parameter. Calculated as \$\\Delta y / \\Delta x\$.\n2. **Y-Intercept (\$c\$)**: The offset parameter. The coordinate point \$(0, c)\$ where the line intersects the vertical axes.\n3. **Calculation Rules**: If \$m > 0\$ the line rises. If \$m < 0\$ the line falls. If \$m = 0\$ the line is flat.\n\nLet's append this directly to your floating notes!";
                $notes[] = [
                    'type' => 'formula',
                    'title' => 'Linear Equation Cheat Sheet',
                    'content' => "Equation: y = mx + c\nSlope m = (y2 - y1) / (x2 - x1)\nIntercept c = y - mx"
                ];
            } elseif ($topic === 'derivative') {
                $reply = "Let's summarize the analytical rules of Calculus and Derivatives:\n\n* **Definition**: The derivative \$f'(x)\$ is the limit of the rate of change as the interval approaches zero:\n  Official analytical derivative equation: \$\$f'(x) = \\lim_{h \\to 0} \\frac{f(x+h) - f(x)}{h}\$\$\n* **Power Rule**: \$\\frac{d}{dx}[x^n] = n x^{n-1}\$\n* **Constant Rule**: \$\\frac{d}{dx}[C] = 0\$\n\nLet's save these formula blocks to your notepad for reference!";
                $notes[] = [
                    'type' => 'formula',
                    'title' => 'Analytical Derivative Rules',
                    'content' => "1. Power Rule: d/dx(x^n) = n*x^(n-1)\n2. Chain Rule: d/dx(f(g(x))) = f'(g(x)) * g'(x)"
                ];
            } elseif ($topic === 'loop') {
                $reply = "Here is the summary analysis of loop execution structures for your study cards:\n\n* **Structure**: A `for` loop consists of: Initialization, Condition, Increment/Decrement, and Statement body.\n* **Execution Phase**: \n  1. Set index variable.\n  2. Verify condition. If true, run block. If false, exit loop.\n  3. Execute increment and return to Step 2.\n\nLet's save this syntax template!";
                $notes[] = [
                    'type' => 'code',
                    'title' => 'Standard Loop Syntax',
                    'content' => "for (int i = 0; i < maxLimit; i++) {\n  // Summarized logic statements\n}"
                ];
            } else {
                $reply = "Greetings, focused reader! Maya here, your analytical summarizer. Get your notepad ready, choose a cozy study vibe, and let's compile high-quality bullet points and summary tables for your subject focus. What shall we summarize today?";
                $notes[] = [
                    'type' => 'note',
                    'title' => 'Reading Focus Tip',
                    'content' => "Start the study timer, scan your active text carefully, and save summarized margins cards to build a custom study guide."
                ];
            }
        }

        return [
            'reply' => $reply,
            'notes' => $notes
        ];
    }
}

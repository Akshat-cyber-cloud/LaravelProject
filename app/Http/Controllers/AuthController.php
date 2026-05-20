<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─── Sign In ──────────────────────────────────────────────────────────────

    public function showLogin(Request $request)
    {
        // 1-Click login for demo accounts directly hitting the backend
        if ($request->has('switch_user')) {
            $switchEmail = $request->query('switch_user');
            $switchUser = User::where('email', $switchEmail)->first();
            if ($switchUser) {
                Auth::login($switchUser);
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
        }

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->onlyInput('email');
    }

    // ─── Sign Up ──────────────────────────────────────────────────────────────

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role'     => ['required', 'in:student,mentor'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    // ─── Dashboard (protected placeholder) ───────────────────────────────────

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        // Single-click demo user switching
        if ($request->has('switch_user')) {
            $switchEmail = $request->query('switch_user');
            $switchUser = User::where('email', $switchEmail)->first();
            if ($switchUser) {
                Auth::login($switchUser);
                return redirect()->route('dashboard');
            }
        }

        if ($user) {
            $today = now()->startOfDay();
            if (!$user->last_active_at) {
                $user->last_active_at = now();
                $user->streak = 1;
                $user->xp += 50; // Welcome reward
            } else {
                $lastActive = \Carbon\Carbon::parse($user->last_active_at)->startOfDay();
                $diffInDays = $today->diffInDays($lastActive);

                if ($diffInDays === 1) {
                    // Active yesterday, streak continues!
                    $user->last_active_at = now();
                    $user->streak += 1;
                    $user->xp += 20 * $user->streak; // Streak progression bonus
                } elseif ($diffInDays > 1) {
                    // Streak broken
                    $user->last_active_at = now();
                    $user->streak = 1;
                    $user->xp += 10;
                }
            }

            // Calculate level
            $newLevel = floor($user->xp / 100) + 1;
            if ($newLevel > $user->level) {
                $user->level = $newLevel;
            }
            $user->save();
        }

        // Auto-redirect student to onboarding if they haven't completed it yet
        if ($user && $user->role === 'student' && !$user->onboarding_completed) {
            return redirect()->route('onboarding');
        }

        $riskProfile = null;
        if ($user && $user->role === 'student') {
            $riskProfile = \App\Services\RiskScoreService::calculateForUser($user);
        }

        // Fetch courses dynamically based on user's onboarding domain & subject interests
        $subjectMap = [
            'Mathematics' => [
                'name' => 'Mathematics Foundations',
                'desc' => 'Algebra, Geometry, Trigonometry and Statistics core concepts.',
                'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'icon' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
            ],
            'Physics' => [
                'name' => 'Advanced Physics Principles',
                'desc' => 'Mechanics, Electromagnetism, Thermodynamics and Wave Optics.',
                'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'icon' => '<circle cx="12" cy="12" r="10"/><path d="M8 12a4 4 0 1 1 8 0 4 4 0 0 1-8 0z"/><path d="M12 2v20M2 12h20"/>',
            ],
            'Chemistry' => [
                'name' => 'Molecular Chemistry Lab',
                'desc' => 'Organic reaction pathways, chemical equilibria and periodic structures.',
                'gradient' => 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                'icon' => '<path d="M10 2v8L4.2 19A2 2 0 0 0 6 22h12a2 2 0 0 0 1.8-3L14 10V2z"/><path d="M6 12h12"/>',
            ],
            'Biology' => [
                'name' => 'Genetics & Cellular Biology',
                'desc' => 'Evolutionary biology, cellular pathways, and genetic structures.',
                'gradient' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            ],
            'English' => [
                'name' => 'English Rhetoric & Composition',
                'desc' => 'Advanced communication, public speaking and linguistic analysis.',
                'gradient' => 'linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%)',
                'icon' => '<path d="M12 20h9M3 20v-8a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v8M3 10V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v6"/>',
            ],
            'Calculus' => [
                'name' => 'Calculus & Vector Analysis',
                'desc' => 'Derivatives, multi-variable integrations, and vector field limits.',
                'gradient' => 'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)',
                'icon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>',
            ],
            'Data Structures' => [
                'name' => 'Algorithms & Data Structures',
                'desc' => 'Tree traversals, dynamic programming, and search complexities.',
                'gradient' => 'linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%)',
                'icon' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
            ],
            'Coding' => [
                'name' => 'Coding & Software Architecture',
                'desc' => 'Algorithms, logic building and object-oriented paradigms.',
                'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'icon' => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
            ],
            'System Design' => [
                'name' => 'Distributed Systems & Scaling',
                'desc' => 'Load balancing, microservice patterns, and global scale CDNs.',
                'gradient' => 'linear-gradient(135deg, #cfd9df 0%, #e2ebf0 100%)',
                'icon' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>',
            ],
            'Database Systems' => [
                'name' => 'Database Schemas & Storage',
                'desc' => 'Acid compliance, SQL optimizations, and distributed NoSQL databases.',
                'gradient' => 'linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%)',
                'icon' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/>',
            ],
            'Web Development' => [
                'name' => 'Full-Stack Web Architectures',
                'desc' => 'Responsive UI layouts, REST APIs, and modern state frameworks.',
                'gradient' => 'linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%)',
                'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><path d="M2 12h20"/>',
            ],
            'Accountancy' => [
                'name' => 'Double-Entry Bookkeeping & Audit',
                'desc' => 'Balance sheets, asset ledgers, transaction records, and corporate tax.',
                'gradient' => 'linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%)',
                'icon' => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/>',
            ],
            'Accounting' => [
                'name' => 'Corporate Accounting Mastery',
                'desc' => 'Ledger maintenance, cash flow forecasting and internal controls.',
                'gradient' => 'linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%)',
                'icon' => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/>',
            ],
            'Economics' => [
                'name' => 'Macroeconomic Dynamics',
                'desc' => 'Inflation vectors, fiscal policies, and global currency systems.',
                'gradient' => 'linear-gradient(135deg, #fdcbf1 0%, #e6dee9 100%)',
                'icon' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            ],
            'Microeconomics' => [
                'name' => 'Microeconomic Theory & Strategy',
                'desc' => 'Market demand models, price elasticity, and consumer choice utility.',
                'gradient' => 'linear-gradient(135deg, #fdcbf1 0%, #e6dee9 100%)',
                'icon' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            ],
            'Business Studies' => [
                'name' => 'Corporate Structure & Governance',
                'desc' => 'Organizational hierarchies, regulatory compliances, and trade systems.',
                'gradient' => 'linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%)',
                'icon' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
            ],
            'Science' => [
                'name' => 'Science Mastery',
                'desc' => 'Physics, Chemistry and Biology comprehensive core learning.',
                'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'icon' => '<path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>',
            ],
        ];

        $interestsStr = $user ? ($user->subject_interests ?? '') : '';
        $interests = array_filter(array_map('trim', explode(',', $interestsStr)));

        $customCourses = collect();
        foreach ($interests as $interest) {
            $matchedKey = null;
            foreach (array_keys($subjectMap) as $key) {
                if (strcasecmp($interest, $key) === 0) {
                    $matchedKey = $key;
                    break;
                }
            }

            if ($matchedKey) {
                $details = $subjectMap[$matchedKey];
                $customCourses->push((object)[
                    'id' => uniqid(),
                    'name' => $details['name'],
                    'description' => $details['desc'],
                    'grade' => $user->grade ?? 'Class 10',
                    'subject' => $matchedKey,
                    'thumbnail_gradient' => $details['gradient'],
                    'svg_icon' => $details['icon'],
                    'progress' => 0,
                ]);
            }
        }

        // Fall back to default DB courses if none match or user is not student
        if ($customCourses->isEmpty()) {
            $courses = \App\Models\Course::all();
        } else {
            $courses = $customCourses;
        }

        $courses = $courses->map(function($course) use ($user) {
            $progress = 0;
            if ($user) {
                $testIds = \App\Models\Test::where('subject', $course->subject)->pluck('id');
                $totalTests = $testIds->count();
                $completedTests = \App\Models\TestResult::where('user_id', $user->id)
                    ->whereIn('test_id', $testIds)
                    ->count();

                $assignmentIds = \App\Models\Assignment::where('subject', $course->subject)->pluck('id');
                $totalAssignments = $assignmentIds->count();
                $completedAssignments = \App\Models\AssignmentSubmission::where('user_id', $user->id)
                    ->whereIn('assignment_id', $assignmentIds)
                    ->where('status', 'submitted')
                    ->count();

                $totalTasks = $testIds->count() + $assignmentIds->count();
                $completedTasks = $completedTests + $completedAssignments;

                if ($totalTasks > 0) {
                    $progress = round(($completedTasks / $totalTasks) * 100);
                } else {
                    if ($course->subject === 'Mathematics') {
                        $progress = 65;
                    } elseif ($course->subject === 'Science') {
                        $progress = 40;
                    } elseif ($course->subject === 'Coding') {
                        $progress = 20;
                    } else {
                        $progress = min(75, max(15, (strlen($course->name) * 3) % 60 + 15));
                    }
                }
            }
            $course->progress = $progress;
            return $course;
        });

        // Fetch dynamic 12-week heatmap grid data
        $weeks = [];
        $totalActivitiesCount = 0;
        if ($user) {
            $endDate = now()->endOfWeek(); // Sunday of current week
            $startDate = (clone $endDate)->subWeeks(11)->startOfWeek(); // Monday of 11 weeks ago
            
            $activities = \App\Models\StudentActivity::where('user_id', $user->id)
                ->where('created_at', '>=', $startDate)
                ->get();

            $totalActivitiesCount = $activities->count();

            // Structure 12 weeks x 7 days
            for ($w = 0; $w < 12; $w++) {
                $weekDays = [];
                for ($d = 0; $d < 7; $d++) {
                    $date = (clone $startDate)->addWeeks($w)->addDays($d);
                    $dateStr = $date->toDateString();
                    
                    $dayActs = $activities->filter(function($act) use ($dateStr) {
                        return \Carbon\Carbon::parse($act->created_at)->toDateString() === $dateStr;
                    });
                    
                    $count = $dayActs->count();
                    
                    $level = 0;
                    if ($count > 0) {
                        if ($count <= 1) $level = 1;
                        elseif ($count <= 2) $level = 2;
                        elseif ($count <= 4) $level = 3;
                        else $level = 4;
                    }
                    
                    $weekDays[] = [
                        'date' => $dateStr,
                        'day_name' => $date->format('D'),
                        'month_name' => $date->format('M'),
                        'day_label' => $date->format('jS M Y'),
                        'count' => $count,
                        'level' => $level,
                    ];
                }
                $weeks[] = $weekDays;
            }
        }

        // Fetch dynamic recent updates/activities
        $recentUpdates = [];
        if ($user) {
            $recentUpdates = \App\Models\StudentActivity::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();
        }

        // Fetch dynamic daily tasks based on active remedial path and pending assignments
        $dailyTasks = [];
        $activePath = null;
        if ($user) {
            $activePath = \App\Models\RemedialPath::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->first();
        }

        if ($activePath && !empty($activePath->path_data['remedial_steps'])) {
            $completedSteps = $activePath->completed_steps ?? [];
            foreach ($activePath->path_data['remedial_steps'] as $step) {
                if (!in_array($step['id'], $completedSteps)) {
                    $dailyTasks[] = [
                        'title' => "Study step: " . $step['title'],
                        'points' => 15,
                        'resource_type' => $step['resource_type'] ?? 'practice',
                        'action_url' => route('remedial-path'),
                    ];
                }
            }
        }

        // Add pending assignments if space allows
        if (count($dailyTasks) < 3 && $user) {
            $completedAssignmentIds = \App\Models\AssignmentSubmission::where('user_id', $user->id)
                ->where('status', 'submitted')
                ->pluck('assignment_id')
                ->toArray();
                
            $pendingAssignments = \App\Models\Assignment::whereNotIn('_id', $completedAssignmentIds)->get();

            foreach ($pendingAssignments as $assignment) {
                $dailyTasks[] = [
                    'title' => "Submit Assignment: " . $assignment->title,
                    'points' => 10,
                    'resource_type' => 'practice',
                    'action_url' => route('remedial-path'),
                ];
                if (count($dailyTasks) >= 3) break;
            }
        }

        // Standard high-value engaging tasks if list still has room
        if (count($dailyTasks) < 3) {
            $dailyTasks[] = [
                'title' => "Launch Cozy AI Focus Lounge session",
                'points' => 10,
                'resource_type' => 'video',
                'action_url' => route('focus-lounge'),
            ];
        }
        if (count($dailyTasks) < 3 && !$activePath) {
            $dailyTasks[] = [
                'title' => "Generate personalized AI Remedial Plan",
                'points' => 20,
                'resource_type' => 'interactive',
                'action_url' => route('remedial-path'),
            ];
        }
        if (count($dailyTasks) < 3) {
            $dailyTasks[] = [
                'title' => "Complete 10 practice questions from Mathematics",
                'points' => 5,
                'resource_type' => 'practice',
                'action_url' => route('remedial-path'),
            ];
        }

        $dailyTasks = array_slice($dailyTasks, 0, 3);

        // Fetch demo students for the interactive testing switcher
        $demoStudents = User::where('role', 'student')->get();

        return view('dashboard', [
            'riskProfile' => $riskProfile,
            'demoStudents' => $demoStudents,
            'courses' => $courses,
            'weeks' => $weeks,
            'totalActivitiesCount' => $totalActivitiesCount,
            'recentUpdates' => $recentUpdates,
            'dailyTasks' => $dailyTasks,
        ]);
    }

    // ─── Logout ───────────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — LearnBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="db-body theme-{{ auth()->user()->active_theme ?? 'default' }}">

<div class="db-shell">

    <!-- ═══════════════════════════════════════
         LEFT SIDEBAR
    ════════════════════════════════════════ -->
    <aside class="db-sidebar">
        <!-- Logo -->
        <div class="db-logo">
            <div class="db-logo-mark">
                <span></span><span></span>
                <span></span><span></span>
            </div>
            <span class="db-logo-text">LearnBridge</span>
        </div>

        <!-- Nav -->
        <nav class="db-nav">
            <a href="{{ route('dashboard') }}" class="db-nav-item active" id="nav-home">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                Home
            </a>
            @if(auth()->user()->role === 'student')
            <a href="{{ route('remedial-path') }}" class="db-nav-item" id="nav-remedial">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                AI Study Plan
            </a>
            <a href="{{ route('focus-lounge') }}" class="db-nav-item" id="nav-focus-lounge" style="position: relative;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3"/></svg>
                Cozy Focus Lounge
                <span style="position: absolute; right: 12px; top: 12px; width: 6px; height: 6px; border-radius: 50%; background: #14b8a6; box-shadow: 0 0 6px #14b8a6;"></span>
            </a>
            <a href="{{ route('network') }}" class="db-nav-item" id="nav-network">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Connect with Friends
            </a>
            @endif
        </nav>

        <!-- Sign out at bottom -->
        <div class="db-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button type="submit" class="db-nav-item db-nav-signout">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══════════════════════════════════════
         MAIN AREA
    ════════════════════════════════════════ -->
    <div class="db-main">

        <!-- Top Header Bar -->
        <header class="db-header">
            <div class="db-search-wrap">
                <svg class="db-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Search courses, mentors..." class="db-search-input" id="db-search">
            </div>

            <div class="db-header-right">
                <!-- Streak Fire Indicator -->
                <div class="db-streak-capsule" title="Daily Active Streak" style="display: flex; align-items: center; gap: 6px; background: #fff1f2; border: 1px solid #ffe4e6; color: #e11d48; padding: 8px 16px; border-radius: 12px; font-weight: 700; font-size: 0.88rem; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.08); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="fill: #e11d48;"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                    <span>{{ auth()->user()->streak ?? 1 }} Day Streak</span>
                </div>

                <!-- Notification bell -->
                <div style="position: relative;">
                    <button class="db-bell-btn" id="db-bell" style="position: relative;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        @if(count($recentUpdates) > 0)
                        <span class="db-bell-dot"></span>
                        @endif
                    </button>
                    <!-- Glassmorphic Tray -->
                    <div id="db-bell-dropdown" style="display: none; position: absolute; right: 0; top: 48px; width: 320px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); z-index: 1000; padding: 16px;">
                        <h4 style="margin: 0 0 12px 0; font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; justify-content: space-between;">
                            <span>Notifications</span>
                            <span style="font-size: 0.72rem; font-weight: 500; color: #4F46E5; background: #e0e7ff; padding: 2px 8px; border-radius: 100px;">{{ count($recentUpdates) }} New</span>
                        </h4>
                        <div style="display: flex; flex-direction: column; gap: 10px; max-height: 280px; overflow-y: auto;">
                            @forelse($recentUpdates as $update)
                            <div style="display: flex; gap: 8px; font-size: 0.8rem; color: #475569; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                                <div style="width: 6px; height: 6px; border-radius: 50%; background: #4F46E5; margin-top: 6px; flex-shrink: 0;"></div>
                                <div style="display: flex; flex-direction: column; gap: 2px;">
                                    <span style="line-height: 1.3;">{{ $update->description }}</span>
                                    <span style="font-size: 0.68rem; color: #94a3b8;">{{ $update->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            @empty
                            <div style="text-align: center; color: #94a3b8; font-size: 0.8rem; padding: 16px 0;">
                                All notifications caught up!
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- User pill -->
                <div class="db-user-pill">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=4F46E5&color=fff&size=36" alt="{{ auth()->user()->name }}" class="db-user-avatar">
                    <span class="db-user-name-pill">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Content Scroll Area -->
        <div class="db-content">
            <div class="db-content-grid">

                <!-- ── Center Panel ── -->
                <div class="db-center">

                    <!-- Welcome Hero Banner -->
                    <div style="background: url('{{ asset('images/dashboard_welcome_bg.png') }}') center/cover no-repeat; border: 1px solid rgba(0, 0, 0, 0.05); border-radius: 24px; padding: 32px; margin-bottom: 28px; display: flex; flex-direction: column; gap: 16px; box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04); position: relative; overflow: hidden; min-height: 240px; justify-content: center;">
                        <div style="position: relative; z-index: 1;">
                            <span style="font-size: 0.78rem; font-weight: 700; color: #000; text-transform: uppercase; letter-spacing: 0.05em; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(8px); padding: 4px 10px; border-radius: 100px;">
                                {{ auth()->user()->who_are_you ? ucwords(str_replace('_', ' ', auth()->user()->who_are_you)) : 'Learner' }} Profile
                            </span>
                            <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.2rem; font-weight: 800; color: #0f172a; margin: 12px 0 4px 0;">
                                Welcome back, {{ explode(' ', auth()->user()->name)[0] }}! 👋
                            </h1>
                            <p style="font-size: 0.95rem; color: #1e293b; margin: 0; line-height: 1.6; max-width: 600px; font-weight: 500;">
                                Your dynamic syllabus has been tailored to the <strong>{{ auth()->user()->domain ?? 'General Science' }}</strong> stream at the <strong>{{ auth()->user()->grade ?? 'Beginner/Foundation' }}</strong> level.
                            </p>
                        </div>
                        <div style="position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 12px; margin-top: 8px;">
                            <div style="display: flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); padding: 8px 14px; border-radius: 12px; font-size: 0.85rem; color: #0f172a; font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                                <span style="font-size: 1.1rem;">🧠</span>
                                <span>Style: <strong>{{ auth()->user()->learning_style ?? 'Visual' }}</strong></span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); padding: 8px 14px; border-radius: 12px; font-size: 0.85rem; color: #0f172a; font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                                <span style="font-size: 1.1rem;">⚡</span>
                                <span>Pace: <strong>{{ str_replace(' (3-5 mins)', '', str_replace(' (20-30 mins)', '', auth()->user()->attention_span_preference ?? 'Short Videos')) }}</strong></span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); padding: 8px 14px; border-radius: 12px; font-size: 0.85rem; color: #0f172a; font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                                <span style="font-size: 1.1rem;">💻</span>
                                <span>Familiarity: <strong>{{ auth()->user()->tech_comfort ?? 'Intermediate' }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Weak Areas -->
                    <section class="db-section">
                        <div class="db-section-header">
                            <h2 class="db-section-title">Weak Areas & Remedials</h2>
                            <div class="db-nav-arrows">
                                <button class="db-arrow-btn" id="scroll-left">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                                </button>
                                <button class="db-arrow-btn db-arrow-active" id="scroll-right">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="db-courses-row" id="courses-row">
                            @php
                                $cardColors = ['#FCE38A', '#E2D5F8', '#C1E1FF', '#FFC6D9', '#C8E6C9'];
                            @endphp
                            @foreach($courses as $course)
                            @php
                                $bgColor = $cardColors[$loop->index % count($cardColors)];
                            @endphp
                            <div class="db-course-card" style="background: {{ $bgColor }}; border: none; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; min-height: 220px; border-radius: 24px; box-shadow: 0 8px 24px rgba(0,0,0,0.04);">
                                <div>
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                                        <span style="background: #111827; color: #fff; padding: 6px 12px; border-radius: 100px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.02em;">{{ $course->subject }}</span>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    </div>
                                    <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #111827; margin: 0 0 8px 0; line-height: 1.2;">{{ $course->name }}</h3>
                                    <p style="font-size: 0.85rem; color: rgba(17, 24, 39, 0.7); font-weight: 600; margin: 0 0 16px 0;">Remedial Module</p>
                                </div>
                                <div>
                                    <div style="display: flex; justify-content: space-between; font-size: 0.8rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                                        <span>Mastery</span>
                                        <span>{{ $course->progress }}%</span>
                                    </div>
                                    <div style="width: 100%; height: 8px; background: rgba(17, 24, 39, 0.1); border-radius: 100px; margin-bottom: 20px; overflow: hidden;">
                                        <div style="width: {{ $course->progress }}%; height: 100%; background: #111827; border-radius: 100px;"></div>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div style="display: flex; align-items: center; gap: -8px;">
                                            <img src="https://ui-avatars.com/api/?name=AI+Tutor&background=random&color=fff&size=28" style="border-radius: 50%; border: 2px solid {{ $bgColor }}; position: relative; z-index: 3;" alt="Teacher">
                                            <div style="width: 28px; height: 28px; border-radius: 50%; background: #111827; color: #fff; font-size: 0.6rem; font-weight: 800; display: flex; align-items: center; justify-content: center; border: 2px solid {{ $bgColor }}; margin-left: -10px; position: relative; z-index: 1;">✨</div>
                                        </div>
                                        <button onclick="window.location.href='#'" style="background: #111827; color: #fff; border: none; padding: 10px 24px; border-radius: 100px; font-weight: 800; font-size: 0.85rem; cursor: pointer; box-shadow: 0 4px 14px rgba(17, 24, 39, 0.3); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Practice</button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Daily Tasks -->
                    <section class="db-section" style="margin-top: 32px;">
                        <div class="db-section-header">
                            <h2 class="db-section-title">Daily Tasks</h2>
                            <span class="db-tasks-meta">{{ now()->format('D, d M') }}</span>
                        </div>

                        <div class="db-tasks-list">
                            @foreach($dailyTasks as $task)
                            <div class="db-task-card" onclick="window.location.href='{{ $task['action_url'] }}'">
                                @php
                                    $bgColor = 'rgba(79, 70, 229, 0.15)';
                                    $color = '#818CF8';
                                    $svg = '<circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>'; // Default Play
                                    
                                    if ($task['resource_type'] === 'practice') {
                                        $bgColor = 'rgba(34, 197, 94, 0.15)';
                                        $color = '#34D399';
                                        $svg = '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>';
                                    } elseif ($task['resource_type'] === 'interactive') {
                                        $bgColor = 'rgba(59, 130, 246, 0.15)';
                                        $color = '#60A5FA';
                                        $svg = '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>';
                                    } elseif ($task['resource_type'] === 'reading') {
                                        $bgColor = 'rgba(244, 63, 94, 0.15)';
                                        $color = '#F472B6';
                                        $svg = '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>';
                                    }
                                @endphp
                                <div class="db-task-icon" style="background: {{ $bgColor }}; color: {{ $color }};">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        {!! $svg !!}
                                    </svg>
                                </div>
                                <div class="db-task-body">
                                    <p class="db-task-name">{{ $task['title'] }}</p>
                                </div>
                                <div class="db-task-points">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                    +{{ $task['points'] }} XP
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </section>

                </div>

                <!-- ── Right Panel ── -->
                <div class="db-right">

                    <!-- Level Card -->
                    <div class="db-level-card">
                        <div class="db-level-badge-wrap">
                            <span class="db-level-badge">
                                @if(auth()->user()->role === 'mentor') 👨‍🏫 Mentor @else 🎓 Student @endif
                            </span>
                        </div>
                        <h3 class="db-level-title">
                            @if(auth()->user()->role === 'mentor') Expert Level @else Level {{ auth()->user()->level ?? 1 }} @endif
                        </h3>
                        <p class="db-level-desc" style="margin-bottom: 12px;">
                            @if(auth()->user()->role === 'mentor')
                                You're shaping the future of 120+ students!
                            @else
                                You have <strong id="user-xp-display">{{ auth()->user()->xp ?? 0 }} XP</strong>. Keep studying to reach the next level!
                            @endif
                        </p>
                        @if(auth()->user()->role !== 'mentor')
                        <div class="db-level-progress-wrap" style="width: 100%; margin-bottom: 20px; background: rgba(255,255,255,0.15); height: 8px; border-radius: 100px; overflow: hidden; position: relative;">
                            <div class="db-level-progress-fill" style="width: {{ (auth()->user()->xp ?? 0) % 100 }}%; height: 100%; background: #ffffff; border-radius: 100px; transition: width 0.4s ease;"></div>
                        </div>
                        @endif
                        <a href="#" class="db-level-show">View Progress →</a>
                    </div>

                    <!-- Cognitive Heatmap Grid -->
                    <div class="db-widget" style="padding: 24px; border-radius: 24px; border: none; background: #C1E1FF; box-shadow: 0 8px 24px rgba(0,0,0,0.04);">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <h4 class="db-widget-title" style="margin: 0; font-family: 'Outfit', sans-serif; font-size: 1.1rem; font-weight: 800; color: #111827;">Weekly Progress</h4>
                            <span style="font-size: 0.68rem; color: #ffffff; font-weight: 700; background: #111827; padding: 4px 10px; border-radius: 20px;">
                                Heatmap Active
                            </span>
                        </div>
                        
                        <!-- Heatmap Container -->
                        <div style="display: flex; gap: 6px; align-items: flex-start; justify-content: flex-start; width: 100%; overflow-x: auto; padding-bottom: 6px; scrollbar-width: none;">
                            
                            <!-- Day Labels (left column) -->
                            <div style="display: flex; flex-direction: column; gap: 3px; font-size: 0.65rem; color: rgba(17, 24, 39, 0.6); padding-top: 15px; text-align: right; width: 22px; flex-shrink: 0; font-weight: 600;">
                                <span style="height: 10px; line-height: 10px;">Mon</span>
                                <span style="height: 10px; line-height: 10px; visibility: hidden;">Tue</span>
                                <span style="height: 10px; line-height: 10px;">Wed</span>
                                <span style="height: 10px; line-height: 10px; visibility: hidden;">Thu</span>
                                <span style="height: 10px; line-height: 10px;">Fri</span>
                                <span style="height: 10px; line-height: 10px; visibility: hidden;">Sat</span>
                                <span style="height: 10px; line-height: 10px; visibility: hidden;">Sun</span>
                            </div>
                            
                            <!-- Columns (Weeks) -->
                            <div style="display: flex; gap: 3px;">
                                @foreach($weeks as $wIndex => $week)
                                <div style="display: flex; flex-direction: column; gap: 3px;">
                                    
                                    <!-- Optional Month Label above the first day of the week -->
                                    <span style="font-size: 0.6rem; color: rgba(17, 24, 39, 0.6); height: 12px; line-height: 12px; text-align: center; display: block; overflow: visible; white-space: nowrap; margin-bottom: 1px; font-weight: 600;">
                                        @if($wIndex === 0 || $week[0]['month_name'] !== $weeks[$wIndex-1][0]['month_name'])
                                            {{ $week[0]['month_name'] }}
                                        @else
                                            &nbsp;
                                        @endif
                                    </span>
                                    
                                    @foreach($week as $day)
                                        @php
                                            // Colors based on Level (Vibrant Blue Theme)
                                            $color = '#f1f5f9'; // Level 0
                                            if ($day['level'] === 1) $color = '#dbeafe'; // Light Ice Blue
                                            elseif ($day['level'] === 2) $color = '#93c5fd'; // Soft Sky Blue
                                            elseif ($day['level'] === 3) $color = '#3b82f6'; // Vibrant Brand Blue
                                            elseif ($day['level'] === 4) $color = '#1e40af'; // Deep Royal Navy
                                        @endphp
                                        <div 
                                            class="heatmap-square"
                                            style="width: 10px; height: 10px; background-color: {{ $color }}; border-radius: 2px; cursor: pointer; transition: transform 0.1s; position: relative;"
                                            onmouseover="this.style.transform='scale(1.35)'; showHeatmapTooltip(event, '{{ $day['count'] }} activities on {{ $day['day_label'] }}')"
                                            onmouseout="this.style.transform='scale(1)'; hideHeatmapTooltip()"
                                        ></div>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Legend -->
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 12px; border-top: 1px dashed #f1f5f9; padding-top: 10px;">
                            <span style="font-size: 0.72rem; color: #64748b; font-weight: 500;">
                                Total Actions: <strong>{{ $totalActivitiesCount }}</strong>
                            </span>
                            <div style="display: flex; align-items: center; gap: 3px; font-size: 0.65rem; color: #94a3b8;">
                                <span>Less</span>
                                <div style="width: 8px; height: 8px; background: #f1f5f9; border-radius: 1px;"></div>
                                <div style="width: 8px; height: 8px; background: #dbeafe; border-radius: 1px;"></div>
                                <div style="width: 8px; height: 8px; background: #93c5fd; border-radius: 1px;"></div>
                                <div style="width: 8px; height: 8px; background: #3b82f6; border-radius: 1px;"></div>
                                <div style="width: 8px; height: 8px; background: #1e40af; border-radius: 1px;"></div>
                                <span>More</span>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Heatmap Tooltip Element -->
                    <div id="heatmap-tooltip" style="display: none; position: fixed; background: rgba(15, 23, 42, 0.95); color: #fff; padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 500; pointer-events: none; z-index: 9999; box-shadow: 0 4px 12px rgba(0,0,0,0.15); backdrop-filter: blur(4px);"></div>

                    <script>
                        function showHeatmapTooltip(e, text) {
                            const tooltip = document.getElementById('heatmap-tooltip');
                            tooltip.innerText = text;
                            tooltip.style.display = 'block';
                            tooltip.style.left = (e.clientX + 12) + 'px';
                            tooltip.style.top = (e.clientY - 12) + 'px';
                        }
                        function hideHeatmapTooltip() {
                            document.getElementById('heatmap-tooltip').style.display = 'none';
                        }
                    </script>

                    <!-- XP Shop Widget -->
                    <div class="db-widget" style="padding: 24px; border-radius: 24px; border: none; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); box-shadow: 0 8px 24px rgba(0,0,0,0.04); margin-bottom: 24px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                            <h4 class="db-widget-title" style="margin: 0; font-family: 'Outfit', sans-serif; font-size: 1.1rem; font-weight: 800; color: #111827;">Theme Shop</h4>
                            <span style="font-size: 0.72rem; color: #4F46E5; font-weight: 700; background: #EEF2F6; padding: 4px 10px; border-radius: 20px; display: flex; align-items: center; gap: 4px;">
                                🪙 <span id="shop-xp-balance">{{ auth()->user()->xp ?? 0 }}</span> XP
                            </span>
                        </div>

                        <!-- Themes Row -->
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @php
                                $unlockedThemes = auth()->user()->unlocked_themes ?? ['default'];
                                if (!is_array($unlockedThemes)) {
                                    $unlockedThemes = ['default'];
                                }
                                $activeTheme = auth()->user()->active_theme ?? 'default';

                                $shopThemes = [
                                    'default' => ['name' => 'Default Class', 'cost' => 0, 'gradient' => 'linear-gradient(135deg, #FAF4EB 0%, #E2E8F0 100%)', 'badge' => 'Classic'],
                                    'sakura' => ['name' => 'Sakura Night', 'cost' => 200, 'gradient' => 'linear-gradient(135deg, #261229 0%, #EC4899 100%)', 'badge' => 'Velvet'],
                                    'forest' => ['name' => 'Forest Zen', 'cost' => 400, 'gradient' => 'linear-gradient(135deg, #24352A 0%, #8EBA9D 100%)', 'badge' => 'Sage'],
                                    'cyberpunk' => ['name' => 'Cyberpunk Focus', 'cost' => 600, 'gradient' => 'linear-gradient(135deg, #0E041A 0%, #00F2FE 100%)', 'badge' => 'Neon'],
                                ];
                            @endphp

                            @foreach($shopThemes as $key => $theme)
                            <div class="shop-theme-card" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 16px; background: rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.04)'" onmouseout="this.style.background='rgba(0,0,0,0.02)'">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <!-- Preview Circle -->
                                    <div style="width: 28px; height: 28px; border-radius: 50%; background: {{ $theme['gradient'] }}; border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); flex-shrink: 0;"></div>
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-size: 0.85rem; font-weight: 700; color: #111827; line-height: 1.2;">{{ $theme['name'] }}</span>
                                        <span style="font-size: 0.68rem; color: #64748B; font-weight: 500;">{{ $theme['badge'] }}</span>
                                    </div>
                                </div>

                                <div id="theme-btn-container-{{ $key }}">
                                    @if($activeTheme === $key)
                                        <span style="font-size: 0.72rem; color: #059669; background: #ECFDF5; padding: 6px 14px; border-radius: 100px; font-weight: 800; border: 1px solid #A7F3D0;">Active</span>
                                    @elseif(in_array($key, $unlockedThemes))
                                        <button onclick="activateTheme('{{ $key }}')" style="background: #111827; color: #fff; border: none; padding: 6px 14px; border-radius: 100px; font-weight: 800; font-size: 0.72rem; cursor: pointer; transition: transform 0.1s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Apply</button>
                                    @else
                                        <button onclick="purchaseTheme('{{ $key }}', {{ $theme['cost'] }})" style="background: #4F46E5; color: #fff; border: none; padding: 6px 14px; border-radius: 100px; font-weight: 800; font-size: 0.72rem; cursor: pointer; transition: transform 0.1s; display: flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                            <span>🔓</span> {{ $theme['cost'] }} XP
                                        </button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Recent Updates -->
                    <div class="db-widget">
                        <h4 class="db-widget-title">Recent Updates</h4>
                        <div class="db-updates-list">
                            @forelse($recentUpdates as $update)
                            <div class="db-update-item" style="display: flex; align-items: center; justify-content: space-between; width: 100%; gap: 8px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    @php
                                        $color = '#111827'; // Dark
                                        if (str_contains($update->type, 'step')) {
                                            $color = '#065f46'; // Dark Green
                                        } elseif (str_contains($update->type, 'lounge')) {
                                            $color = '#1e3a8a'; // Dark Blue
                                        } elseif (str_contains($update->type, 'generated')) {
                                            $color = '#b45309'; // Dark Amber
                                        }
                                    @endphp
                                    <div class="db-update-dot" style="background:{{ $color }}; flex-shrink: 0; width: 8px; height: 8px; border-radius: 50%;"></div>
                                    <span style="font-size: 0.85rem; color: #111827; font-weight: 600; line-height: 1.3;">{{ $update->description }}</span>
                                </div>
                                <span style="font-size: 0.72rem; color: rgba(17, 24, 39, 0.6); font-weight: 600; white-space: nowrap; flex-shrink: 0;">{{ $update->created_at->diffForHumans() }}</span>
                            </div>
                            @empty
                            <div class="db-update-item" style="color: rgba(17, 24, 39, 0.7); font-size: 0.85rem; font-weight: 600; padding: 12px 0;">
                                No recent updates. Start learning to record milestones!
                            </div>
                            @endforelse
                        </div>
                        <a href="#" class="db-see-all" style="color: #111827; font-weight: 700; text-decoration: none; font-size: 0.85rem;">See all →</a>
                    </div>

                </div>
            </div><!-- /db-content-grid -->
        </div><!-- /db-content -->
    </div><!-- /db-main -->

</div><!-- /db-shell -->

<script>
// Smooth course scroll
document.getElementById('scroll-right')?.addEventListener('click', () => {
    document.getElementById('courses-row').scrollBy({ left: 240, behavior: 'smooth' });
});
document.getElementById('scroll-left')?.addEventListener('click', () => {
    document.getElementById('courses-row').scrollBy({ left: -240, behavior: 'smooth' });
});

// Active nav highlight
document.querySelectorAll('.db-nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
        if (this.tagName === 'A') {
            document.querySelectorAll('.db-nav-item').forEach(i => i.classList.remove('active'));
            this.classList.add('active');
        }
    });
});

// Instant course filtering/search
document.getElementById('db-search')?.addEventListener('input', function(e) {
    const query = e.target.value.toLowerCase().trim();
    const courseCards = document.querySelectorAll('.db-course-card');
    courseCards.forEach(card => {
        const name = card.querySelector('.db-course-name')?.textContent.toLowerCase() || '';
        const sub = card.querySelector('.db-course-sub')?.textContent.toLowerCase() || '';
        if (name.includes(query) || sub.includes(query)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
});

// Toggle notifications dropdown
const bellBtn = document.getElementById('db-bell');
const bellDropdown = document.getElementById('db-bell-dropdown');
bellBtn?.addEventListener('click', function(e) {
    e.stopPropagation();
    if (bellDropdown) {
        bellDropdown.style.display = bellDropdown.style.display === 'none' ? 'block' : 'none';
    }
});
document.addEventListener('click', function() {
    if (bellDropdown) {
        bellDropdown.style.display = 'none';
    }
});
bellDropdown?.addEventListener('click', function(e) {
    e.stopPropagation();
});

// Shop Theme management
window.unlockedThemesState = {!! json_encode($unlockedThemes) !!};

function triggerConfetti() {
    const canvas = document.getElementById('theme-celebration-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    let particles = [];
    const colors = ['#FF007F', '#00F2FE', '#EC4899', '#4F46E5', '#10B981', '#F59E0B'];

    for (let i = 0; i < 150; i++) {
        particles.push({
            x: canvas.width / 2,
            y: canvas.height / 2,
            radius: Math.random() * 6 + 4,
            color: colors[Math.floor(Math.random() * colors.length)],
            vx: (Math.random() - 0.5) * 15,
            vy: (Math.random() - 0.7) * 20 - 5,
            alpha: 1,
            decay: Math.random() * 0.015 + 0.01
        });
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        let active = false;

        particles.forEach(p => {
            if (p.alpha > 0) {
                active = true;
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.5; // gravity
                p.alpha -= p.decay;

                ctx.save();
                ctx.globalAlpha = p.alpha;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fillStyle = p.color;
                ctx.fill();
                ctx.restore();
            }
        });

        if (active) {
            requestAnimationFrame(animate);
        } else {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }
    }

    animate();
}

function purchaseTheme(themeKey, cost) {
    if (!confirm(`Unlock this custom dashboard theme for ${cost} XP?`)) {
        return;
    }

    fetch('{{ route('shop.purchase') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ theme: themeKey })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Celebrate!
            triggerConfetti();
            
            // Switch body classes instantly
            document.body.className = 'db-body theme-' + themeKey;

            // Update user XP display
            const xpDisplay = document.getElementById('user-xp-display');
            if (xpDisplay) xpDisplay.innerHTML = data.xp + ' XP';
            
            const shopXpBalance = document.getElementById('shop-xp-balance');
            if (shopXpBalance) shopXpBalance.innerText = data.xp;

            // Update buttons dynamically
            updateShopButtons(themeKey, data.unlocked_themes);
        } else {
            alert(data.message || 'Failed to purchase theme');
        }
    })
    .catch(err => {
        console.error(err);
        alert('An error occurred during transaction.');
    });
}

function activateTheme(themeKey) {
    fetch('{{ route('shop.activate') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ theme: themeKey })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Switch body classes instantly
            document.body.className = 'db-body theme-' + themeKey;

            // Update buttons dynamically
            updateShopButtons(themeKey, null);
        } else {
            alert(data.message || 'Failed to activate theme');
        }
    })
    .catch(err => {
        console.error(err);
        alert('An error occurred during activation.');
    });
}

function updateShopButtons(activeTheme, unlockedList) {
    const themes = {
        'default': { name: 'Default Class', cost: 0 },
        'sakura': { name: 'Sakura Night', cost: 200 },
        'forest': { name: 'Forest Zen', cost: 400 },
        'cyberpunk': { name: 'Cyberpunk Focus', cost: 600 }
    };

    if (unlockedList) {
        window.unlockedThemesState = unlockedList;
    }

    Object.keys(themes).forEach(key => {
        const container = document.getElementById('theme-btn-container-' + key);
        if (!container) return;

        if (activeTheme === key) {
            container.innerHTML = `<span style="font-size: 0.72rem; color: #059669; background: #ECFDF5; padding: 6px 14px; border-radius: 100px; font-weight: 800; border: 1px solid #A7F3D0;">Active</span>`;
        } else if (window.unlockedThemesState.includes(key)) {
            container.innerHTML = `<button onclick="activateTheme('${key}')" style="background: #111827; color: #fff; border: none; padding: 6px 14px; border-radius: 100px; font-weight: 800; font-size: 0.72rem; cursor: pointer; transition: transform 0.1s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Apply</button>`;
        } else {
            container.innerHTML = `<button onclick="purchaseTheme('${key}', ${themes[key].cost})" style="background: #4F46E5; color: #fff; border: none; padding: 6px 14px; border-radius: 100px; font-weight: 800; font-size: 0.72rem; cursor: pointer; transition: transform 0.1s; display: flex; align-items: center; gap: 4px;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"><span>🔓</span> ${themes[key].cost} XP</button>`;
        }
    });
}
</script>

<canvas id="theme-celebration-canvas"></canvas>

</body>
</html>

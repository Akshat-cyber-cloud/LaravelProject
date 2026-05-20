@props([
    'title' => 'LearnBridge',
    'headline' => 'Bridge the gap<br>in learning & growth',
    'subline' => 'Empower every student',
    'mode' => 'login'
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'LearnBridge' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">

@if($mode === 'onboarding')
    <div class="auth-onboarding-container">
        {{ $slot }}
    </div>
@else
<div class="auth-layout {{ $mode === 'register' ? 'right-panel-active' : '' }}" id="auth-container">

    <!-- Close / Return to Home Button -->
    <a href="{{ route('home') }}" class="auth-close-btn" aria-label="Close and return to home page">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </a>

    <!-- ─── LEFT PANEL: Premium Sliding Mesh Gradient Banner ─── -->
    <div class="auth-left" id="sliding-banner">
        <div class="auth-left-inner">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="auth-logo">
                <svg width="28" height="28" viewBox="0 0 120 120" fill="none">
                    <defs>
                        <mask id="al-mask">
                            <g transform="translate(60,60)">
                                <rect x="-13" y="-52" width="26" height="104" rx="13" fill="white"/>
                                <rect x="-13" y="-52" width="26" height="104" rx="13" fill="white" transform="rotate(60)"/>
                                <rect x="-13" y="-52" width="26" height="104" rx="13" fill="white" transform="rotate(120)"/>
                            </g>
                        </mask>
                    </defs>
                    <g mask="url(#al-mask)">
                        <rect width="120" height="120" fill="#FFFFFF"/>
                        <path d="M-10,30 C20,10 50,40 80,20 S120,35 140,20" stroke="#3b82f6" stroke-width="5" fill="none"/>
                        <path d="M-10,55 C20,35 50,65 80,45 S120,60 140,45" stroke="#3b82f6" stroke-width="5" fill="none"/>
                    </g>
                </svg>
                <span>LearnBridge</span>
            </a>

            <!-- Text Content -->
            <div class="auth-left-content">
                <p class="auth-subline">{{ $subline ?? 'Empower every student' }}</p>
                <h1 class="auth-headline">{!! $headline ?? 'Bridge the gap<br>in learning & growth' !!}</h1>
            </div>

            <!-- Bottom Partners -->
            <div class="auth-partners-wrap">
                <p class="auth-partners-title">Integrated with</p>
                <div class="auth-partners-logos">
                    <div class="partner-logo">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/></svg>
                        <span>Classroom</span>
                    </div>
                    <div class="partner-logo">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="M12 6v12M6 12h12"/><circle cx="12" cy="12" r="2" fill="currentColor"/></svg>
                        <span>Canvas LMS</span>
                    </div>
                    <div class="partner-logo">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>Moodle</span>
                    </div>
                    <div class="partner-logo">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                        <span>Zoom</span>
                    </div>
                    <div class="partner-logo">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>MS Teams</span>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- ─── LOGIN PANEL (Pre-rendered on Right) ─── -->
    <div class="auth-right login-container">
        <div class="auth-form-container">
            <div class="auth-form-header">
                <h2 class="auth-form-title">Get Started Now</h2>
                <p class="auth-form-sub font-sober">Please log in to your account to continue.</p>
            </div>

            @if ($errors->any() && $mode === 'login')
            <div class="auth-error-banner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form" id="login-form">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label for="login-email" class="form-label">Email address</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input
                            type="email"
                            id="login-email"
                            name="email"
                            value="{{ $mode === 'login' ? old('email') : '' }}"
                            placeholder="workmail@gmail.com"
                            autocomplete="email"
                            class="form-input"
                            required
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <div class="form-label">
                        <span>Password</span>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input
                            type="password"
                            id="login-password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            class="form-input"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('login-password', this)" tabindex="-1">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Keep logged in checkbox -->
                <div class="form-check">
                    <label class="check-label">
                        <input type="checkbox" name="remember" class="check-input" checked>
                        <span class="check-custom"></span>
                        <span>Keep me logged in on this device</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-auth-primary-full">
                    <span>Log in</span>
                </button>

                <!-- Switcher link (Slides to register side) -->
                <div class="auth-switcher-container">
                    <span class="switcher-text">Don't have an account? <a href="#" class="switcher-link" id="to-register-btn">Sign up</a></span>
                </div>


            </form>

            <!-- Dev Quick-Switch Login Card -->
            <div class="auth-demo-switcher-card">
                <p class="demo-switcher-title">💡 Demo Profiles (1-Click Login)</p>
                <div class="demo-switcher-grid">
                    <a href="{{ route('login') }}?switch_user=amit@learnbridge.com" class="demo-pill demo-student">
                        <span class="demo-pill-emoji">🎓</span>
                        <div class="demo-pill-info">
                            <span class="demo-pill-name">Amit (Student)</span>
                            <span class="demo-pill-sub">Strong Progress</span>
                        </div>
                    </a>
                    <a href="{{ route('login') }}?switch_user=priya@learnbridge.com" class="demo-pill demo-student">
                        <span class="demo-pill-emoji">🎓</span>
                        <div class="demo-pill-info">
                            <span class="demo-pill-name">Priya (Student)</span>
                            <span class="demo-pill-sub">Needs Attention</span>
                        </div>
                    </a>
                    <a href="{{ route('login') }}?switch_user=rahul@learnbridge.com" class="demo-pill demo-student">
                        <span class="demo-pill-emoji">🎓</span>
                        <div class="demo-pill-info">
                            <span class="demo-pill-name">Rahul (Student)</span>
                            <span class="demo-pill-sub">Underperforming</span>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- ─── REGISTER PANEL (Pre-rendered on Left) ─── -->
    <div class="auth-right register-container">
        <div class="auth-form-container">
            <div class="auth-form-header">
                <h2 class="auth-form-title">Get Started Now</h2>
                <p class="auth-form-sub font-sober">Please enter your details to create an account.</p>
            </div>

            @if ($errors->any() && $mode === 'register')
            <div class="auth-error-banner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="auth-form" id="register-form">
                @csrf

                <!-- Full Name -->
                <div class="form-group">
                    <label for="reg-name" class="form-label">Full name</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input
                            type="text"
                            id="reg-name"
                            name="name"
                            value="{{ $mode === 'register' ? old('name') : '' }}"
                            placeholder="Enter your name..."
                            autocomplete="name"
                            class="form-input"
                            required
                        >
                    </div>
                </div>

                <!-- Email address -->
                <div class="form-group">
                    <label for="reg-email" class="form-label">Email address</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input
                            type="email"
                            id="reg-email"
                            name="email"
                            value="{{ $mode === 'register' ? old('email') : '' }}"
                            placeholder="workmail@gmail.com"
                            autocomplete="email"
                            class="form-input"
                            required
                        >
                    </div>
                </div>

                <!-- Default role is student -->
                <input type="hidden" name="role" value="student">

                <!-- Password -->
                <div class="form-group">
                    <label for="reg-password" class="form-label">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input
                            type="password"
                            id="reg-password"
                            name="password"
                            placeholder="Min. 8 characters"
                            autocomplete="new-password"
                            class="form-input"
                            required
                            oninput="checkStrength(this.value)"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('reg-password', this)" tabindex="-1">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <!-- Password strength bar -->
                    <div class="strength-bar-wrap">
                        <div class="strength-bar" id="strength-bar"></div>
                    </div>
                    <span class="strength-label" id="strength-label"></span>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="reg-password-confirm" class="form-label">Confirm password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                        <input
                            type="password"
                            id="reg-password-confirm"
                            name="password_confirmation"
                            placeholder="Repeat your password"
                            autocomplete="new-password"
                            class="form-input"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('reg-password-confirm', this)" tabindex="-1">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Agree to Terms -->
                <div class="form-check">
                    <label class="check-label">
                        <input type="checkbox" class="check-input" required checked>
                        <span class="check-custom"></span>
                        <span>I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a></span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-auth-primary-full">
                    <span>Create Account</span>
                </button>

                <!-- Switcher link (Slides to login side) -->
                <div class="auth-switcher-container">
                    <span class="switcher-text">Already have an account? <a href="#" class="switcher-link" id="to-login-btn">Log in</a></span>
                </div>


            </form>
        </div>
    </div>

</div>
@endif

<!-- Ultra-smooth client-side state switcher script -->
<script>
    // Elements
    const container = document.getElementById('auth-container');
    const toRegisterBtn = document.getElementById('to-register-btn');
    const toLoginBtn = document.getElementById('to-login-btn');

    if (toRegisterBtn && toLoginBtn && container) {
        // Smooth switch to Register (slides blue side to right, form details shift left)
        toRegisterBtn.addEventListener('click', (e) => {
            e.preventDefault();
            container.classList.add('right-panel-active');
            // Instantly update URL to /register without reloading
            history.pushState({ mode: 'register' }, '', '{{ route('register') }}');
            document.title = "Create Account — LearnBridge";
        });

        // Smooth switch to Login (slides blue side to left, form details shift right)
        toLoginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            container.classList.remove('right-panel-active');
            // Instantly update URL to /login without reloading
            history.pushState({ mode: 'login' }, '', '{{ route('login') }}');
            document.title = "Sign In — LearnBridge";
        });

        // Handle browser back/forward buttons seamlessly
        window.addEventListener('popstate', (e) => {
            if (location.pathname.includes('register')) {
                container.classList.add('right-panel-active');
                document.title = "Create Account — LearnBridge";
            } else {
                container.classList.remove('right-panel-active');
                document.title = "Sign In — LearnBridge";
            }
        });
    }

    // Field visibility toggle helpers
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        
        if (isText) {
            btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
            btn.style.opacity = '0.5';
        } else {
            btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;
            btn.style.opacity = '1';
        }
    }

    // Password strength visualizer
    function checkStrength(val) {
        const bar = document.getElementById('strength-bar');
        const label = document.getElementById('strength-label');
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        const levels = [
            { pct: '0%',   color: 'transparent', text: '' },
            { pct: '25%',  color: '#EF4444', text: 'Weak' },
            { pct: '50%',  color: '#F97316', text: 'Fair' },
            { pct: '75%',  color: '#EAB308', text: 'Good' },
            { pct: '100%', color: '#22C55E', text: 'Strong' },
        ];
        bar.style.width = levels[score].pct;
        bar.style.background = levels[score].color;
        label.textContent = levels[score].text;
        label.style.color = levels[score].color;
    }

</script>

</body>
</html>

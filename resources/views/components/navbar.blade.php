<div class="container">
    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-logo">
            <div class="logo-icon">
                <div></div><div></div>
                <div></div><div></div>
            </div>
            LearnBridge
        </a>
        
        <div class="nav-links">
            <a href="#features">Features</a>
            <a href="#trust">Solutions</a>
            <a href="#community">Resources</a>
            <a href="#booking">Pricing</a>
        </div>
        
        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="sign-in">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-outline" style="cursor:pointer;border:none;background:none;font-family:inherit;">Sign out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="sign-in">Sign in</a>
                <a href="{{ route('register') }}" class="btn-outline">Get Started</a>
            @endauth
        </div>
    </nav>
</div>

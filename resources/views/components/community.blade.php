<section class="community-section text-center" id="community">
    <div class="container">
        <h2 class="community-title">Find Your Tribe,<br>Build Your Network.</h2>
        <p class="community-subtitle">Connect with like-minded students for fun, friendships, and future opportunities.</p>
        
        <div class="community-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-join">Go to Dashboard &rarr;</a>
                <a href="{{ route('network') }}" class="btn btn-outline btn-explore">
                    <div class="explore-avatars">
                        <!-- Real avatars for design -->
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80" alt="Student 1" class="avatar-sm">
                        <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=80&h=80&q=80" alt="Student 2" class="avatar-sm">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=80&h=80&q=80" alt="Student 3" class="avatar-sm">
                    </div>
                    Explore Communities
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary btn-join">Join for Free &rarr;</a>
                <a href="{{ route('register') }}" class="btn btn-outline btn-explore">
                    <div class="explore-avatars">
                        <!-- Real avatars for design -->
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&h=80&q=80" alt="Student 1" class="avatar-sm">
                        <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=80&h=80&q=80" alt="Student 2" class="avatar-sm">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=80&h=80&q=80" alt="Student 3" class="avatar-sm">
                    </div>
                    Explore Communities
                </a>
            @endauth
        </div>
    </div>
    
    <div class="community-visual">
        <img src="{{ asset('images/community_students.png') }}" class="community-image" alt="Friends standing together">
    </div>
</section>

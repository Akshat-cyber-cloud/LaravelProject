<section class="trust-section" id="trust">
    <div class="container relative">
        <h2 class="trust-title text-center">How to Build Trust on Our Platform</h2>
        
        <div class="trust-scatter-board">
            <!-- Connecting Animated Dashed Line -->
            <svg class="trust-path-svg" viewBox="0 0 1000 1000" preserveAspectRatio="none">
                <path d="M 200,100 C 400,200 800,250 800,350 C 800,500 200,550 200,650 C 200,800 800,850 800,900" 
                      fill="none" stroke="#E2E8F0" stroke-width="3" stroke-dasharray="10, 10" stroke-linecap="round" />
                <path id="animated-trust-path" d="M 200,100 C 400,200 800,250 800,350 C 800,500 200,550 200,650 C 200,800 800,850 800,900" 
                      fill="none" stroke="#3B82F6" stroke-width="3" stroke-dasharray="10, 10" stroke-linecap="round" />
            </svg>

            <!-- Card 1 -->
            <div class="trust-card tc-1 reveal-card">
                <div class="pin pin-orange"></div>
                <div class="tc-inner bg-orange-light">
                    <div class="tc-num text-orange">01</div>
                    <h3>Data Privacy First</h3>
                    <p>All student information is fully encrypted and stored securely, complying strictly with all educational data standards.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="trust-card tc-2 reveal-card">
                <div class="pin pin-blue"></div>
                <div class="tc-inner bg-blue-light">
                    <div class="tc-num text-blue">02</div>
                    <h3>Proven Methodology</h3>
                    <p>Our remedial strategies are designed by expert educators and backed by decades of pedagogical research and results.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="trust-card tc-3 reveal-card">
                <div class="pin pin-purple"></div>
                <div class="tc-inner bg-purple-light">
                    <div class="tc-num text-purple">03</div>
                    <h3>Real-time Alerts</h3>
                    <p>Never miss a critical learning gap. The system instantly notifies you when a student requires immediate attention.</p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="trust-card tc-4 reveal-card">
                <div class="pin pin-orange"></div>
                <div class="tc-inner bg-orange-light">
                    <div class="tc-num text-orange">04</div>
                    <h3>Educator Tested</h3>
                    <p>Thousands of teachers have successfully used our innovative tools to uplift slow learners and build long-term capacity.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Simple Script for Scroll Animations -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = { threshold: 0.3 };
        
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal-card').forEach(card => {
            cardObserver.observe(card);
        });

        // Line Drawing
        const path = document.getElementById('animated-trust-path');
        const pathLength = path.getTotalLength();
        
        path.style.strokeDasharray = pathLength + ' ' + pathLength;
        path.style.strokeDashoffset = pathLength;
        
        const lineObserver = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                path.style.transition = 'stroke-dashoffset 2.5s ease-in-out';
                path.style.strokeDashoffset = '0';
            }
        }, { threshold: 0.1 });
        
        lineObserver.observe(document.querySelector('.trust-scatter-board'));
    });
</script>

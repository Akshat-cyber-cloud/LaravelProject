<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'LearnBridge | Remedial Education Platform' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Lenis Smooth Scroll -->
    <script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>

    <!-- Vite Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased loading-locked">
    
    <!-- Beautiful App Splash Loader -->
    <div id="app-loader">
        <div class="loader-bg-glows">
            <div class="loader-glow loader-glow-1"></div>
            <div class="loader-glow loader-glow-2"></div>
        </div>
        <div class="loader-content">
            <!-- 4-Square Grid Logo Animation -->
            <div class="loader-logo">
                <div class="logo-square sq-1"></div>
                <div class="logo-square sq-2"></div>
                <div class="logo-square sq-3"></div>
                <div class="logo-square sq-4"></div>
            </div>
            
            <!-- Animated Heading -->
            <h1 class="loader-heading">
                <span>L</span><span>e</span><span>a</span><span>r</span><span>n</span><span>B</span><span>r</span><span>i</span><span>d</span><span>g</span><span>e</span>
            </h1>
            
            <!-- Elegant Subtitle -->
            <p class="loader-subtitle">Where curiosity meets mentorship</p>
            
            <!-- Neon Progress Bar Container -->
            <div class="loader-progress-wrap">
                <div class="loader-progress-bar"></div>
            </div>
        </div>
    </div>
    
    <main>
        {{ $slot }}
    </main>

    <script>
        lucide.createIcons();

        // High-fidelity loader controller
        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.getElementById('app-loader');
            const progressBar = document.querySelector('.loader-progress-bar');
            
            // Instantly trigger progress bar filling over a smooth 2-second timeline
            if (progressBar) {
                // Remove CSS transition rule if any, then force repaint
                progressBar.style.transition = 'none';
                progressBar.style.width = '0%';
                progressBar.offsetHeight; // Force reflow
                
                // Trigger transition
                progressBar.style.transition = 'width 2.0s cubic-bezier(0.25, 0.8, 0.25, 1)';
                progressBar.style.width = '100%';
            }
            
            // Guarantee that the splash loader stays active for exactly 2 seconds
            setTimeout(() => {
                if (loader) {
                    loader.classList.add('loader-loaded');
                }
                document.body.classList.remove('loading-locked');
                document.body.classList.add('loaded-active');
                
                // Initialize Lenis after loader finishes to ensure smooth rendering
                const lenis = new Lenis({
                    duration: 1.2,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    infinite: false,
                    smoothWheel: true,
                    smoothTouch: false
                });

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }

                requestAnimationFrame(raf);

                // Smooth scroll to anchors via Lenis
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        const targetId = this.getAttribute('href');
                        if (targetId === '#') return;
                        const target = document.querySelector(targetId);
                        if (target) {
                            e.preventDefault();
                            lenis.scrollTo(target);
                        }
                    });
                });
            }, 2100); // 2000ms load time + 100ms fade buffer for elite transition
        });
    </script>
</body>
</html>

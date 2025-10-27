<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FestivaVerse X - Celebrate Every Moment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #000000 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        #particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            animation: float 15s infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(50px);
                opacity: 0;
            }
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(138, 43, 226, 0.4);
        }
        
        .neon-text {
            text-shadow: 0 0 10px rgba(138, 43, 226, 0.8),
                         0 0 20px rgba(138, 43, 226, 0.6),
                         0 0 30px rgba(138, 43, 226, 0.4);
        }
        
        .btn-neon {
            box-shadow: 0 0 20px rgba(138, 43, 226, 0.6);
            transition: all 0.3s ease;
        }
        
        .btn-neon:hover {
            box-shadow: 0 0 30px rgba(138, 43, 226, 0.9);
            transform: scale(1.05);
        }
        
        .floating-nav {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(138, 43, 226, 0.3);
        }
    </style>
</head>
<body class="text-white">
    <!-- Particle Background -->
    <div id="particles"></div>
    
    <!-- Floating Navigation -->
    <nav class="floating-nav fixed top-0 left-0 right-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold neon-text">
                    <i class="fas fa-star mr-2"></i>FestivaVerse X
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="#features" class="hover:text-purple-400 transition">Features</a>
                    <a href="#about" class="hover:text-purple-400 transition">About</a>
                    <a href="#contact" class="hover:text-purple-400 transition">Contact</a>
                </div>
                <div class="flex space-x-3">
                    <a href="login.php" class="px-4 py-2 rounded-lg border border-purple-500 hover:bg-purple-500 transition">
                        Login
                    </a>
                    <a href="signup.php" class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 btn-neon transition">
                        Sign Up
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="relative z-10 min-h-screen flex items-center justify-center pt-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-6xl md:text-8xl font-bold mb-6 neon-text animate-pulse">
                FestivaVerse X
            </h1>
            <p class="text-xl md:text-3xl mb-8 text-purple-200">
                Celebrate Every Moment with AI-Powered Greetings
            </p>
            <p class="text-lg md:text-xl mb-12 max-w-2xl mx-auto text-gray-300">
                Create stunning festival greetings, play games, connect with the world, 
                and make every celebration unforgettable with cutting-edge AI technology.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="signup.php" class="px-8 py-4 text-lg rounded-lg bg-gradient-to-r from-purple-600 to-pink-600 btn-neon font-semibold">
                    <i class="fas fa-rocket mr-2"></i>Get Started Free
                </a>
                <a href="#features" class="px-8 py-4 text-lg rounded-lg border-2 border-purple-500 hover:bg-purple-500/20 transition font-semibold">
                    <i class="fas fa-play-circle mr-2"></i>Explore Features
                </a>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section id="features" class="relative z-10 py-20">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-16 neon-text">
                Amazing Features
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- AI Wish Studio -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="text-5xl mb-4 text-purple-400">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">AI Wish Studio</h3>
                    <p class="text-gray-300 mb-4">
                        Generate personalized festival wishes using advanced AI. 
                        Perfect messages for every occasion.
                    </p>
                    <a href="signup.php" class="text-purple-400 hover:text-purple-300 font-semibold">
                        Try Now <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <!-- Greeting Creator -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="text-5xl mb-4 text-pink-400">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Greeting Creator</h3>
                    <p class="text-gray-300 mb-4">
                        Design beautiful greeting cards with templates, stickers, 
                        and custom text for any festival.
                    </p>
                    <a href="signup.php" class="text-pink-400 hover:text-pink-300 font-semibold">
                        Create Now <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <!-- Games -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="text-5xl mb-4 text-yellow-400">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Festival Games</h3>
                    <p class="text-gray-300 mb-4">
                        Play exciting games, earn coins, unlock badges, 
                        and compete on global leaderboards.
                    </p>
                    <a href="signup.php" class="text-yellow-400 hover:text-yellow-300 font-semibold">
                        Play Now <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <!-- World Map -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="text-5xl mb-4 text-green-400">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">World Map</h3>
                    <p class="text-gray-300 mb-4">
                        Explore festivals worldwide, discover cultural celebrations, 
                        and connect with global communities.
                    </p>
                    <a href="signup.php" class="text-green-400 hover:text-green-300 font-semibold">
                        Explore <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
    <section class="relative z-10 py-20">
        <div class="container mx-auto px-4">
            <div class="glass-card rounded-2xl p-12">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-4xl md:text-5xl font-bold text-purple-400 mb-2">10K+</div>
                        <div class="text-gray-300">Active Users</div>
                    </div>
                    <div>
                        <div class="text-4xl md:text-5xl font-bold text-pink-400 mb-2">50K+</div>
                        <div class="text-gray-300">Greetings Created</div>
                    </div>
                    <div>
                        <div class="text-4xl md:text-5xl font-bold text-yellow-400 mb-2">100+</div>
                        <div class="text-gray-300">Festivals Covered</div>
                    </div>
                    <div>
                        <div class="text-4xl md:text-5xl font-bold text-green-400 mb-2">150+</div>
                        <div class="text-gray-300">Countries</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="relative z-10 py-20 mb-20">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 neon-text">
                Ready to Celebrate?
            </h2>
            <p class="text-xl mb-8 text-gray-300 max-w-2xl mx-auto">
                Join thousands of users creating magical moments. Start your journey today!
            </p>
            <a href="signup.php" class="inline-block px-10 py-5 text-xl rounded-lg bg-gradient-to-r from-purple-600 to-pink-600 btn-neon font-semibold">
                <i class="fas fa-star mr-2"></i>Join FestivaVerse X Now
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="relative z-10 bg-black/50 py-8 border-t border-purple-500/30">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-400">
                &copy; 2025 FestivaVerse X. All rights reserved.
            </p>
            <div class="mt-4 flex justify-center space-x-6">
                <a href="#" class="text-gray-400 hover:text-purple-400 transition">
                    <i class="fab fa-facebook text-2xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-purple-400 transition">
                    <i class="fab fa-twitter text-2xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-purple-400 transition">
                    <i class="fab fa-instagram text-2xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-purple-400 transition">
                    <i class="fab fa-youtube text-2xl"></i>
                </a>
            </div>
        </div>
    </footer>
    
    <!-- Particle Animation Script -->
    <script>
        // Create particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                const size = Math.random() * 5 + 2;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                
                particlesContainer.appendChild(particle);
            }
        }
        
        createParticles();
        
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon - Property Bazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        
        @keyframes slideInUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .gradient-bg {
            background: linear-gradient(-45deg, #E31837, #764ba2, #667eea, #E31837);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        .pulse-animation {
            animation: pulse 3s ease-in-out infinite;
        }
        
        .slide-up {
            animation: slideInUp 1s ease-out forwards;
        }
        
        .fade-in {
            animation: fadeIn 1.5s ease-in forwards;
        }
        
        .bounce-animation {
            animation: bounce 2s ease-in-out infinite;
        }
        
        .countdown-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center overflow-y-auto relative">
    
    <!-- Floating shapes background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-10 rounded-full float-animation"></div>
        <div class="absolute top-40 right-20 w-16 h-16 bg-white opacity-10 rounded-lg float-animation" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-32 left-1/4 w-24 h-24 bg-white opacity-10 rounded-full float-animation" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-20 right-1/3 w-12 h-12 bg-white opacity-10 float-animation" style="animation-delay: 1.5s;"></div>
        <div class="absolute top-1/3 right-10 w-32 h-32 bg-white opacity-5 rounded-full float-animation" style="animation-delay: 0.5s;"></div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            
            <!-- Logo Section -->
            <div class="mb-8 slide-up">
                <div class="w-32 h-32 mx-auto mb-6 glass-effect rounded-full flex items-center justify-center pulse-animation shadow-2xl">
                    <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black text-white mb-4 tracking-tight">
                    Property Bazaar
                </h1>
                <div class="inline-block px-6 py-2 glass-effect rounded-full">
                    <p class="text-white text-sm md:text-base font-semibold">Your Dream Home Marketplace</p>
                </div>
            </div>

            <!-- Coming Soon Text -->
            <div class="mb-12 fade-in" style="animation-delay: 0.3s;">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4">
                    Something Amazing is Coming Soon
                </h2>
                <p class="text-white text-lg md:text-xl opacity-90 max-w-2xl mx-auto">
                    We're working hard to bring you the best property marketplace experience. Get ready to find your dream home!
                </p>
            </div>

            <!-- Countdown Timer -->
            <div class="mb-12 fade-in" style="animation-delay: 0.6s;">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto">
                    <div class="countdown-box rounded-2xl p-6 shadow-2xl">
                        <div class="text-4xl md:text-5xl font-bold text-white mb-2" id="days">00</div>
                        <div class="text-white text-sm md:text-base opacity-80 uppercase tracking-wider">Days</div>
                    </div>
                    <div class="countdown-box rounded-2xl p-6 shadow-2xl">
                        <div class="text-4xl md:text-5xl font-bold text-white mb-2" id="hours">00</div>
                        <div class="text-white text-sm md:text-base opacity-80 uppercase tracking-wider">Hours</div>
                    </div>
                    <div class="countdown-box rounded-2xl p-6 shadow-2xl">
                        <div class="text-4xl md:text-5xl font-bold text-white mb-2" id="minutes">00</div>
                        <div class="text-white text-sm md:text-base opacity-80 uppercase tracking-wider">Minutes</div>
                    </div>
                    <div class="countdown-box rounded-2xl p-6 shadow-2xl">
                        <div class="text-4xl md:text-5xl font-bold text-white mb-2" id="seconds">00</div>
                        <div class="text-white text-sm md:text-base opacity-80 uppercase tracking-wider">Seconds</div>
                    </div>
                </div>
            </div>

            <!-- Notify Me Form -->
            <div class="mb-12 fade-in" style="animation-delay: 0.9s;">
                <div class="max-w-md mx-auto">
                    <h3 class="text-white text-xl md:text-2xl font-semibold mb-4">Get Notified When We Launch</h3>
                    <form class="flex flex-col sm:flex-row gap-3" id="notifyForm">
                        <input 
                            type="email" 
                            placeholder="Enter your email" 
                            class="flex-1 px-6 py-4 rounded-full bg-white bg-opacity-20 backdrop-blur-lg border border-white border-opacity-30 text-white placeholder-white placeholder-opacity-70 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition"
                            required
                        >
                        <button 
                            type="submit" 
                            class="px-8 py-4 bg-white text-purple-600 font-bold rounded-full hover:bg-opacity-90 transition transform hover:scale-105 shadow-xl"
                        >
                            Notify Me
                        </button>
                    </form>
                    <p class="text-white text-sm opacity-70 mt-3">We'll never share your email with anyone else.</p>
                </div>
            </div>

            <!-- Features Preview -->
            <div class="mb-12 fade-in" style="animation-delay: 1.2s;">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <div class="glass-effect rounded-2xl p-6 hover:bg-opacity-20 transition transform hover:scale-105">
                        <div class="w-16 h-16 mx-auto mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                            </svg>
                        </div>
                        <h4 class="text-white text-lg font-bold mb-2">Smart Search</h4>
                        <p class="text-white text-sm opacity-80">Find your perfect property with AI-powered search</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-6 hover:bg-opacity-20 transition transform hover:scale-105">
                        <div class="w-16 h-16 mx-auto mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h4 class="text-white text-lg font-bold mb-2">Verified Listings</h4>
                        <p class="text-white text-sm opacity-80">All properties verified for authenticity</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-6 hover:bg-opacity-20 transition transform hover:scale-105">
                        <div class="w-16 h-16 mx-auto mb-4 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                            </svg>
                        </div>
                        <h4 class="text-white text-lg font-bold mb-2">Market Insights</h4>
                        <p class="text-white text-sm opacity-80">Real-time property market analytics</p>
                    </div>
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="fade-in" style="animation-delay: 1.5s;">
                <p class="text-white text-lg mb-4">Follow us for updates</p>
                <div class="flex justify-center gap-4">
                    <a href="#" class="w-12 h-12 glass-effect rounded-full flex items-center justify-center hover:bg-white hover:bg-opacity-30 transition transform hover:scale-110">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-12 h-12 glass-effect rounded-full flex items-center justify-center hover:bg-white hover:bg-opacity-30 transition transform hover:scale-110">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-12 h-12 glass-effect rounded-full flex items-center justify-center hover:bg-white hover:bg-opacity-30 transition transform hover:scale-110">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-12 h-12 glass-effect rounded-full flex items-center justify-center hover:bg-white hover:bg-opacity-30 transition transform hover:scale-110">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>



    <script>
        // Countdown Timer - Set to 3 days from now
        const launchDate = new Date(Date.now() + (3 * 24 * 60 * 60 * 1000)).getTime();
        
        function updateCountdown() {
            const now = new Date().getTime();
            const distance = launchDate - now;
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
            
            if (distance < 0) {
                clearInterval(countdownInterval);
                document.getElementById('days').textContent = '00';
                document.getElementById('hours').textContent = '00';
                document.getElementById('minutes').textContent = '00';
                document.getElementById('seconds').textContent = '00';
            }
        }
        
        const countdownInterval = setInterval(updateCountdown, 1000);
        updateCountdown();
        
        // Form submission
        document.getElementById('notifyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
            // Here you would typically send the email to your backend
            alert('Thank you! We will notify you at ' + email + ' when we launch!');
            this.reset();
        });
        
        // Add parallax effect to floating shapes
        document.addEventListener('mousemove', function(e) {
            const shapes = document.querySelectorAll('.float-animation');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach((shape, index) => {
                const speed = (index + 1) * 0.5;
                const x = (mouseX - 0.5) * speed * 20;
                const y = (mouseY - 0.5) * speed * 20;
                shape.style.transform = `translate(${x}px, ${y}px)`;
            });
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Bazaar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(-45deg, #E31837, #764ba2, #667eea, #E31837);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated background particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: float 15s infinite ease-in-out;
        }

        .particle:nth-child(1) { left: 10%; animation-delay: 0s; animation-duration: 12s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; animation-duration: 15s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; animation-duration: 10s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 1s; animation-duration: 14s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 3s; animation-duration: 11s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 5s; animation-duration: 13s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 2.5s; animation-duration: 16s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 4.5s; animation-duration: 12s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 1.5s; animation-duration: 14s; }
        .particle:nth-child(10) { left: 15%; animation-delay: 3.5s; animation-duration: 15s; }

        .splash-container {
            text-align: center;
            animation: fadeIn 1s ease-in;
            z-index: 10;
            position: relative;
            padding: 20px;
        }

        .logo-wrapper {
            margin-bottom: 2rem;
            animation: scaleIn 1s ease-out;
        }

        .logo-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 1rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
            animation: pulse 2s ease-in-out infinite;
        }

        .logo-icon svg {
            width: 60px;
            height: 60px;
            fill: white;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        }

        .splash-title {
            font-size: clamp(2.5rem, 8vw, 5rem);
            font-weight: bold;
            color: white;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            letter-spacing: 3px;
            animation: slideUp 1s ease-out;
            margin-bottom: 1rem;
            background: linear-gradient(to right, #ffffff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .splash-subtitle {
            font-size: clamp(1rem, 3vw, 1.5rem);
            color: rgba(255, 255, 255, 0.95);
            margin-top: 1rem;
            animation: fadeIn 1.5s ease-in;
            font-weight: 300;
            letter-spacing: 1px;
        }

        .loading-container {
            margin-top: 3rem;
            animation: fadeIn 2s ease-in;
        }

        .loading-dots {
            display: inline-block;
            margin-bottom: 1rem;
        }

        .loading-dots span {
            display: inline-block;
            width: 14px;
            height: 14px;
            background-color: white;
            border-radius: 50%;
            margin: 0 6px;
            animation: bounce 1.4s infinite ease-in-out both;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .loading-dots span:nth-child(1) {
            animation-delay: -0.32s;
        }

        .loading-dots span:nth-child(2) {
            animation-delay: -0.16s;
        }

        .loading-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: clamp(0.875rem, 2vw, 1rem);
            margin-top: 1rem;
            animation: fadeInOut 2s ease-in-out infinite;
        }

        /* Progress bar */
        .progress-bar {
            width: 200px;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            margin: 2rem auto 0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #ffffff, #f0f0f0);
            border-radius: 10px;
            animation: progress 3s ease-in-out forwards;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInOut {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes bounce {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 20px 10px rgba(255, 255, 255, 0);
            }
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

        @keyframes progress {
            from {
                width: 0%;
            }
            to {
                width: 100%;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .logo-icon {
                width: 80px;
                height: 80px;
            }

            .logo-icon svg {
                width: 50px;
                height: 50px;
            }

            .splash-title {
                letter-spacing: 2px;
            }

            .loading-container {
                margin-top: 2rem;
            }

            .progress-bar {
                width: 150px;
            }
        }

        @media (max-width: 480px) {
            .logo-icon {
                width: 70px;
                height: 70px;
            }

            .logo-icon svg {
                width: 40px;
                height: 40px;
            }

            .splash-title {
                letter-spacing: 1px;
            }

            .loading-dots span {
                width: 12px;
                height: 12px;
                margin: 0 4px;
            }

            .progress-bar {
                width: 120px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="splash-container">
        <div class="logo-wrapper">
            <div class="logo-icon">
                <svg viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
            </div>
        </div>
        
        <h1 class="splash-title">Property Bazaar</h1>
        <p class="splash-subtitle">Your Dream Home Awaits</p>
        
        <div class="loading-container">
            <div class="loading-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <p class="loading-text">Loading your experience...</p>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </div>

    <script>
        // Redirect to home.php after 3 seconds
        setTimeout(function() {
            window.location.href = 'home';
        }, 3000);
    </script>
</body>
</html>

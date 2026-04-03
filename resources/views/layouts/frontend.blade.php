<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>XP Cargoes - @yield('title', 'Fast. Easy. Convenient.')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-blue: #1E3A8A;
            --secondary-blue: #2563EB;
            --cargo-orange: #F97316;
            --dark-grey: #374151;
            --light-bg: #F9FAFB;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
        }

        /* Logo Loader Animation */
        .logo-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.5s ease-out;
        }

        .logo-loader.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loader-logo {
            animation: fadeInScale 1s ease-out, subtleFloat 2s ease-in-out infinite;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes subtleFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Logo Loader -->
    <div id="logo-loader" class="logo-loader">
        <div class="loader-logo">
            <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="60" cy="60" r="55" fill="white" fill-opacity="0.1"/>
                <path d="M30 85L60 35L90 85H75L60 55L45 85H30Z" fill="white"/>
                <rect x="25" y="85" width="70" height="10" rx="2" fill="white"/>
                <circle cx="40" cy="70" r="8" fill="#F97316"/>
                <circle cx="60" cy="70" r="8" fill="#F97316"/>
                <circle cx="80" cy="70" r="8" fill="#F97316"/>
            </svg>
            <h1 style="color: white; font-size: 2rem; font-weight: 700; margin-top: 1rem; text-align: center;">XP CARGOES</h1>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('logo-loader').classList.add('hidden');
            }, 1500);
        });
    </script>

    @yield('content')
</body>
</html>
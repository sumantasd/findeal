<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Portal - FINDEAL')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_favicon'), 'images/findeal_logo.png') }}" type="image/png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        findeal: {
                            navy: '#06345B',
                            blue: '#064A78',
                            orange: '#F4511E',
                            light: '#F4F7FB',
                            text: '#172B45',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F7FB;
            color: #172B45;
        }
        .gradient-navy {
            background: linear-gradient(135deg, #06345B 0%, #064A78 100%);
        }
        .gradient-orange {
            background: linear-gradient(135deg, #F4511E 0%, #D84315 100%);
        }
    </style>
    @yield('styles')
</head>
<body class="h-full bg-[#F4F7FB] text-[#172B45] antialiased selection:bg-[#F4511E] selection:text-white flex flex-col justify-between">

    @yield('content')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
    @yield('scripts')
</body>
</html>


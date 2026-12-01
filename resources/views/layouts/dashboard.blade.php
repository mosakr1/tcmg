<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TCMG - نظام إدارة مكتب المحاماة')</title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#0b1221',
                        card: '#121d33',
                        sidebar: '#10192e',
                        gold: '#9a6b2f',
                        crimson: '#8b2635',
                        ice: '#5b8fb9',
                    }
                }
            }
        }
    </script>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        html,
        body {
            font-family: 'Cairo', ui-sans-serif, system-ui, sans-serif;
            background-color: #0b1221;
            color: #ffffff;
            height: 100vh;
            overflow: hidden;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        svg:not([class*="w-"]) {
            width: 18px;
            height: 18px;
        }

        .tcmg-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border: 1.3px solid rgba(148, 163, 184, 0.75);
            border-radius: 3px;
            background-color: transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .tcmg-checkbox:hover {
            border-color: #ffffff;
        }

        .tcmg-checkbox:checked {
            background-color: #172440;
            border-color: #9a6b2f;
        }

        .tcmg-checkbox:checked::after {
            content: "";
            width: 8px;
            height: 4.5px;
            border-left: 1.6px solid #ffffff;
            border-bottom: 1.6px solid #ffffff;
            transform: rotate(-45deg) translateY(-0.5px);
        }
    </style>

    @stack('styles')
</head>

<body
    class="bg-[#0b1221] text-white h-screen overflow-hidden no-scrollbar antialiased selection:bg-[#9a6b2f]/30 selection:text-white">
    <div dir="ltr" class="h-screen w-full flex overflow-hidden bg-[#0b1221]">
        <!-- Main Content Area (Left in LTR: Fixed Topbar + Scrollable Content) -->
        <div dir="rtl" class="flex-1 flex flex-col h-screen min-w-0 overflow-hidden">
            <!-- Fixed Topbar -->
            <div class="shrink-0 z-20 bg-[#0b1221]">
                @include('partials.topbar')
            </div>

            <!-- Scrollable Page Content (Hidden Scrollbar) -->
            <main class="flex-1 overflow-y-auto overflow-x-hidden no-scrollbar px-6 pb-8 pt-2 min-w-0">
                @yield('content')
            </main>
        </div>

        <!-- Fixed Sidebar (Right in LTR / Independent Scroll if needed) -->
        <div class="h-screen shrink-0 overflow-y-auto no-scrollbar z-30 bg-[#10192e]">
            @include('partials.sidebar')
        </div>
    </div>

    <!-- Lucide Icons + Chart.js -->
    <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
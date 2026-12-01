<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MKR Hartamas agritech sourcing and contractor management">
    <title>@yield('title', 'MKR Source Hub') | MKR Hartamas</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=4">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body class="bg-[#f8fafc] text-slate-900 flex flex-col min-h-screen">
    @php
        $navigation = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
            ['route' => 'hardware.index', 'label' => 'Hardware catalog', 'icon' => 'package-search'],
            ['route' => 'contractors.index', 'label' => 'Contractors', 'icon' => 'hard-hat'],
        ];
    @endphp

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group flex-shrink-0">
                    <img src="{{ asset('assets/picture/logo mkr.jpg') }}" alt="MKR Hartamas Logo" class="h-10 w-10 rounded-lg object-contain">
                    <span class="leading-tight">
                        <span class="block text-sm font-bold tracking-tight text-slate-900 group-hover:text-blue-700">MKR Source Hub</span>
                        <span class="block text-[10px] text-slate-500 tracking-wide">MKR Hartamas</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-1 h-full" aria-label="Main navigation">
                    @foreach ($navigation as $item)
                        <a href="{{ route($item['route']) }}"
                           @class([
                               'flex items-center gap-2 px-3 h-full text-sm font-medium rounded-lg',
                               'nav-link-active font-semibold' => request()->routeIs($item['route']),
                               'text-slate-600 hover:text-slate-900 hover:bg-slate-100' => !request()->routeIs($item['route']),
                           ])>
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-3">
                    <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg text-xs text-slate-600">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-sky-400"></i>
                        {{ now()->format('d M Y') }}
                    </div>
                    <div class="flex items-center gap-2.5 bg-slate-100 border border-slate-200 rounded-full px-3 py-1.5" title="Procurement Staff">
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-600 text-white font-bold text-xs">U</span>
                        <span class="hidden sm:inline text-xs font-semibold text-slate-700">Procurement</span>
                    </div>
                    <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-500 hover:text-slate-900" aria-label="Toggle menu" aria-expanded="false">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>

        <nav id="mobile-menu" class="md:hidden hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1" aria-label="Mobile navigation">
            @foreach ($navigation as $item)
                <a href="{{ route($item['route']) }}"
                   @class([
                       'flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium',
                       'text-blue-700 bg-blue-50 font-semibold' => request()->routeIs($item['route']),
                       'text-slate-600 hover:text-slate-900 hover:bg-slate-50' => !request()->routeIs($item['route']),
                   ])>
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </header>

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-3">
                @if (session('success'))
                    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-3 text-emerald-800 text-sm" role="status">
                        <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="flex items-center gap-3 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-red-800 text-sm" role="alert">
                        <i data-lucide="alert-triangle" class="w-5 h-5 flex-shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-red-800 text-sm" role="alert">
                        <p class="font-semibold">Please correct the following:</p>
                        <ul class="list-disc pl-5 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <span>&copy; {{ now()->year }} MKR Hartamas Sdn. Bhd.</span>
            <span>Procurement and contractor management</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-700">Dashboard</a>
                <a href="{{ route('hardware.index') }}" class="hover:text-blue-700">Hardware</a>
                <a href="{{ route('contractors.index') }}" class="hover:text-blue-700">Contractors</a>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                const isOpen = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                mobileMenuButton.setAttribute('aria-expanded', String(!isOpen));
                mobileMenu.classList.toggle('hidden', isOpen);
            });
        }
    </script>
    @stack('scripts')
    <script>lucide.createIcons();</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Staff' }} - Restaurant Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
<div x-data="{ collapsed: localStorage.getItem('sidebarCollapsed') === 'true', mobileOpen: false }"
     x-init="$watch('collapsed', val => localStorage.setItem('sidebarCollapsed', val))"
     class="flex min-h-screen">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen" @click="mobileOpen = false" x-cloak
         class="fixed inset-0 bg-black/30 z-30 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="[collapsed ? 'lg:w-20' : 'lg:w-64', mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
           class="fixed lg:static inset-y-0 left-0 z-40 w-64 transition-all duration-200 bg-white border-r border-gray-200 flex-shrink-0 flex flex-col">

        {{-- Logo + Toggle --}}
        <div class="h-16 flex items-center justify-between px-4 border-b border-gray-100">
            <div class="flex items-center gap-2 overflow-hidden" x-show="!collapsed || mobileOpen">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">F</div>
                <div class="whitespace-nowrap">
                    <span class="text-base font-bold text-slate-800">Foodie<span class="text-orange-500">Staff</span></span>
                    <p class="text-[10px] tracking-widest text-slate-400 -mt-1">RESTAURANT</p>
                </div>
            </div>
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0" x-show="collapsed && !mobileOpen">F</div>

            {{-- Single toggle: collapses on desktop, closes on mobile --}}
     <button @click="mobileOpen ? mobileOpen = false : collapsed = !collapsed"
        class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-slate-500 hover:bg-gray-50 flex-shrink-0 transition-colors">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
</button>
            
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto overflow-x-hidden py-3 px-3 space-y-4 text-sm">
            @php
                $navGroups = [
                    'MAIN MENU' => [
                        ['label' => 'Dashboard', 'route' => 'staff.dashboard', 'icon' => 'grid'],
                    ],
                    'OPERATIONS' => [
                        ['label' => 'Orders', 'route' => 'staff.orders.index', 'icon' => 'receipt'],
                        ['label' => 'Reservations', 'route' => 'staff.reservations.index', 'icon' => 'calendar'],
                        ['label' => 'Tables', 'route' => 'staff.tables.index', 'icon' => 'table'],
                        ['label' => 'Menu', 'route' => 'staff.menu.index', 'icon' => 'utensils'],
                    ],
                    'ACCOUNT' => [
                        ['label' => 'Attendance', 'route' => 'staff.attendance.index', 'icon' => 'check-square'],
                        ['label' => 'My Account', 'route' => 'staff.account.edit', 'icon' => 'user'],
                    ],
                ];

                $icons = [
                    'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
                    'receipt' => '<path d="M4 3h16v18l-3-2-3 2-3-2-3 2-3-2-1 1V3z"/><path d="M8 7h8M8 11h8M8 15h5"/>',
                    'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
                    'table' => '<path d="M3 8h18M5 8v13M19 8v13M3 8l2-4h14l2 4"/>',
                    'utensils' => '<path d="M6 2v20M6 2a3 3 0 013 3v4a3 3 0 01-3 3M18 2v20M18 2a3 3 0 00-3 8"/>',
                    'check-square' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 12l3 3 5-6"/>',
                    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/>',
                ];
            @endphp

            @foreach ($navGroups as $groupLabel => $items)
                <div>
                    <p class="text-[10px] font-bold text-slate-400 tracking-wider px-3 mb-1.5" x-show="!collapsed || mobileOpen">{{ $groupLabel }}</p>
                    <div class="space-y-0.5">
                        @foreach ($items as $item)
                            @php
                                $routeParts = explode('.', $item['route']);
                                $activePattern = $routeParts[0] . '.' . $routeParts[1] . '*';
                                $isActive = request()->routeIs($activePattern);
                            @endphp
                            <a href="{{ route($item['route']) }}"
                               :title="collapsed ? '{{ $item['label'] }}' : ''"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors relative
                               {{ $isActive ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-slate-600 hover:bg-gray-50' }}">
                                @if ($isActive)
                                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-orange-500 rounded-r-full"></span>
                                @endif
                                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $icons[$item['icon']] !!}
                                </svg>
                                <span class="whitespace-nowrap" x-show="!collapsed || mobileOpen">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Logout --}}
        <div class="p-3 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" :title="collapsed ? 'Logout' : ''" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 hover:bg-gray-50 text-sm">
                    <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
                    </svg>
                    <span x-show="!collapsed || mobileOpen">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b flex items-center justify-between px-4 lg:px-6">
            <div class="flex items-center gap-3">
                <button @click="mobileOpen = true" class="lg:hidden w-9 h-9 flex items-center justify-center text-slate-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-slate-800">{{ $title ?? 'Dashboard' }}</h1>
            </div>

            {{-- Profile dropdown --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center gap-3 focus:outline-none">

                    @if (auth()->user()->profile_image)
                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-9 h-9 rounded-full object-cover">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-sm font-medium text-slate-700 hidden sm:inline">{{ auth()->user()->name }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 transition-transform"
                         :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div x-show="open" x-transition style="display: none;"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                    <a href="{{ route('staff.account.edit') }}"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-orange-50 hover:text-orange-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 20c0-4 4-6 8-6s8 2 8 6"/>
                        </svg>
                        My Profile
                    </a>

                    <div class="border-t border-gray-100 my-1"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="px-4 lg:px-6 pt-4">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
            @endif
        </div>

        <main class="flex-1 p-4 lg:p-6">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
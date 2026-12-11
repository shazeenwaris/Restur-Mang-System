<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} - Restaurant Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
<div x-data="{ collapsed: localStorage.getItem('adminSidebarCollapsed') === 'true', mobileOpen: false, search: '' }"
     x-init="$watch('collapsed', val => localStorage.setItem('adminSidebarCollapsed', val))"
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
                    <span class="text-base font-bold text-slate-800">Foodie<span class="text-orange-500">Admin</span></span>
                    <p class="text-[10px] tracking-widest text-slate-400 -mt-1">RESTAURANT</p>
                </div>
            </div>
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0" x-show="collapsed && !mobileOpen">F</div>

            <button @click="mobileOpen ? mobileOpen = false : collapsed = !collapsed"
                    class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-slate-500 hover:bg-gray-50 flex-shrink-0 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

       
        {{-- Search --}}
<div class="px-4 py-3" x-show="!collapsed || mobileOpen">
    <input type="text" x-model="search" placeholder="Search menu..." class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
</div>
        

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto overflow-x-hidden py-3 px-3 space-y-4 text-sm">
            @php
                $navGroups = [
                    'MAIN' => [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'grid'],
                    ],
                    'OPERATIONS' => [
                        ['label' => 'Orders', 'route' => 'admin.orders.index', 'icon' => 'receipt'],
                        ['label' => 'Reservations', 'route' => 'admin.reservations.index', 'icon' => 'calendar'],
                        ['label' => 'Tables', 'route' => 'admin.tables.index', 'icon' => 'table'],
                    ],
                    'MENU MANAGEMENT' => [
                        ['label' => 'Menu Items', 'route' => 'admin.menu-items.index', 'icon' => 'utensils'],
                        ['label' => 'Categories', 'route' => 'admin.categories.index', 'icon' => 'tag'],
                        ['label' => 'Ingredients', 'route' => 'admin.ingredients.index', 'icon' => 'basket'],
                    ],
                    'PROCUREMENT' => [
                        ['label' => 'Suppliers', 'route' => 'admin.suppliers.index', 'icon' => 'truck'],
                        ['label' => 'Purchase Orders', 'route' => 'admin.purchase-orders.index', 'icon' => 'package'],
                    ],
                    'HR & STAFF' => [
                        ['label' => 'Staff', 'route' => 'admin.staff.index', 'icon' => 'users'],
                        ['label' => 'Shifts', 'route' => 'admin.shifts.index', 'icon' => 'clock'],
                        ['label' => 'Attendance', 'route' => 'admin.attendance.index', 'icon' => 'check-square'],
                        ['label' => 'Payroll', 'route' => 'admin.payroll.index', 'icon' => 'wallet'],
                    ],
                    'FINANCE' => [
                        ['label' => 'Tax Settings', 'route' => 'admin.tax-settings.index', 'icon' => 'percent'],
                        ['label' => 'Discounts', 'route' => 'admin.discounts.index', 'icon' => 'ticket'],
                        ['label' => 'Expenses', 'route' => 'admin.expenses.index', 'icon' => 'trending-down'],
                        ['label' => 'Reports', 'route' => 'admin.reports.index', 'icon' => 'bar-chart'],
                    ],
                ];

                $icons = [
                    'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
                    'receipt' => '<path d="M4 3h16v18l-3-2-3 2-3-2-3 2-3-2-1 1V3z"/><path d="M8 7h8M8 11h8M8 15h5"/>',
                    'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
                    'table' => '<path d="M3 8h18M5 8v13M19 8v13M3 8l2-4h14l2 4"/>',
                    'utensils' => '<path d="M6 2v20M6 2a3 3 0 013 3v4a3 3 0 01-3 3M18 2v20M18 2a3 3 0 00-3 8"/>',
                    'tag' => '<path d="M20.59 13.41L11 3.83A2 2 0 009.59 3.24H4a1 1 0 00-1 1v5.59a2 2 0 00.59 1.42l9.58 9.58a2 2 0 002.83 0l5.59-5.59a2 2 0 000-2.83z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
                    'basket' => '<path d="M5 10h14l-1.5 9a2 2 0 01-2 2h-7a2 2 0 01-2-2L5 10z"/><path d="M9 6l3-4 3 4M3 10h18"/>',
                    'truck' => '<rect x="1" y="6" width="14" height="11"/><path d="M15 9h4l3 3v5h-7z"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>',
                    'package' => '<path d="M21 8L12 3 3 8v8l9 5 9-5V8z"/><path d="M3.3 8.3L12 13l8.7-4.7M12 13v8"/>',
                    'users' => '<circle cx="9" cy="7" r="4"/><path d="M1 21c0-4 4-6 8-6s8 2 8 6"/><path d="M16 3.5a4 4 0 010 7"/><path d="M23 21c0-3-2-5-4-5.5"/>',
                    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
                    'check-square' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 12l3 3 5-6"/>',
                    'wallet' => '<path d="M20 6H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V8a2 2 0 00-2-2z"/><path d="M2 10h20"/><circle cx="17" cy="14" r="1"/>',
                    'percent' => '<circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M19 5L5 19"/>',
                    'ticket' => '<path d="M3 8a2 2 0 012-2h14a2 2 0 012 2v2a2 2 0 000 4v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2a2 2 0 000-4V8z"/><path d="M9 6v12" stroke-dasharray="2 2"/>',
                    'trending-down' => '<path d="M23 18l-9.5-9.5-5 5L1 6"/><path d="M17 18h6v-6"/>',
                    'bar-chart' => '<path d="M12 20V10M18 20V4M6 20v-4"/>',
                ];
            @endphp

            @foreach ($navGroups as $groupLabel => $items)
                @php
                    $matchExpr = collect($items)->map(fn($i) => "'".strtolower($i['label'])."'.includes(search.toLowerCase())")->implode(' || ');
                @endphp
                <div x-show="search === '' || ({{ $matchExpr }})">
                    <p class="text-[10px] font-bold text-slate-400 tracking-wider px-3 mb-1.5" x-show="!collapsed || mobileOpen">{{ $groupLabel }}</p>
                    <div class="space-y-0.5">
                        @foreach ($items as $item)
                            @php
                                $routeParts = explode('.', $item['route']);
                                $activePattern = $routeParts[0] . '.' . $routeParts[1] . '*';
                                $isActive = request()->routeIs($activePattern);
                            @endphp
                            <a href="{{ route($item['route']) }}"
                               x-show="search === '' || '{{ strtolower($item['label']) }}'.includes(search.toLowerCase())"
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
        {{-- Topbar --}}
        <header class="h-16 bg-white border-b flex items-center justify-between px-4 lg:px-6">
            <div class="flex items-center gap-3">
                <button @click="mobileOpen = true" class="lg:hidden w-9 h-9 flex items-center justify-center text-slate-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-slate-800">{{ $title ?? 'Dashboard' }}</h1>
            </div>

            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" type="button"
                        class="flex items-center gap-3 focus:outline-none">
                    @if (auth()->user()->profile_image)
                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-9 h-9 rounded-full object-cover border border-gray-200">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-sm font-medium text-slate-700 hidden sm:inline">{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': open }"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50"
                     style="display: none;">
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 20c0-4 4-6 8-6s8 2 8 6"/>
                        </svg>
                        My Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-gray-50 text-left">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-4 lg:px-6 pt-4">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 text-red-800 px-4 py-2 rounded-lg mb-4 text-sm">{{ session('error') }}</div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 p-4 lg:p-6">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
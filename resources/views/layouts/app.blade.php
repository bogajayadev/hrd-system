<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Employee Management System')</title>

    {{-- Tailwind + style portal admin (resources/css), dibuild oleh Vite --}}
    @fonts
    @vite('resources/css/app.css')
</head>

<body class="bg-slate-50 text-slate-800">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-slate-200 transform -translate-x-full md:translate-x-0 transition-default">

        <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200">
            <div class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center font-bold">
                HR
            </div>
            <div>
                <p class="font-bold text-slate-800 leading-tight">HRD System</p>
                <p class="text-xs text-slate-500">Admin Portal</p>
            </div>
        </div>

        <nav class="p-4 space-y-1">

            <p class="px-3 pt-2 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Main Menu</p>

            {{-- Menu Employee (dropdown) --}}
            <button type="button"
                    onclick="toggleDropdown('menu-employee')"
                    class="sidebar-link w-full {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="flex-1 text-left">Employee</span>
                <svg id="menu-employee-icon"
                     class="w-4 h-4 transition-default {{ request()->routeIs('employees.*') ? 'rotate-180' : '' }}"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="menu-employee" class="sidebar-submenu {{ request()->routeIs('employees.*') ? '' : 'hidden' }}">
                <a href="{{ route('employees.index') }}"
                   class="sidebar-sublink {{ request()->routeIs('employees.index', 'employees.edit') ? 'active' : '' }}">
                    Employee List
                </a>
                <a href="{{ route('employees.create') }}"
                   class="sidebar-sublink {{ request()->routeIs('employees.create') ? 'active' : '' }}">
                    Add Employee
                </a>
            </div>

        </nav>
    </aside>

    {{-- Overlay sidebar (mobile) --}}
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 z-20 bg-black/30 hidden md:hidden"></div>

    {{-- Konten utama --}}
    <div class="flex-1 md:ml-64 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="md:hidden text-slate-600" aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-slate-800">Employee Management System</h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-slate-200 flex items-center justify-center text-sm font-semibold text-slate-600">
                    A
                </div>
                <span class="hidden sm:block text-sm text-slate-600">Admin</span>
            </div>
        </header>

        <main class="flex-1 px-6 py-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>
</div>

{{-- Toast notifikasi (muncul dari flash session) --}}
<div id="toast"
     class="hidden fixed bottom-6 right-6 z-50 px-4 py-3 rounded-lg shadow-lg text-sm text-white bg-green-600"></div>

<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/sidebar.js') }}"></script>

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success'))));
    </script>
@endif

@stack('scripts')
</body>
</html>

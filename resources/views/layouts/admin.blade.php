<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50" x-data="{
    darkMode: localStorage.getItem('theme') === 'dark',
    toggleTheme() {
        this.darkMode = !this.darkMode;
        localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}" x-init="$watch('darkMode', val => val ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')); if(darkMode) document.documentElement.classList.add('dark');">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        secondary: '#64748b',
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- jQuery (needed for Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-3gJwYp4gk0bS1tOGoN1q5rVHt3HCpVQ5R8a7xU5Pp2M=" crossorigin="anonymous"></script>
    <!-- Select2 CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        [x-cloak] { display: none !important; }
        /* Simple dark mode overrides for libraries that might not support tailwind classes directly */
        .dark body { background-color: #111827; color: #f9fafb; }
        .dark .select2-container--default .select2-selection--single { background-color: #1f2937; border-color: #374151; color: #f9fafb; }
        .dark .select2-container--default .select2-selection--single .select2-selection__rendered { color: #f9fafb; }
        .dark .select2-dropdown { background-color: #1f2937; border-color: #374151; color: #f9fafb; }
    </style>
</head>
<body class="h-full font-sans antialiased text-gray-900 dark:text-gray-100 dark:bg-gray-900">
    <div x-data="{ sidebarOpen: false }" class="min-h-full flex">
        
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 lg:hidden" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 z-50 flex w-64 flex-col bg-slate-900 text-white transition-transform duration-300 lg:static lg:translate-x-0 dark:bg-slate-950">
            <a href="{{ route('dashboard') }}" class="flex h-16 shrink-0 items-center justify-center bg-slate-950 px-4 shadow-sm dark:bg-black/20">
                <span class="text-xl font-bold tracking-wider text-indigo-400">ADMIN<span class="text-white">PANEL</span></span>
            </a>
            
            <nav class="flex-1 space-y-1 px-3 py-4">
                <!-- Dashboard Link -->
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} group flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors">
                    <svg class="{{ request()->routeIs('dashboard') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-white' }} mr-3 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h3.75c.621 0 1.125.504 1.125 1.125v6.75C9 20.496 8.496 21 7.875 21h-3.75A1.125 1.125 0 013 19.875v-6.75zM9.75 4.125C9.75 3.504 10.254 3 10.875 3h2.25C13.746 3 14.25 3.504 14.25 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25A1.125 1.125 0 019.75 19.875V4.125zM15.75 9.375c0-.621.504-1.125 1.125-1.125h3c.621 0 1.125.504 1.125 1.125v10.5c0 .621-.504 1.125-1.125 1.125h-3a1.125 1.125 0 01-1.125-1.125v-10.5z" />
                    </svg>
                    Dashboard
                </a>

                <!-- Products Link -->
                <a href="{{ route('admin.products.index') }}" 
                   class="{{ request()->routeIs('admin.products.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} group flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors">
                    <svg class="{{ request()->routeIs('admin.products.*') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-white' }} mr-3 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3.251l0-3m0 0l-3 3m3-3l3 3M12 11.25l0 8.25" />
                    </svg>
                    Products
                </a>

                <!-- Categories Link -->
                <a href="{{ route('admin.categories.index') }}" 
                   class="{{ request()->routeIs('admin.categories.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} group flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors">
                    <svg class="{{ request()->routeIs('admin.categories.*') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-white' }} mr-3 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                    Categories
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex flex-1 flex-col overflow-hidden lg:pl-0">
            <!-- Header (Mobile: Burger | Desktop: Dark mode + User Dropdown) -->
            <header class="flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 shadow-sm dark:bg-gray-800 dark:border-gray-700">
                <!-- Mobile Sidebar Toggle -->
                <button @click="sidebarOpen = true" type="button" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 lg:hidden focus:outline-none dark:hover:bg-gray-700 dark:text-gray-300">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                
                <div class="flex flex-1 justify-between items-center lg:justify-end">
                    <!-- Title (Visible on mobile only for context if needed, or hidden) -->
                    <span class="font-bold text-gray-900 lg:hidden dark:text-white">Dashboard</span>

                    <div class="flex items-center space-x-4">
                        <!-- Dark Mode Toggle -->
                        <button 
                            @click="toggleTheme()" 
                            type="button" 
                            class="relative inline-flex h-10 w-10 items-center justify-center rounded-full p-1 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:text-gray-300 dark:hover:text-white overflow-hidden"
                        >
                            <span class="sr-only">Toggle dark mode</span>
                            
                            <!-- Sun icon -->
                            <svg 
                                x-show="!darkMode" 
                                x-transition:enter="transition-transform duration-300 ease-out"
                                x-transition:enter-start="rotate-90 scale-50 opacity-0"
                                x-transition:enter-end="rotate-0 scale-100 opacity-100"
                                x-transition:leave="transition-transform duration-300 ease-in"
                                x-transition:leave-start="rotate-0 scale-100 opacity-100"
                                x-transition:leave-end="-rotate-90 scale-50 opacity-0"
                                class="absolute h-6 w-6" 
                                fill="none" 
                                viewBox="0 0 24 24" 
                                stroke-width="1.5" 
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                            </svg>
                            
                            <!-- Moon icon -->
                            <svg 
                                x-show="darkMode" 
                                x-cloak 
                                x-transition:enter="transition-transform duration-300 ease-out"
                                x-transition:enter-start="-rotate-90 scale-50 opacity-0"
                                x-transition:enter-end="rotate-0 scale-100 opacity-100"
                                x-transition:leave="transition-transform duration-300 ease-in"
                                x-transition:leave-start="rotate-0 scale-100 opacity-100"
                                x-transition:leave-end="rotate-90 scale-50 opacity-0"
                                class="absolute h-6 w-6" 
                                fill="none" 
                                viewBox="0 0 24 24" 
                                stroke-width="1.5" 
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                            </svg>
                        </button>

                        <!-- Profile Dropdown -->
                        <div x-data="{ open: false }" class="relative ml-3">
                            <div>
                                <button @click="open = !open" type="button" class="flex max-w-xs items-center rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-800 dark:ring-offset-gray-800" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <div class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <span class="ml-3 hidden text-sm font-medium text-gray-700 lg:block dark:text-gray-200">{{ auth()->user()->name ?? 'Admin User' }}</span>
                                    <svg class="ml-2 h-5 w-5 text-gray-400 hidden lg:block" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>

                            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none dark:bg-gray-700 dark:ring-gray-600" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" style="display: none;">
                                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-600">
                                    <p class="text-sm text-gray-900 dark:text-white font-medium">{{ auth()->user()->name ?? 'Admin User' }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
                                </div>
                                <form action="{{ route('logout') }}" method="POST" role="none">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600" role="menuitem" tabindex="-1" id="user-menu-item-2">Sign out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-4 sm:p-8 dark:bg-gray-900">
                <div class="mx-auto max-w-6xl">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Global helper to (re)initialize Select2 on all marked selects
        window.initSelect2 = function () {
            if (window.jQuery && $.fn.select2) {
                $('.js-select2').each(function () {
                    const $this = $(this);
                    if ($this.hasClass('select2-hidden-accessible')) {
                        return; // already initialized
                    }
                    $this.select2({
                        width: '100%',
                        placeholder: $this.data('placeholder') || '',
                        allowClear: true
                    });
                });
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                timer: 2000,
                showConfirmButton: false,
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#545454'
            });
            @endif

            @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'There were problems with your input',
                html: `<ul style="text-align:left;">{!! implode('', $errors->all('<li>:message</li>')) !!}</ul>`,
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#545454'
            });
            @endif

            // Initialize Select2 once DOM and scripts are ready
            window.initSelect2();

            document.querySelectorAll('.js-delete-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const formId = this.dataset.formId;
                    if (!formId) return;
                    Swal.fire({
                        title: 'Are you sure?',
                        text: this.dataset.confirmText || 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, delete it',
                        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#545454'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById(formId);
                            if (form) form.submit();
                        }
                    });
                });
            });

            document.querySelectorAll('.js-bulk-delete-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const formId = this.dataset.formId;
                    if (!formId) return;
                    Swal.fire({
                        title: 'Delete selected items?',
                        text: this.dataset.confirmText || 'This will delete all selected items.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, delete',
                        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#545454'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.getElementById(formId);
                            if (form) form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>

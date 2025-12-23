<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'E-Signature BSRE' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- PDF.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    </script>

    <!-- Fabric.js for signature placement -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>

    @livewireStyles
</head>

<body class="bg-gray-50 font-sans antialiased text-gray-900">

    @auth
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-50">

            <!-- Header Mobile: Muncul hanya di layar kecil -->
            <div
                class="md:hidden bg-primary-900 text-white p-3 flex items-center justify-between sticky top-0 z-40 shadow-md">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="p-2 -ml-2 text-white focus:outline-none hover:bg-primary-800 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <span class="font-bold text-lg tracking-tight">E-Signature</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-primary-300">{{ auth()->user()->name }}</span>
                    <div
                        class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center text-sm font-bold border border-primary-400">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                </div>
            </div>

            <!-- Overlay Mobile -->
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 md:hidden" style="display: none;"></div>

            <!-- Sidebar -->
            <aside
                class="fixed inset-y-0 left-0 z-50 w-72 bg-primary-900 text-white transform transition-transform duration-300 ease-in-out md:translate-x-0 flex flex-col shadow-2xl md:shadow-none"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

                <div class="p-6 border-b border-primary-800 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center shadow-inner">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold leading-none">E-Signature</h1>
                            <p class="text-[10px] text-primary-400 font-medium uppercase mt-1 tracking-wider">BSRE Platform
                            </p>
                        </div>
                    </div>
                    <!-- Close Button (Mobile Only) -->
                    <button @click="sidebarOpen = false"
                        class="md:hidden p-2 text-primary-300 hover:text-white hover:bg-primary-800 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
                    <!-- Navigasi Utama -->
                    <div class="pb-4">
                        <p class="px-3 text-xs font-semibold text-primary-400 uppercase tracking-wider mb-2">Menu Utama</p>

                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary-700 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('documents.index') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('documents.index') ? 'bg-primary-700 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Dokumen Saya
                        </a>

                        <a href="{{ route('documents.upload') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('documents.upload') ? 'bg-primary-700 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Upload Baru
                        </a>

                        <a href="{{ route('documents.verify') }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('documents.verify') ? 'bg-primary-700 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Verifikasi
                        </a>
                    </div>

                    @can('view-admin')
                        <!-- Menu Admin -->
                        <div class="pt-4 border-t border-primary-800">
                            <p class="px-3 text-xs font-semibold text-primary-400 uppercase tracking-wider mb-2">Administrator
                            </p>

                            <a href="{{ route('admin.users') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.users') ? 'bg-primary-700 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                Kelola User
                            </a>

                            @can('superuser')
                                <a href="{{ route('admin.activities') }}"
                                    class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.activities') ? 'bg-primary-700 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Log Aktivitas
                                </a>
                            @endcan
                        </div>
                    @endcan
                </nav>

                <!-- Footer Sidebar User Info -->
                <div class="p-4 border-t border-primary-800">
                    <div class="flex items-center gap-3 mb-3 px-2">
                        <div class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center text-sm font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-primary-300">
                                @if(auth()->user()->isSuperuser())
                                    Super Admin
                                @elseif(auth()->user()->isAdmin())
                                    Admin
                                @else
                                    User
                                @endif
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-2 px-3 py-2 text-sm text-primary-200 hover:text-white hover:bg-primary-800 rounded-md transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Area Konten Utama: md:pl-64 memberikan ruang untuk sidebar fixed -->
            <main class="md:pl-64 min-h-screen">
                <div class="p-4 md:p-8 max-w-7xl mx-auto container">
                    {{ $slot }}
                </div>
            </main>
        </div>
    @else
        <!-- Guest Layout -->
        <div class="min-h-screen bg-gradient-to-br from-primary-800 to-primary-900 flex items-center justify-center p-4">
            {{ $slot }}
        </div>
    @endauth

    <!-- Toast Notifications -->
    <div x-data="{ 
            notifications: [],
            add(message, type = 'success') {
                const id = Date.now();
                this.notifications.push({ id, message, type });
                setTimeout(() => {
                    this.remove(id);
                }, 3000);
            },
            remove(id) {
                this.notifications = this.notifications.filter(n => n.id !== id);
            }
        }" x-on:success.window="add($event.detail, 'success')" x-on:error.window="add($event.detail, 'error')"
        @if(session()->has('success')) x-init="add('{{ session('success') }}', 'success')"
        @elseif(session()->has('error')) x-init="add('{{ session('error') }}', 'error')" @endif
        class="fixed top-4 right-4 z-50 flex flex-col gap-2">
        <template x-for="notification in notifications" :key="notification.id">
            <div x-show="true" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-x-8"
                x-transition:enter-end="opacity-100 transform translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform translate-x-0"
                x-transition:leave-end="opacity-0 transform translate-x-8"
                class="min-w-[300px] max-w-md p-4 rounded-lg shadow-lg border-l-4 flex items-center gap-3 bg-white"
                :class="notification.type === 'success' ? 'border-green-500' : 'border-red-500'">
                <div :class="notification.type === 'success' ? 'text-green-500' : 'text-red-500'">
                    <i class="fas"
                        :class="notification.type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'"></i>
                    <svg x-show="notification.type === 'success'" class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <svg x-show="notification.type === 'error'" class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900" x-text="notification.message"></p>
                </div>
                <button @click="remove(notification.id)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    @livewireScripts
</body>

</html>
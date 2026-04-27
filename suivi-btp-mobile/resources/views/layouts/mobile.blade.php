<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#2563EB">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'Suivi BTP')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        'primary-dark': '#1D4ED8',
                        success: '#16A34A',
                        danger: '#DC2626',
                        warning: '#F59E0B',
                        'gray-bg': '#F3F4F6',
                    }
                }
            }
        }
    </script>
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        html { overscroll-behavior-y: none; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .mobile-container { max-width: 480px; margin: 0 auto; min-height: 100vh; position: relative; background: #F3F4F6; }
        .touch-target { min-height: 48px; }
        .btn-primary { background: #2563EB; color: white; font-weight: 600; border-radius: 12px; padding: 12px 16px; }
        .btn-primary:active { background: #1D4ED8; }
        .btn-secondary { background: #E5E7EB; color: #1F2937; font-weight: 600; border-radius: 12px; padding: 12px 16px; }
        .card { background: white; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 16px; margin-bottom: 12px; }
        .input-field { width: 100%; border: 1px solid #D1D5DB; border-radius: 12px; padding: 12px; font-size: 16px; outline: none; }
        .input-field:focus { border-color: #2563EB; box-shadow: 0 0 0 2px rgba(37,99,235,0.2); }
        .nav-item { text-decoration: none; display: flex; flex-direction: column; align-items: center; padding: 8px; }
        .nav-item.active { color: #2563EB; }
        .nav-item.active svg { color: #2563EB; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .slide-in { animation: slideIn 0.3s ease-out; }
        @keyframes pulse-soft { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
        .animate-pulse-soft { animation: pulse-soft 2s ease-in-out infinite; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @yield('head')
</head>
<body class="text-gray-900" x-data="mobileApp()" x-init="init()">
    <div class="mobile-container">
        <!-- Header -->
        <header x-show="isLoggedIn && showHeader" x-cloak class="sticky top-0 z-40 bg-primary text-white shadow-md">
            <div class="flex items-center justify-between px-4 py-3">
                <button x-show="canGoBack" @click="goBack()" class="p-2 -ml-2 rounded-full active:bg-white/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <h1 class="text-lg font-bold flex-1 text-center" :class="canGoBack ? '' : 'pl-10'">@yield('page-title', 'Suivi BTP')</h1>
                <div class="w-10 flex justify-end">
                    <div x-show="!isOnline" class="w-3 h-3 bg-warning rounded-full animate-pulse-soft" title="Hors ligne"></div>
                </div>
            </div>
        </header>

        <!-- Offline Banner -->
        <div x-show="!isOnline && isLoggedIn" x-cloak class="bg-warning text-white text-center text-sm py-1 font-medium">
            Mode hors ligne — Données en attente
        </div>

        <!-- Main Content -->
        <main class="pb-20" :class="isLoggedIn ? 'pt-0' : 'pt-0'">
            @yield('content')
        </main>

        <!-- Bottom Navigation -->
        <nav x-show="isLoggedIn && showNav" x-cloak class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 shadow-lg" style="max-width: 480px; margin: 0 auto;">
            <div class="flex justify-around items-center py-2">
                <button @click="navigate('dashboard')" class="nav-item" :class="currentPage === 'dashboard' ? 'active text-primary' : 'text-gray-500'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span class="text-xs mt-1">Chantiers</span>
                </button>
                <button @click="navigate('pointage')" class="nav-item" :class="currentPage === 'pointage' ? 'active text-primary' : 'text-gray-500'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-xs mt-1">Pointage</span>
                </button>
                <button @click="navigate('materiaux')" class="nav-item" :class="currentPage === 'materiaux' ? 'active text-primary' : 'text-gray-500'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="text-xs mt-1">Matériaux</span>
                </button>
                <button @click="navigate('sync')" class="nav-item relative" :class="currentPage === 'sync' ? 'active text-primary' : 'text-gray-500'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span class="text-xs mt-1">Sync</span>
                    <span x-show="pendingTotal > 0" x-text="pendingTotal" class="absolute top-0 right-0 bg-danger text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"></span>
                </button>
            </div>
        </nav>

        <!-- Toast Container -->
        <div class="fixed top-20 left-0 right-0 z-50 px-4 pointer-events-none flex flex-col items-center gap-2" style="max-width: 480px; margin: 0 auto;">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-show="toast.visible" x-transition.opacity.duration.300ms
                     class="pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-white text-sm font-medium flex items-center gap-2"
                     :class="toast.type === 'success' ? 'bg-success' : toast.type === 'error' ? 'bg-danger' : 'bg-gray-800'">
                    <span x-text="toast.message"></span>
                </div>
            </template>
        </div>

        <!-- Loading Overlay -->
        <div x-show="globalLoading" x-transition.opacity class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-6 flex flex-col items-center gap-3 shadow-xl">
                <div class="w-10 h-10 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
                <p class="text-sm font-medium text-gray-700" x-text="loadingMessage"></p>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>

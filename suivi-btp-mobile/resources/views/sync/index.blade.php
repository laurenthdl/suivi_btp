@extends('layouts.mobile')

@section('title', 'Synchronisation — Suivi BTP')

@section('page-title', 'Synchronisation')

@section('content')
<div x-data="syncScreen()" x-init="init()" class="p-4 space-y-4">

    <!-- Connexion State -->
    <div class="card flex items-center gap-3"
         :class="isOnline ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
        <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0"
             :class="isOnline ? 'bg-green-100' : 'bg-red-100'">
            <svg x-show="isOnline" class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <svg x-show="!isOnline" class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div>
            <p class="font-bold text-sm" :class="isOnline ? 'text-green-800' : 'text-red-800'" x-text="isOnline ? 'En ligne' : 'Hors ligne'"></p>
            <p class="text-xs" :class="isOnline ? 'text-green-600' : 'text-red-600'" x-text="isOnline ? 'Connexion active' : 'Aucune connexion internet'"></p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 gap-3">
        <div class="card text-center">
            <div class="text-2xl font-bold text-primary" x-text="pendingTotal">0</div>
            <div class="text-xs text-gray-500 mt-1">En attente</div>
        </div>
        <div class="card text-center">
            <div class="text-2xl font-bold text-success" x-text="syncedToday">0</div>
            <div class="text-xs text-gray-500 mt-1">Synchronisés aujourd'hui</div>
        </div>
    </div>

    <!-- Sync All Button -->
    <button
        @click="syncAll()"
        :disabled="loading || pendingTotal === 0"
        class="btn-primary w-full flex items-center justify-center gap-2 text-base disabled:opacity-50 disabled:cursor-not-allowed"
    >
        <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <svg x-show="loading" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span x-text="loading ? 'Synchronisation...' : 'Synchroniser tout'"></span>
    </button>

    <!-- Pending Items List -->
    <div>
        <h2 class="text-sm font-bold text-gray-700 mb-3">Éléments en attente</h2>

        <!-- Items -->
        <template x-if="pendingItems.length > 0">
            <div class="space-y-3">
                <template x-for="item in pendingItems" :key="item.id">
                    <div class="card flex items-start gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                      :class="item.type === 'pointage' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700'"
                                      x-text="item.type === 'pointage' ? 'Pointage' : 'Matériau'"></span>
                                <span class="text-xs text-gray-400" x-text="timeAgo(item.createdAt)"></span>
                            </div>
                            <div class="text-sm font-medium text-gray-900 truncate" x-text="item.label || item.chantier"></div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                <span x-text="item.chantier"></span>
                                <span x-show="item.periode"> · <span x-text="item.periode"></span></span>
                                <span x-show="item.quantite"> · <span x-text="item.quantite"></span></span>
                            </div>
                        </div>
                        <button
                            @click="deleteItem(item)"
                            class="p-2 -mr-2 text-gray-400 hover:text-danger active:text-danger shrink-0"
                            title="Supprimer"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
        </template>

        <!-- Empty State -->
        <template x-if="pendingItems.length === 0">
            <div class="card flex flex-col items-center justify-center py-10 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="text-base font-bold text-gray-800">Tout est synchronisé</p>
                <p class="text-sm text-gray-500 mt-1">Aucun élément en attente</p>
            </div>
        </template>
    </div>

    <!-- Settings -->
    <div class="card space-y-3">
        <h2 class="text-sm font-bold text-gray-700">Paramètres</h2>

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <span class="text-sm text-gray-700">Mode hors ligne</span>
            </div>
            <button
                @click="toggleOfflineMode()"
                class="w-12 h-7 rounded-full transition-colors relative"
                :class="offlineMode ? 'bg-primary' : 'bg-gray-300'"
            >
                <div class="w-5 h-5 bg-white rounded-full shadow-md absolute top-1 transition-transform"
                     :class="offlineMode ? 'translate-x-6' : 'translate-x-1'"></div>
            </button>
        </div>

        <button @click="clearAllCache()" class="w-full flex items-center gap-3 p-2 -mx-2 rounded-xl hover:bg-gray-50 active:bg-gray-100 text-left">
            <div class="w-9 h-9 rounded-lg bg-orange-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <span class="text-sm text-gray-700">Vider le cache</span>
        </button>

        <button @click="logout()" class="w-full flex items-center gap-3 p-2 -mx-2 rounded-xl hover:bg-red-50 active:bg-red-100 text-left">
            <div class="w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </div>
            <span class="text-sm text-red-600 font-medium">Déconnexion</span>
        </button>
    </div>

    <!-- App Info -->
    <div class="text-center pt-2 pb-4">
        <p class="text-xs text-gray-400">Suivi BTP v1.0.0</p>
    </div>

</div>
@endsection

@section('scripts')
<script>
function syncScreen() {
    return {
        loading: false,
        syncedToday: 0,
        isOnline: true,
        offlineMode: false,
        pendingTotal: 0,
        pendingItems: [],

        init() {
            this.isOnline = this.$parent?.isOnline ?? navigator.onLine;
            this.offlineMode = this.$parent?.offlineMode ?? false;
            this.pendingTotal = this.$parent?.pendingTotal ?? 0;
            this.pendingItems = this.$parent?.getPendingItems ? this.$parent.getPendingItems() : [];
            this.syncedToday = this.$parent?.syncedToday ?? 0;

            window.addEventListener('online', () => this.isOnline = true);
            window.addEventListener('offline', () => this.isOnline = false);
        },

        syncAll() {
            this.loading = true;
            if (this.$parent?.syncAll) {
                this.$parent.syncAll().finally(() => {
                    this.loading = false;
                    this.refreshData();
                });
            } else {
                setTimeout(() => {
                    this.loading = false;
                }, 1500);
            }
        },

        deleteItem(item) {
            if (!confirm('Supprimer cet élément ?')) return;
            if (this.$parent?.deletePendingItem) {
                this.$parent.deletePendingItem(item.type, item.id);
                this.refreshData();
            }
        },

        clearAllCache() {
            if (!confirm('Vider tout le cache ? Cette action est irréversible.')) return;
            if (this.$parent?.clearAllCache) {
                this.$parent.clearAllCache();
            } else {
                localStorage.clear();
            }
            this.refreshData();
        },

        toggleOfflineMode() {
            this.offlineMode = !this.offlineMode;
            if (this.$parent?.toggleOfflineMode) {
                this.$parent.toggleOfflineMode();
            }
        },

        logout() {
            if (this.$parent?.logout) {
                this.$parent.logout();
            }
        },

        refreshData() {
            this.pendingTotal = this.$parent?.pendingTotal ?? 0;
            this.pendingItems = this.$parent?.getPendingItems ? this.$parent.getPendingItems() : [];
            this.syncedToday = this.$parent?.syncedToday ?? 0;
        },

        timeAgo(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);

            if (seconds < 60) return 'À l\'instant';
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return `Il y a ${minutes} min`;
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return `Il y a ${hours} h`;
            const days = Math.floor(hours / 24);
            return `Il y a ${days} j`;
        }
    }
}
</script>
@endsection

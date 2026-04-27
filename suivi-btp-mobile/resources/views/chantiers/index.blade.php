@extends('layouts.mobile')

@section('title')
    Chantiers
@endsection

@section('page-title')
    Chantiers
@endsection

@section('content')
    <div class="chantiers-view w-full">
        <!-- Barre de recherche -->
        <div class="mb-4">
            <div class="input-field flex items-center bg-white rounded-lg px-4 py-3 shadow-sm">
                <svg class="w-5 h-5 text-gray-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    x-model="$parent.search"
                    placeholder="Rechercher un chantier..."
                    class="w-full bg-transparent outline-none text-sm text-gray-700"
                >
            </div>
        </div>

        <!-- Filtres -->
        <div class="flex gap-2 mb-4 overflow-x-auto pb-1">
            <button
                @click="$parent.filter = 'tous'"
                :class="{'btn-primary': $parent.filter === 'tous', 'bg-white text-gray-600 shadow-sm': $parent.filter !== 'tous'}"
                class="px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap transition-colors"
            >
                Tous
            </button>
            <button
                @click="$parent.filter = 'en_cours'"
                :class="{'btn-primary': $parent.filter === 'en_cours', 'bg-white text-gray-600 shadow-sm': $parent.filter !== 'en_cours'}"
                class="px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap transition-colors"
            >
                En cours
            </button>
            <button
                @click="$parent.filter = 'termine'"
                :class="{'btn-primary': $parent.filter === 'termine', 'bg-white text-gray-600 shadow-sm': $parent.filter !== 'termine'}"
                class="px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap transition-colors"
            >
                Terminés
            </button>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="card bg-white rounded-lg p-3 text-center shadow-sm">
                <div class="text-2xl font-bold text-gray-800" x-text="$parent.chantiers.length">0</div>
                <div class="text-xs text-gray-500 mt-1">Chantiers</div>
            </div>
            <div class="card bg-white rounded-lg p-3 text-center shadow-sm">
                <div class="text-2xl font-bold text-blue-600" x-text="$parent.chantiers.filter(c => c.statut === 'en_cours').length">0</div>
                <div class="text-xs text-gray-500 mt-1">Actifs</div>
            </div>
            <div class="card bg-white rounded-lg p-3 text-center shadow-sm">
                <div class="text-2xl font-bold text-green-600">+80%</div>
                <div class="text-xs text-gray-500 mt-1">Rentrée</div>
            </div>
        </div>

        <!-- Liste des chantiers -->
        <div class="space-y-3">
            <template x-for="chantier in $parent.filteredChantiers" :key="chantier.id">
                <div
                    @click="$parent.selectChantier(chantier)"
                    class="card bg-white rounded-lg p-4 shadow-sm active:scale-[0.98] transition-transform cursor-pointer"
                >
                    <!-- Header: Référence + Badge -->
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-mono text-gray-500" x-text="chantier.reference">REF-001</span>
                        <span
                            :class="{
                                'bg-blue-100 text-blue-700': chantier.statut === 'en_cours',
                                'bg-green-100 text-green-700': chantier.statut === 'termine'
                            }"
                            class="px-2 py-1 rounded-full text-xs font-medium uppercase tracking-wide"
                            x-text="chantier.statut === 'en_cours' ? 'En cours' : 'Terminé'"
                        >
                            En cours
                        </span>
                    </div>

                    <!-- Titre + Client -->
                    <h3 class="text-base font-semibold text-gray-800 mb-1" x-text="chantier.titre">Titre du chantier</h3>
                    <p class="text-xs text-gray-500 mb-3" x-text="chantier.client">Nom du client</p>

                    <!-- Barre Budget -->
                    <div class="mb-3">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-500">Budget</span>
                            <span class="font-medium text-gray-700" x-text="chantier.budget">50M / XOF</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                            <div
                                class="h-1.5 rounded-full transition-all duration-500"
                                :class="{
                                    'bg-red-500': chantier.budget_pct > 100,
                                    'bg-yellow-500': chantier.budget_pct > 80 && chantier.budget_pct <= 100,
                                    'bg-green-500': chantier.budget_pct <= 80
                                }"
                                :style="`width: ${Math.min(chantier.budget_pct || 0, 100)}%`"
                            ></div>
                        </div>
                    </div>

                    <!-- Barre Avancement -->
                    <div class="mb-3">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-500">Avancement</span>
                            <span class="font-medium text-gray-700" x-text="chantier.avancement + '%'">45%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                            <div
                                class="h-1.5 rounded-full bg-green-500 transition-all duration-500"
                                :style="`width: ${chantier.avancement || 0}%`"
                            ></div>
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="flex items-center text-xs text-gray-500 mt-2">
                        <svg class="w-3.5 h-3.5 text-gray-400 mr-1.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span x-text="chantier.adresse">Adresse du chantier</span>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty state -->
        <div x-show="$parent.filteredChantiers.length === 0" class="text-center py-12" style="display: none;">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h3 class="text-base font-medium text-gray-700 mb-1">Aucun chantier trouvé</h3>
            <p class="text-sm text-gray-500">Modifiez vos critères de recherche</p>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chantiersData', () => ({
            search: '',
            filter: 'tous',
            chantiers: [
                {
                    id: 1,
                    reference: 'REF-001',
                    titre: 'Construction Villa Abidjan',
                    client: 'M. Kouassi',
                    budget: '50M / XOF',
                    budget_pct: 65,
                    avancement: 45,
                    adresse: 'Cocody, Abidjan',
                    statut: 'en_cours'
                },
                {
                    id: 2,
                    reference: 'REF-002',
                    titre: 'Rénovation Bureau Plateau',
                    client: 'SARL TechPlus',
                    budget: '15M / XOF',
                    budget_pct: 30,
                    avancement: 20,
                    adresse: 'Plateau, Abidjan',
                    statut: 'en_cours'
                },
                {
                    id: 3,
                    reference: 'REF-003',
                    titre: 'Extension Entrepôt',
                    client: 'DIY CI',
                    budget: '80M / XOF',
                    budget_pct: 95,
                    avancement: 90,
                    adresse: 'Port-Bouët, Abidjan',
                    statut: 'en_cours'
                }
            ],
            get filteredChantiers() {
                return this.chantiers.filter(c => {
                    const matchesSearch = !this.search || 
                        c.titre.toLowerCase().includes(this.search.toLowerCase()) ||
                        c.client.toLowerCase().includes(this.search.toLowerCase()) ||
                        c.reference.toLowerCase().includes(this.search.toLowerCase());
                    
                    const matchesFilter = this.filter === 'tous' || c.statut === this.filter;
                    
                    return matchesSearch && matchesFilter;
                });
            },
            selectChantier(chantier) {
                console.log('Chantier sélectionné:', chantier);
                // Navigation vers le détail du chantier
                window.location.href = `/chantiers/${chantier.id}`;
            }
        }));
    });
</script>
@endsection

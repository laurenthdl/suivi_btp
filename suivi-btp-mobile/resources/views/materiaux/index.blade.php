@extends('layouts.mobile')

@section('title', 'Matériaux')

@section('page-title', 'Matériaux - ' . $parent->chantier->nom ?? 'Chantier')

@section('content')
    <!-- Info chantier -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-4 rounded-xl shadow-md mb-4">
        <h2 class="text-lg font-semibold" x-text="$parent.chantier?.nom || 'Chantier'" ></h2>
        <p class="text-sm opacity-90" x-text="$parent.chantier?.reference || ''"></p>
    </div>

    <div x-data="materiauxScreen()">
        <!-- Scan QR -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Scanner un lot (QR)</label>
            <div class="flex items-center gap-2">
                <input
                    type="text"
                    x-model="qrInput"
                    placeholder="NumChantier-Date-Lot12345"
                    class="input-field flex-1"
                >
                <button @click="scanQR()" class="btn-primary p-3 rounded-lg bg-orange-500 text-white hover:bg-orange-600 transition" type="button" aria-label="Scanner QR">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-2 0h-2m0 0H8m0 0H6m2 0v-2m0 2v2m0-2h2m-2 0H6m2 0v-2m0 2v2m12-6h-2m2 0v-2m0 2v2m0-2h-2m2 0v-2m0 2v2" />
                    </svg>
                </button>
            </div>
            <p class="text-xs text-gray-500 mt-1">Format attendu : NumChantier-Date-Lot12345</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="card text-center p-3">
                <p class="text-2xl font-bold text-gray-800" x-text="$parent.lots?.length || 0"></p>
                <p class="text-xs text-gray-500">Lots</p>
            </div>
            <div class="card text-center p-3">
                <p class="text-2xl font-bold text-orange-500" x-text="($parent.lots || []).filter(l => l.restant > 0 && l.restant / l.total < 0.2).length"></p>
                <p class="text-xs text-gray-500">Stock bas</p>
            </div>
            <div class="card text-center p-3">
                <p class="text-2xl font-bold text-red-500" x-text="($parent.lots || []).filter(l => l.restant <= 0).length"></p>
                <p class="text-xs text-gray-500">Épuisés</p>
            </div>
        </div>

        <!-- Search -->
        <div class="mb-4">
            <input
                type="text"
                x-model="search"
                placeholder="Rechercher un produit..."
                class="input-field w-full"
            >
        </div>

        <!-- Lots List -->
        <div class="space-y-3" x-show="($parent.lots || []).length > 0" x-cloak>
            <template x-for="lot in ($parent.lots || []).filter(l => (l.nom?.toLowerCase() || '').includes(search.toLowerCase()) || (l.reference?.toLowerCase() || '').includes(search.toLowerCase()))" :key="lot.id">
                <div class="card overflow-hidden">
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="text-xs text-gray-500 font-mono" x-text="lot.reference"></p>
                                <h3 class="font-semibold text-gray-800 text-sm" x-text="lot.nom"></h3>
                            </div>
                            <span
                                :class="{
                                    'bg-red-100 text-red-700 border-red-200': lot.restant <= 0,
                                    'bg-orange-100 text-orange-700 border-orange-200': lot.restant > 0 && lot.restant / lot.total < 0.2,
                                    'bg-green-100 text-green-700 border-green-200': lot.restant / lot.total >= 0.2
                                }"
                                class="text-xs px-2 py-1 rounded-full border font-medium"
                                x-text="lot.restant <= 0 ? 'Épuisé' : (lot.restant / lot.total < 0.2 ? 'Stock bas' : 'OK')"
                            ></span>
                        </div>

                        <!-- Stock bar -->
                        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-2">
                            <div
                                class="h-2.5 rounded-full transition-all duration-300"
                                :class="{
                                    'bg-red-500': lot.restant <= 0,
                                    'bg-orange-500': lot.restant > 0 && lot.restant / lot.total < 0.2,
                                    'bg-green-500': lot.restant / lot.total >= 0.2
                                }"
                                :style="'width: ' + ((lot.total > 0 ? lot.restant / lot.total : 0) * 100) + '%;'"
                            ></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500 mb-3">
                            <span x-text="lot.restant + '/' + lot.total + ' restant'" ></span>
                            <span x-text="(lot.total > 0 ? Math.round((lot.restant / lot.total) * 100) : 0) + '%'" ></span>
                        </div>

                        <div class="flex justify-between items-center">
                            <p class="text-xs text-gray-400" x-text="lot.date_reception ? 'Reçu le ' + lot.date_reception : ''"></p>
                            <button
                                @click="goToConso(lot)"
                                class="text-xs btn-primary px-3 py-1.5 rounded-lg font-medium"
                                :disabled="lot.restant <= 0"
                                :class="{ 'opacity-50 cursor-not-allowed': lot.restant <= 0 }"
                            >
                                Enregistrer consommation
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty state -->
        <div x-show="($parent.lots || []).length === 0" class="text-center py-10" x-cloak>
            <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h3 class="text-gray-500 font-medium mb-1">Aucun lot de matériaux</h3>
            <p class="text-sm text-gray-400">Scannez un QR ou ajoutez des matériaux depuis l'interface web.</p>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function materiauxScreen() {
        return {
            search: '',
            qrInput: '',
            scanQR() {
                const qrData = this.qrInput.trim();
                if (!qrData) return;
                if (this.$parent && typeof this.$parent.parseLotQR === 'function') {
                    this.$parent.parseLotQR(qrData);
                }
                this.qrInput = '';
            },
            goToConso(lot) {
                if (this.$parent && typeof this.$parent.selectLot === 'function') {
                    this.$parent.selectLot(lot);
                }
            }
        };
    }
</script>
@endsection
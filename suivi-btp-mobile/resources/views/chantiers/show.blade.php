<div x-show="currentChantier" class="slide-in">
    <!-- Header Chantier -->
    <div class="bg-white px-4 py-4 mb-3 border-b border-gray-200">
        <div class="flex items-center gap-2 mb-2">
            <span class="text-xs font-mono text-gray-500" x-text="currentChantier.ref"></span>
            <span class="px-2 py-0.5 rounded-full text-xs font-medium" :class="getStatusColor(currentChantier.status)" x-text="getStatusLabel(currentChantier.status)"></span>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-1" x-text="currentChantier.title"></h2>
        <p class="text-sm text-gray-500 mb-3" x-text="currentChantier.client"></p>
        
        <div class="flex items-center gap-1 text-sm text-gray-500 mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span x-text="currentChantier.adresse"></span>
        </div>
        
        <!-- Budget & Avancement -->
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-gray-50 rounded-xl p-3">
                <p class="text-xs text-gray-500 mb-1">Budget consommé</p>
                <p class="text-lg font-bold" :class="(currentChantier.budget_conso / currentChantier.budget_prev) > 0.9 ? 'text-danger' : 'text-primary'" x-text="formatMoney(currentChantier.budget_conso)"></p>
                <div class="w-full h-1.5 bg-gray-200 rounded-full mt-1">
                    <div class="h-full rounded-full" :class="(currentChantier.budget_conso / currentChantier.budget_prev) > 0.9 ? 'bg-danger' : 'bg-primary'" :style="'width: ' + Math.min((currentChantier.budget_conso / currentChantier.budget_prev) * 100, 100) + '%'"></div>
                </div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <p class="text-xs text-gray-500 mb-1">Avancement</p>
                <p class="text-lg font-bold text-success" x-text="currentChantier.avancement + '%'"></p>
                <div class="w-full h-1.5 bg-gray-200 rounded-full mt-1">
                    <div class="h-full bg-success rounded-full" :style="'width: ' + currentChantier.avancement + '%'"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions Rapides -->
    <div class="px-4 mb-4">
        <div class="grid grid-cols-3 gap-3">
            <button @click="navigate('pointage', {chantier: currentChantier})" class="card p-3 flex flex-col items-center gap-2 active:bg-gray-50">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-700">Pointage</span>
            </button>
            <button @click="navigate('materiaux', {chantier: currentChantier})" class="card p-3 flex flex-col items-center gap-2 active:bg-gray-50">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-700">Matériaux</span>
            </button>
            <button @click="showChantierDetails = !showChantierDetails" class="card p-3 flex flex-col items-center gap-2 active:bg-gray-50">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-700">Détails</span>
            </button>
        </div>
    </div>
    
    <!-- Détails Chantier -->
    <div x-show="showChantierDetails" x-transition class="px-4 mb-4">
        <div class="card">
            <h3 class="font-bold text-gray-800 mb-3">Détails du chantier</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Budget prévisionnel</span>
                    <span class="font-medium" x-text="formatMoney(currentChantier.budget_prev)"></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Budget engagé</span>
                    <span class="font-medium" x-text="formatMoney(currentChantier.budget_conso)"></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Reste à dépenser</span>
                    <span class="font-medium" x-text="formatMoney(currentChantier.budget_prev - currentChantier.budget_conso)"></span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-500">Taux d'avancement</span>
                    <span class="font-medium text-success" x-text="currentChantier.avancement + '%'"></span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Timeline / Activités récentes -->
    <div class="px-4 mb-4">
        <h3 class="font-bold text-gray-800 mb-3">Activités récentes</h3>
        <div class="space-y-3">
            <div class="flex gap-3">
                <div class="w-2 h-full bg-gray-200 rounded-full relative">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3 h-3 bg-primary rounded-full"></div>
                </div>
                <div class="flex-1 pb-4">
                    <p class="text-sm font-medium">Pointage matin</p>
                    <p class="text-xs text-gray-500">Aujourd'hui, 07:30</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">Présent</span>
                </div>
            </div>
            <div class="flex gap-3">
                <div class="w-2 h-full bg-gray-200 rounded-full relative">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3 h-3 bg-orange-500 rounded-full"></div>
                </div>
                <div class="flex-1 pb-4">
                    <p class="text-sm font-medium">Consommation matériaux</p>
                    <p class="text-xs text-gray-500">Hier, 14:15</p>
                    <p class="text-xs text-gray-600 mt-1">Ciment CPJ 42.5 — 15 sacs</p>
                </div>
            </div>
        </div>
    </div>
</div>

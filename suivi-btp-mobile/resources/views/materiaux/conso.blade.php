<div x-data="consoScreen()" x-init="init()" class="p-4">
    <!-- Lot Info -->
    <div class="card mb-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white" x-show="currentLot">
        <p class="text-xs opacity-80 mb-1">Consommation matériaux</p>
        <h2 class="font-bold" x-text="currentLot?.product_label"></h2>
        <p class="text-sm opacity-80" x-text="currentLot?.ref"></p>
    </div>
    
    <!-- Stock Info -->
    <div class="grid grid-cols-2 gap-3 mb-4">
        <div class="card p-3 text-center bg-green-50 border-green-200">
            <p class="text-2xl font-bold text-success" x-text="currentLot?.quantite_restante"></p>
            <p class="text-xs text-gray-500">Stock restant</p>
        </div>
        <div class="card p-3 text-center">
            <p class="text-2xl font-bold text-gray-800" x-text="currentLot?.quantite_initiale"></p>
            <p class="text-xs text-gray-500">Quantité initiale</p>
        </div>
    </div>
    
    <!-- Form -->
    <div class="card mb-4">
        <h3 class="font-bold text-gray-800 mb-4">Nouvelle consommation</h3>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantité consommée</label>
            <div class="flex gap-2">
                <input type="number" x-model.number="quantite" min="0.01" step="0.01" 
                       :max="currentLot?.quantite_restante"
                       placeholder="0.00" class="input-field text-lg font-bold">
                <button @click="quantite = currentLot?.quantite_restante" class="btn-secondary whitespace-nowrap text-sm">Tout</button>
            </div>
            <p x-show="quantite > currentLot?.quantite_restante" class="text-xs text-danger mt-1">Quantité supérieure au stock restant</p>
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
            <input type="date" x-model="dateConso" class="input-field">
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Description (optionnel)</label>
            <textarea x-model="description" rows="3" placeholder="Usage, emplacement, etc." class="input-field resize-none"></textarea>
        </div>
        
        <!-- Quick quantities -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Quantités rapides</label>
            <div class="flex flex-wrap gap-2">
                <template x-for="q in quickQuantities" :key="q">
                    <button @click="quantite = q" 
                            class="px-3 py-1.5 rounded-lg text-sm border transition-colors"
                            :class="quantite == q ? 'bg-primary text-white border-primary' : 'bg-white text-gray-700 border-gray-300'"
                            x-text="q"></button>
                </template>
            </div>
        </div>
    </div>
    
    <!-- Photo -->
    <div class="card mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-3">Photo (optionnel)</label>
        <div class="relative">
            <input type="file" accept="image/*" capture="environment" @change="handlePhoto($event)" class="hidden" x-ref="photoInput">
            <button @click="$refs.photoInput.click()" 
                    class="w-full border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center gap-2 transition-colors hover:border-primary"
                    :class="photoPreview ? 'border-primary bg-blue-50' : ''">
                <template x-if="!photoPreview">
                    <div class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-sm text-gray-500">Prendre une photo</span>
                    </div>
                </template>
                <img x-show="photoPreview" :src="photoPreview" class="max-h-32 rounded-lg">
            </button>
            <button x-show="photoPreview" @click="photo = null; photoPreview = null" class="absolute top-2 right-2 bg-danger text-white rounded-full p-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
    
    <!-- Submit -->
    <button @click="submit()" :disabled="loading || !isValid"
            class="w-full btn-primary py-4 text-lg flex items-center justify-center gap-2 mb-4"
            :class="(!isValid || loading) ? 'opacity-50 cursor-not-allowed' : ''">
        <span x-show="loading" class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
        <span x-text="loading ? 'Enregistrement...' : 'Valider la consommation'"></span>
    </button>
    
    <!-- Recent Consumptions -->
    <div class="card" x-show="recentConsos.length > 0">
        <h3 class="font-bold text-gray-800 mb-3">Consommations récentes</h3>
        <div class="space-y-2">
            <template x-for="conso in recentConsos" :key="conso.id">
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="text-sm font-medium" x-text="conso.quantite + ' unités'"></p>
                        <p class="text-xs text-gray-500" x-text="formatDate(conso.date)"></p>
                    </div>
                    <span class="text-xs text-gray-400" x-text="conso.description || '—'"></span>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function consoScreen() {
    return {
        quantite: null,
        dateConso: new Date().toISOString().split('T')[0],
        description: '',
        photo: null,
        photoPreview: null,
        loading: false,
        quickQuantities: [1, 5, 10, 25, 50],
        recentConsos: [],
        
        get currentLot() {
            return this.$parent.currentLot;
        },
        
        get currentChantier() {
            return this.$parent.currentChantier;
        },
        
        get isValid() {
            return this.quantite && this.quantite > 0 && this.quantite <= (this.currentLot?.quantite_restante || 0);
        },
        
        init() {
            if (!this.currentLot) {
                this.$parent.navigate('materiaux');
            }
        },
        
        handlePhoto(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    this.photo = ev.target.result;
                    this.photoPreview = ev.target.result;
                };
                reader.readAsDataURL(file);
            }
        },
        
        async submit() {
            if (!this.isValid) return;
            
            const payload = {
                fk_lot: this.currentLot.id,
                fk_project: this.currentChantier.id,
                date_conso: this.dateConso,
                quantite_consommee: parseFloat(this.quantite),
                fk_user: this.$parent.user?.id || 1,
                description: this.description,
            };
            
            this.loading = true;
            const success = await this.$parent.submitConso(payload);
            this.loading = false;
            
            if (success) {
                this.quantite = null;
                this.description = '';
                this.photo = null;
                this.photoPreview = null;
                this.$parent.loadLots(this.currentChantier.id);
            }
        },
        
        formatDate(date) {
            if (!date) return '—';
            return new Date(date).toLocaleDateString('fr-FR');
        }
    }
}
</script>

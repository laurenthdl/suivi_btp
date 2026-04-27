@extends('layouts.mobile')

@section('title', 'Pointage')

@section('page-title', 'Pointage')

@section('content')
<div x-data="pointageScreen()" class="flex flex-col gap-4 pb-24" x-cloak>

    {{-- Info chantier --}}
    <div class="card bg-gradient-to-r from-blue-700 to-blue-600 text-white shadow-lg -mx-4 -mt-4 rounded-none rounded-b-2xl px-5 py-6">
        <p class="text-xs text-blue-100 font-medium uppercase tracking-wide mb-1">Chantier actuel</p>
        <h2 class="text-xl font-bold" x-text="chantier?.nom ?? 'Aucun chantier assigné'"></h2>
        <div class="flex items-center gap-2 mt-2 text-sm text-blue-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span x-text="chantier?.localisation ?? 'Localisation inconnue'"></span>
        </div>
    </div>

    {{-- Navigation date --}}
    <div class="card bg-white shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <button @click="changeDate(-1)" class="p-2 text-gray-500 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <div class="text-center">
                <p class="text-lg font-bold text-gray-800" x-text="formatDate(currentDate)"></p>
                <p class="text-xs text-gray-400 uppercase tracking-wide" x-text="formatDay(currentDate)"></p>
            </div>
            <button @click="changeDate(1)" class="p-2 text-gray-500 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        <div class="flex justify-between gap-1">
            <template x-for="day in weekDays" :key="day.date">
                <div class="flex flex-col items-center gap-1 flex-1">
                    <span class="text-[10px] text-gray-400 uppercase" x-text="day.label"></span>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-all"
                         :class="isSameDate(day.date, currentDate) ? 'bg-blue-600 text-white shadow' : 'text-gray-600 hover:bg-gray-100'"
                         x-text="day.num"
                         @click="currentDate = day.date; loadPointage()">
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="card bg-white">
        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">État du pointage</h3>
        <div class="flex gap-3">
            <div class="flex-1 rounded-xl p-4 text-center border transition-all"
                 :class="pointage?.matin ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-100'">
                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center mb-2"
                     :class="pointage?.matin ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                </div>
                <p class="text-xs font-semibold text-gray-700">Matin</p>
                <p class="text-[10px] mt-1" :class="pointage?.matin ? 'text-green-600' : 'text-gray-400'" x-text="pointage?.matin ? 'Pointé' : 'Non pointé'"></p>
            </div>
            <div class="flex-1 rounded-xl p-4 text-center border transition-all"
                 :class="pointage?.apresMidi ? 'bg-blue-50 border-blue-200' : 'bg-gray-50 border-gray-100'">
                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center mb-2"
                     :class="pointage?.apresMidi ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-400'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </div>
                <p class="text-xs font-semibold text-gray-700">Après-midi</p>
                <p class="text-[10px] mt-1" :class="pointage?.apresMidi ? 'text-blue-600' : 'text-gray-400'" x-text="pointage?.apresMidi ? 'Pointé' : 'Non pointé'"></p>
            </div>
        </div>
    </div>

    {{-- Sélection période --}}
    <div class="card bg-white">
        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Période</h3>
        <div class="flex gap-2">
            <button @click="typePointage = 'matin'"
                    class="flex-1 py-3 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all border"
                    :class="typePointage === 'matin' ? 'bg-green-50 border-green-300 text-green-700 shadow-sm' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                Matin
            </button>
            <button @click="typePointage = 'apres-midi'"
                    class="flex-1 py-3 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all border"
                    :class="typePointage === 'apres-midi' ? 'bg-blue-50 border-blue-300 text-blue-700 shadow-sm' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                Après-midi
            </button>
        </div>
    </div>

    {{-- Sélection présence --}}
    <div class="card bg-white">
        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Présence</h3>
        <div class="flex gap-2">
            <button @click="presence = 'present'"
                    class="flex-1 py-3 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all border"
                    :class="presence === 'present' ? 'bg-green-500 border-green-600 text-white shadow-sm' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Présent
            </button>
            <button @click="presence = 'absent'"
                    class="flex-1 py-3 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all border"
                    :class="presence === 'absent' ? 'bg-red-500 border-red-600 text-white shadow-sm' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Absent
            </button>
        </div>
    </div>

    {{-- Photo --}}
    <div class="card bg-white">
        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Photo justificative</h3>
        <div x-show="!photo" class="relative">
            <input type="file" id="photo-input" accept="image/*" capture="environment" class="hidden" @change="handlePhoto">
            <label for="photo-input" 
                   class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 cursor-pointer hover:bg-blue-50 hover:border-blue-400 transition-all group"
                   @drop.prevent="handleDrop($event)"
                   @dragover.prevent
                   @dragenter.prevent="$event.currentTarget.classList.add('border-blue-400', 'bg-blue-50')"
                   @dragleave.prevent="$event.currentTarget.classList.remove('border-blue-400', 'bg-blue-50')">
                <div class="w-14 h-14 rounded-full bg-gray-100 group-hover:bg-blue-100 flex items-center justify-center mb-3 transition-all">
                    <svg class="w-7 h-7 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-600 group-hover:text-blue-700">Touchez pour prendre une photo</p>
                <p class="text-xs text-gray-400 mt-1">Ou glissez-déposez ici</p>
            </label>
        </div>
        <div x-show="photo" class="relative rounded-xl overflow-hidden">
            <img :src="photo" class="w-full h-48 object-cover" alt="Preview">
            <button @click="photo = null" class="absolute top-2 right-2 w-8 h-8 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-red-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- GPS --}}
    <div class="card bg-white">
        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Géolocalisation</h3>

        <div x-show="!latitude" class="flex flex-col items-center gap-3 py-4">
            <button @click="getLocation()" class="btn-primary flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Obtenir ma position
            </button>
        </div>

        <div x-show="latitude" class="flex flex-col gap-3">
            <div class="rounded-lg overflow-hidden bg-gray-100" style="min-height: 180px;">
                <p class="text-xs text-gray-500 p-3 text-center" x-show="!mapLoaded">Chargement de la carte...</p>
                {{-- Remplacez par votre composant carte ou iframe --}}
                <iframe x-show="mapLoaded"
                        :src="'https://maps.google.com/maps?q=' + latitude + ',' + longitude + '&z=15&output=embed'"
                        class="w-full h-44 border-0"
                        title="Carte de localisation"
                        loading="lazy"
                        @load="mapLoaded = true">
                </iframe>
            </div>
            <div class="flex items-center justify-between">
                <div class="text-xs text-gray-600 font-mono">
                    <span x-text="formatCoords(latitude, longitude)"></span>
                </div>
                <button @click="getLocation()" class="flex items-center gap-1 text-xs text-blue-600 font-medium hover:text-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Actualiser
                </button>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Précision : <span x-text="precision ? `±${Math.round(precision)}m` : 'Inconnue'"></span></span>
            </div>
        </div>

        {{-- Alerte hors périmètre --}}
        <div x-show="horsPerimetre" 
             x-transition
             class="mt-3 flex items-start gap-2 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <p class="font-semibold">Hors périmètre du chantier</p>
                <p class="text-xs text-red-600 mt-0.5" x-text="`Distance : ${distanceChantier?.toFixed(0)}m`"></p>
            </div>
        </div>
    </div>

    {{-- Bouton validation --}}
    <button @click="submit()"
            :disabled="!canSubmit || isSubmitting"
            class="w-full py-4 rounded-2xl text-base font-bold text-white shadow-lg flex items-center justify-center gap-2 transition-all disabled:opacity-60 disabled:cursor-not-allowed"
            :class="presence === 'absent' ? 'bg-red-500 hover:bg-red-600 active:bg-red-700' : 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800'">
        <svg x-show="isSubmitting" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span x-text="isSubmitting ? 'Envoi en cours...' : (presence === 'absent' ? 'Valider l\'absence' : 'Valider le pointage')"></span>
    </button>

    {{-- Historique du jour --}}
    <div class="card bg-white" x-show="historique.length > 0">
        <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Historique du jour</h3>
        <div class="flex flex-col gap-2">
            <template x-for="entry in historique" :key="entry.id">
                <div class="flex items-center justify-between p-3 rounded-lg border"
                     :class="entry.presence === 'absent' ? 'bg-red-50 border-red-100' : (entry.type === 'matin' ? 'bg-green-50 border-green-100' : 'bg-blue-50 border-blue-100')">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold"
                             :class="entry.presence === 'absent' ? 'bg-red-100 text-red-600' : (entry.type === 'matin' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600')"
                             x-text="entry.type === 'matin' ? 'M' : 'A'">
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700" x-text="entry.type === 'matin' ? 'Matin' : 'Après-midi'"></p>
                            <p class="text-[10px] text-gray-400" x-text="formatTime(entry.heure)"></p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-full"
                          :class="entry.presence === 'absent' ? 'bg-red-200 text-red-700' : 'bg-green-200 text-green-700'"
                          x-text="entry.presence === 'absent' ? 'Absent' : 'Présent'">
                    </span>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function pointageScreen() {
    return {
        // État
        currentDate: new Date().toISOString().split('T')[0],
        typePointage: 'matin',
        presence: 'present',
        photo: null,
        latitude: null,
        longitude: null,
        precision: null,
        distanceChantier: null,
        isSubmitting: false,
        mapLoaded: false,
        chantier: null,
        pointage: null,
        historique: [],

        // Données calculées
        get weekDays() {
            const days = [];
            const startOfWeek = new Date(this.currentDate);
            startOfWeek.setDate(startOfWeek.getDate() - startOfWeek.getDay() + 1); // Lundi
            const dayLabels = ['L', 'M', 'M', 'J', 'V', 'S', 'D'];
            for (let i = 0; i < 7; i++) {
                const d = new Date(startOfWeek);
                d.setDate(startOfWeek.getDate() + i);
                days.push({
                    date: d.toISOString().split('T')[0],
                    label: dayLabels[i],
                    num: d.getDate()
                });
            }
            return days;
        },

        get horsPerimetre() {
            return this.distanceChantier !== null && this.distanceChantier > (this.chantier?.rayon || 500);
        },

        get canSubmit() {
            return this.typePointage && this.presence && this.latitude !== null;
        },

        // Méthodes
        async init() {
            await this.loadChantier();
            this.loadPointage();
        },

        async loadChantier() {
            try {
                const res = await fetch('/api/chantier/assigne');
                if (!res.ok) throw new Error('Non assigné');
                this.chantier = await res.json();
            } catch (e) {
                this.chantier = null;
            }
        },

        async loadPointage() {
            try {
                const res = await fetch(`/api/pointage?date=${this.currentDate}`);
                if (!res.ok) throw new Error('Aucun pointage');
                const data = await res.json();
                this.pointage = data.pointage || { matin: false, apresMidi: false };
                this.historique = data.historique || [];
            } catch (e) {
                this.pointage = { matin: false, apresMidi: false };
                this.historique = [];
            }
        },

        changeDate(days) {
            const d = new Date(this.currentDate);
            d.setDate(d.getDate() + days);
            this.currentDate = d.toISOString().split('T')[0];
            this.loadPointage();
        },

        getLocation() {
            if (!navigator.geolocation) {
                alert('La géolocalisation n\'est pas supportée par ce navigateur.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    this.latitude = position.coords.latitude;
                    this.longitude = position.coords.longitude;
                    this.precision = position.coords.accuracy;
                    this.mapLoaded = false;

                    if (this.chantier?.lat && this.chantier?.lng) {
                        this.distanceChantier = this.calculateDistance(
                            this.latitude, this.longitude,
                            this.chantier.lat, this.chantier.lng
                        );
                    }
                },
                (error) => {
                    let msg = 'Impossible d\'obtenir votre position.';
                    switch(error.code) {
                        case error.PERMISSION_DENIED: msg = 'Vous devez autoriser l\'accès à votre position.'; break;
                        case error.POSITION_UNAVAILABLE: msg = 'Position indisponible.'; break;
                        case error.TIMEOUT: msg = 'Délai d\'attente dépassé.'; break;
                    }
                    alert(msg);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        },

        handlePhoto(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                this.photo = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        handleDrop(event) {
            event.preventDefault();
            const file = event.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.photo = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        async submit() {
            if (!this.canSubmit || this.isSubmitting) return;

            this.isSubmitting = true;

            const payload = {
                date: this.currentDate,
                type: this.typePointage,
                presence: this.presence,
                photo: this.photo,
                latitude: this.latitude,
                longitude: this.longitude,
                precision: this.precision,
                chantier_id: this.chantier?.id
            };

            try {
                await this.$parent.submitPointage(payload);
                await this.loadPointage();
                // Reset
                this.photo = null;
                this.presence = 'present';
            } catch (error) {
                console.error('Erreur pointage:', error);
            } finally {
                this.isSubmitting = false;
            }
        },

        // Helpers
        formatDate(dateStr) {
            const date = new Date(dateStr + 'T00:00:00');
            return date.toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric' });
        },

        formatDay(dateStr) {
            const date = new Date(dateStr + 'T00:00:00');
            return date.toLocaleDateString('fr-FR', { weekday: 'long' });
        },

        formatTime(ts) {
            return new Date(ts).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
        },

        formatCoords(lat, lng) {
            if (lat == null || lng == null) return '';
            return `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        },

        isSameDate(d1, d2) {
            return d1 === d2;
        },

        calculateDistance(lat1, lng1, lat2, lng2) {
            const R = 6371e3; // Rayon's de la Terre en mètres
            const φ1 = lat1 * Math.PI / 180;
            const φ2 = lat2 * Math.PI / 180;
            const Δφ = (lat2 - lat1) * Math.PI / 180;
            const Δλ = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
                      Math.cos(φ1) * Math.cos(φ2) *
                      Math.sin(Δλ/2) * Math.sin(Δλ/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }
    }
}
</script>
@endsection

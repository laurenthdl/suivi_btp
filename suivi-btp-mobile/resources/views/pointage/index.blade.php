@extends('layouts.mobile')

@section('content')
<div x-data="pointageApp()" class="p-4">
    <h1 class="text-xl font-bold mb-4">Pointage — Chantier</h1>

    <div class="bg-white rounded-lg shadow p-4 mb-4">
        <label class="block text-sm font-medium mb-1">Chantier</label>
        <select x-model="projectId" class="w-full border rounded p-2 touch-target">
            <option value="">Sélectionner</option>
            <option value="1">Chantier A</option>
            <option value="2">Chantier B</option>
        </select>
    </div>

    <div class="bg-white rounded-lg shadow p-4 mb-4">
        <div class="flex justify-between mb-4">
            <button @click="typePointage='matin'" :class="typePointage==='matin' ? 'bg-blue-600 text-white' : 'bg-gray-200'" class="flex-1 mr-2 py-3 rounded font-semibold touch-target">Matin</button>
            <button @click="typePointage='apresmidi'" :class="typePointage==='apresmidi' ? 'bg-blue-600 text-white' : 'bg-gray-200'" class="flex-1 ml-2 py-3 rounded font-semibold touch-target">Après-midi</button>
        </div>

        <div class="flex justify-between mb-4">
            <button @click="presence=1" :class="presence===1 ? 'bg-green-600 text-white' : 'bg-gray-200'" class="flex-1 mr-2 py-3 rounded font-semibold touch-target">Présent</button>
            <button @click="presence=0" :class="presence===0 ? 'bg-red-600 text-white' : 'bg-gray-200'" class="flex-1 ml-2 py-3 rounded font-semibold touch-target">Absent</button>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Photo</label>
            <input type="file" accept="image/*" capture="environment" @change="handlePhoto($event)" class="w-full touch-target">
            <img x-show="photoPreview" :src="photoPreview" class="mt-2 max-h-40 rounded">
        </div>

        <div class="mb-4 text-sm text-gray-600">
            <p>Latitude: <span x-text="latitude"></span></p>
            <p>Longitude: <span x-text="longitude"></span></p>
            <button @click="getLocation()" class="text-blue-600 underline">Actualiser GPS</button>
        </div>

        <button @click="submit()" :disabled="loading" class="w-full bg-blue-700 text-white py-3 rounded font-bold touch-target disabled:opacity-50">
            <span x-show="!loading">Valider le pointage</span>
            <span x-show="loading">Envoi...</span>
        </button>

        <div x-show="message" x-text="message" :class="error ? 'text-red-600' : 'text-green-600'" class="mt-3 text-center text-sm font-medium"></div>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="font-bold mb-2">Synchronisation</h2>
        <p class="text-sm text-gray-600 mb-2">Pointages en attente: <span x-text="pendingCount"></span></p>
        <button @click="sync()" class="w-full bg-gray-700 text-white py-2 rounded touch-target">Synchroniser</button>
    </div>
</div>

<script>
function pointageApp() {
    return {
        projectId: '',
        typePointage: 'matin',
        presence: 1,
        photo: null,
        photoPreview: null,
        latitude: null,
        longitude: null,
        loading: false,
        message: '',
        error: false,
        pendingCount: 0,

        init() {
            this.getLocation();
            this.countPending();
            setInterval(() => this.countPending(), 5000);
        },

        getLocation() {
            if (!navigator.geolocation) {
                this.latitude = 'Non supporté';
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.latitude = pos.coords.latitude.toFixed(6);
                    this.longitude = pos.coords.longitude.toFixed(6);
                },
                () => {
                    this.latitude = 'Erreur';
                    this.longitude = 'Erreur';
                }
            );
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

        submit() {
            if (!this.projectId) {
                this.message = 'Veuillez sélectionner un chantier';
                this.error = true;
                return;
            }

            const payload = {
                fk_project: parseInt(this.projectId),
                fk_user: 1,
                date_pointage: new Date().toISOString().split('T')[0],
                type_pointage: this.typePointage,
                presence: this.presence,
                latitude: this.latitude,
                longitude: this.longitude,
                photo: this.photo,
                device_id: navigator.userAgent,
            };

            this.loading = true;
            this.message = '';

            fetch('/api/pointage', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(async (r) => {
                if (!r.ok) throw new Error(await r.text());
                this.message = 'Pointage enregistré';
                this.error = false;
                this.photo = null;
                this.photoPreview = null;
            })
            .catch((err) => {
                this.saveOffline(payload);
                this.message = 'Hors ligne: sauvegardé localement';
                this.error = false;
            })
            .finally(() => {
                this.loading = false;
                this.countPending();
            });
        },

        saveOffline(payload) {
            let pending = JSON.parse(localStorage.getItem('pending_pointages') || '[]');
            pending.push(payload);
            localStorage.setItem('pending_pointages', JSON.stringify(pending));
        },

        countPending() {
            const pending = JSON.parse(localStorage.getItem('pending_pointages') || '[]');
            this.pendingCount = pending.length;
        },

        sync() {
            let pending = JSON.parse(localStorage.getItem('pending_pointages') || '[]');
            if (pending.length === 0) {
                this.message = 'Rien à synchroniser';
                this.error = false;
                return;
            }

            this.loading = true;
            let success = 0;
            let failed = 0;

            Promise.all(pending.map(p =>
                fetch('/api/pointage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(p)
                }).then(r => { if (r.ok) success++; else failed++; })
                .catch(() => { failed++; })
            )).then(() => {
                if (failed === 0) {
                    localStorage.removeItem('pending_pointages');
                    this.message = success + ' pointage(s) synchronisé(s)';
                    this.error = false;
                } else {
                    let remaining = pending.slice(success);
                    localStorage.setItem('pending_pointages', JSON.stringify(remaining));
                    this.message = success + ' envoyé(s), ' + failed + ' en attente';
                    this.error = true;
                }
                this.countPending();
                this.loading = false;
            });
        }
    }
}
</script>
@endsection

@extends('layouts.mobile')

@section('title')
Connexion
@endsection

@section('page-title')
Connexion
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-[#2563EB] to-[#1D4ED8] p-4">
    <div class="w-full max-w-sm">
        <!-- Logo -->
        <div class="flex justify-center mb-8">
            <div class="bg-white rounded-2xl p-4 shadow-lg">
                <svg class="w-12 h-12 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>

        <!-- Formulaire -->
        <form x-data="loginForm()" @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-white text-sm font-medium mb-1">Email</label>
                <input 
                    type="email" 
                    x-model="form.email"
                    class="input-field w-full"
                    placeholder="votre@email.com"
                    required
                >
            </div>

            <div>
                <label class="block text-white text-sm font-medium mb-1">Mot de passe</label>
                <div class="relative">
                    <input 
                        :type="showPassword ? 'text' : 'password'"
                        x-model="form.password"
                        class="input-field w-full pr-10"
                        placeholder="••••••••"
                        required
                    >
                    <button 
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-white/70 hover:text-white"
                    >
                        <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="error" x-cloak class="bg-red-500/20 border border-red-400 text-white px-4 py-2 rounded-lg text-sm" x-text="error"></div>

            <div x-show="success" x-cloak class="bg-green-500/20 border border-green-400 text-white px-4 py-2 rounded-lg text-sm">
                Connexion réussie !
            </div>

            <button 
                type="submit" 
                class="btn-primary w-full"
                :disabled="loading"
            >
                <span x-show="!loading">Se connecter</span>
                <span x-show="loading">Connexion...</span>
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function loginForm() {
    return {
        form: {
            email: '',
            password: ''
        },
        showPassword: false,
        loading: false,
        error: '',
        success: false,
        submit() {
            this.loading = true;
            this.error = '';
            this.success = false;
            
            fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(this.form)
            })
            .then(response => response.json())
            .then(data => {
                this.loading = false;
                if (data.success || data.token || data.access_token) {
                    localStorage.setItem('auth_token', data.token || data.access_token);
                    if (data.user) {
                        localStorage.setItem('user', JSON.stringify(data.user));
                    }
                    this.success = true;
                    // Pas de redirection – l'application gère la suite côté client
                } else {
                    this.error = data.message || 'Identifiants incorrects';
                }
            })
            .catch(err => {
                this.loading = false;
                this.error = 'Une erreur est survenue. Veuillez réessayer.';
            });
        }
    }
}
</script>
@endsection

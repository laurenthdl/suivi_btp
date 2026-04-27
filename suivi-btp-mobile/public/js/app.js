// Suivi BTP - Application Mobile
// Alpine.js SPA avec routage client, offline-first

document.addEventListener('alpine:init', () => {
    Alpine.data('mobileApp', () => ({
        isLoggedIn: false,
        isOnline: navigator.onLine,
        currentPage: 'login',
        pageHistory: [],
        showHeader: true,
        showNav: true,
        globalLoading: false,
        loadingMessage: 'Chargement...',
        toasts: [],
        user: null,
        pendingTotal: 0,
        currentChantier: null,
        currentLot: null,
        lots: [],
        chantiers: [],

        init() {
            this.checkAuth();
            this.updateOnlineStatus();
            
            window.addEventListener('online', () => {
                this.isOnline = true;
                this.showToast('Connexion rétablie', 'success');
            });
            
            window.addEventListener('offline', () => {
                this.isOnline = false;
                this.showToast('Mode hors ligne', 'warning');
            });
            
            // Charger données demo si connecté
            if (this.isLoggedIn) {
                this.loadChantiers();
            }
        },

        checkAuth() {
            const token = localStorage.getItem('suivi_btp_token');
            const userData = localStorage.getItem('suivi_btp_user');
            if (token && userData) {
                this.isLoggedIn = true;
                this.user = JSON.parse(userData);
                this.currentPage = 'dashboard';
            }
        },

        updateOnlineStatus() {
            this.isOnline = navigator.onLine;
        },

        navigate(page) {
            if (page !== this.currentPage) {
                this.pageHistory.push(this.currentPage);
                this.currentPage = page;
                window.scrollTo(0, 0);
                this.countPending();
                
                if (page === 'dashboard') this.loadChantiers();
                if (page === 'materiaux' && this.currentChantier) this.loadLots(this.currentChantier.id);
            }
        },

        goBack() {
            if (this.pageHistory.length > 0) {
                this.currentPage = this.pageHistory.pop();
            } else {
                this.currentPage = 'dashboard';
            }
        },

        get canGoBack() {
            return this.currentPage !== 'dashboard' && this.currentPage !== 'login';
        },

        showToast(message, type = 'info', duration = 3000) {
            const toast = { id: Date.now(), message, type, visible: true };
            this.toasts.push(toast);
            setTimeout(() => {
                toast.visible = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== toast.id);
                }, 300);
            }, duration);
        },

        setLoading(state, message = 'Chargement...') {
            this.globalLoading = state;
            this.loadingMessage = message;
        },

        login(token, user) {
            localStorage.setItem('suivi_btp_token', token);
            localStorage.setItem('suivi_btp_user', JSON.stringify(user));
            this.isLoggedIn = true;
            this.user = user;
            this.currentPage = 'dashboard';
            this.loadChantiers();
        },

        logout() {
            localStorage.removeItem('suivi_btp_token');
            localStorage.removeItem('suivi_btp_user');
            this.isLoggedIn = false;
            this.user = null;
            this.currentPage = 'login';
            this.showToast('Déconnecté', 'info');
        },

        // Chantiers
        loadChantiers() {
            this.chantiers = [
                { id: 1, ref: 'CH-2026-001', title: 'Construction Villa Abidjan', client: 'M. KOUAME', budget_prev: 50000000, budget_conso: 23000000, avancement: 45, status: 'en_cours', adresse: 'Cocody, Abidjan' },
                { id: 2, ref: 'CH-2026-002', title: 'Rénovation Bureau Plateau', client: 'SARL CONSTRUCT', budget_prev: 15000000, budget_conso: 5000000, avancement: 20, status: 'en_cours', adresse: 'Plateau, Abidjan' },
                { id: 3, ref: 'CH-2026-003', title: 'Extension Entrepôt Port-Bouët', client: 'LOGISTICS CI', budget_prev: 80000000, budget_conso: 72000000, avancement: 90, status: 'en_cours', adresse: 'Port-Bouët, Abidjan' },
            ];
        },

        selectChantier(chantier) {
            this.currentChantier = chantier;
            localStorage.setItem('current_chantier', JSON.stringify(chantier));
            this.navigate('chantier-detail');
        },

        // Pointage
        async submitPointage(payload) {
            try {
                const response = await fetch('/api/pointage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                if (response.ok) {
                    this.showToast('Pointage enregistré', 'success');
                    if (navigator.vibrate) navigator.vibrate(50);
                    return true;
                }
                throw new Error('Erreur serveur');
            } catch (e) {
                this.saveOffline('pointages', payload);
                this.showToast('Sauvegardé hors ligne', 'warning');
                return false;
            }
        },

        // Materiaux
        loadLots(chantierId) {
            this.lots = [
                { id: 1, ref: 'CH-2026-001-20260415-LOT00001', fk_product: 1, product_label: 'Ciment CPJ 42.5', quantite_initiale: 100, quantite_restante: 45, date_reception: '2026-04-15', dlc: null },
                { id: 2, ref: 'CH-2026-001-20260410-LOT00002', fk_product: 2, product_label: 'Fer à béton 10mm', quantite_initiale: 200, quantite_restante: 180, date_reception: '2026-04-10', dlc: null },
                { id: 3, ref: 'CH-2026-001-20260412-LOT00003', fk_product: 3, product_label: 'Sable carrière', quantite_initiale: 50, quantite_restante: 12, date_reception: '2026-04-12', dlc: null },
            ];
        },

        selectLot(lot) {
            this.currentLot = lot;
            this.navigate('conso');
        },

        async submitConso(payload) {
            try {
                const response = await fetch('/api/materiaux/consommer', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                if (response.ok) {
                    this.showToast('Consommation enregistrée', 'success');
                    if (navigator.vibrate) navigator.vibrate(50);
                    return true;
                }
                throw new Error('Erreur serveur');
            } catch (e) {
                this.saveOffline('consos', payload);
                this.showToast('Sauvegardé hors ligne', 'warning');
                return false;
            }
        },

        // Offline storage
        saveOffline(type, data) {
            const key = `pending_${type}`;
            const pending = JSON.parse(localStorage.getItem(key) || '[]');
            pending.push({ ...data, _timestamp: Date.now(), _id: Date.now().toString() });
            localStorage.setItem(key, JSON.stringify(pending));
            this.countPending();
        },

        getPendingItems() {
            const items = [];
            ['pointages', 'consos'].forEach(type => {
                const pending = JSON.parse(localStorage.getItem(`pending_${type}`) || '[]');
                pending.forEach(item => {
                    items.push({ ...item, _type: type, _typeLabel: type === 'pointages' ? 'Pointage' : 'Consommation' });
                });
            });
            return items.sort((a, b) => b._timestamp - a._timestamp);
        },

        countPending() {
            let count = 0;
            ['pointages', 'consos'].forEach(type => {
                count += (JSON.parse(localStorage.getItem(`pending_${type}`) || '[]')).length;
            });
            this.pendingTotal = count;
        },

        async syncAll() {
            this.setLoading(true, 'Synchronisation...');
            const items = this.getPendingItems();
            let success = 0;
            let failed = 0;

            for (const item of items) {
                try {
                    const endpoint = item._type === 'pointages' ? 'pointage' : 'materiaux/consommer';
                    const response = await fetch('/api/' + endpoint, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(item)
                    });
                    if (response.ok) {
                        this.removePendingItem(item._type, item._id);
                        success++;
                    } else {
                        failed++;
                    }
                } catch (e) {
                    failed++;
                }
            }

            this.setLoading(false);
            this.countPending();

            if (failed === 0) {
                this.showToast(`${success} élément(s) synchronisé(s)`, 'success');
            } else {
                this.showToast(`${success} envoyé(s), ${failed} en attente`, 'warning');
            }
        },

        removePendingItem(type, id) {
            const key = `pending_${type}`;
            const pending = JSON.parse(localStorage.getItem(key) || '[]');
            const filtered = pending.filter(item => item._id !== id);
            localStorage.setItem(key, JSON.stringify(filtered));
        },

        deletePendingItem(type, id) {
            this.removePendingItem(type, id);
            this.countPending();
            this.showToast('Élément supprimé', 'info');
        },

        // QR Code parsing
        parseLotQR(qrData) {
            const parts = qrData.split('-');
            if (parts.length >= 4 && parts[parts.length - 2].startsWith('LOT')) {
                const lotRef = parts.slice(-2).join('-');
                const chantierRef = parts.slice(0, -2).join('-');
                return { chantierRef, lotRef, fullRef: qrData };
            }
            return null;
        },

        generateLotRef(chantierRef, date, lotNumber) {
            const dateStr = date.replace(/-/g, '');
            const lotNum = lotNumber.toString().padStart(5, '0');
            return `${chantierRef}-${dateStr}-LOT${lotNum}`;
        },

        // Utils
        formatMoney(amount) {
            return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(amount);
        },

        formatDate(date) {
            if (!date) return '—';
            return new Date(date).toLocaleDateString('fr-FR');
        },

        getStatusColor(status) {
            const colors = {
                'en_cours': 'bg-blue-100 text-blue-800',
                'termine': 'bg-green-100 text-green-800',
                'arrete': 'bg-red-100 text-red-800',
                'planifie': 'bg-gray-100 text-gray-800'
            };
            return colors[status] || 'bg-gray-100 text-gray-800';
        },

        getStatusLabel(status) {
            const labels = {
                'en_cours': 'En cours',
                'termine': 'Terminé',
                'arrete': 'Arrêté',
                'planifie': 'Planifié'
            };
            return labels[status] || status;
        },

        timeAgo(timestamp) {
            const seconds = Math.floor((Date.now() - timestamp) / 1000);
            if (seconds < 60) return `Il y a ${seconds}s`;
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return `Il y a ${minutes}min`;
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return `Il y a ${hours}h`;
            return `Il y a ${Math.floor(hours / 24)}j`;
        }
    }));
});

// Service Worker
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(console.error);
}

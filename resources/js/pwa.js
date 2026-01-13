// PWA Manager - Gestion du mode hors ligne et synchronisation
class PWAManager {
    constructor() {
        this.isOnline = navigator.onLine;
        this.swRegistration = null;
        this.db = null;
        this.init();
    }

    async init() {
        try {
            // Enregistrer le Service Worker
            await this.registerServiceWorker();
            
            // Initialiser IndexedDB
            await this.initIndexedDB();
            
            // Configurer les écouteurs d'événements
            this.setupEventListeners();
            
            // Vérifier les synchronisations en attente
            await this.checkPendingSync();
            
            console.log('PWA Manager initialisé avec succès');
        } catch (error) {
            console.error('Erreur initialisation PWA Manager:', error);
        }
    }

    async registerServiceWorker() {
        if ('serviceWorker' in navigator) {
            try {
                this.swRegistration = await navigator.serviceWorker.register('/sw.js');
                console.log('Service Worker enregistré:', this.swRegistration.scope);
                
                // Écouter les mises à jour du Service Worker
                this.swRegistration.addEventListener('updatefound', () => {
                    const newWorker = this.swRegistration.installing;
                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            // Nouvelle version disponible
                            this.showUpdateNotification();
                        }
                    });
                });
                
            } catch (error) {
                console.error('Erreur enregistrement Service Worker:', error);
            }
        }
    }

    async initIndexedDB() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open('ResidencesAppDB', 1);
            
            request.onerror = () => reject(request.error);
            request.onsuccess = () => {
                this.db = request.result;
                resolve(this.db);
            };
            
            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                
                // Créer les stores pour les paiements
                if (!db.objectStoreNames.contains('offlinePayments')) {
                    const paymentStore = db.createObjectStore('offlinePayments', { keyPath: 'id', autoIncrement: true });
                    paymentStore.createIndex('type', 'type', { unique: false });
                    paymentStore.createIndex('timestamp', 'timestamp', { unique: false });
                    paymentStore.createIndex('status', 'status', { unique: false });
                }
                
                // Créer les stores pour les incidents
                if (!db.objectStoreNames.contains('offlineIncidents')) {
                    const incidentStore = db.createObjectStore('offlineIncidents', { keyPath: 'id', autoIncrement: true });
                    incidentStore.createIndex('type', 'type', { unique: false });
                    incidentStore.createIndex('timestamp', 'timestamp', { unique: false });
                    incidentStore.createIndex('status', 'status', { unique: false });
                }
                
                // Créer les stores pour les contrats
                if (!db.objectStoreNames.contains('offlineContracts')) {
                    const contractStore = db.createObjectStore('offlineContracts', { keyPath: 'id', autoIncrement: true });
                    contractStore.createIndex('type', 'type', { unique: false });
                    contractStore.createIndex('timestamp', 'timestamp', { unique: false });
                    contractStore.createIndex('status', 'status', { unique: false });
                }
                
                // Créer les stores pour le cache des données
                if (!db.objectStoreNames.contains('cacheData')) {
                    const cacheStore = db.createObjectStore('cacheData', { keyPath: 'key' });
                    cacheStore.createIndex('timestamp', 'timestamp', { unique: false });
                }
            };
        });
    }

    setupEventListeners() {
        // Écouter les changements de connexion
        window.addEventListener('online', () => {
            this.isOnline = true;
            console.log('Connexion rétablie');
            this.handleConnectionRestored();
        });

        window.addEventListener('offline', () => {
            this.isOnline = false;
            console.log('Connexion perdue');
            this.handleConnectionLost();
        });

        // Écouter les messages du Service Worker
        navigator.serviceWorker.addEventListener('message', (event) => {
            this.handleServiceWorkerMessage(event.data);
        });
    }

    handleConnectionRestored() {
        // Masquer les alertes hors ligne
        const offlineAlerts = document.querySelectorAll('#offline-alert');
        offlineAlerts.forEach(alert => {
            if (alert) alert.style.display = 'none';
        });

        // Réactiver les boutons désactivés
        const disabledButtons = document.querySelectorAll('button[disabled]');
        disabledButtons.forEach(btn => {
            if (btn.dataset.offlineDisabled === 'true') {
                btn.disabled = false;
                delete btn.dataset.offlineDisabled;
            }
        });

        // Tenter la synchronisation automatique
        this.attemptAutoSync();
        
        // Notifier l'utilisateur
        this.showNotification('Connexion rétablie', 'Synchronisation des données en cours...', 'success');
    }

    handleConnectionLost() {
        // Afficher les alertes hors ligne
        const offlineAlerts = document.querySelectorAll('#offline-alert');
        offlineAlerts.forEach(alert => {
            if (alert) alert.style.display = 'block';
        });

        // Désactiver les actions nécessitant une connexion
        const buttons = document.querySelectorAll('button[onclick]');
        buttons.forEach(btn => {
            if (btn.onclick && this.requiresConnection(btn.onclick.toString())) {
                btn.disabled = true;
                btn.dataset.offlineDisabled = 'true';
                btn.title = 'Fonctionnalité indisponible hors ligne';
            }
        });

        // Notifier l'utilisateur
        this.showNotification('Mode hors ligne', 'Certaines fonctionnalités sont limitées', 'warning');
    }

    requiresConnection(functionString) {
        const connectionRequired = [
            'downloadContract',
            'signContract',
            'shareContract',
            'printContract',
            'window.open',
            'fetch('
        ];
        
        return connectionRequired.some(keyword => functionString.includes(keyword));
    }

    async attemptAutoSync() {
        if (!this.isOnline) return;

        try {
            // Synchroniser les paiements
            await this.syncPendingPayments();
            
            // Synchroniser les incidents
            await this.syncPendingIncidents();
            
            // Synchroniser les contrats
            await this.syncPendingContracts();
            
            console.log('Synchronisation automatique terminée');
            
        } catch (error) {
            console.error('Erreur synchronisation automatique:', error);
        }
    }

    async saveOfflinePayment(paymentData) {
        try {
            const transaction = this.db.transaction(['offlinePayments'], 'readwrite');
            const store = transaction.objectStore('offlinePayments');
            
            const payment = {
                id: 'payment_' + Date.now(),
                type: 'payment',
                data: paymentData,
                timestamp: Date.now(),
                status: 'pending',
                created_at: new Date().toISOString()
            };
            
            await store.add(payment);
            
            // Enregistrer pour synchronisation
            if (this.swRegistration && 'sync' in this.swRegistration) {
                await this.swRegistration.sync.register('sync-payments');
            }
            
            console.log('Paiement sauvegardé hors ligne:', payment.id);
            return payment.id;
            
        } catch (error) {
            console.error('Erreur sauvegarde paiement hors ligne:', error);
            throw error;
        }
    }

    async saveOfflineIncident(incidentData) {
        try {
            const transaction = this.db.transaction(['offlineIncidents'], 'readwrite');
            const store = transaction.objectStore('offlineIncidents');
            
            const incident = {
                id: 'incident_' + Date.now(),
                type: 'incident',
                data: incidentData,
                timestamp: Date.now(),
                status: 'pending',
                created_at: new Date().toISOString()
            };
            
            await store.add(incident);
            
            // Enregistrer pour synchronisation
            if (this.swRegistration && 'sync' in this.swRegistration) {
                await this.swRegistration.sync.register('sync-incidents');
            }
            
            console.log('Incident sauvegardé hors ligne:', incident.id);
            return incident.id;
            
        } catch (error) {
            console.error('Erreur sauvegarde incident hors ligne:', error);
            throw error;
        }
    }

    async getPendingData(type) {
        try {
            const transaction = this.db.transaction([`offline${type.charAt(0).toUpperCase() + type.slice(1)}s`], 'readonly');
            const store = transaction.objectStore(`offline${type.charAt(0).toUpperCase() + type.slice(1)}s`);
            
            return new Promise((resolve) => {
                const request = store.getAll();
                request.onsuccess = () => resolve(request.result);
                request.onerror = () => resolve([]);
            });
        } catch (error) {
            console.error(`Erreur récupération ${type}:`, error);
            return [];
        }
    }

    async syncPendingPayments() {
        const payments = await this.getPendingData('payment');
        
        for (const payment of payments) {
            try {
                const response = await fetch('/api/offline/sync-payments', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken()
                    },
                    body: JSON.stringify({ payments: [payment] })
                });
                
                if (response.ok) {
                    // Supprimer de IndexedDB après synchronisation
                    await this.removeFromDB('offlinePayments', payment.id);
                    console.log('Paiement synchronisé:', payment.id);
                }
            } catch (error) {
                console.error('Erreur synchronisation paiement:', error);
            }
        }
    }

    async syncPendingIncidents() {
        const incidents = await this.getPendingData('incident');
        
        for (const incident of incidents) {
            try {
                const response = await fetch('/api/offline/sync-incidents', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken()
                    },
                    body: JSON.stringify({ incidents: [incident] })
                });
                
                if (response.ok) {
                    // Supprimer de IndexedDB après synchronisation
                    await this.removeFromDB('offlineIncidents', incident.id);
                    console.log('Incident synchronisé:', incident.id);
                }
            } catch (error) {
                console.error('Erreur synchronisation incident:', error);
            }
        }
    }

    async removeFromDB(storeName, id) {
        try {
            const transaction = this.db.transaction([storeName], 'readwrite');
            const store = transaction.objectStore(storeName);
            await store.delete(id);
        } catch (error) {
            console.error('Erreur suppression de la base:', error);
        }
    }

    getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    showNotification(title, message, type = 'info') {
        // Notification du navigateur
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(title, {
                body: message,
                icon: '/icons/icon-96x96.png',
                badge: '/icons/icon-96x96.png',
                tag: 'pwa-notification'
            });
        }
        
        // Notification Bootstrap
        const notificationHtml = `
            <div class="alert alert-${type} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <strong>${title}</strong><br>
                <small>${message}</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', notificationHtml);
        
        // Auto-suppression après 5 secondes
        setTimeout(() => {
            const alert = document.querySelector('.alert:last-of-type');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }

    showUpdateNotification() {
        const updateHtml = `
            <div class="alert alert-info alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <strong>Mise à jour disponible</strong><br>
                <small>Une nouvelle version de l'application est disponible</small>
                <div class="mt-2">
                    <button class="btn btn-sm btn-primary" onclick="window.location.reload()">
                        Mettre à jour
                    </button>
                    <button class="btn btn-sm btn-secondary ms-2" onclick="this.parentElement.parentElement.remove()">
                        Plus tard
                    </button>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', updateHtml);
    }

    async checkPendingSync() {
        const payments = await this.getPendingData('payment');
        const incidents = await this.getPendingData('incident');
        
        if (payments.length > 0 || incidents.length > 0) {
            this.showNotification(
                'Données en attente',
                `${payments.length + incidents.length} élément(s) à synchroniser`,
                'warning'
            );
        }
    }

    handleServiceWorkerMessage(data) {
        if (data.type === 'SYNC_COMPLETE') {
            this.showNotification('Synchronisation terminée', data.message, 'success');
        } else if (data.type === 'SYNC_ERROR') {
            this.showNotification('Erreur de synchronisation', data.message, 'danger');
        }
    }
}

// Initialiser le PWA Manager
document.addEventListener('DOMContentLoaded', () => {
    window.pwaManager = new PWAManager();
    
    // Demander la permission de notification
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
});

// Exporter pour utilisation globale
window.PWAManager = PWAManager;

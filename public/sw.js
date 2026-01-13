const CACHE_NAME = 'residences-app-cache-v1';
const URLS_TO_CACHE = [
    '/',
    '/dashboard',
    '/client/dashboard',
    '/client/logements',
    '/client/contrats',
    '/client/paiements',
    '/client/recus',
    '/client/incidents',
    '/api/client/dashboard/stats',
    '/api/client/dashboard/notifications',
    '/api/client/recus/list'
];

// Installation du Service Worker
self.addEventListener('install', (event) => {
    console.log('Service Worker: Installation');
    
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                console.log('Service Worker: Cache ouvert');
                return cache.addAll(URLS_TO_CACHE);
            })
            .catch((error) => {
                console.error('Service Worker: Erreur de cache', error);
            })
    );
});

// Activation du Service Worker
self.addEventListener('activate', (event) => {
    console.log('Service Worker: Activation');
    
    // Supprimer les anciens caches
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME) {
                        console.log('Service Worker: Suppression de l\'ancien cache', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

// Interception des requêtes réseau
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);
    
    // Ne pas mettre en cache les requêtes API POST/PUT/DELETE
    if (request.method !== 'GET' || 
        url.pathname.includes('/api/') && request.method !== 'GET') {
        return fetch(request);
    }
    
    // Vérifier si l'URL doit être mise en cache
    const shouldCache = URLS_TO_CACHE.some(cacheUrl => 
        url.pathname === cacheUrl || url.pathname.startsWith(cacheUrl)
    );
    
    if (shouldCache) {
        event.respondWith(
            caches.match(request)
                .then((response) => {
                    // Retourner le cache si disponible
                    if (response) {
                        console.log('Service Worker: Réponse depuis le cache', request.url);
                        return response;
                    }
                    
                    // Sinon, faire la requête réseau et mettre en cache
                    return fetch(request)
                        .then((networkResponse) => {
                            // Ne mettre en cache que les réponses réussies
                            if (networkResponse.ok) {
                                console.log('Service Worker: Mise en cache', request.url);
                                const responseClone = networkResponse.clone();
                                caches.open(CACHE_NAME)
                                    .then((cache) => {
                                        cache.put(request, responseClone);
                                    });
                            }
                            return networkResponse;
                        })
                        .catch((error) => {
                            console.error('Service Worker: Erreur réseau', error);
                            // Retourner une page hors ligne personnalisée
                            return new Response('Hors ligne - Impossible de se connecter', {
                                status: 503,
                                statusText: 'Service Unavailable'
                            });
                        });
                })
        );
    }
    
    // Pour les autres requêtes, utiliser le réseau
    return fetch(request);
});

// Synchronisation des données hors ligne
self.addEventListener('sync', (event) => {
    console.log('Service Worker: Synchronisation', event.tag);
    
    if (event.tag === 'sync-payments') {
        event.waitUntil(syncPayments());
    }
    
    if (event.tag === 'sync-incidents') {
        event.waitUntil(syncIncidents());
    }
});

// Fonctions de synchronisation
async function syncPayments() {
    try {
        // Récupérer les paiements en attente depuis IndexedDB
        const pendingPayments = await getPendingPayments();
        
        for (const payment of pendingPayments) {
            try {
                const response = await fetch('/api/client/paiements/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify(payment)
                });
                
                if (response.ok) {
                    // Supprimer de IndexedDB après synchronisation
                    await removePendingPayment(payment.id);
                    console.log('Service Worker: Paiement synchronisé', payment.id);
                }
            } catch (error) {
                console.error('Service Worker: Erreur synchronisation paiement', error);
            }
        }
        
        // Notifier l'utilisateur
        self.registration.showNotification('Synchronisation terminée', {
            body: `${pendingPayments.length} paiement(s) synchronisé(s)`,
            icon: '/icons/icon-96x96.png'
        });
        
    } catch (error) {
        console.error('Service Worker: Erreur synchronisation', error);
    }
}

async function syncIncidents() {
    try {
        const pendingIncidents = await getPendingIncidents();
        
        for (const incident of pendingIncidents) {
            try {
                const response = await fetch('/api/client/incidents/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify(incident)
                });
                
                if (response.ok) {
                    await removePendingIncident(incident.id);
                    console.log('Service Worker: Incident synchronisé', incident.id);
                }
            } catch (error) {
                console.error('Service Worker: Erreur synchronisation incident', error);
            }
        }
        
        self.registration.showNotification('Synchronisation terminée', {
            body: `${pendingIncidents.length} incident(s) synchronisé(s)`,
            icon: '/icons/icon-96x96.png'
        });
        
    } catch (error) {
        console.error('Service Worker: Erreur synchronisation', error);
    }
}

// Fonctions utilitaires IndexedDB
function getCsrfToken() {
    // Dans le Service Worker, nous n'avons pas accès au DOM
    // Nous devons utiliser un token stocké ou le récupérer depuis le client
    return localStorage.getItem('csrf_token') || '';
}

// Implémentation IndexedDB complète
async function openIndexedDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('ResidencesAppDB', 1);
        
        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);
        
        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            
            if (!db.objectStoreNames.contains('offlinePayments')) {
                const store = db.createObjectStore('offlinePayments', { keyPath: 'id', autoIncrement: true });
                store.createIndex('type', 'type', { unique: false });
                store.createIndex('timestamp', 'timestamp', { unique: false });
            }
            
            if (!db.objectStoreNames.contains('offlineIncidents')) {
                const incidentStore = db.createObjectStore('offlineIncidents', { keyPath: 'id', autoIncrement: true });
                incidentStore.createIndex('type', 'type', { unique: false });
                incidentStore.createIndex('timestamp', 'timestamp', { unique: false });
            }
        };
    });
}

async function getPendingPayments() {
    try {
        const db = await openIndexedDB();
        const transaction = db.transaction(['offlinePayments'], 'readonly');
        const store = transaction.objectStore('offlinePayments');
        
        return new Promise((resolve) => {
            const request = store.getAll();
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => resolve([]);
        });
    } catch (error) {
        console.error('Erreur getPendingPayments:', error);
        return [];
    }
}

async function removePendingPayment(id) {
    try {
        const db = await openIndexedDB();
        const transaction = db.transaction(['offlinePayments'], 'readwrite');
        const store = transaction.objectStore('offlinePayments');
        
        return new Promise((resolve) => {
            const request = store.delete(id);
            request.onsuccess = () => resolve(true);
            request.onerror = () => resolve(false);
        });
    } catch (error) {
        console.error('Erreur removePendingPayment:', error);
        return false;
    }
}

async function getPendingIncidents() {
    try {
        const db = await openIndexedDB();
        const transaction = db.transaction(['offlineIncidents'], 'readonly');
        const store = transaction.objectStore('offlineIncidents');
        
        return new Promise((resolve) => {
            const request = store.getAll();
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => resolve([]);
        });
    } catch (error) {
        console.error('Erreur getPendingIncidents:', error);
        return [];
    }
}

async function removePendingIncident(id) {
    try {
        const db = await openIndexedDB();
        const transaction = db.transaction(['offlineIncidents'], 'readwrite');
        const store = transaction.objectStore('offlineIncidents');
        
        return new Promise((resolve) => {
            const request = store.delete(id);
            request.onsuccess = () => resolve(true);
            request.onerror = () => resolve(false);
        });
    } catch (error) {
        console.error('Erreur removePendingIncident:', error);
        return false;
    }
}

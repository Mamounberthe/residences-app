<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hors Ligne - Résidences App</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #1abc9c;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --success-color: #27ae60;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        
        .offline-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            padding: 40px;
            text-align: center;
            animation: slideIn 0.5s ease-out;
        }
        
        .offline-icon {
            width: 80px;
            height: 80px;
            background: var(--warning-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: pulse 2s infinite;
        }
        
        .offline-icon i {
            color: white;
            font-size: 36px;
        }
        
        .offline-title {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .offline-message {
            color: #6c757d;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .offline-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .offline-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .offline-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .offline-btn.secondary {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }
        
        .offline-btn.secondary:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .sync-status {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            color: #6c757d;
        }
        
        .sync-status.syncing {
            background: #fff3cd;
            color: #856404;
        }
        
        .sync-status.success {
            background: #d4edda;
            color: #155724;
        }
        
        .data-list {
            text-align: left;
            margin-top: 20px;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .data-item {
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 8px;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .data-item.pending {
            background: #fff3cd;
            border-left: 3px solid var(--warning-color);
        }
        
        .data-item.synced {
            background: #d4edda;
            border-left: 3px solid var(--success-color);
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        @media (max-width: 768px) {
            .offline-container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            .offline-title {
                font-size: 20px;
            }
            
            .offline-message {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="offline-container">
        <div class="offline-icon">
            <i class="fas fa-wifi"></i>
        </div>
        
        <h1 class="offline-title">Hors Ligne</h1>
        <p class="offline-message">
            Vous êtes actuellement hors connexion. Certaines fonctionnalités restent disponibles et vos données seront synchronisées automatiquement dès le retour d'Internet.
        </p>
        
        <div class="offline-actions">
            <button class="offline-btn" onclick="window.location.reload()">
                <i class="fas fa-sync"></i>
                Actualiser
            </button>
            
            <a href="/" class="offline-btn secondary">
                <i class="fas fa-home"></i>
                Page d'accueil
            </a>
        </div>
        
        <div id="sync-status" class="sync-status" style="display: none;">
            <i class="fas fa-spinner fa-spin me-2"></i>
            Synchronisation des données en cours...
        </div>
        
        <div id="pending-data" class="data-list" style="display: none;">
            <h6 class="mb-3">Données en attente de synchronisation:</h6>
            <div id="pending-payments"></div>
            <div id="pending-incidents"></div>
        </div>
    </div>
    
    <script>
        // Vérifier le statut de connexion
        function updateConnectionStatus() {
            const isOnline = navigator.onLine;
            const syncStatus = document.getElementById('sync-status');
            const pendingData = document.getElementById('pending-data');
            
            if (isOnline) {
                window.location.reload();
            } else {
                syncStatus.style.display = 'block';
                pendingData.style.display = 'block';
                loadPendingData();
            }
        }
        
        // Charger les données en attente depuis IndexedDB
        async function loadPendingData() {
            try {
                const pendingPayments = await getPendingPayments();
                const pendingIncidents = await getPendingIncidents();
                
                const paymentsContainer = document.getElementById('pending-payments');
                const incidentsContainer = document.getElementById('pending-incidents');
                
                if (pendingPayments.length > 0) {
                    paymentsContainer.innerHTML = '<h6>Paiements en attente:</h6>' + 
                        pendingPayments.map(p => `
                            <div class="data-item pending">
                                <span>${p.montant} FCFA - ${p.description}</span>
                                <small>${p.date}</small>
                            </div>
                        `).join('');
                }
                
                if (pendingIncidents.length > 0) {
                    incidentsContainer.innerHTML = '<h6>Incidents en attente:</h6>' + 
                        pendingIncidents.map(i => `
                            <div class="data-item pending">
                                <span>${i.description}</span>
                                <small>${i.date}</small>
                            </div>
                        `).join('');
                }
                
                // Tenter la synchronisation automatique
                if (pendingPayments.length > 0 || pendingIncidents.length > 0) {
                    setTimeout(trySync, 5000);
                }
            } catch (error) {
                console.error('Erreur de chargement des données:', error);
            }
        }
        
        // Tentative de synchronisation
        async function trySync() {
            const syncStatus = document.getElementById('sync-status');
            syncStatus.className = 'sync-status syncing';
            syncStatus.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Synchronisation automatique...';
            
            try {
                // Enregistrer un event de synchronisation
                if ('serviceWorker' in navigator && 'SyncManager' in window) {
                    const registration = await navigator.serviceWorker.ready;
                    registration.sync.register('sync-payments');
                    registration.sync.register('sync-incidents');
                }
            } catch (error) {
                console.error('Erreur de synchronisation:', error);
                syncStatus.className = 'sync-status';
                syncStatus.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Erreur de synchronisation';
            }
        }
        
        // IndexedDB simplifiée pour démo
        async function getPendingPayments() {
            return new Promise((resolve) => {
                // Simuler des données en attente
                const pending = localStorage.getItem('pendingPayments');
                resolve(pending ? JSON.parse(pending) : []);
            });
        }
        
        async function getPendingIncidents() {
            return new Promise((resolve) => {
                const pending = localStorage.getItem('pendingIncidents');
                resolve(pending ? JSON.parse(pending) : []);
            });
        }
        
        // Écouter les changements de connexion
        window.addEventListener('online', () => {
            console.log('Connexion rétablie');
            updateConnectionStatus();
        });
        
        window.addEventListener('offline', () => {
            console.log('Connexion perdue');
            updateConnectionStatus();
        });
        
        // Initialisation
        updateConnectionStatus();
    </script>
</body>
</html>

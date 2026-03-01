// Pull to Refresh - Rafraîchissement par glissement
// Compatible mobile et desktop

(function() {
    let startY = 0;
    let currentY = 0;
    let pulling = false;
    let refreshing = false;
    const threshold = 80; // Distance minimale pour déclencher le refresh

    // Créer l'indicateur de rafraîchissement
    const refreshIndicator = document.createElement('div');
    refreshIndicator.id = 'refresh-indicator';
    refreshIndicator.innerHTML = `
        <div class="refresh-content">
            <div class="refresh-spinner">
                <i class="fas fa-sync-alt"></i>
            </div>
            <span class="refresh-text">Tirer pour actualiser</span>
        </div>
    `;
    
    // Styles
    const style = document.createElement('style');
    style.textContent = `
        #refresh-indicator {
            position: fixed;
            top: -100px;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to bottom, #2563eb, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: transform 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        #refresh-indicator.pulling {
            transform: translateY(100px);
        }
        
        #refresh-indicator.refreshing {
            transform: translateY(100px);
        }
        
        .refresh-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: white;
        }
        
        .refresh-spinner {
            font-size: 24px;
            animation: none;
        }
        
        #refresh-indicator.refreshing .refresh-spinner {
            animation: spin 1s linear infinite;
        }
        
        .refresh-text {
            font-size: 14px;
            font-weight: 600;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Bouton de rafraîchissement fixe (desktop) */
        #refresh-button {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 56px;
            height: 56px;
            background: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
            cursor: pointer;
            z-index: 9998;
            transition: all 0.3s ease;
            border: none;
        }
        
        #refresh-button:hover {
            background: #1d4ed8;
            transform: scale(1.1);
        }
        
        #refresh-button:active {
            transform: scale(0.95);
        }
        
        #refresh-button i {
            color: white;
            font-size: 24px;
        }
        
        #refresh-button.spinning i {
            animation: spin 1s linear infinite;
        }
        
        /* Cacher sur mobile en mode portrait */
        @media (max-width: 768px) and (orientation: portrait) {
            #refresh-button {
                display: none;
            }
        }
    `;
    
    document.head.appendChild(style);
    document.body.appendChild(refreshIndicator);
    
    // Créer le bouton de rafraîchissement (desktop)
    const refreshButton = document.createElement('button');
    refreshButton.id = 'refresh-button';
    refreshButton.innerHTML = '<i class="fas fa-sync-alt"></i>';
    refreshButton.title = 'Actualiser la page';
    document.body.appendChild(refreshButton);
    
    // Fonction de rafraîchissement
    function refresh() {
        if (refreshing) return;
        
        refreshing = true;
        refreshIndicator.classList.add('refreshing');
        refreshButton.classList.add('spinning');
        
        const refreshText = refreshIndicator.querySelector('.refresh-text');
        refreshText.textContent = 'Actualisation...';
        
        // Simuler un délai pour l'animation
        setTimeout(() => {
            window.location.reload();
        }, 500);
    }
    
    // Gestion du pull-to-refresh (mobile)
    let touchStartY = 0;
    
    document.addEventListener('touchstart', (e) => {
        if (window.scrollY === 0 && !refreshing) {
            touchStartY = e.touches[0].clientY;
            startY = touchStartY;
            pulling = false;
        }
    }, { passive: true });
    
    document.addEventListener('touchmove', (e) => {
        if (window.scrollY === 0 && !refreshing && touchStartY > 0) {
            currentY = e.touches[0].clientY;
            const diff = currentY - startY;
            
            if (diff > 0) {
                pulling = true;
                const progress = Math.min(diff / threshold, 1);
                
                if (diff < threshold) {
                    refreshIndicator.style.transform = `translateY(${diff}px)`;
                    refreshIndicator.querySelector('.refresh-text').textContent = 'Tirer pour actualiser';
                } else {
                    refreshIndicator.style.transform = `translateY(${threshold}px)`;
                    refreshIndicator.querySelector('.refresh-text').textContent = 'Relâcher pour actualiser';
                }
            }
        }
    }, { passive: true });
    
    document.addEventListener('touchend', () => {
        if (pulling && !refreshing) {
            const diff = currentY - startY;
            
            if (diff >= threshold) {
                refresh();
            } else {
                refreshIndicator.style.transform = '';
            }
        }
        
        touchStartY = 0;
        startY = 0;
        currentY = 0;
        pulling = false;
    });
    
    // Gestion du clic sur le bouton (desktop)
    refreshButton.addEventListener('click', refresh);
    
    // Raccourci clavier (Ctrl+R ou F5 intercepté pour animation)
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey && e.key === 'r') || e.key === 'F5') {
            e.preventDefault();
            refresh();
        }
    });
    
    // Rafraîchir avec le bouton du navigateur
    window.addEventListener('beforeunload', () => {
        refreshing = true;
    });
    
    console.log('✅ Pull-to-refresh activé');
})();

// Fonction globale pour rafraîchir manuellement
window.refreshPage = function() {
    const indicator = document.getElementById('refresh-indicator');
    const button = document.getElementById('refresh-button');
    
    if (indicator) {
        indicator.classList.add('refreshing');
        indicator.querySelector('.refresh-text').textContent = 'Actualisation...';
    }
    
    if (button) {
        button.classList.add('spinning');
    }
    
    setTimeout(() => {
        window.location.reload();
    }, 500);
};

# Écrans de démarrage PWA (Splash Screens)

Ce dossier contient les écrans de démarrage pour l'application PWA.

## Tailles requises

- splash-640x1136.png (iPhone 5/5s/SE)
- splash-750x1334.png (iPhone 6/7/8)
- splash-828x1792.png (iPhone 11 Pro/X/XS)
- splash-1125x2436.png (iPhone 11/XR/XS Max)
- splash-1242x2208.png (iPhone 11 Pro Max)
- splash-1536x2048.png (iPad)

## Instructions pour créer les splash screens

1. **Dimensions de base**
   - Utiliser les dimensions exactes pour chaque appareil
   - Format PNG avec transparence si nécessaire

2. **Design recommandé**
   - Fond blanc ou couleur primaire (#1a56db)
   - Logo centré, taille appropriée (environ 30-40% de la hauteur)
   - Texte optionnel : "GestResa"
   - Pas d'éléments animés

3. **Exemple de création avec ImageMagick**
   ```bash
   # Fond blanc avec logo centré
   convert -size 750x1334 xc:white \
           icon-192x192.png -gravity center -composite \
           splash-750x1334.png
   ```

4. **Outils en ligne**
   - https://www.pwabuilder.com/imageGenerator
   - https://applitools.com/splash-screen-generator/

## Zones sûres (Safe Areas)

Pour les appareils moderns avec encoche (notch) :
- Éviter les éléments importants dans les 44px du haut
- Éviter les éléments importants dans les 34px du bas
- Garder le logo dans la zone centrale

## Test

Tester sur différents appareils :
1. Installer l'application PWA
2. Lancer depuis l'écran d'accueil
3. Vérifier l'affichage du splash screen
4. Vérifier la transition vers l'application

## Note

Les splash screens améliorent l'expérience utilisateur en donnant un retour immédiat lors du lancement de l'application.

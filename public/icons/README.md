# Icônes PWA

Ce dossier contient les icônes nécessaires pour l'application PWA.

## Tailles requises

### Icônes principales
- icon-72x72.png (72x72)
- icon-96x96.png (96x96)
- icon-128x128.png (128x128)
- icon-144x144.png (144x144)
- icon-152x152.png (152x152)
- icon-192x192.png (192x192)
- icon-384x384.png (384x384)
- icon-512x512.png (512x512)

### Écrans de démarrage (Splash screens)
- splash-640x1136.png (640x1136)
- splash-750x1334.png (750x1334)
- splash-828x1792.png (828x1792)
- splash-1125x2436.png (1125x2436)
- splash-1242x2208.png (1242x2208)
- splash-1536x2048.png (1536x2048)

## Instructions pour générer les icônes

1. **Créer l'icône principale** (512x512px minimum)
   - Utiliser un logo carré avec fond transparent
   - Format PNG avec transparence
   - Design simple et reconnaissable

2. **Générer les tailles multiples**
   ```bash
   # Avec ImageMagick
   convert icon-512x512.png -resize 72x72 icon-72x72.png
   convert icon-512x512.png -resize 96x96 icon-96x96.png
   convert icon-512x512.png -resize 128x128 icon-128x128.png
   convert icon-512x512.png -resize 144x144 icon-144x144.png
   convert icon-512x512.png -resize 152x152 icon-152x152.png
   convert icon-512x512.png -resize 192x192 icon-192x192.png
   convert icon-512x512.png -resize 384x384 icon-384x384.png
   ```

3. **Créer les splash screens**
   - Fond blanc avec logo centré
   - Adapter aux différentes tailles d'écran

4. **Outils en ligne recommandés**
   - https://www.pwabuilder.com/imageGenerator
   - https://realfavicongenerator.net/
   - https://www.favicon-generator.org/

## Design recommandé

- **Couleurs**: Utiliser les couleurs de l'application (#1a56db, #1e293b)
- **Style**: Simple, moderne, facilement reconnaissable
- **Contenu**: Logo ou symbole représentant la gestion immobilière
- **Fond**: Transparent pour s'adapter aux thèmes

## Validation

Tester les icônes avec :
- Chrome DevTools > Application > Manifest
- Chrome DevTools > Application > Service Workers
- Test sur différents appareils mobiles

## Note

Pour l'instant, des placeholders peuvent être utilisés. Les icônes finales doivent être ajoutées avant la mise en production.

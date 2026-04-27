# Design Application Mobile — Suivi BTP

## Architecture
- **Layout** : Laravel Blade avec Alpine.js
- **Max-width** : 480px, centré, mobile-first
- **Tailwind** : CDN avec config custom (palette BTP)

## Routes
| Route | Vue | Description |
|-------|-----|-------------|
| `/` | `chantiers.index` | Dashboard chantiers |
| `/login` | `auth.login` | Connexion |
| `/pointage` | `pointage.index` | Pointage |
| `/materiaux` | `materiaux.index` | Matériaux |
| `/sync` | `sync.index` | Synchronisation |

## Composants UI
- Header sticky avec flèche retour
- Nav bas fixe (4 onglets)
- Cards rounded-2xl shadow-sm
- Toasts sans alert()
- Loading overlay
- Bannière offline

## Fonctionnalités terrain
- Offline : localStorage + service worker
- Synchro différée
- QR Code : `NumChantier-Date-Lot12345`
- Camera avec `capture="environment"`
- GPS haute précision

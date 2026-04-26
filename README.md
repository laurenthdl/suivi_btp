# Suivi BTP — Côte d'Ivoire

Application de suivi de chantier et des dépenses BTP, intégrée à **Dolibarr ERP** avec une **application mobile adaptative** pour le terrain.

## Architecture

```
┌─────────────────────────────────────────────────────────────┐
│         Application Mobile (Laravel 13 / PHP 8.4)            │
│    Tailwind CSS · Alpine.js · Interface mobile-first         │
└──────────────────────┬──────────────────────────────────────┘
                       │ API REST Dolibarr
         ┌─────────────┴─────────────┐
         ▼                           ▼
┌──────────────┐            ┌─────────────────────┐
│   Dolibarr   │            │   PostgreSQL 15     │
│   23.x       │◄──────────►│   (Docker)          │
│  (Docker)    │            │   dolibarr db       │
│  Modules :   │            └─────────────────────┘
│  - SuiviChantier            
│  - Pointage                 
│  - Matériaux                
│  - RapportsBTP              
│  + DolicraftBTP (plugin)    
└──────────────┘
```

## Stack Technique

| Couche | Technologie |
|--------|-------------|
| ERP | Dolibarr 23.x (PHP 8.4) + DolicraftBTP |
| Base de données | PostgreSQL 15 |
| Auth | Dolibarr native |
| Frontend mobile | Laravel 13, Tailwind CSS 3.4, Alpine.js |
| Sync | API REST Dolibarr + IndexedDB local |
| Conteneurs | Docker + Docker Compose |

## Démarrage rapide

```bash
cd suivi-btp-docker
cp .env.example .env
docker compose -f docker-compose.dev.yml up -d
```

### URLs de développement

| Service | URL |
|---------|-----|
| Application mobile | http://localhost:3000 |
| Dolibarr ERP | http://localhost:8080 |

### Installation initiale Dolibarr (PostgreSQL)

1. Ouvrir http://localhost:8080/install
2. Choisir **Français**
3. Configurer la base PostgreSQL :
   - Hôte : `db`
   - Port : `5432`
   - Base : `dolibarr`
   - Utilisateur : `dolibarr`
   - Mot de passe : celui du `.env`
4. Terminer l'installation
5. Verrouiller :
   ```bash
   docker compose exec dolibarr bash -c "touch /var/www/documents/install.lock"
   ```

## Modules Dolibarr

| Module | Numéro | Description |
|--------|--------|-------------|
| `mod_suivichantier` | 600001 | Gestion des chantiers, budgets, étapes d'avancement |
| `mod_pointage` | 600002 | Pointage binaire (matin/après-midi), géolocalisation, photo |
| `mod_materiaux` | 600003 | Traçabilité lot par lot des matières premières |
| `mod_rapportsbtp` | 600004 | Rapports avancement, consommation, présence, export CSV/PDF |

## Structure des repositories

```
suivi_btp/
├── docs/
│   ├── Global_Plan.md
│   └── architecture/
│       ├── db-schema.md
│       └── api-contracts.md
├── suivi-btp-docker/      # Docker Compose (dev + prod)
├── suivi-btp-mobile/      # Application Laravel 13
├── dolibarr-mod-suivichantier/ # Module Dolibarr : Chantiers
├── dolibarr-mod-pointage/      # Module Dolibarr : Pointage
├── dolibarr-mod-materiaux/     # Module Dolibarr : Matériaux
└── dolibarr-mod-rapportsbtp/   # Module Dolibarr : Rapports
```

## Prochaines étapes

- [ ] Finaliser les modules Dolibarr et activer les tests
- [ ] Connecter le `DolibarrService` aux endpoints réels
- [ ] Développer l'interface mobile de pointage avec géolocalisation
- [ ] Implémenter la synchronisation hors-ligne (IndexedDB)
- [ ] Tests de synchronisation mobile (scénarios hors-ligne)
- [ ] Générer les rapports BTP en PDF

---

*Projet Suivi BTP — Côte d'Ivoire | MVP v1.0.0*

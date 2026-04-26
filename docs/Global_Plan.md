# Plan Global — Suivi BTP

## Objectif
Développer une solution intégrée de suivi de chantier BTP sous Dolibarr, avec application mobile pour le terrain.

## Architecture générale
- **ERP** : Dolibarr 23.x avec plugin DolicraftBTP
- **Modules custom** : 4 modules Dolibarr pour les spécificités métier
- **Mobile** : Application Laravel adaptative (pas de PWA)
- **Base** : PostgreSQL 15
- **Auth** : Dolibarr native (pas d'Authentik)

## Modules Dolibarr

### mod_suivichantier (600001)
- Extension des fiches chantier DolicraftBTP
- Budgets engagés / prévisionnels
- Étapes d'avancement (fondation, gros œuvre, finition)
- Taux d'avancement global et par étape

### mod_pointage (600002)
- Pointage binaire : matin / après-midi
- Géolocalisation GPS au moment du pointage
- Photo associée
- Horodatage et device ID
- Alertes si hors périmètre chantier

### mod_materiaux (600003)
- Traçabilité lot par lot
- Entrées/sorties par chantier
- Lien avec les mouvements de stock Dolibarr
- Alertes stock bas

### mod_rapportsbtp (600004)
- Rapports avancement
- Rapports présence
- Rapports traçabilité matériaux
- Export CSV et PDF

## Application mobile
- Interface mobile-first responsive
- Pointage avec géoloc + photo
- Saisie consommation matériaux
- Mode hors-ligne avec IndexedDB
- Synchronisation différée avec API Dolibarr

## Schéma de base de données
Voir `db-schema.md` pour le détail des tables.

## Contrats API
Voir `api-contracts.md` pour les endpoints REST.

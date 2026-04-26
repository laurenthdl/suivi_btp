# Configuration Base de Données

## Tables créées par les modules

### `llx_chantier_step` (Module suivichantier)
| Champ | Type | Description |
|-------|------|-------------|
| rowid | SERIAL PK | ID technique |
| fk_project | INTEGER | Référence projet Dolibarr |
| label | VARCHAR(255) | Nom de l'étape |
| date_debut | DATE | Date début |
| date_fin | DATE | Date fin prévue |
| budget_alloue | DECIMAL(24,8) | Budget alloué |
| budget_consomme | DECIMAL(24,8) | Budget consommé |
| pourcentage_avancement | INTEGER | % avancement (0-100) |
| description | TEXT | Description |
| fk_user_creat | INTEGER | Auteur |
| datec | TIMESTAMP | Date création |
| tms | TIMESTAMP | Date modification |
| status | INTEGER | Statut (0=draft, 1=validated, -1=canceled) |

### `llx_chantier_budget` (Module suivichantier)
| Champ | Type | Description |
|-------|------|-------------|
| rowid | SERIAL PK | ID technique |
| fk_project | INTEGER | Référence projet |
| budget_previsionnel | DECIMAL(24,8) | Budget total prévu |
| budget_engages | DECIMAL(24,8) | Budget déjà engagé |
| tms | TIMESTAMP | Date modification |

### `llx_pointage` (Module pointage)
| Champ | Type | Description |
|-------|------|-------------|
| rowid | SERIAL PK | ID technique |
| fk_project | INTEGER | Référence chantier |
| fk_user | INTEGER | Référence utilisateur |
| date_pointage | DATE | Date |
| type_pointage | VARCHAR(20) | 'matin' ou 'apresmidi' |
| presence | INTEGER | 0=absent, 1=présent |
| latitude | DECIMAL(10,8) | Latitude GPS |
| longitude | DECIMAL(11,8) | Longitude GPS |
| photo | VARCHAR(255) | Chemin photo |
| device_id | VARCHAR(128) | ID appareil |
| fk_user_creat | INTEGER | Auteur |
| datec | TIMESTAMP | Date création |
| tms | TIMESTAMP | Date modification |
| status | INTEGER | Statut |
| **UNIQUE** | | (fk_project, fk_user, date_pointage, type_pointage) |

### `llx_materiau_lot` (Module materiaux)
| Champ | Type | Description |
|-------|------|-------------|
| rowid | SERIAL PK | ID technique |
| ref | VARCHAR(128) | Référence lot (unique) |
| fk_product | INTEGER | Référence produit Dolibarr |
| fk_soc | INTEGER | Référence fournisseur |
| date_reception | DATE | Date de réception |
| quantite_initiale | DECIMAL(24,8) | Quantité initiale |
| quantite_restante | DECIMAL(24,8) | Quantité restante |
| dlc | DATE | Date limite de consommation |
| fk_user_creat | INTEGER | Auteur |
| datec | TIMESTAMP | Date création |
| tms | TIMESTAMP | Date modification |
| status | INTEGER | Statut |

### `llx_materiau_conso` (Module materiaux)
| Champ | Type | Description |
|-------|------|-------------|
| rowid | SERIAL PK | ID technique |
| fk_lot | INTEGER | Référence lot |
| fk_project | INTEGER | Référence chantier |
| date_conso | DATE | Date consommation |
| quantite_consommee | DECIMAL(24,8) | Quantité consommée |
| fk_user | INTEGER | Utilisateur ayant sorti |
| description | TEXT | Description |
| fk_user_creat | INTEGER | Auteur |
| datec | TIMESTAMP | Date création |
| tms | TIMESTAMP | Date modification |
| status | INTEGER | Statut |

## Relations

```
llx_projet (Dolibarr)
  ├── llx_chantier_step (1:N)
  ├── llx_chantier_budget (1:1)
  ├── llx_pointage (1:N)
  └── llx_materiau_conso (1:N)

llx_product (Dolibarr)
  └── llx_materiau_lot (1:N)

llx_materiau_lot
  ├── llx_product (N:1)
  ├── llx_societe (N:1, fournisseur)
  └── llx_materiau_conso (1:N)
```

## API REST Endpoints (Application Mobile)

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | /api/pointage?project_id=X&date=Y | Liste des pointages |
| POST | /api/pointage | Créer un pointage |
| GET | /api/materiaux/lots?product_id=X | Liste des lots |
| POST | /api/materiaux/consommer | Consommer un lot |

## Payload Pointage (POST)
```json
{
  "fk_project": 1,
  "fk_user": 1,
  "date_pointage": "2026-04-27",
  "type_pointage": "matin",
  "presence": true,
  "latitude": 5.345678,
  "longitude": -4.012345,
  "photo": "data:image/jpeg;base64,...",
  "device_id": "Mozilla/5.0"
}
```

## Payload Consommation (POST)
```json
{
  "fk_lot": 1,
  "fk_project": 2,
  "date_conso": "2026-04-27",
  "quantite_consommee": 50.5,
  "fk_user": 1,
  "description": "Consommation ciment fondation"
}
```

# Guide de Test — Suivi BTP

## Tests Modules Dolibarr

Chaque module dispose d'un script de test basique vérifiant :
- L'existence des fichiers requis
- La syntaxe PHP
- La structure des classes

### Exécution individuelle

```bash
# Module Suivichantier
php dolibarr-mod-suivichantier/test/test_module.php

# Module Pointage
php dolibarr-mod-pointage/test/test_module.php

# Module Materiaux
php dolibarr-mod-materiaux/test/test_module.php
```

### Exécution globale

```bash
./run-tests.sh
```

## Tests Application Mobile (PHPUnit)

### Installation des dépendances

```bash
cd suivi-btp-mobile
composer install
```

### Exécution des tests

```bash
# Tous les tests
cd suivi-btp-mobile
./vendor/bin/phpunit

# Uniquement les tests unitaires
./vendor/bin/phpunit --testsuite Unit

# Un fichier spécifique
./vendor/bin/phpunit tests/Unit/DolibarrServiceTest.php

# Avec couverture
./vendor/bin/phpunit --coverage-html coverage/
```

### Tests disponibles

| Test | Description |
|------|-------------|
| `DolibarrServiceTest` | Mock des appels API Dolibarr (GET/POST, succès/erreur) |
| `PointageControllerTest` | Validation des règles et structure du payload |
| `MateriauControllerTest` | Validation des règles de consommation |

## Tests Docker

### Vérification de la configuration

```bash
cd suivi-btp-docker
docker compose -f docker-compose.dev.yml config
```

### Lancement de l'environnement complet

```bash
cd suivi-btp-docker
cp .env.example .env
docker compose -f docker-compose.dev.yml up -d
```

### Vérification des services

```bash
# Vérifier l'état des conteneurs
docker compose -f docker-compose.dev.yml ps

# Logs Dolibarr
docker compose logs -f dolibarr

# Logs base de données
docker compose logs -f db
```

### URLs de développement

| Service | URL | Description |
|---------|-----|-------------|
| Dolibarr ERP | http://localhost:8080 | ERP principal |
| Application mobile | http://localhost:3000 | Interface mobile |
| phpMyAdmin | http://localhost:8081 | Admin DB (simulé) |
| MailHog | http://localhost:8025 | Catch emails |

## Tests dans Docker

### Lancer les tests PHPUnit dans le conteneur

```bash
cd suivi-btp-docker
docker compose -f docker-compose.dev.yml --profile test run --rm test-runner
```

### Lancer les tests des modules Dolibarr dans le conteneur

```bash
docker compose exec dolibarr bash -c "php /var/www/html/custom/suivichantier/test/test_module.php"
docker compose exec dolibarr bash -c "php /var/www/html/custom/pointage/test/test_module.php"
docker compose exec dolibarr bash -c "php /var/www/html/custom/materiaux/test/test_module.php"
```

## Intégration Continue (GitHub Actions)

Exemple de workflow `.github/workflows/tests.yml` :

```yaml
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.4'
      - name: Install dependencies
        run: cd suivi-btp-mobile && composer install
      - name: Run PHP syntax checks
        run: |
          php dolibarr-mod-suivichantier/test/test_module.php
          php dolibarr-mod-pointage/test/test_module.php
          php dolibarr-mod-materiaux/test/test_module.php
      - name: Run PHPUnit
        run: cd suivi-btp-mobile && ./vendor/bin/phpunit
```

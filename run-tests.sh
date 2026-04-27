#!/bin/bash

echo "================================"
echo "  Tests Suivi BTP"
echo "================================"
echo ""

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m'

TOTAL_PASSED=0
TOTAL_FAILED=0

# Fonction pour exécuter un test
run_test() {
    local name=$1
    local command=$2
    echo "--- $name ---"
    if (eval "$command"); then
        echo -e "${GREEN}✓ PASS${NC}: $name"
        TOTAL_PASSED=$((TOTAL_PASSED + 1))
    else
        echo -e "${RED}✗ FAIL${NC}: $name"
        TOTAL_FAILED=$((TOTAL_FAILED + 1))
    fi
    echo ""
}

echo "1. Tests Modules Dolibarr"
echo "========================="

# Test suivichantier
if [ -d "dolibarr-mod-suivichantier" ]; then
    run_test "Module Suivichantier" "php dolibarr-mod-suivichantier/test/test_module.php"
fi

# Test pointage
if [ -d "dolibarr-mod-pointage" ]; then
    run_test "Module Pointage" "php dolibarr-mod-pointage/test/test_module.php"
fi

# Test materiaux
if [ -d "dolibarr-mod-materiaux" ]; then
    run_test "Module Materiaux" "php dolibarr-mod-materiaux/test/test_module.php"
fi

echo ""
echo "2. Tests Application Mobile"
echo "==========================="

if [ -d "suivi-btp-mobile" ] && [ -f "suivi-btp-mobile/vendor/bin/phpunit" ]; then
    run_test "PHPUnit Mobile" "cd suivi-btp-mobile && ./vendor/bin/phpunit"
elif [ -d "suivi-btp-mobile" ]; then
    echo "Installation des dépendances mobile..."
    run_test "Composer Install" "cd suivi-btp-mobile && composer install --no-interaction"
    if [ -f "suivi-btp-mobile/vendor/bin/phpunit" ]; then
        run_test "PHPUnit Mobile" "cd suivi-btp-mobile && ./vendor/bin/phpunit"
    fi
else
    echo "Application mobile non trouvée"
fi

echo ""
echo "3. Tests Qualité du Code"
echo "========================"
if [ -d "suivi-btp-mobile" ] && [ -f "suivi-btp-mobile/vendor/bin/phpstan" ]; then
    run_test "PHPStan Analysis" "cd suivi-btp-mobile && ./vendor/bin/phpstan analyse --no-progress --memory-limit=512M"
fi

if [ -d "suivi-btp-mobile" ] && [ -f "suivi-btp-mobile/vendor/bin/rector" ]; then
    run_test "Rector Code Quality" "cd suivi-btp-mobile && ./vendor/bin/rector process --dry-run"
fi

echo ""
echo "4. Tests Docker"
echo "==============="

if command -v docker &> /dev/null; then
    run_test "Docker disponible" "docker --version"
    
    if [ -f "suivi-btp-docker/docker-compose.dev.yml" ]; then
        run_test "Docker Compose config" "cd suivi-btp-docker && docker compose -f docker-compose.dev.yml config > /dev/null"
    fi
else
    echo "Docker non disponible"
fi

echo ""
echo "================================"
echo "  Résultats"
echo "================================"
echo -e "${GREEN}Passés: $TOTAL_PASSED${NC}"
echo -e "${RED}Échoués: $TOTAL_FAILED${NC}"
echo ""

if [ $TOTAL_FAILED -eq 0 ]; then
    echo -e "${GREEN}Tous les tests ont réussi !${NC}"
    exit 0
else
    echo -e "${RED}Certains tests ont échoué.${NC}"
    exit 1
fi

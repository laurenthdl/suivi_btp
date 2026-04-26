-- Créer la base de test
CREATE DATABASE dolibarr_test;
GRANT ALL PRIVILEGES ON DATABASE dolibarr_test TO dolibarr;

-- Extensions utiles
CREATE EXTENSION IF NOT EXISTS pg_trgm;
CREATE EXTENSION IF NOT EXISTS btree_gist;

#!/usr/bin/env bash
set -euo pipefail

psql -X --set=ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<'SQL'
\getenv dev_password FINSIGHT_POSTGRES_DEV_PASSWORD
\getenv test_password FINSIGHT_POSTGRES_TEST_PASSWORD

CREATE ROLE finsight_dev LOGIN PASSWORD :'dev_password';
CREATE ROLE finsight_test LOGIN PASSWORD :'test_password';
CREATE DATABASE finsight_dev OWNER finsight_dev;
CREATE DATABASE finsight_test OWNER finsight_test;
REVOKE CONNECT, TEMPORARY ON DATABASE finsight_dev FROM PUBLIC;
REVOKE CONNECT, TEMPORARY ON DATABASE finsight_test FROM PUBLIC;
SQL

SHELL := /bin/bash

up:
\tdocker compose up -d --build

down:
\tdocker compose down

shell:
\tdocker compose exec cli bash

compose-install:
\tdocker compose exec cli composer install

test:
\tdocker compose exec cli composer test

lint:
\tdocker compose exec cli composer lint

lint-fix:
\tdocker compose exec cli composer lint-fix

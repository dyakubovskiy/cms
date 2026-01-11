migration:
	@docker compose exec php composer migrate

fresh-db:
	@docker compose exec php composer migrate:fresh

test:
	@docker compose exec php composer test

formatting:
	@docker compose exec php composer cs:fix

type-check:
	@docker compose exec php composer phpstan

docs-generate:
	@docker compose exec php composer swagger:generate


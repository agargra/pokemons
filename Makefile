#####   VARS   #####
DOCKER_COMPOSE := $(if $(shell command -v docker-compose 2> /dev/null),docker-compose,docker compose)
DOCKER_APP := pokemons_app
##### END VARS #####

export

test:
	@echo "- Running tests"
	@composer test

init-data:
	@echo "- Initializing data"
	@php bin/console doctrine:fixtures:load --no-interaction

docker-up:
	@echo "- Running containers"
	@$(DOCKER_COMPOSE) -f ./docker/docker-compose.yml up -d --force-recreate --remove-orphans --build

docker-down:
	@echo "- Removing containers"
	@$(DOCKER_COMPOSE) -f ./docker/docker-compose.yml down

docker-test:
	@docker exec $(DOCKER_APP) make test

docker-init-data:
	@docker exec $(DOCKER_APP) make init-data

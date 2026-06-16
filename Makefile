# Atajos para el ciclo de vida del proyecto.
# Son envoltorios de los comandos `docker compose ...` documentados en el README;
# no añaden lógica ni ocultan pasos. Uso opcional.

.DEFAULT_GOAL := help
.PHONY: up down destroy migrate fresh seed shell logs ps help

up:        ## Levanta el proyecto (build incluido)
	docker compose up -d --build

down:      ## Detiene y elimina los contenedores (los datos persisten)
	docker compose down

destroy:   ## Detiene y elimina contenedores y la base de datos
	docker compose down -v

migrate:   ## Ejecuta las migraciones pendientes
	docker compose exec app php artisan migrate

fresh:     ## Recrea la BD desde cero y siembra datos de ejemplo
	docker compose exec app php artisan migrate:fresh --seed

seed:      ## Carga los datos de ejemplo
	docker compose exec app php artisan db:seed

shell:     ## Abre una shell en el contenedor de la app
	docker compose exec app bash

logs:      ## Muestra (y sigue) los logs de la app
	docker compose logs -f app

ps:        ## Muestra el estado de los contenedores
	docker compose ps

help:      ## Lista los comandos disponibles
	@grep -E '^[a-z]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN{FS=":.*?## "}{printf "  \033[36m%-8s\033[0m %s\n", $$1, $$2}'

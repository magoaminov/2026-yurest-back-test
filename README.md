# Prueba de selección — Backend (esqueleto)

Proyecto base para la prueba técnica de backend. Es una API construida con
**Laravel 13** sobre **PostgreSQL**, totalmente containerizada con Docker.

> 📋 **El enunciado de la prueba está en [`ENUNCIADO.md`](./ENUNCIADO.md)** (qué
> construir, qué se evalúa y cómo entregar). Este `README.md` cubre cómo levantar
> el proyecto base y es donde documentarás tus decisiones de diseño (último
> apartado).

El objetivo de la prueba es construir, sobre este esqueleto, una **API de
reserva de mesas**. El diseño del dominio (entidades, relaciones, endpoints,
validaciones, etc.) es parte de la evaluación: **debes diseñarlo tú**.

> ℹ️ El recurso `Item` que viene incluido es **solo una prueba de humo**: su
> endpoint (`GET /api/items`) confirma que el proyecto se ha levantado
> correctamente (rutas, base de datos y serialización JSON funcionando). **No es
> indicativo de la arquitectura ni del estilo que buscamos** —esas decisiones son
> tuyas— y no tiene ninguna relación con el dominio de mesas/reservas. Puedes
> mantenerlo, reemplazarlo o eliminarlo.

## Requisitos previos

- [Docker](https://docs.docker.com/get-docker/) (incluye Docker Compose v2).
- **Make** — para los atajos de este README:
  - **macOS:** incluido con las *Command Line Tools* (`xcode-select --install`).
  - **Linux:** `sudo apt install make` (o el paquete equivalente de tu distro).
  - **Windows:** úsalo desde **WSL2**, o instálalo con `choco install make` / `winget install GnuWin32.Make`.

No necesitas instalar PHP, Composer ni PostgreSQL en tu máquina: todo corre
dentro de contenedores.

> ℹ️ Cada comando `make` de este README es solo un envoltorio de su equivalente
> `docker compose ...` (ver el [`Makefile`](./Makefile)). Si prefieres no usar
> `make`, puedes lanzar esos comandos directamente.

## Puesta en marcha

1. Copia el fichero de entorno de ejemplo:

   ```bash
   cp .env.example .env
   ```

2. Levanta el proyecto:

   ```bash
   make up
   ```

   En el primer arranque, el contenedor de la aplicación automáticamente:
   - instala las dependencias de Composer,
   - genera la `APP_KEY`,
   - y ejecuta las migraciones.

3. La API queda disponible en **http://localhost:8000**.

   Comprueba que responde con el endpoint de salud de Laravel:

   ```bash
   curl http://localhost:8000/up
   ```

## Migraciones y seeders

Las migraciones se ejecutan automáticamente al arrancar el contenedor. Aun así,
puedes lanzarlas manualmente cuando añadas nuevas:

```bash
make migrate
```

Para cargar los datos de ejemplo (el recurso `Item`):

```bash
make seed
```

Para reconstruir la base de datos desde cero y volver a sembrarla:

```bash
make fresh
```

## Probar el endpoint de ejemplo

Con los seeders cargados, lista los items:

```bash
curl http://localhost:8000/api/items
```

Respuesta esperada (formato JSON):

```json
{
  "data": [
    { "id": 1, "name": "Alpha", "created_at": "..." },
    { "id": 2, "name": "Bravo", "created_at": "..." },
    { "id": 3, "name": "Charlie", "created_at": "..." }
  ]
}
```

### Desde el editor

En la raíz hay un fichero [`requests.http`](./requests.http) con la petición al
endpoint de ejemplo. Puedes ejecutarlo directamente desde VS Code (extensión
*REST Client*) o PhpStorm sin necesidad de herramientas externas. Es también una
referencia de estilo: añade ahí tus propias peticiones.

## Comandos útiles

```bash
make help      # Lista todos los comandos disponibles
make ps        # Estado de los contenedores
make shell     # Abre una shell en el contenedor de la aplicación
make logs      # Muestra (y sigue) los logs de la app
make down      # Detiene y elimina los contenedores (los datos persisten)
make destroy   # Detiene y elimina también la base de datos
```

Para cualquier comando artisan que no tenga atajo, abre una shell con
`make shell` y ejecútalo dentro (`php artisan <comando>`).

## Recurso de prueba de humo (`Item`)

Estos ficheros componen el endpoint de ejemplo. Solo sirven para verificar que el
sistema arranca y responde; **no reflejan la arquitectura ni el estilo que
esperamos** de tu solución:

```
app/Http/Controllers/ItemController.php        Controlador con el endpoint GET /api/items
app/Http/Resources/ItemResource.php            Da forma a la respuesta JSON
app/Models/Item.php                             Modelo Eloquent
database/migrations/*_create_items_table.php    Migración de la tabla
database/seeders/ItemSeeder.php                 Datos de ejemplo
routes/api.php                                  Definición de la ruta
```

---

## Decisiones de diseño (a completar por el candidato)

> ✍️ Documenta aquí (sustituyendo este texto) tus decisiones de diseño, los
> trade-offs que asumiste y qué harías distinto o añadirías con más tiempo, tal
> como se pide en el [`ENUNCIADO.md`](./ENUNCIADO.md). Si tus endpoints
> necesitan pasos extra para probarse, indícalo también aquí.


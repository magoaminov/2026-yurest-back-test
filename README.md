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




## Decisiones de diseño

### Arquitectura: hexagonal + DDD ligero por contextos

Organicé la solución en `app/Core` con dos bounded contexts (`Table` y
`Reservation`) y un `Shared/Kernel` con las piezas transversales. Cada contexto
sigue la misma estructura de capas:

- **Domain**: entidades ricas, value objects y excepciones de negocio. Aquí
  vive toda la lógica de dominio (p. ej. las transiciones de estado de la
  reserva: `confirm()` y `cancel()` validan sobre el propio agregado si la
  transición es legal y lanzan excepciones tipadas si no).
- **Application**: casos de uso (un caso de uso = una operación de negocio),
  DTOs de entrada/salida y mappers. Los casos de uso orquestan, no contienen
  reglas de dominio.
- **Infrastructure**: adaptadores — controladores HTTP, FormRequests,
  repositorios Eloquent, migraciones y el ServiceProvider que hace los
  bindings.

El dominio no conoce Laravel: las dependencias apuntan hacia dentro y la
persistencia se abstrae tras interfaces de repositorio (`ReservationRepository`)
resueltas por el contenedor de inyección.

### Comunicación entre contextos: puerto + adaptador

`Reservation` necesita datos de `Table` (existencia, capacidad, disponibilidad)
pero no debe acoplarse a su dominio. Definí un puerto en la capa de aplicación
de Reservation (`TableProvider`, con su propio `TableDto` local) y un adaptador
en infraestructura (`TableAdapter`) que consume el caso de uso público de Table.
Funciona como una capa anticorrupción: si mañana Table cambia internamente (o se
extrae a otro servicio), Reservation solo necesita otro adaptador.

### Value objects y validación en dos niveles

- **Entrada HTTP**: FormRequests validan forma y tipos (campos requeridos,
  rangos básicos) y devuelven 422 con mensajes claros.
- **Dominio**: los value objects (`CustomerName`, `ReservationGuests`,
  `ReservationStatus` como enum backed…) garantizan invariantes en
  construcción. Es imposible instanciar una reserva en estado inválido.

Las excepciones de dominio heredan de una jerarquía base semántica
(`ResourceNotFoundException`, `InvalidStateTransitionException`,
`BusinessRuleValidationException`, `DomainBoundaryExceededException`), lo que
permite mapearlas de forma uniforme a códigos HTTP (404, 409, 422) en un único
punto.

### Identificadores

Usé UUIDs generados en la capa de aplicación (no autoincrementales de la BD):
el agregado nace completo con su identidad, sin depender de un round-trip a la
base de datos, lo que simplifica los tests y evita filtrar detalles de
persistencia al dominio.

### Trade-offs asumidos

- **Verbosidad**: la separación en capas y los VOs añaden ficheros y
  ceremonia. Para este tamaño de proyecto podría parecer excesivo, pero es el
  estilo que escala en dominios con reglas de negocio reales, que es lo que la
  prueba evalúa.
- **Repositorios mínimos**: solo las operaciones que los casos de uso
  necesitan, en lugar de un CRUD genérico.
- **Sin transacciones explícitas** en los casos de uso actuales (una sola
  escritura por operación); las añadiría en cuanto una operación tocara más de
  un agregado.

### Qué haría distinto o añadiría con más tiempo

- **Listado de reservas con filtros**: no llegué a implementarlo dentro del
  tiempo previsto y preferí priorizar las transiciones de estado y la
  integración entre contextos, que concentran las decisiones de arquitectura.
  El diseño sería directo con las piezas ya existentes: un
  `ListReservationsUseCase` con un `ListReservationsInput` (filtros opcionales
  por mesa, estado y rango de fechas), un método `searchByCriteria()` en
  `ReservationRepository`, y reutilización de
  `ReservationMapper::toDtoCollection()` para la respuesta, con paginación por
  `page`/`per_page`.

- **Solape de reservas**: modelar intervalo como value object
(`ReservationTimeRange`), que garantiza en construcción que el inicio es
anterior al fin y encapsula la lógica de solape (`overlaps()`: dos rangos se
solapan si `start < other.end && end > other.start`, tratando los intervalos
como semiabiertos, de modo que una reserva que termina a las 20:00 no choca con
otra que empieza a las 20:00). En el caso de uso de creación se comprueba el
solape contra las reservas activas de la misma mesa (las canceladas no
bloquean) y, si existe conflicto, se lanza `ReservationOverlapsException`, que
hereda de `ResourceConflictException` y se traduce a un 409. La regla vive en
el dominio; la capa de aplicación solo orquesta la comprobación.

- **Tests**: unitarios de dominio (transiciones de estado, VOs) y de
  integración por endpoint con la BD en contenedor.
- Idempotencia en la creación de reservas (clave de idempotencia en cabecera).
- Un `ExceptionHandler` centralizado documentado con el mapeo
  excepción → código HTTP.
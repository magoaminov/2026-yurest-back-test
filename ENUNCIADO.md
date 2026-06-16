# Prueba técnica — Backend Senior

¡Gracias por llegar hasta aquí! Esta prueba busca conocer cómo diseñas y estructuras una API, no comprobar que memorizas un framework. Nos interesa más **cómo razonas tus decisiones** que cubrir el 100% de funcionalidad.

## En qué consiste

Vas a desarrollar una pequeña **API REST de reserva de mesas** (mesas de un restaurante) sobre el esqueleto de proyecto que te facilitamos.

Te damos un proyecto base ya levantado (framework, conexión a base de datos y entorno listo para arrancar), con una entidad de ejemplo y un endpoint trivial que sirve solo como referencia de estilo. A partir de ahí, el diseño es tuyo.

> ℹ️ Las instrucciones para levantar y probar el proyecto base están en el [`README.md`](./README.md).

### El dominio

Un restaurante dispone de varias **mesas**. Los usuarios crean **reservas** de una mesa para un intervalo de tiempo (inicio y fin). El modelo concreto (campos, relaciones, tipos) es una de tus decisiones de diseño; lo que sigue es el mínimo que debe contemplar:

- Una **mesa** tiene al menos un identificador y un nombre. Puedes añadir lo que consideres (capacidad, etc.).
- Una **reserva** asocia una mesa con un intervalo (inicio/fin) y tiene un **estado** (por ejemplo: pendiente, confirmada, cancelada).
- Una misma mesa **no puede tener dos reservas activas que se solapen en el tiempo**.

## Tiempo estimado

Entre **4 y 5 horas**. No buscamos que dediques más: si algo se queda fuera por tiempo, preferimos que lo expliques a que lo fuerces.

## Qué te pedimos

Sobre el dominio de **reserva de mesas**, implementa:

1. **Crear una reserva** de una mesa para un intervalo dado, rechazando la creación si se solapa con otra reserva activa de la misma mesa.
2. **Listar reservas**, con al menos un filtro útil (por mesa, por estado, por fecha... lo que consideres).
3. **Una transición de estado con reglas de negocio**, por ejemplo confirmar o cancelar una reserva, aplicando las validaciones que tengan sentido (no cancelar una reserva ya cancelada, etc.).

Esto incluye:

- **Modelado de datos** con el ORM y su migración correspondiente.
- **Decisiones de arquitectura visibles**: separación de capas, dónde colocas la lógica de negocio, manejo de errores, validación de entrada y formato de las respuestas.
- Un **README breve** explicando tus decisiones de diseño, los trade-offs que asumiste, y qué harías distinto o añadirías con más tiempo.

## Qué NO necesitas hacer

Para que puedas centrarte en lo importante dentro del tiempo previsto, **no** es necesario:

- Autenticación o gestión de usuarios completa.
- Ningún tipo de frontend.
- Despliegue real ni infraestructura.
- Funcionalidad exhaustiva: preferimos pocas cosas bien diseñadas a muchas a medias.

## Cómo lo evaluamos

Lo que más valoramos es el **diseño de la API y la arquitectura**: cómo organizas la solución, dónde vive cada responsabilidad y cómo justificas tus decisiones. Que todo funcione al 100% es secundario frente a que las decisiones sean sólidas y bien razonadas.

## Sobre el uso de IA

Puedes usar las herramientas que utilices normalmente en tu día a día, incluida la IA. No nos preocupa que la uses; nos importa que **entiendas y puedas defender** todo lo que entregas. Si continúas en el proceso, la siguiente fase incluye una sesión sobre tu solución, donde hablaremos de tus decisiones, harás algún ajuste en vivo y razonaremos juntos sobre cómo evolucionaría.

## Entrega

- Repositorio (Git) con tu solución y el README.
- Instrucciones claras para levantar y probar el proyecto en local.

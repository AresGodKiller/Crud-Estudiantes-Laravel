# CRUD Estudiantes y Carreras
Unidad 3

Nombre Estudiante: Eduardo Cadengo López
Materia: Programacion Web
Trabajo(Tarea): CRUD de Estudiantes en Laravel (50%)


Este proyecto es una aplicación Laravel simple para administrar dos entidades principales:

- `Carrera`: lista de carreras disponibles.
- `Estudiante`: estudiantes registrados y asignados a una carrera.

La aplicación ofrece un CRUD completo (Crear, Leer, Actualizar, Eliminar) para ambas entidades, incluyendo validación de datos y relaciones entre ellas.

## Estructura del proyecto

- `app/Models/Carrera.php`: modelo de carrera.
- `app/Models/Estudiante.php`: modelo de estudiante.
- `app/Http/Controllers/CarreraController.php`: controla las acciones CRUD de carreras.
- `app/Http/Controllers/EstudianteController.php`: controla las acciones CRUD de estudiantes.
- `resources/views/carreras/`: vistas para listar, crear y editar carreras.
- `resources/views/estudiantes/`: vistas para listar, crear y editar estudiantes.
- `routes/web.php`: define las rutas HTTP usadas por la aplicación.

## Base de datos y migraciones

La base de datos contiene dos tablas principales:

- `carreras`
  - `id`
  - `nombre` (string, único)
  - `descripcion` (string, opcional)
  - `created_at`, `updated_at`

- `estudiantes`
  - `id`
  - `nombre` (string)
  - `correo` (string, único)
  - `carrera_id` (foreign key a `carreras`)
  - `semestre` (integer entre 1 y 12)
  - `created_at`, `updated_at`

La relación entre las tablas es:

- Una `Carrera` tiene muchos `Estudiantes`.
- Un `Estudiante` pertenece a una `Carrera`.

## Cómo ejecutar el proyecto

1. Copia el proyecto en tu entorno local.
2. Instala dependencias con Composer:

```bash
composer install
```

3. Configura el archivo `.env` con los datos de tu conexión a la base de datos.
4. Ejecuta las migraciones:

```bash
php artisan migrate
```

5. Inicia el servidor local:

```bash
php artisan serve
```

6. Abre el navegador en la URL que muestre el servidor, por ejemplo `http://127.0.0.1:8000`.

## Rutas principales del CRUD

La aplicación usa las siguientes rutas definidas en `routes/web.php`:

### Carreras

- `GET /carreras` → `carreras.index`: lista todas las carreras.
- `GET /carreras/create` → `carreras.create`: muestra el formulario para crear una nueva carrera.
- `POST /carreras` → `carreras.store`: guarda la nueva carrera en la base de datos.
- `GET /carreras/{carrera}/edit` → `carreras.edit`: muestra el formulario para editar una carrera.
- `PUT /carreras/{carrera}` → `carreras.update`: actualiza la carrera seleccionada.
- `DELETE /carreras/{carrera}` → `carreras.destroy`: elimina la carrera, si no tiene estudiantes asignados.

### Estudiantes

- `GET /estudiantes` → `estudiantes.index`: lista todos los estudiantes con su carrera.
- `GET /estudiantes/create` → `estudiantes.create`: muestra el formulario para crear un nuevo estudiante.
- `POST /estudiantes` → `estudiantes.store`: guarda el estudiante en la base de datos.
- `GET /estudiantes/{estudiante}/edit` → `estudiantes.edit`: muestra el formulario para editar un estudiante.
- `PUT /estudiantes/{estudiante}` → `estudiantes.update`: actualiza los datos del estudiante.
- `DELETE /estudiantes/{estudiante}` → `estudiantes.destroy`: elimina el estudiante.

## Validación y reglas de negocio

### Carreras

- `nombre`: obligatorio, máximo 100 caracteres, único.
- `descripcion`: opcional, máximo 255 caracteres.

### Estudiantes

- `nombre`: obligatorio, máximo 100 caracteres.
- `correo`: obligatorio, válido, único.
- `carrera_id`: obligatorio, debe existir en la tabla `carreras`.
- `semestre`: obligatorio, entero entre 1 y 12.

## Comportamiento del CRUD

- El listado de estudiantes muestra la carrera asociada mediante eager loading para optimizar consultas.
- El formulario de estudiantes permite seleccionar una carrera existente desde un `select`.
- Al editar, los formularios cargan los valores actuales del registro.
- Al eliminar una carrera, el controlador impide la eliminación si todavía tiene estudiantes relacionados.
- Las búsquedas y los filtros no están implementados en esta versión; el foco es el CRUD básico.

## Qué debería incluir un README bien completo

Además de describir el proyecto, un buen `README` debe incluir:

- Objetivo de la aplicación y flujo principal.
- Requisitos mínimos y dependencias.
- Instrucciones de instalación y ejecución.
- Descripción de la estructura de la base de datos y las relaciones.
- Lista de rutas y acciones disponibles.
- Valores de ejemplo o comportamiento esperado.
- Notas sobre validación y errores comunes.
- Posibles mejoras futuras.

## Posibles mejoras futuras

- Agregar autenticación de usuarios.
- Añadir paginación en listados.
- Incluir búsqueda y filtros.
- Soporte para soft deletes.
- Añadir pruebas automatizadas con PHPUnit o alguna otra forma de automatizarla

## Diseño

- Para el diseño tarte de darle algo mas elegante y le pedi ayuda a la ia solo para el diseño, tuve que modificarlo de todos modos porque se veia raro el diseño.

- Al principio el diseño se veia muy simple y feo, en eso si le pedi ayuda a la ia para que me diera un diseño un poco mas bonito, pero solo fue en el diseño para que no se viera tan fea la pagina. aunque al final tuve que editarlo porque me dio demasidos errores en el tamaño de las letras y en algunos colores.

## Problemas

- Lo escencial o lo del funcionamiento si lo hice yo por completo, aunque aveces conte la ayuda de amigos, videos y las clases donde vimos esto. 

- Las rutas fue en lo que mas batalle para que funcionarara ya que aveces los datos no los creaba o solo los creaba pero no se veian reflejados en la base de datos, aunque eso fue raro ya que debia de checarlos para que apareciaran pero al final fue un problema con las rutas, ese fue el porblema mas grande que tuve.


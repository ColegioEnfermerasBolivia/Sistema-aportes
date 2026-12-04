# Sistema de Aportes
### Colegio de Enfermeras de Bolivia

Sistema web institucional desarrollado para gestionar y centralizar la información relacionada con las afiliadas, aportes económicos, pagos, saldos y otros procesos administrativos del Colegio de Enfermeras de Bolivia.

El proyecto está desarrollado con Laravel y utiliza una arquitectura basada en el patrón MVC, con una base de datos MySQL y una interfaz web adaptable.

## 1. Objetivo del sistema

Facilitar la administración de la información institucional mediante la digitalización de procesos, centralización de registros, seguimiento de operaciones y generación de reportes, procurando mantener la integridad y trazabilidad de la información.

## 2. Módulos principales

El sistema contempla los siguientes módulos:

| Módulo | Descripción |
|---|---|
| Afiliadas | Registro, consulta y administración de información de las afiliadas. |
| Usuarios y roles | Administración de usuarios y control de acceso según roles. |
| Aportes | Gestión y consulta de los aportes ordinarios. |
| Pagos | Registro y seguimiento de pagos realizados. |
| Lotes de verificación | Organización y revisión de pagos enviados por los colegios y regionales. |
| Aportes devengados | Registro y verificación de aportes correspondientes a períodos pendientes. |
| Saldos | Administración y aplicación de saldos disponibles. |
| Transferencias | Gestión de transferencias de afiliadas entre colegios. |
| Postgrados | Registro y administración de información académica de las afiliadas. |
| Egresadas | Registro y consulta de egresadas de universidades. |
| Estadísticas e informes | Consulta de información estadística y generación de reportes. |
| Auditoría | Registro y seguimiento de operaciones del sistema. |

*La disponibilidad de las funcionalidades depende de los permisos asignados a cada usuario.*

## 3. Tecnologías utilizadas

### Backend
- PHP 8.3.
- Laravel 12.
- MySQL 8.4.
- Composer.

### Frontend
- JavaScript.
- Alpine.js.
- Tailwind CSS 4.
- Vite.
- SweetAlert2.

### Herramientas y librerías adicionales
- Docker y Docker Compose.
- Laravel Excel.
- PhpSpreadsheet.
- DomPDF.
- PHPUnit.
- Laravel Pint.
- Larastan.

## 4. Requisitos del entorno

Para trabajar con el proyecto se recomienda disponer de:

- Git.
- Docker Desktop y Docker Compose.
- PHP 8.3 o superior, cuando se trabaje fuera de Docker.
- Composer 2.
- Node.js y pnpm.
- MySQL 8.4 o una versión compatible.

Las versiones y extensiones de PHP deben ser compatibles con las dependencias definidas en `composer.json`.

## 5. Instalación y configuración

### 5.1. Obtener el proyecto

Clonar el repositorio:

```bash
git clone https://github.com/ColegioEnfermerasBolivia/Sistema-aportes.git
```

Ingresar al directorio:

```bash
cd Sistema-aportes
```

### 5.2. Configurar las variables de entorno

Crear el archivo `.env` a partir del archivo de ejemplo:

```bash
cp .env.example .env
```

En Windows PowerShell también puede utilizarse:

```powershell
Copy-Item .env.example .env
```

Configurar las variables correspondientes al entorno de ejecución, especialmente:

- Nombre y URL de la aplicación.
- Clave de aplicación.
- Conexión a la base de datos.
- Configuración de correo, cuando corresponda.
- Configuración de sesiones y caché.

**Importante:** el archivo `.env` contiene información privada y no debe subirse al repositorio.

### 5.3. Instalar dependencias PHP

Desde el directorio del proyecto:

```bash
composer install
```

Este procedimiento instala las dependencias definidas en `composer.lock`.

### 5.4. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 5.5. Instalar dependencias frontend

El proyecto utiliza pnpm:

```bash
pnpm install --frozen-lockfile
```

Compilar los recursos frontend:

```bash
pnpm build
```

### 5.6. Configurar la base de datos

Crear la base de datos MySQL y configurar sus credenciales en `.env`.

Una vez establecida la conexión, ejecutar las migraciones:

```bash
php artisan migrate
```

Las migraciones crean y actualizan la estructura de la base de datos.

**Precaución:** antes de ejecutar migraciones en una base de datos existente, realizar un respaldo y verificar los cambios que se aplicarán. No utilizar comandos que eliminen o reconstruyan toda la base de datos para una instalación con información institucional.

## 6. Ejecución mediante Docker

El proyecto incorpora archivos Docker para facilitar el desarrollo y las pruebas.

### Entorno de desarrollo

El archivo `docker-compose.yml` configura el servicio de aplicación Laravel.

Para construir e iniciar el contenedor:

```bash
docker compose up -d --build
```

Consultar los contenedores:

```bash
docker compose ps
```

La aplicación se configura para atender en el puerto `8001` del equipo local:

```text
http://localhost:8001
```

El entorno de desarrollo utiliza una red Docker externa y un servicio MySQL previamente configurado. Por ello, antes de iniciar la aplicación deben estar disponibles la red y la base de datos correspondientes.

### Entorno de ensayo

El proyecto también incluye:

- `docker-compose.ensayo.yml`
- `docker/prod/Dockerfile`
- `docker/prod/nginx.conf`

Estos archivos permiten preparar un entorno de ensayo separado del entorno de desarrollo.

Para iniciarlo:

```bash
docker compose -f docker-compose.ensayo.yml up -d --build
```

El entorno utiliza su propia configuración de variables mediante `.env.ensayo`, que debe existir localmente y no debe publicarse en GitHub.

## 7. Estructura del proyecto

La aplicación sigue la estructura convencional de Laravel:

```text
Sistema-aportes/
│
├── app/
│   ├── Console/
│   ├── Exports/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── docker/
│   ├── php/
│   └── prod/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
├── storage/
├── tests/
│
├── docker-compose.yml
├── docker-compose.ensayo.yml
├── composer.json
├── composer.lock
├── package.json
├── pnpm-lock.yaml
└── README.md
```

## 8. Control de versiones

El repositorio utiliza Git y GitHub para administrar el código fuente y organizar el desarrollo.

Se establece el siguiente flujo de trabajo:

| Rama | Propósito |
|---|---|
| `main` | Contiene las versiones estables destinadas a producción. |
| `develop` | Integra las funcionalidades y correcciones en desarrollo. |
| `feature/*` | Aloja el desarrollo de nuevas funcionalidades o modificaciones específicas. |

### Flujo de trabajo

1. Crear o utilizar una rama de funcionalidad.
2. Implementar y probar los cambios.
3. Integrar la funcionalidad en `develop`.
4. Verificar el funcionamiento general del sistema.
5. Incorporar a `main` únicamente versiones aprobadas y estables.

## 9. Seguridad y configuración

Para proteger la información institucional se deben considerar las siguientes recomendaciones:

- No publicar archivos `.env` ni credenciales.
- Mantener actualizadas las dependencias del proyecto.
- Restringir el acceso a las funcionalidades según los permisos de cada usuario.
- Realizar respaldos periódicos de la base de datos.
- Verificar las migraciones antes de aplicarlas en producción.
- Desactivar la depuración pública en producción mediante `APP_DEBUG=false`.
- Utilizar conexiones seguras HTTPS en el entorno de producción.

## 10. Despliegue

La configuración de producción debe adaptarse a las características del servicio de hosting disponible.

En particular, el despliegue debe contemplar:

- Configuración de PHP y extensiones requeridas.
- Instalación de dependencias Composer.
- Compilación de los recursos frontend.
- Configuración segura de las variables de entorno.
- Conexión con la base de datos de producción.
- Configuración del directorio público de Laravel.
- Permisos adecuados para los directorios `storage` y `bootstrap/cache`.

El procedimiento definitivo de despliegue se documentará una vez confirmadas las capacidades y restricciones del hosting institucional.

## 11. Documentación

La documentación complementaria del proyecto comprende:

- Manual de usuario: orientado al uso de las funcionalidades del sistema.
- Documentación técnica: describe la arquitectura, base de datos, lógica de negocio, configuración y mantenimiento.

---

**Colegio de Enfermeras de Bolivia**

Sistema de Aportes — Proyecto institucional de gestión administrativa.
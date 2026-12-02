# Gestor de Equipos (`gestor-equipos`)

Aplicación web desarrollada en **Laravel** para la gestión de inventario de equipos tecnológicos y administración de usuarios con control de acceso basado en roles (RBAC).

## Funcionalidades principales

- **Autenticación (Laravel Breeze):** Registro, inicio de sesión, cierre de sesión seguro y edición de perfil/contraseña.
- **CRUD de Equipos (`/equipos`):** Listado paginado, búsqueda en tiempo real por nombre o código, validación centralizada mediante `FormRequest`, creación, edición y eliminación.
- **Autorización por Roles (`EquipoPolicy` y `Gate`):**
  - `admin`: Acceso total a equipos y administración de usuarios.
  - `tecnico`: Puede ver, buscar, crear y editar equipos (sin eliminar ni gestionar usuarios).
  - `consulta`: Acceso de solo lectura al inventario de equipos.
- **Gestión de Usuarios (`/admin/users`):** CRUD administrativo con filtros por nombre, correo o rol, generación automática de contraseñas temporales y bloqueo de auto-eliminación.

## Requisitos

- PHP >= 8.2
- Composer
- Node.js y NPM
- MySQL / MariaDB

## Instalación rápida

```bash
git clone [https://github.com/enderjimenez/gestor-equipos.git](https://github.com/enderjimenez/gestor-equipos.git)
cd gestor-equipos
composer install
cp .env.example .env
php artisan key:generate
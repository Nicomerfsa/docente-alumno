# Aplicación Web DocentesAlumnos

Sistema de gestión de usuarios con roles de administrador (docente) y alumno.

## Requisitos

- PHP 8.1 o superior
- Composer
- MySQL
- Node.js y npm

## Instalación

1. Clonar el repositorio
2. Ejecutar `composer install`
3. Ejecutar `npm install && npm run build`
4. Copiar `.env.example` a `.env` y configurar las variables de entorno
5. Ejecutar `php artisan key:generate`
6. Crear una base de datos MySQL
7. Ejecutar `php artisan migrate --seed`
8. Ejecutar `php artisan storage:link`
9. Ejecutar `php artisan serve`

## Credenciales de administrador

- Email: admin@example.com
- Contraseña: password

## Funcionalidades

- Registro de usuarios con foto de perfil
- Login y autenticación
- Perfil de usuario editable
- Panel de administración para ver todos los usuarios
- Enlaces directos a WhatsApp y redes profesionales
- Control de acceso basado en roles

## Variables de entorno importantes

- `WHATSAPP_PREFIX`: Prefijo de país para WhatsApp (por defecto: 51 para Perú)

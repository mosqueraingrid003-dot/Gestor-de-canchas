Gestor de Canchas



Aplicación web para administrar canchas de fútbol, baloncesto y voleibol, y registrar las reservas de los clientes evitando conflictos de horario.



Estudiante: Ingrid Mosquera



Requisitos

- PHP 8.2 o superior, Composer, Node.js y npm, MySQL



Instrucciones de ejecución

1. `git clone <URL_DEL_REPOSITORIO>` y `cd gestor-canchas`

2. `composer install` y `npm install`

3. `cp .env.example .env` y `php artisan key:generate`

4. Crear la base de datos: `CREATE DATABASE gestor_canchas;`

5. Revisar `DB_USERNAME` y `DB_PASSWORD` en `.env` y ejecutar `php artisan migrate`

6. En dos terminales: `npm run dev` y `php artisan serve`

7. Abrir `http://127.0.0.1:8000`, registrar un usuario e iniciar sesión


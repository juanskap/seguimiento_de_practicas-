# Seguimiento de Prácticas

Sistema web en **Laravel 9** para gestionar prácticas estudiantiles: postulación, seguimiento en dos fases (96 h + 144 h), gestión documental, panel de control, reportes y certificado institucional con código QR verificable.

## Requisitos

- PHP 8.0.30 (XAMPP) con extensiones: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `curl`, `fileinfo`, `zip`, `bcmath`, `gd`.
- MySQL / MariaDB (XAMPP).
- Composer 2 (se usa `composer.phar` local, incluido en el repo pero ignorado por Git).

## Instalación

1. Clonar/copiar el proyecto en `C:\xampp\htdocs\seguimiento_de_practicas-`.
2. Crear la base de datos:

   ```sql
   CREATE DATABASE seguimiento_practicas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Copiar `.env.example` a `.env` y configurar `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
4. Generar la clave y preparar el storage:

   ```bat
   C:\xampp\php\php.exe artisan key:generate
   C:\xampp\php\php.exe artisan storage:link
   ```

5. Ejecutar migraciones (y opcionalmente los datos de prueba):

   ```bat
   C:\xampp\php\php.exe artisan migrate
   C:\xampp\php\php.exe artisan db:seed --class=DemoSeeder
   ```

6. Iniciar Apache y visitar:

   ```
   http://localhost/seguimiento_de_practicas-/public/login
   ```

## Usuarios de prueba

| Rol               | Correo                          | Contraseña          |
|-------------------|---------------------------------|---------------------|
| Admin             | admin@instituto.edu             | admin12345          |
| Coordinador       | coordinador@instituto.edu       | coordinador12345    |
| Estudiante        | estudiante@instituto.edu        | estudiante12345     |
| Tutor académico   | tutor.academico@instituto.edu   | tutoracademico12345 |

El supervisor/tutor empresarial **no tiene cuenta**: se declara al registrar la empresa del convenio.

## Flujo funcional

1. El estudiante se registra y postula indicando empresa, puesto y fechas de inicio/fin.
2. El administrador aprueba la práctica y la pone **en curso**.
3. Se crean automáticamente dos fases: **96 h** y **144 h**.
4. El estudiante registra avances (horas + actividad). Quedan **pendientes**.
5. El tutor académico asignado o el coordinador aprueba/rechaza cada avance. Al aprobar 96 h se completa la primera fase; al aprobar 144 h la segunda.
6. El panel del estudiante muestra el informe como **16 pasos numerados del 01 al 16**. Solo el paso actual está habilitado; cuando el tutor académico lo aprueba, se habilita el siguiente.
7. Al completar **240 h** y aprobar la impresión de los documentos, se generan los certificados de 96 h y 144 h.
8. El certificado genera un **código único**, un **QR** y un **PDF**. El QR apunta a:

   ```
   /verificar/{codigo}
   ```

   Esa página pública muestra los datos y permite **descargar el PDF**.

## Roles

- **Admin/coordinador:** empresas, usuarios, prácticas, revisión de documentos, aprobación de impresión y certificados.
- **Estudiante:** registro, postulación, avances y edición de documentos.
- **Tutor académico:** revisión de avances y documentos de sus prácticas asignadas.
- **Supervisor empresarial:** dato registrado desde la empresa; no tiene login ni permisos.
- **Empresa:** se gestiona como entidad (no tiene login).

## Notas de versión

- Se usa Laravel 9.52 (LTS) por compatibilidad con PHP 8.0.30 de XAMPP.
- Laravel 9 ya no recibe parches de seguridad oficiales. Para producción se recomienda actualizar PHP a 8.2+ y migrar a Laravel 11/12.
- Las dependencias se instalaron con `--no-security-blocking` para permitir Laravel 9. Revisa `composer.json` antes de desplegar.

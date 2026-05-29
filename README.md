# CONTROL - Sistema de Asistencias con QR

Sistema web administrativo escolar para control de asistencias mediante códigos QR.

## Requisitos
- XAMPP (Apache + MySQL + PHP 8)
- Navegador moderno (Chrome recomendado para cámara)

## Instalación (XAMPP)
1. Copia este proyecto en `C:\xampp\htdocs\CONTROL`
2. Inicia **Apache** y **MySQL** desde el Panel de XAMPP
3. Abre `http://localhost/phpmyadmin`
4. Importa `database/schema.sql` (crear BD) o `database/schema_reset.sql` (elimina y recrea la BD)
   - Esto crea la BD `bd_usuarios`, el catálogo `carreras` y un usuario admin inicial
5. Verifica la conexión en `config/db.php` (por defecto usa `root` sin contraseña)

## Acceso
- URL: `http://localhost/CONTROL/`
- Usuario inicial: `admin`
- Contraseña inicial: `admin123`

## Módulos principales
- **Login + roles:** admin / profesor / alumno
- **Admin:**
  - Usuarios, alumnos, profesores
  - Clases, carreras, cursos, horarios
  - Asignaciones (Clase ↔ Profesor ↔ Curso)
  - Asistencias (filtros + exportación PDF/Excel)
  - QR de alumnos (visualizar/descargar/regenerar)
- **Profesor:**
  - Mis clases, alumnos, asistencias, horarios
- **Alumno:**
  - Mis asistencias, horarios
- **Escaneo QR:** `pages/qr-scan.php` (dentro del sistema) / `qr-scan.php` (público)

## Notas
- El registro de asistencia por QR se realiza desde `pages/qr-scan.php` (o `qr-scan.php`) y llama al endpoint `api/attendance_register.php`.
- Se evita doble asistencia por día con índice único en `control_asistencia (id_alumno, fecha)`.
- Para habilitar registro de **salida** (segundo escaneo), asegúrate de tener las columnas `hora_salida` y `dispositivo_salida` en `control_asistencia`. Si tu BD ya existe, ejecuta:
  - `ALTER TABLE control_asistencia ADD COLUMN hora_salida TIME NULL AFTER hora, ADD COLUMN dispositivo_salida VARCHAR(255) NULL AFTER dispositivo;`
- El modo oscuro se guarda en `localStorage`.
- Prueba rápida de conexión (opcional): `conexion_prueba.php`

-- ==========================================================
-- CONTROL - Sistema de Asistencias con QR (MySQL / InnoDB)
-- Base: bd_usuarios
-- ==========================================================

CREATE DATABASE IF NOT EXISTS bd_usuarios
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bd_usuarios;

-- -------------------------
-- 1) usuarios
-- -------------------------
CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  apellido VARCHAR(80) NOT NULL,
  usuario VARCHAR(60) NOT NULL,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','profesor','alumno') NOT NULL,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  foto VARCHAR(255) NULL,
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuario (usuario),
  KEY idx_rol_estado (rol, estado)
) ENGINE=InnoDB;

-- -------------------------
-- 2) carreras
-- -------------------------
CREATE TABLE IF NOT EXISTS carreras (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(255) NULL,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_carrera_nombre (nombre),
  KEY idx_carrera_estado (estado)
) ENGINE=InnoDB;

-- -------------------------
-- 3) clase
-- -------------------------
CREATE TABLE IF NOT EXISTS clase (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  grado VARCHAR(30) NOT NULL,
  seccion VARCHAR(10) NOT NULL,
  id_carrera INT UNSIGNED NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_clase (grado, seccion, id_carrera),
  KEY idx_clase_carrera (id_carrera),
  CONSTRAINT fk_clase_carrera FOREIGN KEY (id_carrera) REFERENCES carreras(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- 4) alumnos
-- -------------------------
CREATE TABLE IF NOT EXISTS alumnos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_usuario INT UNSIGNED NOT NULL,
  id_clase INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_alumno_usuario (id_usuario),
  KEY idx_alumno_clase (id_clase),
  CONSTRAINT fk_alumno_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_alumno_clase FOREIGN KEY (id_clase) REFERENCES clase(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- 5) profesores
-- -------------------------
CREATE TABLE IF NOT EXISTS profesores (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_usuario INT UNSIGNED NOT NULL,
  especialidad VARCHAR(80) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_profesor_usuario (id_usuario),
  CONSTRAINT fk_profesor_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- 6) cursos
-- -------------------------
CREATE TABLE IF NOT EXISTS cursos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_curso_nombre (nombre)
) ENGINE=InnoDB;

-- -------------------------
-- 7) clase_profesor_curso
-- -------------------------
CREATE TABLE IF NOT EXISTS clase_profesor_curso (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_clase INT UNSIGNED NOT NULL,
  id_profesor INT UNSIGNED NOT NULL,
  id_curso INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_rel (id_clase, id_profesor, id_curso),
  KEY idx_rel_prof (id_profesor),
  KEY idx_rel_curso (id_curso),
  CONSTRAINT fk_rel_clase FOREIGN KEY (id_clase) REFERENCES clase(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rel_profesor FOREIGN KEY (id_profesor) REFERENCES profesores(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rel_curso FOREIGN KEY (id_curso) REFERENCES cursos(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- 8) horario
-- -------------------------
CREATE TABLE IF NOT EXISTS horario (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  hora_entrada TIME NOT NULL,
  hora_salida TIME NOT NULL,
  id_clase INT UNSIGNED NOT NULL,
  dia ENUM('Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo') NOT NULL,
  PRIMARY KEY (id),
  KEY idx_horario_clase (id_clase),
  CONSTRAINT fk_horario_clase FOREIGN KEY (id_clase) REFERENCES clase(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- 9) control_asistencia
-- -------------------------
CREATE TABLE IF NOT EXISTS control_asistencia (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_alumno INT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  hora_salida TIME NULL,
  estado ENUM('presente','ausente','tarde','justificado') NOT NULL DEFAULT 'presente',
  metodo ENUM('qr','manual') NOT NULL DEFAULT 'qr',
  dispositivo VARCHAR(255) NULL,
  dispositivo_salida VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_alumno_fecha (id_alumno, fecha),
  KEY idx_fecha (fecha),
  CONSTRAINT fk_asistencia_alumno FOREIGN KEY (id_alumno) REFERENCES alumnos(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- 10) codigo_qr
-- -------------------------
CREATE TABLE IF NOT EXISTS codigo_qr (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_alumno INT UNSIGNED NOT NULL,
  codigo VARCHAR(100) NOT NULL,
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_qr_codigo (codigo),
  UNIQUE KEY uq_qr_alumno (id_alumno),
  CONSTRAINT fk_qr_alumno FOREIGN KEY (id_alumno) REFERENCES alumnos(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- DATOS INICIALES
-- Usuario administrador por defecto:
-- usuario: admin
-- password: admin123
-- ==========================================================
INSERT INTO usuarios (nombre, apellido, usuario, password, rol, estado, foto)
VALUES ('Admin', 'Sistema', 'admin', '$2y$10$zflLtOGdxXzK/rS3Tb70fuS.r9.lBrzgdH3b785VZyNWA4PVT0gRy', 'admin', 1, NULL)
ON DUPLICATE KEY UPDATE usuario = usuario;

# 🚀 Guía de Instalación - TECNIF
## `tec-profdenis.eytsrl.com`

---

## ✅ Requisitos Previos

- Hosting con **cPanel**
- **PHP 8.1+** (recomendado 8.2)
- **MySQL 8.0+** o MariaDB 10.6+
- Extensión `pdo_mysql` habilitada
- Permiso de escritura en `assets/uploads/`

---

## 📦 Pasos de Instalación

### 1️⃣ Preparar Base de Datos

1. En cPanel → **MySQL® Database Wizard**
2. Crear base de datos: `tecnificacion_db`
3. Crear usuario: `tu_usuario_tecnif` + contraseña segura
4. Asignar **TODOS LOS PRIVILEGIOS** al usuario sobre la BD
5. Anotar: `DB_HOST` (usualmente `localhost`), `DB_NAME`, `DB_USER`, `DB_PASS`

### 2️⃣ Importar Script SQL

1. En cPanel → **phpMyAdmin**
2. Seleccionar `tecnificacion_db`
3. Pestaña **Importar** → Seleccionar `install.sql`
4. Click en **Continuar** (esperar confirmación)

### 3️⃣ Subir Archivos del Proyecto

1. Comprimir toda la carpeta del proyecto en `.zip`
2. En cPanel → **Administrador de Archivos**
3. Navegar a `public_html/`
4. Crear carpeta: `tec-profdenis.eytsrl.com`
5. Subir el `.zip` dentro de esa carpeta
6. Click derecho → **Extract** (descomprimir)
7. Verificar que la estructura quede así:
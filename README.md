# 🧠 Consultorio Psicológico

Sistema completo para la gestión de consultorios psicológicos.

---

## 📝 Descripción

Plataforma profesional para la administración integral de consultorios psicológicos. Gestiona pacientes, sesiones, evaluaciones, diagnósticos, tratamientos y notas clínicas.

### ¿Qué hace este proyecto?

- **Gestión de Pacientes**: Registro completo de pacientes
- **Sesiones**: Agenda y registro detallado de sesiones terapéuticas
- **Evaluaciones**: Evaluaciones psicológicas
- **Diagnósticos**: Registros con código CIE
- **Tratamientos**: Seguimiento de tratamientos terapéuticos
- **Notas Clínicas**: Notas públicas y privadas del terapeuta
- **Gráficas de Evolución**: Gráficas de progreso emocional
- **Dashboard**: Sesiones por semana, pacientes activos

---

## ✨ Características Principales

| Característica | Descripción |
|----------------|-------------|
| 👥 **Gestión de Pacientes** | Registro completo con historial |
| 📅 **Sesiones** | Agenda y registro detallado |
| 📋 **Evaluaciones** | Evaluaciones psicológicas |
| 🩺 **Diagnósticos** | Códigos CIE |
| 💊 **Tratamientos** | Seguimiento terapéutico |
| 📝 **Notas Clínicas** | Notas públicas y privadas |
| 📈 **Gráficas** | Evolución emocional |
| 📊 **Dashboard** | Métricas en tiempo real |

---

## 🛠️ Stack Tecnológico

- **Backend**: PHP 8.3, Laravel 11, Livewire 3
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript Vanilla
- **Base de datos**: MySQL/MariaDB

---

## 🚀 Instalación y Uso

### Requisitos

- PHP 8.2+
- Composer
- MySQL/MariaDB

### Instalación

```bash
# Clonar el repositorio
git clone <repositorio>

# Instalar dependencias
composer install

# Copiar archivo de entorno
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Poblar base de datos con datos de ejemplo
php artisan db:seed

# Iniciar servidor
php artisan serve
```

### Usar Docker

```bash
# Construir y levantar contenedores
docker compose up -d --build

# Ver estado de los contenedores
docker compose ps

# Acceder al contenedor
docker compose exec app bash

# Ejecutar migraciones dentro del contenedor
php artisan migrate

# Poblar base de datos
php artisan db:seed

# Ver logs
docker compose logs -f app
```

### Credenciales por defecto

| Rol | Email | Contraseña |
|-----|-------|------------|
| Administrador | admin@psicologia.com | password |

---

## 📁 Estructura del Proyecto

```
├── app/
│   ├── Livewire/           # Componentes Livewire
│   ├── Models/             # Modelos Eloquent
├── database/
│   ├── migrations/         # Migraciones
│   ├── seeders/            # Seeders
├── resources/views/        # Vistas Blade
├── docker-compose.yml      # Docker
└── Dockerfile              # Configuración Docker
```

---

## 📊 Módulos del Sistema

1. **Dashboard**: Sesiones por semana, pacientes activos, evaluaciones recientes
2. **Pacientes**: CRUD completo
3. **Sesiones**: Agenda y registro
4. **Evaluaciones**: Evaluaciones psicológicas
5. **Diagnósticos**: Códigos CIE
6. **Tratamientos**: Seguimiento terapéutico
7. **Notas**: Notas clínicas públicas y privadas

---

## ⚠️ Requisitos del Sistema

- PHP 8.2 o superior
- Composer
- MySQL 8.0 o MariaDB

---

## 📦 Paquetes Utilizados

- `laravel/framework` - Framework Laravel
- `livewire/livewire` - Componentes reactivos
- `bootstrap` - Framework CSS

---

## 👨‍💻 Desarrollado por Isaac Esteban Haro Torres

**Ingeniero en Sistemas · Full Stack · Automatización · Data**

- 📧 Email: zackharo1@gmail.com
- 📱 WhatsApp: 098805517
- 💻 GitHub: https://github.com/ieharo1
- 🌐 Portafolio: https://ieharo1.github.io/portafolio-isaac.haro/

---

© 2026 Isaac Esteban Haro Torres - Todos los derechos reservados.

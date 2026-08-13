# Controller

Aplicación web desarrollada con **Laravel 10** para la gestión y consulta de información relacionada con **matrices y tiendas**.

El proyecto utiliza Laravel como framework backend, **Blade y Livewire** para la interfaz, **Eloquent ORM** para el acceso a datos y **Vite** para la gestión de recursos frontend.

---

## 📋 Contenido

- Descripción
- Características
- Tecnologías
- Arquitectura
- Estructura del proyecto
- Requisitos
- Instalación
- Configuración
- Base de datos
- Ejecutar el proyecto
- Frontend
- Rutas principales
- API
- Livewire
- Autenticación
- Pruebas
- Comandos útiles
- Solución de problemas
- Seguridad
- Flujo de trabajo con Git
- Autor
- Licencia

---

# 📌 Descripción

**Controller** es una aplicación web construida con Laravel 10.

El proyecto está orientado al manejo y consulta de información relacionada con:

- Matrices.
- Tiendas.
- Usuarios.
- Autenticación.
- Información almacenada en base de datos.
- Componentes dinámicos mediante Livewire.

La aplicación implementa una arquitectura tradicional de Laravel, separando responsabilidades entre:

- Modelos.
- Controladores.
- Rutas.
- Vistas Blade.
- Componentes Livewire.
- Migraciones.
- Pruebas.

---

# ✨ Características

## 🏢 Módulo de matrices

La aplicación dispone de un módulo relacionado con la información de matrices.

El proyecto contiene el modelo:

app/Models/matriz_data.php

y el controlador:

app/Http/Controllers/MatrizDataController.php

La ruta principal del módulo es:

/matriz

---

## 🏪 Módulo de tiendas

El proyecto cuenta con un módulo dedicado a la información de tiendas.

Se utilizan:

app/Models/matriz_tienda.php

y:

app/Http/Controllers/TiendasController.php

También existe un componente Livewire:

app/Http/Livewire/Tiendas.php

Las vistas relacionadas se encuentran en:

resources/views/tiendas.blade.php
resources/views/livewire/tiendas.blade.php

La ruta principal relacionada con este módulo es:

/tiendas

---

## 🔐 Sistema de autenticación

El proyecto incorpora el sistema de autenticación de Laravel mediante Laravel UI.

Incluye vistas relacionadas con:

- Inicio de sesión.
- Registro.
- Recuperación de contraseña.
- Restablecimiento de contraseña.
- Verificación de usuario.
- Confirmación de contraseña.

Las vistas de autenticación se encuentran en:

resources/views/auth/

---

## ⚡ Componentes dinámicos

El proyecto utiliza **Livewire** para implementar componentes dinámicos dentro de la aplicación.

Los componentes principales se encuentran en:

app/Http/Livewire/

Actualmente incluye componentes relacionados con:

Render.php
Tiendas.php

---

# 🛠️ Tecnologías

## Backend

- PHP 8.1+
- Laravel 10
- Laravel Sanctum
- Laravel UI
- Laravel Tinker
- Composer

## Frontend

- Blade
- Livewire
- JavaScript
- Vite
- Axios

## Base de datos

La aplicación utiliza:

- Laravel Eloquent ORM.
- Migraciones de Laravel.
- MySQL/MariaDB u otro motor compatible con la configuración de Laravel.

## Testing

El proyecto utiliza:

- PHPUnit.
- Laravel Testing.
- Faker.
- Mockery.

---

# 🏗️ Arquitectura

La aplicación utiliza la arquitectura MVC proporcionada por Laravel.

Usuario
   |
   v
Rutas
   |
   v
Controladores / Livewire
   |
   v
Modelos Eloquent
   |
   v
Base de datos
   |
   v
Vistas Blade / Livewire

### Modelos

Los modelos principales relacionados con el dominio de la aplicación son:

app/Models/
├── User.php
├── matriz_data.php
└── matriz_tienda.php

### Controladores

app/Http/Controllers/
├── HomeController.php
├── MatrizDataController.php
└── TiendasController.php

### Componentes Livewire

app/Http/Livewire/
├── Render.php
└── Tiendas.php

---

# 📁 Estructura del proyecto

controller/
│
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Livewire/
│   │   └── Middleware/
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── matriz_data.php
│   │   └── matriz_tienda.php
│   │
│   ├── Notifications/
│   └── Providers/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       ├── livewire/
│       ├── vendor/
│       ├── home.blade.php
│       ├── tiendas.blade.php
│       └── welcome.blade.php
│
├── routes/
│   ├── api.php
│   ├── channels.php
│   ├── console.php
│   └── web.php
│
├── storage/
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
└── vite.config.js

---

# 💻 Requisitos

Antes de instalar el proyecto necesitas tener instalado:

- PHP 8.1 o superior.
- Composer.
- Node.js.
- NPM.
- Git.
- MySQL/MariaDB o un motor compatible.

Puedes verificar las versiones instaladas:

php -v
composer -V
node -v
npm -v
git --version

---

# 🚀 Instalación

## 1. Clonar el repositorio

git clone https://github.com/KamiloVelasquez/controller.git

Entrar a la carpeta:

cd controller

---

## 2. Instalar dependencias de PHP

composer install

---

## 3. Instalar dependencias de JavaScript

npm install

---

# ⚙️ Configuración

## 4. Crear el archivo .env

En Linux/macOS o Git Bash:

cp .env.example .env

En Windows CMD:

copy .env.example .env

El archivo .env contiene la configuración específica del entorno.

---

## 5. Generar la clave de aplicación

php artisan key:generate

Laravel generará automáticamente APP_KEY en el archivo .env.

---

# 🗄️ Configuración de la base de datos

Abrir:

.env

y configurar los datos de conexión.

Ejemplo utilizando MySQL:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=controller
DB_USERNAME=root
DB_PASSWORD=

Los valores deben adaptarse a la configuración de cada equipo.

---

# 🏗️ Migraciones

Una vez configurada la base de datos, ejecutar:

php artisan migrate

Laravel creará las tablas definidas en:

database/migrations/

El proyecto incluye migraciones relacionadas con:

- Usuarios.
- Tokens de acceso.
- Recuperación de contraseñas.
- Jobs.
- Datos de matrices.
- Tiendas.

Entre las migraciones propias del proyecto se encuentran las relacionadas con:

matriz_datas
matriz_tiendas

---

## ⚠️ Reiniciar completamente la base de datos

En un entorno de desarrollo puedes utilizar:

php artisan migrate:fresh

Esto elimina las tablas existentes y vuelve a ejecutar todas las migraciones.

No utilizar este comando en producción sin comprobar previamente sus consecuencias.

---

# ▶️ Ejecutar el proyecto

Para iniciar el servidor de desarrollo de Laravel:

php artisan serve

La aplicación estará disponible normalmente en:

http://127.0.0.1:8000

También puedes utilizar:

http://localhost:8000

---

# 🎨 Frontend

El proyecto utiliza Vite para gestionar los recursos frontend.

Durante el desarrollo ejecutar:

npm run dev

Para compilar los recursos para producción:

npm run build

---

## 💻 Entorno de desarrollo recomendado

Se recomienda utilizar dos terminales.

### Terminal 1 — Laravel

php artisan serve

### Terminal 2 — Vite

npm run dev

Después acceder a:

http://localhost:8000

---

# 🌐 Rutas principales

Las rutas web se encuentran en:

routes/web.php

Entre las rutas principales del proyecto se encuentran:

| Método | URL | Función |
|---|---|---|
| GET | / | Página principal |
| GET | /matriz | Módulo de matrices |
| GET | /tiendas | Módulo de tiendas |
| GET | /home | Página principal autenticada |

Además, Laravel UI registra las rutas relacionadas con autenticación.

---

# 🏢 Ruta de matrices

La ruta:

GET /matriz

está relacionada con:

MatrizDataController

El módulo utiliza el modelo:

matriz_data

---

# 🏪 Ruta de tiendas

La ruta:

GET /tiendas

está relacionada con la funcionalidad de tiendas.

El proyecto utiliza:

TiendasController

y el componente:

Livewire\Tiendas

Las vistas relacionadas se encuentran en:

resources/views/tiendas.blade.php
resources/views/livewire/tiendas.blade.php

---

# 🔌 API

Las rutas API están definidas en:

routes/api.php

Actualmente existe una ruta protegida mediante Laravel Sanctum:

GET /api/user

Esta ruta requiere autenticación:

auth:sanctum

Su objetivo es obtener la información del usuario autenticado.

---

# 🔐 Autenticación

La aplicación utiliza Laravel UI para implementar la autenticación.

Las funcionalidades incluyen:

- Login.
- Registro.
- Logout.
- Recuperación de contraseña.
- Restablecimiento de contraseña.
- Verificación de correo.
- Confirmación de contraseña.

Las vistas se encuentran en:

resources/views/auth/

---

# ⚡ Livewire

Livewire permite crear componentes interactivos sin necesidad de desarrollar toda la interfaz como una SPA.

Los componentes del proyecto se encuentran en:

app/Http/Livewire/

Actualmente se encuentran componentes como:

Render.php
Tiendas.php

Las vistas correspondientes se encuentran en:

resources/views/livewire/

---

# 🧪 Pruebas

Las pruebas automatizadas se encuentran en:

tests/
├── Feature/
└── Unit/

Para ejecutar todas las pruebas:

php artisan test

También puedes ejecutar PHPUnit directamente:

vendor/bin/phpunit

En Windows:

vendor\bin\phpunit

---

# 🔧 Comandos útiles

## Laravel

Mostrar todas las rutas:

php artisan route:list

Limpiar todas las cachés:

php artisan optimize:clear

Limpiar la configuración:

php artisan config:clear

Limpiar las rutas:

php artisan route:clear

Limpiar las vistas:

php artisan view:clear

Mostrar información de la aplicación:

php artisan about

---

## Composer

Instalar dependencias:

composer install

Actualizar autoload:

composer dump-autoload

---

## NPM

Instalar dependencias:

npm install

Ejecutar Vite:

npm run dev

Generar build:

npm run build

---

# 🐛 Solución de problemas

## Class not found

Ejecutar:

composer install

y después:

composer dump-autoload

---

## Error con APP_KEY

Ejecutar:

php artisan key:generate

---

## Error de conexión con MySQL

Verificar las variables:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=controller
DB_USERNAME=root
DB_PASSWORD=

Después limpiar la configuración:

php artisan config:clear

---

## Error relacionado con Vite

Ejecutar:

npm install

y después:

npm run dev

---

## Cambios de configuración que no aparecen

Ejecutar:

php artisan optimize:clear

Esto limpia las cachés de Laravel.

---

# 🔒 Seguridad

## Archivo .env

Nunca debes subir .env a GitHub.

Este archivo puede contener:

- Contraseñas.
- Usuarios de base de datos.
- Tokens.
- Claves API.
- Información privada del entorno.

En su lugar debe mantenerse:

.env.example

como plantilla de configuración.

---

# 📦 Dependencias

Las dependencias PHP están definidas en:

composer.json
composer.lock

Las dependencias frontend están definidas en:

package.json
package-lock.json

Las carpetas generadas por la instalación de dependencias no deberían versionarse si están correctamente configuradas en .gitignore.

---

# 🔄 Actualizar el proyecto

Para obtener los últimos cambios del repositorio:

git pull origin main

Después actualizar dependencias:

composer install
npm install

Si existen nuevas migraciones:

php artisan migrate

---

# 🌿 Flujo de trabajo con Git

Crear una nueva rama:

git checkout -b feature/nueva-funcionalidad

Comprobar cambios:

git status

Agregar archivos:

git add .

Crear commit:

git commit -m "Descripción del cambio"

Subir la rama:

git push origin feature/nueva-funcionalidad

Después se puede crear un Pull Request desde GitHub.

---

# 🚀 Preparación para producción

Antes de desplegar el proyecto en producción:

1. Configurar correctamente .env.
2. Configurar la base de datos.
3. Instalar dependencias PHP.
4. Instalar y compilar los recursos frontend.
5. Ejecutar las migraciones necesarias.
6. Configurar el servidor web.
7. Configurar permisos de storage y bootstrap/cache.
8. Configurar HTTPS.
9. Revisar las variables de entorno.
10. No exponer credenciales ni archivos sensibles.

Para generar los recursos frontend:

npm run build

---

# 📌 Flujo completo desde cero

Una instalación nueva puede realizarse siguiendo estos pasos:

git clone https://github.com/KamiloVelasquez/controller.git

cd controller

composer install

npm install

cp .env.example .env

php artisan key:generate

php artisan migrate

npm run dev

En otra terminal:

php artisan serve

Finalmente abrir:

http://localhost:8000

---

# 📊 Módulos principales

Actualmente el proyecto está organizado alrededor de los siguientes módulos:

┌─────────────────────────────┐
│          Controller         │
├─────────────────────────────┤
│                             │
│  Autenticación              │
│                             │
│  Matrices                   │
│                             │
│  Tiendas                    │
│                             │
│  Livewire                   │
│                             │
│  API                        │
│                             │
└─────────────────────────────┘

---

# 👨‍💻 Autor

**Kamilo Velasquez**

GitHub:

https://github.com/KamiloVelasquez

Repositorio:

https://github.com/KamiloVelasquez/controller

---

# 📄 Licencia

Este proyecto se encuentra basado en Laravel y utiliza componentes distribuidos bajo sus respectivas licencias.

La licencia específica del proyecto debe definirse según las condiciones de distribución establecidas por su autor.

---

## ⭐ Proyecto

Si este proyecto te resulta útil, puedes darle una estrella en GitHub:

https://github.com/KamiloVelasquez/controller

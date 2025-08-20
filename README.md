# Laravel Mid Level Project Task API

API REST desarrollada en **Laravel** para la gestión de tareas, con **UUID**, **soft deletes**, **auditoría**, **filtros dinámicos**, **Swagger** para documentación y **Telescope** para monitoreo.

---

## 📌 Requisitos del sistema

-   **PHP** >= 8.1
-   **Composer** >= 2.0
-   **MySQL** o **PostgreSQL**
-   **Laravel** 10.x
-   **Extensiones PHP**: `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`

---

## ⚙️ Instalación paso a paso

1. **Clonar el repositorio**

    ```bash
    git clone https://github.com/joanthanjesus03/laravel-mid-level-project-task-api-JonathanJacinto.git
    cd laravel-mid-level-project-task-api-JonathanJacinto
    ```

2. **Instalar dependencias con Composer**

    ```bash
    composer install
    ```

3. **Copiar archivo de entorno**

    ```bash
    cp .env.example .env
    ```

4. **Configurar variables de entorno en `.env`**

    - Base de datos (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
    - URL de la aplicación (`APP_URL`)

5. **Generar la clave de la aplicación**

    ```bash
    php artisan key:generate
    ```

6. **Ejecutar migraciones y seeders**

    ```bash
    php artisan migrate --seed
    ```

7. **Levantar el servidor**

    ```bash
    php artisan serve
    ```

---

## 📖 Cómo levantar Swagger

1. Instalar dependencias de Swagger:

    ```bash
    composer require "darkaonline/l5-swagger"
    ```

2. Generar la documentación:

    ```bash
    php artisan l5-swagger:generate
    ```

3. Acceder en el navegador:

    ```
    http://localhost:8000/api/documentation
    ```

---

## 🔍 Cómo ver Telescope

1. Instalar Telescope (si no está ya instalado):

    ```bash
    composer require laravel/telescope
    php artisan telescope:install
    php artisan migrate
    ```

2. Acceder en el navegador:

    ```
    http://localhost:8000/telescope
    ```

---

## 🔎 Cómo probar filtros dinámicos

La API soporta filtros dinámicos en las consultas.
Ejemplo para filtrar tareas por estado y prioridad:

```http
GET /api/tasks?status=completed&priority=high
```

También se puede ordenar resultados:

```http
GET /api/tasks?sort=-created_at
```

---

## 📜 Cómo ver logs de auditoría

El sistema registra **acciones de creación, actualización y eliminación** en la base de datos.

1. Revisa la tabla `audits` en la base de datos.
2. También puedes exponer un endpoint en la API para consultar los logs:

    ```http
    GET /api/audits
    ```

3. Si está habilitado, también podrás verlos en **Telescope** en el apartado de **Queries / Logs**.

---

## 🚀 Autor

-   **Jonathan Jesus Jacinto Badillo**
-   GitHub: [@jonathanjesus03](https://github.com/joanthanjesus03)

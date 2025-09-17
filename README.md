Prueba Técnica – Laravel Challenge

Instalación y configuración del proyecto

1. Requisitos previos

* PHP >= 8.x
* Composer
* Docker (opcional, si se quiere usar contenedores)

2. Crear el proyecto Laravel
   Usando Laravel Installer:
   composer global require laravel/installer
   laravel new challenge-mailamericas

3. Entrar al proyecto y configurar
   cd challenge-mailamericas
   cp .env.example .env
   composer install       # Solo si fuese necesario
   php artisan key\:generate

4. Configurar base de datos en .env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=laravel
   DB_PASSWORD=laravel

5. Levantar contenedores Docker
   docker-compose up -d --build

6. Generar APP_KEY en el contenedor
   docker-compose exec app php artisan key\:generate

7. Abrir aplicación en el navegador
   http://localhost:8080

Documentación API – Punto 1 (Agrupamiento de Tareas)
Base URL: http://localhost:8080/api

1. GET /tasks/group – Demo con tareas fijas

* Descripción: Devuelve un ejemplo de tareas predefinidas agrupadas por estado.
* Método: GET
* URL: /api/tasks/group
* Headers: Accept: application/json
* Request Body: Ninguno
* Respuesta esperada:
  {
      "pendiente": ["Tarea A", "Tarea C"],
      "completada": ["Tarea B", "Tarea E"],
      "en_progreso": ["Tarea D"]
  }

2. POST /tasks/group – Agrupar tareas dinámicas

* Descripción: Recibe un array de tareas, valida los datos y devuelve la agrupación por estado.
* Método: POST
* URL: /api/tasks/group
* Headers: Content-Type: application/json, Accept: application/json
* Request Body – ejemplo válido:
  {
      "tareas": [
            {"titulo": "X", "estado": "pendiente"},
            {"titulo": "Y", "estado": "en_progreso"},
            {"titulo": "Z", "estado": "pendiente"},
            {"titulo": "H", "estado": "completada"},
            {"titulo": "W", "estado": "pendiente"}
      ]
  }
* Respuesta esperada:
  {
      "pendiente": ["X", "Z", "W"],
      "en_progreso": ["Y"],
      "completada": ["H"]
  }

2.1 Request Body – ejemplo con error de validación
{
   "tareas": [
      {"titulo": "X", "estado": "pendiente"},
      {"titulo": "Y", "estado": "invalid_estado"}
   ]
}

* Respuesta esperada (HTTP 422 – JSON de validación):
  {
      "message": "The given data was invalid.",
      "errors": {
            "tareas.1.estado": [
            "El estado debe ser pendiente, completada o en_progreso"
            ]
      }
  }

Endpoint adicional – Punto 2 (Prueba de colecciones)
GET /test-collection – Fragmento de ejemplo con Laravel Collections

* Descripción: Multiplica por 2 cada número, filtra los mayores a 5 y devuelve un array simple.
* Método: GET
* URL: /api/test-collection
* Headers: Accept: application/json
* Request Body: Ninguno
* Respuesta esperada: [6, 8]

Buenas prácticas aplicadas

* Arquitectura limpia: separación entre Controller, Service, DTO y FormRequest.
* Dependency Injection y Contracts: desacoplamiento y facilidad de testing.
* DTOs para datos consistentes.
* Colecciones de Laravel para transformar y agrupar datos de manera funcional y legible.
* Validación centralizada con mensajes claros en JSON.
* Endpoints RESTful con GET para demo y POST para datos dinámicos.
* Manejo de errores y validación correcta usando Accept: application/json en headers.

Tip: Siempre enviar headers Accept: application/json y Content-Type: application/json en requests POST para asegurar que Laravel devuelva JSON y errores de validación correctamente.

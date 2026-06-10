# Pokemons API

## 📦 Tech-Stack

- **PHP** >= 8.2
- **Symfony** 7.4 LTS
- **Doctrine ORM** 2.16+
- **Composer** 2.0+
- **MySQL**
- **Docker** y **Docker Compose**

## 🚀 Instalación

### Comandos para el Funcionamiento

#### Opción 1: Local (Sin Docker)

```bash
# Descargar el proyecto
git clone https://github.com/agargra/pokemons

# Instalar dependencias
composer install

# Crear base de datos
php bin/console doctrine:database:create

# Ejecutar migraciones
php bin/console doctrine:migrations:migrate -n

# Cargar fixtures (datos de ejemplo)
make init-data

# Pasar tests
make test
```

#### Opción 2: Docker (Recomendado)

```bash
# Descargar el proyecto
git clone https://github.com/agargra/pokemons

# Construir y levantar contenedores
make docker-up

# Cargar fixtures (datos de ejemplo) 
make docker-init-data

# Pasar tests
make docker-test
```

### Makefile - Comandos Disponibles

```bash
# Tests
make test              # Ejecutar tests en local
make docker-test       # Ejecutar tests en Docker

# Datos
make init-data         # Cargar fixtures de ejemplo en local
make docker-init-data  # Cargar fixtures en Docker

# Contenedores
make docker-up         # Levantar contenedores
make docker-down       # Detener contenedores
```

### Uso de Docker

El proyecto utiliza Docker Compose para facilitar el desarrollo y despliegue local. El archivo `docker/docker-compose.yml` define dos servicios principales:

- **db**: Contenedor MySQL 8.0 con base de datos `pokemons`, usuario `pokemons` y contraseña `pokemons`. Expone el puerto 3306 y utiliza un volumen persistente `db_data` para almacenar los datos.
- **php**: Contenedor PHP con Symfony, construido desde el Dockerfile en `docker/Dockerfile` (target dev). Monta el directorio del proyecto y expone el puerto 8000 para la aplicación.

En la carpeta docker también se encuentran los archivos Dockerfile y docker-entrypoint.sh para configurar la imagen y las tareas en el arranque del contenedor.

Para acceder a la aplicación:
- **API**: `http://localhost:8000/api`

### Colección Postman

TODO: Subir colección Postman con los endpoints de la API a: `doc/Pokemons.postman_collection.json`


## 📋 Decisiones Técnicas

### Arquitectura Hexagonal

Para seguir una arquitectura limpia por capas he optado por el uso de arquitectura hexagonal, lo que permite una separación clara entre la lógica de negocio y las dependencias externas, lo que facilita el testing, la mantenibilidad y la evolución del sistema.
Por un lado, se ha separado toda la lógica de negocio en la capa de dominio, haciéndola completamente independiente del framework utilizado, y por otro lado se han definido puertos y adaptadores para interactuar con la infraestructura (framework, bd, http, ...).
Aun siendo un proyecto pequeño, se ha implementado esta arquitectura, ya que, aunque puede ser más costoso de seguir al principio si no se ha usado (onboarding de un nuevo desarrollador), no conlleva mucha complejidad, y nos da más beneficios que desventajas. 

#### Estructura de Carpetas

```
apps/
└── Symfony                   # Symfony App. Namespace App\
src/                          # Código de la app. Namespace Pokemons\
├── Application/              # Casos de uso (orquestación)
├── Domain/                   # Lógica pura del negocio
└── Infrastructure/           # Implementaciones técnicas a nivel I/O
    ├── Persistence/
    └── Symfony/
tests/                        # Código para testing. Namespace App\Tests\    
```

### Patrones de Diseño Utilizados

#### 1. Value Object
Utilizado para representar valores inmutables con validación, como por ejemplo `Uuid`.


#### 2. Repository
Patrón para abstraer el acceso a datos, implementando el principio de Dependency Inversion.

#### 3. Command / Use Case
Cada operación de negocio se encapsula en un Use Case, siguiendo el patrón Command/Handler.
A futuro, sería fácil evolucionar a patrón CQRS, separando queris de comandos.


### Principios SOLID y Buenas Prácticas
En toda la aplicación se han seguido los principios SOLID para asegurar un código limpio, mantenible y escalable, y además se ha hecho uso del paquete **PHPCS como Linter**: El proyecto incluye `phpcs.xml.dist` para asegurar estándares de código PSR-12 y mejores prácticas, ejecutándose como parte de los tests para favorecer CI/CD.

 
## 🤖 Uso de IA

Esta solución se ha desarrollado con asistencia de IA (GitHub Copilot y ChatGPT) en los siguietes aspectos:
- ✅ Discusiones con ChatGPT para ayudar a entender funcionamiento de Pokemons a nivel general  
- ✅ Apoyo de GitHub Copilot para la generación tutelada del código más repetitivo (getters, setters, ...) y también algunos tests


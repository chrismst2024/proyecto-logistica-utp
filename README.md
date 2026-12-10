
# LOGÍSTICA INTEGRAL PERÚ
## Sistema de gestión y seguimiento de envíos

Proyecto académico desarrollado para el curso Herramientas de Desarrollo - UTP.

## 1. Descripción del proyecto

Logística Integral Perú es una aplicación web que permite consultar y visualizar información de los envíos de mercancías.

El sistema utiliza contenedores Docker para ejecutar el servidor web Apache con PHP y la base de datos MySQL.

## 2. Tecnologías utilizadas

- Docker
- Docker Compose
- PHP 8.4
- Apache
- MySQL 8.4
- HTML5
- CSS3
- Git
- GitHub
- Visual Studio Code

## 3. Arquitectura del proyecto

El proyecto está compuesto por dos servicios principales:

### Servicio web
- Contenedor: web-logistica
- Imagen personalizada: logistica-web:1.0
- Servidor: Apache
- Lenguaje: PHP 8.4
- Puerto interno: 80
- Puerto externo: definido mediante WEB_PORT.

### Servicio de base de datos
- Contenedor: mysql-logistica
- Imagen: mysql:8.4
- Base de datos: logistica_db
- Puerto interno: 3306
- Puerto externo: definido mediante MYSQL_PORT.

Ambos servicios se comunican mediante una red Docker de tipo bridge.

## 4. Estructura del proyecto

```text
proyecto-logistica/
├── Dockerfile
├── compose.yaml
├── .dockerignore
├── .gitignore
├── .env.example
├── .env
├── README.md
├── database/
│   └── init.sql
└── www/
    ├── index.html
    └── envios.php
```

## 5. Base de datos

Nombre: logistica_db

Tabla principal: envios

La tabla almacena los siguientes campos:

- id
- codigo
- cliente
- origen
- destino
- peso
- costo
- estado
- fecha_envio

El archivo database/init.sql crea la tabla e inserta inicialmente diez registros de prueba.

## 6. Configuración del entorno

Se utiliza el archivo .env para configurar las variables de entorno:

- MYSQL_ROOT_PASSWORD
- MYSQL_DATABASE
- MYSQL_USER
- MYSQL_PASSWORD
- WEB_PORT
- MYSQL_PORT

El archivo .env no debe subirse a GitHub porque contiene credenciales.

Para configurar el proyecto en otra computadora:

1. Clonar el repositorio.
2. Crear el archivo .env tomando como referencia .env.example.
3. Configurar las contraseñas y puertos disponibles.
4. Guardar los cambios.

## 7. Instalación y ejecución

Desde la carpeta del proyecto, ejecutar:

### Construir la imagen web

```powershell
docker compose build
```

### Iniciar los contenedores

```powershell
docker compose up -d
```

### Consultar el estado de los servicios

```powershell
docker compose ps
```

### Acceder a la aplicación

Abrir en el navegador:

http://localhost:8090

Para consultar los envíos:

http://localhost:8090/envios.php

El puerto externo de MySQL se configura en MYSQL_PORT dentro de .env.

## 8. Persistencia de datos

Se utiliza un volumen Docker llamado logistica-data, asociado al directorio interno:

/var/lib/mysql

Esto permite conservar la información de la base de datos aunque los contenedores sean detenidos y eliminados.

Para detener los contenedores sin eliminar los datos:

```powershell
docker compose down
```

Para volver a iniciar el proyecto:

```powershell
docker compose up -d
```

Importante: no utilizar docker compose down -v durante la prueba de persistencia, porque elimina el volumen del proyecto.

## 9. Pruebas realizadas

Se realizaron las siguientes verificaciones:

1. Construcción de la imagen personalizada PHP 8.4 + Apache.
2. Inicio de los contenedores web y MySQL.
3. Verificación del estado saludable de MySQL.
4. Conexión de PHP con la base de datos.
5. Consulta y visualización de diez registros iniciales.
6. Inserción de un registro adicional.
7. Verificación de once registros.
8. Detención y reinicio de los contenedores.
9. Confirmación de que los once registros permanecen almacenados.

Resultado: prueba de persistencia satisfactoria.

## 10. Integrantes del equipo

- Integrante 1: Christian Montalvo Solorzano U21212161
- Integrante 2: 
- Integrante 3: 
- Integrante 4:
- Integrante 5: 

## 11. Conclusión

El proyecto demuestra la implementación de una aplicación web utilizando Docker y Docker Compose, integrando un servidor Apache con PHP 8.4 y una base de datos MySQL 8.4.

Asimismo, se comprobó la comunicación entre contenedores, la inicialización automatizada de la base de datos y la persistencia de la información mediante volúmenes Docker.

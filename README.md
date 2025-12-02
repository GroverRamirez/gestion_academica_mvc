# gestion_academica_mvc

Proyecto de Gestión Académica desarrollado con PHP y MySQL siguiendo el patrón MVC.

## Descripción

Sistema de gestión académica para el registro de notas de estudiantes, desarrollado como evaluación práctica de Desarrollo de Aplicaciones Web II.

## Tecnologías

- PHP
- MySQL
- PDO
- Patrón MVC
- Bootstrap 5.3.8

## Estructura del Proyecto

```
gestion_academica_mvc/
├── assets/              # Recursos estáticos (CSS, JS, Bootstrap)
├── config/              # Configuración de base de datos
├── controllers/         # Controladores MVC
├── models/              # Modelos de datos
├── views/               # Vistas (templates)
│   ├── layout.php       # Layout principal
│   └── registros/       # Vistas de registros académicos
│       ├── Create.php   # Formulario de creación
│       ├── Edit.php     # Formulario de edición
│       └── index.php    # Listado de registros
├── index.php            # Front Controller
└── database.sql         # Script de base de datos
```

## Instalación

1. Clonar el repositorio
2. Configurar la base de datos en `config/database.php`
3. Ejecutar el script `database.sql` para crear la tabla
4. Acceder a través del servidor web (ej: `http://localhost/gestion_academica_mvc/`)

## Funcionalidades

- Listar registros académicos
- Crear nuevos registros
- Editar registros existentes
- Validación de datos
- Mensajes de error y éxito

## Autor

Grover Ramírez


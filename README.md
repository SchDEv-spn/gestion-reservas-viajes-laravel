# Sistema de Gestión de Reservas de Viajes con Laravel

Aplicación web desarrollada con **Laravel 12** para la gestión de **destinos turísticos** y **reservas de viaje**.  
El sistema permite administrar destinos, registrar reservas, visualizar detalles, editar información y trabajar con relaciones entre tablas, además de incluir **factories** y **seeders** para poblar la base de datos con datos de prueba.

---

## Descripción del proyecto

Este proyecto fue creado como una aplicación CRUD orientada a la gestión de reservas de viajes.  
Incluye dos entidades principales:

- **Destinos**
- **Reservas**

La relación entre ambas es:

- Un **destino** puede tener muchas **reservas**
- Una **reserva** pertenece a un **destino**

El proyecto implementa estructura MVC de Laravel, migraciones, modelos relacionados, controladores, vistas Blade, factories y seeders.

---

## Funcionalidades principales

- Crear, listar, editar y eliminar destinos
- Crear, listar, editar y eliminar reservas
- Relación entre destinos y reservas mediante llave foránea
- Visualización de detalles individuales
- Cálculo del total de la reserva según el precio del destino y la cantidad de personas
- Uso de **factories** para generar datos ficticios
- Uso de **seeders** para poblar la base de datos

---

## Tecnologías utilizadas

- **PHP**
- **Laravel 12**
- **MySQL**
- **Blade**
- **Bootstrap**

---

## Estructura de la base de datos

### Tabla: `destinos`

Campos principales:

- `id`
- `nombre_destino`
- `pais`
- `precio_base`
- `created_at`
- `updated_at`

### Tabla: `reservas`

Campos principales:

- `id`
- `nombre_cliente`
- `apellido_cliente`
- `email`
- `telefono`
- `fecha_salida`
- `fecha_regreso`
- `cantidad_personas`
- `metodo_pago`
- `estado_reserva`
- `destino_id`
- `created_at`
- `updated_at`

---

## Requisitos

Antes de ejecutar el proyecto, asegúrate de tener instalado:

- PHP 8.2 o superior
- Composer
- MySQL
- Laravel
- Servidor local como XAMPP, Laragon o similar

---

## Instalación

Clona el repositorio:

```bash
git clone https://github.com/TU-USUARIO/gestion-reservas-viajes-laravel.git

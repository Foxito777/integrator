# 🎮 Juled TOYS - E-Commerce Platform

Plataforma web de e-commerce desarrollada con **PHP MVC puro** para la tienda de juguetes **Juled TOYS**.

## 🚀 Características

- ✅ Arquitectura MVC (Model-View-Controller)
- ✅ Sistema de carrito de compras
- ✅ Gestión de productos y categorías
- ✅ Sistema de promociones dinámicas
- ✅ Autenticación de usuarios con roles
- ✅ Panel de administración (Backoffice)
- ✅ Diseño responsive con Bootstrap 5
- ✅ Integración con WhatsApp
- ✅ Búsqueda de productos

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache con mod_rewrite habilitado

## 🛠️ Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Foxito777/integrator.git
cd integrator
```

### 2. Configurar la base de datos

```bash
mysql -u root -p < sql/juled_toys.sql
```

### 3. Configurar credenciales

Editar `config/config.php` con tus datos:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'juled_toys');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
```

### 4. Copiar imágenes

Copiar tus imágenes a:
- `public/Imagenes/`
- `public/Video/`

## 🎯 Uso

### Acceso público:
- **Inicio**: `http://localhost/integrator/public/`
- **Productos**: `http://localhost/integrator/public/producto`
- **Carrito**: `http://localhost/integrator/public/carrito`

### Acceso backoffice:
- **Login**: `http://localhost/integrator/public/usuario/login`
- **Credenciales por defecto**:
  - Email: `admin@juledtoys.com`
  - Password: `password`

## 📁 Estructura del proyecto

```
integrator/
├── app/
│   ├── controllers/    # Controladores MVC
│   ├── models/         # Modelos de datos
│   └── views/          # Vistas HTML/PHP
├── config/             # Configuración
├── public/             # Archivos públicos
│   ├── css/
│   ├── js/
│   └── Imagenes/
├── sql/                # Scripts SQL
└── README.md
```

## 🔐 Roles de usuario

- **ADMIN**: Acceso total al sistema
- **VENDEDOR**: Gestión de productos y ventas
- **CAJERO**: Procesamiento de pedidos
- **MARKETING**: Gestión de promociones
- **CLIENTE**: Compras y pedidos

## 📞 Contacto

- **Tienda**: Av. El ejército Nº105, Ayacucho
- **Teléfono**: 935867730 / 967306892
- **Facebook**: [Juled TOYS](https://www.facebook.com/profile.php?id=100065383692894)

## 📄 Licencia

© 2025 Juled Toys SRL. Todos los derechos reservados.
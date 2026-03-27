# Zeda Sleepwear - Tienda Online

## Instalación del Sistema

### 1. Configurar la Base de Datos

1. Abre **phpMyAdmin** en Laragon (http://localhost/phpmyadmin)
2. Ejecuta el archivo `database.sql` para crear:
   - La base de datos `pijamas_db`
   - Las tablas necesarias
   - El usuario administrador por defecto
   - Productos de ejemplo

### 2. Credenciales de Acceso

**Panel de Administración:**
- URL: http://localhost/paginaventas/admin/login.php
- Usuario: `admin`
- Contraseña: `admin123`

**Tienda Online:**
- URL: http://localhost/paginaventas/index.php

### 3. Redes Sociales

- **TikTok:** [@zeda_sleepwear](https://www.tiktok.com/@zeda_sleepwear)
- **Instagram:** [@zeda.pe](https://www.instagram.com/zeda.pe/)

### 3. Estructura de Archivos

```
paginaventas/
├── admin/
│   ├── login.php          # Página de login
│   ├── dashboard.php      # Panel de administración
│   └── logout.php         # Cerrar sesión
├── uploads/
│   └── productos/         # Imágenes de productos
├── config.php             # Configuración de BD y aplicación
├── database.sql           # Script de base de datos
├── index.php              # Tienda online (página principal)
├── styles.css             # Estilos CSS
└── README.md              # Este archivo
```

### 4. Funcionalidades del Panel Admin

- ✅ Login seguro con contraseña encriptada
- ✅ Dashboard con estadísticas
- ✅ CRUD completo de productos:
  - Agregar nuevos productos
  - Editar productos existentes
  - Eliminar productos
  - Activar/Desactivar productos
- ✅ Subida de imágenes (JPG, PNG, GIF, WEBP)
- ✅ Gestión de categorías
- ✅ Precios con descuento (precio anterior)
- ✅ Badges (Oferta, Nuevo, Premium)
- ✅ Control de stock

### 5. Personalización

Para cambiar la configuración de la tienda, edita la tabla `configuracion` en la base de datos:

```sql
UPDATE configuracion SET valor = 'Tu Tienda' WHERE clave = 'nombre_tienda';
```

### 6. Cambiar Contraseña del Admin

```sql
UPDATE admins 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
-- La contraseña será: admin123
```

Para generar un nuevo hash, usa PHP:
```php
echo password_hash('tu_nueva_contraseña', PASSWORD_DEFAULT);
```

## Notas Importantes

- Asegúrate de que la carpeta `uploads/productos/` tenga permisos de escritura
- El tamaño máximo de imagen es 5MB
- Formatos permitidos: jpg, jpeg, png, gif, webp

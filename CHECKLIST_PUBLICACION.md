# 🚀 CHECKLIST PARA PUBLICAR - Zeda Sleepwear

## ✅ LO QUE ESTÁ LISTO

| Elemento | Estado | Observaciones |
|----------|--------|---------------|
| Frontend (HTML/CSS/JS) | ✅ Listo | Diseño responsivo completo |
| Carrusel de imágenes | ✅ Listo | Funciona con las fotos subidas |
| Carrito de compras | ✅ Listo | Guarda en localStorage |
| Checkout por WhatsApp | ✅ Listo | Número: +51 918 542 342 |
| Panel de Administración | ✅ Listo | CRUD completo de productos |
| Subida de imágenes | ✅ Listo | Hasta 5MB, múltiples formatos |
| Base de datos | ✅ Lista | Script SQL incluido |
| Redes sociales | ✅ Listas | TikTok e Instagram enlazados |

---

## ⚠️ LO QUE DEBES CAMBIAR ANTES DE PUBLICAR

### 1. **config.php** - URGENTE
```php
// CAMBIAR ESTO:
define('SITE_URL', 'http://localhost/paginaventas');

// POR TU DOMINIO REAL:
define('SITE_URL', 'https://tudominio.com');
```

### 2. **Credenciales de Base de Datos** - URGENTE
```php
// En hosting compartido normalmente es:
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario_bd');     // NO usar 'root'
define('DB_PASS', 'tu_contraseña_bd');  // PONER contraseña real
define('DB_NAME', 'nombre_bd_real');    // El que te asigne el hosting
```

### 3. **Contraseña del Admin** - URGENTE
La contraseña por defecto es pública (`admin123`). Cámbiala:

**Opción A:** Desde phpMyAdmin en tu hosting
```sql
UPDATE admins 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
-- Esto pone 'admin123' - genera uno nuevo con password_hash()
```

**Opción B:** Desde el panel admin (recomendado)

### 4. **Eliminar Archivos de Desarrollo**
```
❌ Eliminar: ver_fotos.php
❌ Eliminar: fotos/ (después de subir imágenes a uploads/)
❌ Eliminar: notas.txt
❌ Eliminar: index.html (ya no se usa, usas index.php)
```

### 5. **Permisos de Carpetas** - En tu hosting
```bash
chmod 755 uploads/
chmod 755 uploads/productos/
chmod 644 config.php
```

---

## 📁 ARCHIVOS PARA SUBIR AL HOSTING

```
paginaventas/
├── .htaccess              ← CREAR ESTE ARCHIVO (ver abajo)
├── config.php             ← EDITAR con datos reales
├── index.php              ← SUBIR
├── styles.css             ← SUBIR
├── script.js              ← SUBIR (si se usa)
├── database.sql           ← SUBIR (para importar en phpMyAdmin)
├── README.md              ← SUBIR (opcional)
│
├── admin/
│   ├── login.php          ← SUBIR
│   ├── dashboard.php      ← SUBIR
│   └── logout.php         ← SUBIR
│
└── uploads/
    └── productos/         ← CARPETA VACÍA (chmod 755)
```

---

## 🔐 ARCHIVO .htaccess RECOMENDADO

Crea un archivo `.htaccess` en la raíz:

```apache
# Proteger config.php
<Files "config.php">
    Order Allow,Deny
    Deny from all
</Files>

# Forzar HTTPS (si tienes SSL)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Prevenir listado de directorios
Options -Indexes

# Error pages personalizadas (opcional)
ErrorDocument 404 /404.php
ErrorDocument 403 /403.php
```

---

## 📋 PASOS PARA PUBLICAR

### Paso 1: Hosting
1. Contrata hosting con PHP 7.4+ y MySQL
2. Accede al cPanel o panel de control

### Paso 2: Base de Datos
1. Crea nueva base de datos en phpMyAdmin
2. Importa `database.sql`
3. Anota: nombre BD, usuario, contraseña

### Paso 3: Archivos
1. Sube todos los archivos por FTP/cPanel
2. Edita `config.php` con los datos reales
3. Asigna permisos 755 a `uploads/`

### Paso 4: Imágenes
1. Las imágenes de `fotos/` súbelas a `uploads/productos/`
2. O usa el panel admin para subir productos

### Paso 5: Seguridad
1. Cambia contraseña del admin
2. Elimina archivos de desarrollo
3. Verifica que `config.php` no sea accesible

### Paso 6: Pruebas
1. ✅ Tienda carga correctamente
2. ✅ Carrito funciona
3. ✅ WhatsApp envía mensaje
4. ✅ Admin login funciona
5. ✅ Subir productos funciona
6. ✅ Imágenes se muestran

---

## 🔒 RECOMENDACIONES DE SEGURIDAD

| Acción | Prioridad |
|--------|-----------|
| Cambiar contraseña admin | 🔴 URGENTE |
| Usar HTTPS/SSL | 🔴 URGENTE |
| Proteger config.php | 🔴 URGENTE |
| Backup automático | 🟡 RECOMENDADO |
| Actualizar PHP | 🟡 RECOMENDADO |

---

## 🎯 ¿ESTÁ LISTO PARA PRODUCIÓN?

**Respuesta corta:** SÍ, pero...

**Respuesta honesta:** El código funcional está listo, PERO necesitas:

1. ✅ Cambiar credenciales de BD en `config.php`
2. ✅ Cambiar contraseña del admin
3. ✅ Configurar el dominio real en `SITE_URL`
4. ✅ Obtener certificado SSL (HTTPS)
5. ✅ Eliminar archivos de desarrollo

**Tiempo estimado:** 30-60 minutos

---

## 📞 SOPORTE POST-IMPLEMENTACIÓN

Si algo falla al subir:

1. Revisa los errores en PHP error log
2. Verifica permisos de carpetas
3. Confirma credenciales de BD
4. Prueba acceso a `tudominio.com/admin/login.php`

---

## 🎉 UNA VEZ PUBLICADO

No olvides:
- [ ] Probar todo el flujo de compra
- [ ] Verificar que WhatsApp reciba los pedidos
- [ ] Subir al menos 5 productos reales
- [ ] Configurar email de contacto real
- [ ] Actualizar redes sociales con el nuevo link

**¡Éxito con Zeda Sleepwear!** 🌸✨
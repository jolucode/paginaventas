<?php
require_once '../config.php';
requireLogin();

$conn = getDBConnection();
$mensaje = '';
$tipoMensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    // Agregar producto
    if ($accion === 'agregar') {
        $nombre = escape($conn, $_POST['nombre']);
        $descripcion = escape($conn, $_POST['descripcion']);
        $categoria_id = intval($_POST['categoria_id']);
        $precio = floatval($_POST['precio']);
        $precio_anterior = !empty($_POST['precio_anterior']) ? floatval($_POST['precio_anterior']) : null;
        $badge = escape($conn, $_POST['badge']);
        $stock = intval($_POST['stock']);
        
        // Subir imagen
        $imagen = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $resultado = uploadImage($_FILES['imagen']);
            if ($resultado['success']) {
                $imagen = $resultado['filename'];
            } else {
                $mensaje = $resultado['error'];
                $tipoMensaje = 'error';
            }
        }
        
        if (empty($mensaje)) {
            $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, categoria_id, precio, precio_anterior, imagen, badge, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiidssi", $nombre, $descripcion, $categoria_id, $precio, $precio_anterior, $imagen, $badge, $stock);
            
            if ($stmt->execute()) {
                $mensaje = 'Producto agregado exitosamente';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al agregar el producto';
                $tipoMensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Editar producto
    if ($accion === 'editar') {
        $id = intval($_POST['id']);
        $nombre = escape($conn, $_POST['nombre']);
        $descripcion = escape($conn, $_POST['descripcion']);
        $categoria_id = intval($_POST['categoria_id']);
        $precio = floatval($_POST['precio']);
        $precio_anterior = !empty($_POST['precio_anterior']) ? floatval($_POST['precio_anterior']) : null;
        $badge = escape($conn, $_POST['badge']);
        $stock = intval($_POST['stock']);
        
        // Subir nueva imagen si existe
        $imagen = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            // Eliminar imagen anterior
            $result = $conn->query("SELECT imagen FROM productos WHERE id = $id");
            $producto = $result->fetch_assoc();
            if ($producto['imagen']) {
                deleteImage($producto['imagen']);
            }
            
            $resultado = uploadImage($_FILES['imagen']);
            if ($resultado['success']) {
                $imagen = "imagen = '" . $resultado['filename'] . "',";
            }
        }
        
        $sql = "UPDATE productos SET nombre='$nombre', descripcion='$descripcion', categoria_id=$categoria_id, precio=$precio, precio_anterior=" . ($precio_anterior ? $precio_anterior : 'NULL') . ", badge='$badge', stock=$stock " . ($imagen ? ", $imagen" : "") . " WHERE id=$id";
        
        if ($conn->query($sql)) {
            $mensaje = 'Producto actualizado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al actualizar el producto';
            $tipoMensaje = 'error';
        }
    }
    
    // Eliminar producto
    if ($accion === 'eliminar') {
        $id = intval($_POST['id']);
        
        // Obtener y eliminar imagen
        $result = $conn->query("SELECT imagen FROM productos WHERE id = $id");
        $producto = $result->fetch_assoc();
        if ($producto['imagen']) {
            deleteImage($producto['imagen']);
        }
        
        if ($conn->query("DELETE FROM productos WHERE id = $id")) {
            $mensaje = 'Producto eliminado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al eliminar el producto';
            $tipoMensaje = 'error';
        }
    }
    
    // Toggle activo
    if ($accion === 'toggle_activo') {
        $id = intval($_POST['id']);
        $conn->query("UPDATE productos SET activo = NOT activo WHERE id = $id");
        $mensaje = 'Estado actualizado';
        $tipoMensaje = 'success';
    }
}

// Obtener productos
$productos = $conn->query("
    SELECT p.*, c.nombre as categoria_nombre 
    FROM productos p 
    LEFT JOIN categorias c ON p.categoria_id = c.id 
    ORDER BY p.created_at DESC
");

// Obtener categorías
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nombre");

// Estadísticas
$totalProductos = $conn->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$totalActivos = $conn->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1")->fetch_assoc()['total'];
$valorInventario = $conn->query("SELECT SUM(precio * stock) as total FROM productos")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Pijamas Comfort</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../styles.css">
    <style>
        :root {
            --primary: #6c5ce7;
            --primary-dark: #5b4cdb;
            --success: #00b894;
            --warning: #fdcb6e;
            --danger: #d63031;
            --dark: #2d3436;
            --light: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar-header i {
            font-size: 1.8rem;
        }
        
        .sidebar-header span {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu a i {
            width: 20px;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.1);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            color: var(--dark);
            font-size: 1.8rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .user-info i {
            color: var(--primary);
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.primary { background: rgba(108, 92, 231, 0.1); color: var(--primary); }
        .stat-icon.success { background: rgba(0, 184, 148, 0.1); color: var(--success); }
        .stat-icon.warning { background: rgba(253, 203, 110, 0.1); color: var(--warning); }
        
        .stat-info h3 {
            font-size: 1.8rem;
            color: var(--dark);
        }
        
        .stat-info p {
            color: #636e72;
            font-size: 0.9rem;
        }
        
        /* Products Table */
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid #dfe6e9;
        }
        
        .table-header h2 {
            font-size: 1.3rem;
            color: var(--dark);
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 25px;
            text-align: left;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
        tr {
            border-bottom: 1px solid #dfe6e9;
        }
        
        tr:last-child {
            border-bottom: none;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .product-cell {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .product-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.5);
        }
        
        .product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-oferta { background: #ffeaa7; color: #d63031; }
        .badge-nuevo { background: #74b9ff; color: white; }
        .badge-premium { background: #a29bfe; color: white; }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-activo { background: #55efc4; color: #00b894; }
        .status-inactivo { background: #fab1a0; color: #d63031; }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-action {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .btn-edit { background: #74b9ff; color: white; }
        .btn-edit:hover { background: #0984e3; }
        
        .btn-delete { background: #fab1a0; color: white; }
        .btn-delete:hover { background: #d63031; }
        
        .btn-toggle { background: #55efc4; color: white; }
        .btn-toggle:hover { background: #00b894; }
        
        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalSlide 0.3s ease;
        }
        
        @keyframes modalSlide {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid #dfe6e9;
        }
        
        .modal-header h2 {
            font-size: 1.3rem;
            color: var(--dark);
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #636e72;
        }
        
        .modal-body {
            padding: 25px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #dfe6e9;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .image-preview {
            margin-top: 10px;
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px dashed #dfe6e9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b2bec3;
        }
        
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #dfe6e9;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .btn-secondary {
            background: #dfe6e9;
            color: var(--dark);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #b2bec3;
        }
        
        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            background: var(--primary-dark);
        }
        
        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 0.85rem;
            }
            
            th, td {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-moon"></i>
                <span>Pijamas Comfort</span>
            </div>
            
            <nav class="sidebar-menu">
                <a href="#" class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="../index.php" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Ver Tienda</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </div>
            </div>
            
            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipoMensaje; ?>">
                    <i class="fas fa-<?php echo $tipoMensaje === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($mensaje); ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalProductos; ?></h3>
                        <p>Total Productos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalActivos; ?></h3>
                        <p>Productos Activos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formatPrice($valorInventario); ?></h3>
                        <p>Valor Inventario</p>
                    </div>
                </div>
            </div>
            
            <!-- Products Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2><i class="fas fa-tshirt"></i> Productos</h2>
                    <button class="btn-primary" onclick="openModal()">
                        <i class="fas fa-plus"></i>
                        Agregar Producto
                    </button>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Badge</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($producto = $productos->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <div class="product-thumb">
                                        <?php if ($producto['imagen']): ?>
                                            <img src="<?php echo UPLOAD_URL . $producto['imagen']; ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                        <?php else: ?>
                                            <i class="fas fa-tshirt"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span><?php echo htmlspecialchars($producto['nombre']); ?></span>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría'); ?></td>
                            <td>
                                <?php echo formatPrice($producto['precio']); ?>
                                <?php if ($producto['precio_anterior']): ?>
                                    <small style="text-decoration: line-through; color: #b2bec3; margin-left: 5px;"><?php echo formatPrice($producto['precio_anterior']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $producto['stock']; ?></td>
                            <td>
                                <?php if ($producto['badge']): ?>
                                    <span class="badge badge-<?php echo strtolower($producto['badge']); ?>"><?php echo htmlspecialchars($producto['badge']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $producto['activo'] ? 'activo' : 'inactivo'; ?>">
                                    <?php echo $producto['activo'] ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn-action btn-toggle" onclick="toggleActivo(<?php echo $producto['id']; ?>)" title="Cambiar estado">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    <button class="btn-action btn-edit" onclick="editProducto(<?php echo htmlspecialchars(json_encode($producto)); ?>)" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-delete" onclick="deleteProducto(<?php echo $producto['id']; ?>)" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <!-- Modal Agregar/Editar Producto -->
    <div class="modal-overlay" id="productoModal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fas fa-plus"></i> Agregar Producto</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            
            <form method="POST" enctype="multipart/form-data" id="productoForm">
                <div class="modal-body">
                    <input type="hidden" name="accion" id="formAccion" value="agregar">
                    <input type="hidden" name="id" id="productoId">
                    
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto *</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Ej: Pijama Clásica Algodón">
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" placeholder="Descripción del producto..."></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="categoria_id">Categoría *</label>
                            <select id="categoria_id" name="categoria_id" required>
                                <option value="">Seleccionar categoría</option>
                                <?php 
                                $categorias->data_seek(0);
                                while ($cat = $categorias->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="badge">Badge (Etiqueta)</label>
                            <select id="badge" name="badge">
                                <option value="">Ninguno</option>
                                <option value="Oferta">Oferta</option>
                                <option value="Nuevo">Nuevo</option>
                                <option value="Premium">Premium</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="precio">Precio *</label>
                            <input type="number" id="precio" name="precio" step="0.01" required placeholder="0.00">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio_anterior">Precio Anterior</label>
                            <input type="number" id="precio_anterior" name="precio_anterior" step="0.01" placeholder="0.00">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="stock">Stock *</label>
                            <input type="number" id="stock" name="stock" required placeholder="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="imagen">Imagen del Producto</label>
                            <input type="file" id="imagen" name="imagen" accept="image/*">
                            <div class="image-preview" id="imagePreview">
                                <i class="fas fa-image"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i>
                        Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Form eliminar -->
    <form method="POST" id="deleteForm" style="display: none;">
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id" id="deleteId">
    </form>
    
    <!-- Form toggle activo -->
    <form method="POST" id="toggleForm" style="display: none;">
        <input type="hidden" name="accion" value="toggle_activo">
        <input type="hidden" name="id" id="toggleId">
    </form>
    
    <script>
        // Modal functions
        function openModal() {
            document.getElementById('productoModal').classList.add('active');
            document.getElementById('productoForm').reset();
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> Agregar Producto';
            document.getElementById('formAccion').value = 'agregar';
            document.getElementById('productoId').value = '';
            document.getElementById('imagePreview').innerHTML = '<i class="fas fa-image"></i>';
        }
        
        function closeModal() {
            document.getElementById('productoModal').classList.remove('active');
        }
        
        function editProducto(producto) {
            document.getElementById('productoModal').classList.add('active');
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Producto';
            document.getElementById('formAccion').value = 'editar';
            document.getElementById('productoId').value = producto.id;
            document.getElementById('nombre').value = producto.nombre;
            document.getElementById('descripcion').value = producto.descripcion || '';
            document.getElementById('categoria_id').value = producto.categoria_id || '';
            document.getElementById('precio').value = producto.precio;
            document.getElementById('precio_anterior').value = producto.precio_anterior || '';
            document.getElementById('badge').value = producto.badge || '';
            document.getElementById('stock').value = producto.stock;
            
            if (producto.imagen) {
                document.getElementById('imagePreview').innerHTML = '<img src="<?php echo UPLOAD_URL; ?>' + producto.imagen + '" alt="Imagen actual">';
            }
        }
        
        function deleteProducto(id) {
            if (confirm('¿Está seguro de que desea eliminar este producto?')) {
                document.getElementById('deleteId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
        
        function toggleActivo(id) {
            document.getElementById('toggleId').value = id;
            document.getElementById('toggleForm').submit();
        }
        
        // Image preview
        document.getElementById('imagen').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').innerHTML = '<img src="' + e.target.result + '" alt="Vista previa">';
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Close modal on overlay click
        document.getElementById('productoModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>

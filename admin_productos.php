<?php
require_once 'conexion.php';
require_once 'opciones_visualizacion.php';

// Verificar si se envió un formulario de eliminación de foto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_foto'])) {
    $id = $_POST['id'];
    
    try {
        $conexion = new Conexion();
        $db = $conexion->getConexion();
        
        // Obtener la foto actual para eliminarla del servidor
        $sql_foto = "SELECT foto FROM articulos WHERE id = ?";
        $stmt_foto = $db->prepare($sql_foto);
        $stmt_foto->bind_param("i", $id);
        $stmt_foto->execute();
        $result_foto = $stmt_foto->get_result();
        
        if ($result_foto && $row = $result_foto->fetch_assoc()) {
            $foto_actual = $row['foto'];
            
            // Eliminar la foto del servidor si existe
            if (!empty($foto_actual) && file_exists('images/productos/' . $foto_actual)) {
                unlink('images/productos/' . $foto_actual);
            }
            
            // Actualizar la base de datos para eliminar la referencia
            $sql_update = "UPDATE articulos SET foto = NULL WHERE id = ?";
            $stmt_update = $db->prepare($sql_update);
            $stmt_update->bind_param("i", $id);
            
            if ($stmt_update->execute()) {
                $mensaje = "Foto eliminada correctamente";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error al eliminar la foto: " . $stmt_update->error;
                $tipo_mensaje = "danger";
            }
        }
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipo_mensaje = "danger";
    }
}

// Verificar si se envió un formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_producto'])) {
    $id = $_POST['id'];
    $descripcion = $_POST['descripcion'];
    $codigo = $_POST['codigo'];
    $precio1 = $_POST['precio1'];
    $stock = $_POST['stock'];
    $nivel_aparicion = $_POST['nivel_aparicion'];
    $rubro = $_POST['rubro'];
    $subrubro = $_POST['subrubro'];
    $tipo_moneda = $_POST['tipo_moneda'];
    
    try {
        $conexion = new Conexion();
        $db = $conexion->getConexion();
        
        // Procesar nueva foto si se subió
        $foto_path = null;
        if (isset($_FILES['nueva_foto']) && $_FILES['nueva_foto']['error'] === UPLOAD_ERR_OK) {
            $archivo = $_FILES['nueva_foto'];
            
            // Validar tipo de archivo
            $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!in_array($archivo['type'], $tipos_permitidos)) {
                throw new Exception("Tipo de archivo no permitido. Solo se permiten JPG, PNG y GIF.");
            }
            
            // Validar tamaño (2MB máximo)
            if ($archivo['size'] > 2 * 1024 * 1024) {
                throw new Exception("El archivo es demasiado grande. Máximo 2MB permitido.");
            }
            
            // Crear directorio de fotos si no existe
            $directorio_fotos = 'images/productos/';
            if (!is_dir($directorio_fotos)) {
                mkdir($directorio_fotos, 0755, true);
            }
            
            // Generar nombre único para el archivo
            $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
            $nombre_archivo = 'producto_' . $id . '_' . time() . '.' . $extension;
            $ruta_completa = $directorio_fotos . $nombre_archivo;
            
            // Mover archivo subido
            if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
                // Obtener foto anterior para eliminarla
                $sql_foto_anterior = "SELECT foto FROM articulos WHERE id = ?";
                $stmt_foto_anterior = $db->prepare($sql_foto_anterior);
                $stmt_foto_anterior->bind_param("i", $id);
                $stmt_foto_anterior->execute();
                $result_foto_anterior = $stmt_foto_anterior->get_result();
                
                if ($result_foto_anterior && $row = $result_foto_anterior->fetch_assoc()) {
                    $foto_anterior = $row['foto'];
                    // Eliminar foto anterior si existe
                    if (!empty($foto_anterior) && file_exists($directorio_fotos . $foto_anterior)) {
                        unlink($directorio_fotos . $foto_anterior);
                    }
                }
                
                // Guardar solo el nombre del archivo en la base de datos
                $foto_path = $nombre_archivo;
            } else {
                throw new Exception("Error al subir el archivo.");
            }
        }
        
        // Construir consulta SQL
        if ($foto_path) {
            $sql = "UPDATE articulos SET 
                    descripcion = ?, 
                    codigo = ?, 
                    precio1 = ?, 
                    stock = ?, 
                    nivel_aparicion = ?, 
                    rubro = ?, 
                    subrubro = ?, 
                    tipo_moneda = ?, 
                    foto = ? 
                    WHERE id = ?";
            
            $stmt = $db->prepare($sql);
            $stmt->bind_param("ssdssssssi", $descripcion, $codigo, $precio1, $stock, $nivel_aparicion, $rubro, $subrubro, $tipo_moneda, $foto_path, $id);
        } else {
            $sql = "UPDATE articulos SET 
                    descripcion = ?, 
                    codigo = ?, 
                    precio1 = ?, 
                    stock = ?, 
                    nivel_aparicion = ?, 
                    rubro = ?, 
                    subrubro = ?, 
                    tipo_moneda = ? 
                    WHERE id = ?";
            
            $stmt = $db->prepare($sql);
            $stmt->bind_param("ssdsssssi", $descripcion, $codigo, $precio1, $stock, $nivel_aparicion, $rubro, $subrubro, $tipo_moneda, $id);
        }
        
        if ($stmt->execute()) {
            $mensaje = "Producto actualizado correctamente" . ($foto_path ? " con nueva foto" : "");
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar el producto: " . $stmt->error;
            $tipo_mensaje = "danger";
        }
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipo_mensaje = "danger";
    }
}

// Obtener parámetros de búsqueda y filtros
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
$rubro_filtro = isset($_GET['rubro']) ? $_GET['rubro'] : '';
$nivel_filtro = isset($_GET['nivel']) ? $_GET['nivel'] : '';
$stock_filtro = isset($_GET['stock']) ? $_GET['stock'] : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'nivel_aparicion';
$direccion = isset($_GET['direccion']) ? $_GET['direccion'] : 'ASC';
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$por_pagina = 20;
$offset = ($pagina - 1) * $por_pagina;

// Construir la consulta SQL
$where_conditions = [];
$params = [];
$tipos = "";

if (!empty($busqueda)) {
    $where_conditions[] = "(descripcion LIKE ? OR codigo LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
    $tipos .= "ss";
}

if (!empty($rubro_filtro)) {
    $where_conditions[] = "rubro = ?";
    $params[] = $rubro_filtro;
    $tipos .= "s";
}

if (!empty($nivel_filtro)) {
    $where_conditions[] = "nivel_aparicion = ?";
    $params[] = $nivel_filtro;
    $tipos .= "i";
}

if (!empty($stock_filtro)) {
    if ($stock_filtro === 'disponible') {
        $where_conditions[] = "stock > 0";
    } elseif ($stock_filtro === 'agotado') {
        $where_conditions[] = "stock = 0";
    }
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Obtener total de productos para paginación
try {
    $conexion = new Conexion();
    $db = $conexion->getConexion();
    
    $sql_count = "SELECT COUNT(*) as total FROM articulos $where_clause";
    if (!empty($params)) {
        $stmt_count = $db->prepare($sql_count);
        if (!$stmt_count) {
            throw new Exception("Error preparando consulta de conteo: " . $db->error);
        }
        $stmt_count->bind_param($tipos, ...$params);
        if (!$stmt_count->execute()) {
            throw new Exception("Error ejecutando consulta de conteo: " . $stmt_count->error);
        }
        $result_count = $stmt_count->get_result();
    } else {
        $result_count = $db->query($sql_count);
        if (!$result_count) {
            throw new Exception("Error en consulta de conteo: " . $db->error);
        }
    }
    $total_productos = $result_count->fetch_assoc()['total'];
    $total_paginas = ceil($total_productos / $por_pagina);
    
    // Obtener productos con ordenamiento personalizado
    if ($orden === 'nivel_aparicion') {
        // Ordenamiento personalizado: nivel 1, 2, 3, 0, luego alfabético
        $sql = "SELECT id, descripcion, codigo, precio1, stock, nivel_aparicion, rubro, subrubro, tipo_moneda, foto FROM articulos $where_clause 
                ORDER BY 
                    CASE nivel_aparicion 
                        WHEN 1 THEN 1 
                        WHEN 2 THEN 2 
                        WHEN 3 THEN 3 
                        WHEN 0 THEN 4 
                        ELSE 5 
                    END ASC,
                    descripcion ASC 
                LIMIT $por_pagina OFFSET $offset";
        
        // Para el ordenamiento personalizado, usar prepared statements si hay filtros
        if (!empty($params)) {
            $stmt = $db->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error preparando consulta: " . $db->error);
            }
            $stmt->bind_param($tipos, ...$params);
            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando consulta: " . $stmt->error);
            }
            $resultado = $stmt->get_result();
        } else {
            $resultado = $db->query($sql);
            if (!$resultado) {
                throw new Exception("Error en consulta: " . $db->error);
            }
        }
    } else {
        // Ordenamiento normal con prepared statements
        $sql = "SELECT id, descripcion, codigo, precio1, stock, nivel_aparicion, rubro, subrubro, tipo_moneda, foto FROM articulos $where_clause ORDER BY $orden $direccion LIMIT $por_pagina OFFSET $offset";
        
        if (!empty($params)) {
            $stmt = $db->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error preparando consulta: " . $db->error);
            }
            $stmt->bind_param($tipos, ...$params);
            if (!$stmt->execute()) {
                throw new Exception("Error ejecutando consulta: " . $stmt->error);
            }
            $resultado = $stmt->get_result();
        } else {
            $resultado = $db->query($sql);
            if (!$resultado) {
                throw new Exception("Error en consulta: " . $db->error);
            }
        }
    }
    
    // Obtener rubros únicos para el filtro
    $sql_rubros = "SELECT DISTINCT rubro FROM articulos ORDER BY rubro";
    $resultado_rubros = $db->query($sql_rubros);
    if (!$resultado_rubros) {
        throw new Exception("Error obteniendo rubros: " . $db->error);
    }
    $rubros = [];
    while ($rubro = $resultado_rubros->fetch_assoc()) {
        $rubros[] = $rubro['rubro'];
    }
    
} catch (Exception $e) {
    $error = "Error de conexión: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
        .form-control-sm {
            font-size: 0.875rem;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .badge-nivel {
            font-size: 0.75rem;
        }
        .producto-activo {
            background-color: #d4edda !important;
        }
        .producto-inactivo {
            background-color: #f8d7da !important;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="admin.php">
                <i class="bi bi-gear"></i> Panel de Administración
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">
                    <i class="bi bi-house"></i> Inicio
                </a>
                <a class="nav-link" href="admin_pedidos.php">
                    <i class="bi bi-cart"></i> Pedidos
                </a>
                <a class="nav-link active" href="admin_productos.php">
                    <i class="bi bi-box-seam"></i> Productos
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1><i class="bi bi-box-seam"></i> Gestión de Productos</h1>
                    <div>
                        <a href="admin.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Volver al Panel
                        </a>
                    </div>
                </div>

                <?php if (isset($mensaje)): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Filtros y Búsqueda -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtros y Búsqueda</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label for="busqueda" class="form-label">Búsqueda</label>
                                <input type="text" class="form-control" id="busqueda" name="busqueda" 
                                       value="<?php echo htmlspecialchars($busqueda); ?>" 
                                       placeholder="Descripción o código">
                            </div>
                            <div class="col-md-2">
                                <label for="rubro" class="form-label">Rubro</label>
                                <select class="form-select" id="rubro" name="rubro">
                                    <option value="">Todos</option>
                                    <?php foreach ($rubros as $rubro): ?>
                                    <option value="<?php echo htmlspecialchars($rubro); ?>" 
                                            <?php echo $rubro_filtro === $rubro ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($rubro); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="nivel" class="form-label">Nivel</label>
                                <select class="form-select" id="nivel" name="nivel">
                                    <option value="">Todos</option>
                                    <option value="0" <?php echo $nivel_filtro === '0' ? 'selected' : ''; ?>>General (0)</option>
                                    <option value="1" <?php echo $nivel_filtro === '1' ? 'selected' : ''; ?>>Ofertas (1)</option>
                                    <option value="2" <?php echo $nivel_filtro === '2' ? 'selected' : ''; ?>>Destacados (2)</option>
                                    <option value="3" <?php echo $nivel_filtro === '3' ? 'selected' : ''; ?>>Más Productos (3)</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="stock" class="form-label">Stock</label>
                                <select class="form-select" id="stock" name="stock">
                                    <option value="">Todos</option>
                                    <option value="disponible" <?php echo $stock_filtro === 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                                    <option value="agotado" <?php echo $stock_filtro === 'agotado' ? 'selected' : ''; ?>>Agotado</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="orden" class="form-label">Ordenar</label>
                                <select class="form-select" id="orden" name="orden">
                                    <option value="nivel_aparicion" <?php echo $orden === 'nivel_aparicion' ? 'selected' : ''; ?>>Nivel (1,2,3,0)</option>
                                    <option value="id" <?php echo $orden === 'id' ? 'selected' : ''; ?>>ID</option>
                                    <option value="descripcion" <?php echo $orden === 'descripcion' ? 'selected' : ''; ?>>Descripción</option>
                                    <option value="precio1" <?php echo $orden === 'precio1' ? 'selected' : ''; ?>>Precio</option>
                                    <option value="stock" <?php echo $orden === 'stock' ? 'selected' : ''; ?>>Stock</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label for="direccion" class="form-label">Dir.</label>
                                <select class="form-select" id="direccion" name="direccion">
                                    <option value="ASC" <?php echo $direccion === 'ASC' ? 'selected' : ''; ?>>↑</option>
                                    <option value="DESC" <?php echo $direccion === 'DESC' ? 'selected' : ''; ?>>↓</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Filtrar
                                </button>
                                <a href="admin_productos.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Limpiar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h6 class="card-title">Total Productos</h6>
                                <h3><?php echo number_format($total_productos); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6 class="card-title">Con Stock</h6>
                                <h3><?php 
                                    $sql_stock = "SELECT COUNT(*) as total FROM articulos WHERE stock > 0";
                                    $result_stock = $db->query($sql_stock);
                                    echo number_format($result_stock->fetch_assoc()['total']);
                                ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h6 class="card-title">Ofertas Especiales</h6>
                                <h3><?php 
                                    $sql_ofertas = "SELECT COUNT(*) as total FROM articulos WHERE nivel_aparicion = 1";
                                    $result_ofertas = $db->query($sql_ofertas);
                                    echo number_format($result_ofertas->fetch_assoc()['total']);
                                ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6 class="card-title">Productos Destacados</h6>
                                <h3><?php 
                                    $sql_destacados = "SELECT COUNT(*) as total FROM articulos WHERE nivel_aparicion = 2";
                                    $result_destacados = $db->query($sql_destacados);
                                    echo number_format($result_destacados->fetch_assoc()['total']);
                                ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Productos -->
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="bi bi-list"></i> Lista de Productos 
                                <span class="badge bg-secondary"><?php echo number_format($total_productos); ?> productos</span>
                            </h5>
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Ordenado por: Nivel (1→2→3→0) → Alfabético
                            </small>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        <th>ID</th>
                                        <th>Foto</th>
                                        <th>Descripción</th>
                                        <th>Código</th>
                                        <th>Precio</th>
                                        <th>Stock</th>
                                        <th>Nivel</th>
                                        <th>Rubro</th>
                                        <th>Subrubro</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (isset($resultado) && $resultado && $resultado->num_rows > 0): ?>
                    <!-- Debug temporal -->
                    <?php if (isset($_GET['debug'])): ?>
                    <div class="alert alert-info">
                        <strong>Debug:</strong> Orden: <?php echo $orden; ?>, Dirección: <?php echo $direccion; ?>
                    </div>
                    <?php endif; ?>
                                        <?php while ($producto = $resultado->fetch_assoc()): ?>
                                        <tr class="<?php echo $producto['stock'] > 0 ? 'producto-activo' : 'producto-inactivo'; ?>">
                                            <td><strong><?php echo $producto['id']; ?></strong></td>
                                            <td>
                                                <?php if (!empty($producto['foto'])): ?>
                                                    <img src="images/productos/<?php echo htmlspecialchars($producto['foto']); ?>" 
                                                         alt="Foto del producto" 
                                                         class="img-thumbnail" 
                                                         style="width: 50px; height: 50px; object-fit: cover;"
                                                         data-bs-toggle="tooltip" 
                                                         title="<?php echo htmlspecialchars($producto['descripcion']); ?>">
                                                <?php else: ?>
                                                    <div class="bg-light text-muted rounded d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($producto['descripcion']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($producto['tipo_moneda']); ?></small>
                                            </td>
                                            <td><code><?php echo htmlspecialchars($producto['codigo']); ?></code></td>
                                            <td>
                                                <span class="fw-bold text-primary">
                                                    $<?php echo number_format($producto['precio1'], 2, ',', '.'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($producto['stock'] > 0): ?>
                                                    <span class="badge bg-success"><?php echo $producto['stock']; ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Agotado</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $nivel_clases = [
                                                    0 => 'bg-secondary',
                                                    1 => 'bg-danger',
                                                    2 => 'bg-warning',
                                                    3 => 'bg-info'
                                                ];
                                                $nivel_textos = [
                                                    0 => 'General',
                                                    1 => 'Ofertas',
                                                    2 => 'Destacados',
                                                    3 => 'Más Prod.'
                                                ];
                                                ?>
                                                <span class="badge <?php echo $nivel_clases[$producto['nivel_aparicion']]; ?> badge-nivel">
                                                    <?php echo $nivel_textos[$producto['nivel_aparicion']]; ?>
                                                </span>
                                            </td>
                                            <td><small><?php echo htmlspecialchars($producto['rubro']); ?></small></td>
                                            <td><small><?php echo htmlspecialchars($producto['subrubro']); ?></small></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button type="button" class="btn btn-outline-primary" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditar<?php echo $producto['id']; ?>">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <a href="#" class="btn btn-outline-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal de Edición -->
                                        <div class="modal fade" id="modalEditar<?php echo $producto['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <i class="bi bi-pencil"></i> Editar Producto #<?php echo $producto['id']; ?>
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" enctype="multipart/form-data">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="descripcion_<?php echo $producto['id']; ?>" class="form-label">Descripción</label>
                                                                        <input type="text" class="form-control" id="descripcion_<?php echo $producto['id']; ?>" 
                                                                               name="descripcion" value="<?php echo htmlspecialchars($producto['descripcion']); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="codigo_<?php echo $producto['id']; ?>" class="form-label">Código</label>
                                                                        <input type="text" class="form-control" id="codigo_<?php echo $producto['id']; ?>" 
                                                                               name="codigo" value="<?php echo htmlspecialchars($producto['codigo']); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label for="precio1_<?php echo $producto['id']; ?>" class="form-label">Precio</label>
                                                                        <input type="number" step="0.01" class="form-control" id="precio1_<?php echo $producto['id']; ?>" 
                                                                               name="precio1" value="<?php echo $producto['precio1']; ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label for="stock_<?php echo $producto['id']; ?>" class="form-label">Stock</label>
                                                                        <input type="number" class="form-control" id="stock_<?php echo $producto['id']; ?>" 
                                                                               name="stock" value="<?php echo $producto['stock']; ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label for="nivel_aparicion_<?php echo $producto['id']; ?>" class="form-label">Nivel de Aparición</label>
                                                                        <select class="form-select" id="nivel_aparicion_<?php echo $producto['id']; ?>" name="nivel_aparicion">
                                                                            <option value="0" <?php echo $producto['nivel_aparicion'] == 0 ? 'selected' : ''; ?>>General (0)</option>
                                                                            <option value="1" <?php echo $producto['nivel_aparicion'] == 1 ? 'selected' : ''; ?>>Ofertas Especiales (1)</option>
                                                                            <option value="2" <?php echo $producto['nivel_aparicion'] == 2 ? 'selected' : ''; ?>>Productos Destacados (2)</option>
                                                                            <option value="3" <?php echo $producto['nivel_aparicion'] == 3 ? 'selected' : ''; ?>>Más Productos (3)</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label for="rubro_<?php echo $producto['id']; ?>" class="form-label">Rubro</label>
                                                                        <input type="text" class="form-control" id="rubro_<?php echo $producto['id']; ?>" 
                                                                               name="rubro" value="<?php echo htmlspecialchars($producto['rubro']); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label for="subrubro_<?php echo $producto['id']; ?>" class="form-label">Subrubro</label>
                                                                        <input type="text" class="form-control" id="subrubro_<?php echo $producto['id']; ?>" 
                                                                               name="subrubro" value="<?php echo htmlspecialchars($producto['subrubro']); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label for="tipo_moneda_<?php echo $producto['id']; ?>" class="form-label">Tipo de Moneda</label>
                                                                        <select class="form-select" id="tipo_moneda_<?php echo $producto['id']; ?>" name="tipo_moneda">
                                                                            <option value="USD" <?php echo $producto['tipo_moneda'] == 'USD' ? 'selected' : ''; ?>>USD</option>
                                                                            <option value="ARS" <?php echo $producto['tipo_moneda'] == 'ARS' ? 'selected' : ''; ?>>ARS</option>
                                                                            <option value="EUR" <?php echo $producto['tipo_moneda'] == 'EUR' ? 'selected' : ''; ?>>EUR</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Sección de Gestión de Fotos -->
                                                            <div class="row mt-4">
                                                                <div class="col-12">
                                                                    <h6 class="border-bottom pb-2">
                                                                        <i class="bi bi-images"></i> Gestión de Fotos
                                                                    </h6>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Foto Actual</label>
                                                                        <div class="text-center p-3 border rounded bg-light">
                                                                            <?php if (!empty($producto['foto'])): ?>
                                                                                <img src="images/productos/<?php echo htmlspecialchars($producto['foto']); ?>" 
                                                                                     alt="Foto del producto" 
                                                                                     class="img-fluid rounded" 
                                                                                     style="max-height: 150px; max-width: 100%;">
                                                                                <div class="mt-2">
                                                                                    <button type="button" class="btn btn-sm btn-danger" 
                                                                                            onclick="eliminarFoto(<?php echo $producto['id']; ?>)">
                                                                                        <i class="bi bi-trash"></i> Eliminar Foto
                                                                                    </button>
                                                                                </div>
                                                                            <?php else: ?>
                                                                                <div class="text-muted">
                                                                                    <i class="bi bi-image fs-1"></i>
                                                                                    <p class="mb-0">Sin foto</p>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="nueva_foto_<?php echo $producto['id']; ?>" class="form-label">Nueva Foto</label>
                                                                        <input type="file" class="form-control" 
                                                                               id="nueva_foto_<?php echo $producto['id']; ?>" 
                                                                               name="nueva_foto" 
                                                                               accept="image/*">
                                                                        <div class="form-text">
                                                                            Formatos: JPG, PNG, GIF. Máximo 2MB.
                                                                        </div>
                                                                        <div class="mt-2">
                                                                            <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                                                    onclick="previsualizarFoto(<?php echo $producto['id']; ?>)">
                                                                                <i class="bi bi-eye"></i> Previsualizar
                                                                            </button>
                                                                        </div>
                                                                        <div id="preview_<?php echo $producto['id']; ?>" class="mt-2 text-center" style="display: none;">
                                                                            <img id="img_preview_<?php echo $producto['id']; ?>" 
                                                                                 class="img-fluid rounded" 
                                                                                 style="max-height: 100px; max-width: 100%;">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" name="actualizar_producto" class="btn btn-primary">
                                                                <i class="bi bi-check"></i> Guardar Cambios
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    <?php elseif (isset($error)): ?>
                                        <tr>
                                            <td colspan="10" class="text-center text-danger py-4">
                                                <div>
                                                    <i class="bi bi-exclamation-triangle fs-1 d-block mb-3"></i>
                                                    <strong>Error en la consulta:</strong><br>
                                                    <small><?php echo htmlspecialchars($error); ?></small>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php elseif (isset($resultado) && $resultado && $resultado->num_rows === 0): ?>
                                        <tr>
                                                                                    <td colspan="10" class="text-center text-muted py-4">
                                            <div>
                                                <i class="bi bi-search fs-1 d-block mb-3"></i>
                                                <p class="mb-0">No se encontraron productos con los filtros aplicados</p>
                                                <small>Intenta ajustar los criterios de búsqueda</small>
                                            </div>
                                        </td>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                                                                    <td colspan="10" class="text-center text-muted py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox"></i>
                                                <p class="mb-0">No se encontraron productos</p>
                                            </div>
                                        </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Paginación -->
                <?php if ($total_paginas > 1): ?>
                <nav aria-label="Paginación de productos" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagina > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina - 1])); ?>">
                                <i class="bi bi-chevron-left"></i> Anterior
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $pagina - 2); $i <= min($total_paginas, $pagina + 2); $i++): ?>
                        <li class="page-item <?php echo $i == $pagina ? 'active' : ''; ?>">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $i])); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagina < $total_paginas): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina + 1])); ?>">
                                Siguiente <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Funcionalidades para gestión de fotos
        function previsualizarFoto(productoId) {
            const input = document.getElementById('nueva_foto_' + productoId);
            const preview = document.getElementById('preview_' + productoId);
            const imgPreview = document.getElementById('img_preview_' + productoId);
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Validar tamaño (2MB máximo)
                if (file.size > 2 * 1024 * 1024) {
                    alert('La imagen es demasiado grande. Máximo 2MB permitido.');
                    input.value = '';
                    return;
                }
                
                // Validar tipo de archivo
                if (!file.type.startsWith('image/')) {
                    alert('Por favor selecciona un archivo de imagen válido.');
                    input.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
        
        function eliminarFoto(productoId) {
            if (confirm('¿Estás seguro de que quieres eliminar la foto de este producto?')) {
                // Crear un formulario temporal para eliminar la foto
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'id';
                inputId.value = productoId;
                
                const inputAccion = document.createElement('input');
                inputAccion.type = 'hidden';
                inputAccion.name = 'eliminar_foto';
                inputAccion.value = '1';
                
                form.appendChild(inputId);
                form.appendChild(inputAccion);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Inicializar tooltips de Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html> 
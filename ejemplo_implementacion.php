<?php
// Incluir las funciones de opciones de visualización
require_once 'opciones_visualizacion.php';

// Ejemplo de implementación en una página de productos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo de Implementación - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container py-4">
        <h1>Ejemplo de Implementación de Opciones de Visualización</h1>
        
        <!-- Ejemplo de producto con opciones condicionales -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <img src="images/productos/ejemplo.jpg" class="card-img-top" alt="Producto">
                    <div class="card-body">
                        <h5 class="card-title">Producto de Ejemplo</h5>
                        
                        <!-- Mostrar descripción solo si está habilitado -->
                        <?php if (mostrarDescripcionProductos()): ?>
                            <p class="card-text">Descripción del producto que se muestra condicionalmente.</p>
                        <?php endif; ?>
                        
                        <!-- Mostrar código solo si está habilitado -->
                        <?php if (mostrarCodigoProductos()): ?>
                            <p class="text-muted"><small>Código: PROD-001</small></p>
                        <?php endif; ?>
                        
                        <!-- Mostrar stock solo si está habilitado -->
                        <?php if (mostrarStockProductos()): ?>
                            <p class="text-info"><i class="bi bi-box-seam"></i> Stock: 15 unidades</p>
                        <?php endif; ?>
                        
                        <!-- Mostrar precios solo si está habilitado -->
                        <?php if (mostrarPrecios()): ?>
                            <p class="card-text">
                                <strong class="text-primary">$1,250.00 ARS</strong>
                            </p>
                        <?php endif; ?>
                        
                        <!-- Mostrar botón de carrito solo si está habilitado -->
                        <?php if (mostrarCarritoProductos()): ?>
                            <button class="btn btn-success w-100 mb-2">
                                <i class="bi bi-cart-plus"></i> Agregar al Carrito
                            </button>
                        <?php endif; ?>
                        
                        <!-- Mostrar fecha solo si está habilitado -->
                        <?php if (mostrarFechaProductos()): ?>
                            <p class="text-muted"><small>Agregado: 15/01/2024</small></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ejemplo de navegación condicional -->
        <div class="row mt-4">
            <div class="col-12">
                <h3>Navegación Condicional</h3>
                
                <!-- Mostrar barra de búsqueda solo si está habilitado -->
                <?php if (mostrarBusqueda()): ?>
                    <div class="mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Buscar productos...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Mostrar menú de categorías solo si está habilitado -->
                <?php if (mostrarMenuCategorias()): ?>
                    <div class="mb-3">
                        <h5>Categorías</h5>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary">Hardware</button>
                            <button type="button" class="btn btn-outline-primary">Software</button>
                            <button type="button" class="btn btn-outline-primary">Accesorios</button>
                        </div>
                    </div>
                <?php endif; ?>
                

            </div>
        </div>
        
        <!-- Ejemplo de carrito condicional -->
        <div class="row mt-4">
            <div class="col-12">
                <h3>Carrito Condicional</h3>
                
                <!-- Mostrar carrito en header solo si está habilitado -->
                <?php if (mostrarCarritoHeader()): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-cart"></i> 
                        Carrito: 
                        <?php if (mostrarContadorCarrito()): ?>
                            <span class="badge bg-primary">3 items</span>
                        <?php endif; ?>
                        <a href="carrito.php" class="btn btn-sm btn-outline-primary ms-2">Ver Carrito</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Ejemplo de información de contacto condicional -->
        <div class="row mt-4">
            <div class="col-12">
                <h3>Información de Contacto Condicional</h3>
                
                <?php if (mostrarContactoHeader()): ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Información de Contacto</h5>
                            
                            <?php if (mostrarHorarios()): ?>
                                <p><i class="bi bi-clock"></i> Horarios: Lunes a Viernes 9:00 - 18:00</p>
                            <?php endif; ?>
                            
                            <?php if (mostrarRedesSociales()): ?>
                                <div class="mt-2">
                                    <a href="#" class="btn btn-outline-primary btn-sm me-2">
                                        <i class="bi bi-facebook"></i> Facebook
                                    </a>
                                    <a href="#" class="btn btn-outline-info btn-sm me-2">
                                        <i class="bi bi-instagram"></i> Instagram
                                    </a>
                                    <a href="#" class="btn btn-outline-dark btn-sm">
                                        <i class="bi bi-twitter"></i> Twitter
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Ejemplo de secciones condicionales -->
        <div class="row mt-4">
            <div class="col-12">
                <h3>Secciones Condicionales</h3>
                
                <!-- Mostrar ofertas especiales solo si está habilitado -->
                <?php if (mostrarOfertasEspeciales()): ?>
                    <div class="alert alert-warning">
                        <h4><i class="bi bi-star-fill"></i> Ofertas Especiales</h4>
                        <p>¡Descuentos increíbles en productos seleccionados!</p>
                    </div>
                <?php endif; ?>
                
                <!-- Mostrar productos destacados solo si está habilitado -->
                <?php if (mostrarProductosDestacados()): ?>
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="bi bi-star"></i> Productos Destacados</h4>
                        </div>
                        <div class="card-body">
                            <p>Aquí se mostrarían los productos destacados.</p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Mostrar más productos solo si está habilitado -->
                <?php if (mostrarMasProductos()): ?>
                    <div class="card mt-3">
                        <div class="card-header">
                            <h4><i class="bi bi-grid"></i> Más Productos</h4>
                        </div>
                        <div class="card-body">
                            <p>Aquí se mostrarían más productos.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Ejemplo de uso de funciones helper -->
        <div class="row mt-4">
            <div class="col-12">
                <h3>Uso de Funciones Helper</h3>
                
                <!-- Función mostrarSi() -->
                <?php mostrarSi(mostrarPrecios(), '<p class="text-success">Los precios están visibles</p>'); ?>
                
                <!-- Función claseSi() -->
                <div class="<?php echo claseSi(mostrarCarritoProductos(), 'alert alert-success', 'alert alert-secondary'); ?>">
                    <?php echo claseSi(mostrarCarritoProductos(), 'Carrito habilitado', 'Carrito deshabilitado'); ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
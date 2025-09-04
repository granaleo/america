<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentación - Sistema de Precios por Nivel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-5">
            <i class="bi bi-book"></i>
            Documentación - Sistema de Precios por Nivel
        </h1>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><i class="bi bi-currency-dollar"></i> Control de Precios por Nivel</h3>
                    </div>
                    <div class="card-body">
                        <h4>🎯 ¿Cómo Funciona?</h4>
                        <p>El sistema permite controlar independientemente la visualización de precios según el nivel de aparición de los productos:</p>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nivel</th>
                                        <th>Tipo de Producto</th>
                                        <th>Opción de Control</th>
                                        <th>Ubicación en Configuración</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-danger">1</span></td>
                                        <td>Ofertas Especiales</td>
                                        <td><code>mostrar_precios_ofertas</code></td>
                                        <td>Precios por Nivel</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-warning">2</span></td>
                                        <td>Productos Destacados</td>
                                        <td><code>mostrar_precios_destacados</code></td>
                                        <td>Precios por Nivel</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-info">3</span></td>
                                        <td>Más Productos</td>
                                        <td><code>mostrar_precios_mas_productos</code></td>
                                        <td>Precios por Nivel</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-secondary">0</span></td>
                                        <td>Productos Generales</td>
                                        <td><code>mostrar_precios</code></td>
                                        <td>Productos (opción general)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h4 class="mt-4">🔧 Configuración</h4>
                        <div class="alert alert-info">
                            <h5><i class="bi bi-gear"></i> Panel de Administración</h5>
                            <p><strong>Ruta:</strong> <code>configuracion.php</code> → Pestaña "Mostrar"</p>
                        </div>

                        <h5>Sección "Precios por Nivel":</h5>
                        <ul>
                            <li>✅ Mostrar precios en ofertas especiales (Nivel 1)</li>
                            <li>✅ Mostrar precios en productos destacados (Nivel 2)</li>
                            <li>✅ Mostrar precios en más productos (Nivel 3)</li>
                        </ul>

                        <h5>Sección "Productos":</h5>
                        <ul>
                            <li>✅ Mostrar precios en productos (Nivel 0 - opción general)</li>
                            <li>✅ Mostrar ofertas especiales</li>
                            <li>✅ Mostrar productos destacados</li>
                            <li>✅ Mostrar sección "Más productos"</li>
                            <li>✅ Mostrar stock disponible en productos</li>
                            <li>✅ Mostrar categorías de productos</li>
                        </ul>

                        <h4 class="mt-4">💻 Implementación Técnica</h4>
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Funciones Helper:</h5>
                                <pre><code>mostrarPreciosPorNivel($nivel)</code></pre>
                                <p>Esta función determina automáticamente qué opción usar según el nivel:</p>
                                <ul>
                                    <li><strong>Nivel 1:</strong> → <code>mostrarPreciosOfertas()</code></li>
                                    <li><strong>Nivel 2:</strong> → <code>mostrarPreciosDestacados()</code></li>
                                    <li><strong>Nivel 3:</strong> → <code>mostrarPreciosMasProductos()</code></li>
                                    <li><strong>Nivel 0:</strong> → <code>mostrarPrecios()</code> (opción general)</li>
                                </ul>
                                
                                <h5 class="mt-3">Lógica de Carrito:</h5>
                                <pre><code>mostrarCarritoPorNivel($nivel)</code></pre>
                                <p>Esta función determina si mostrar el carrito basándose en:</p>
                                <ul>
                                    <li>✅ Se muestran precios para ese nivel</li>
                                    <li>✅ La opción general de carrito está habilitada</li>
                                </ul>
                                <div class="alert alert-info">
                                    <strong>Regla:</strong> Si no se muestran precios, tampoco se muestra el carrito
                                </div>
                            </div>
                        </div>

                        <h4 class="mt-4">📱 Páginas Afectadas</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="bi bi-house"></i> index.php</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="mb-0">
                                            <li>Ofertas Especiales → Nivel 1</li>
                                            <li>Productos Destacados → Nivel 2</li>
                                            <li>Más Productos → Nivel 3</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="bi bi-box-seam"></i> productos.php</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="mb-0">
                                            <li>Lista de Productos → Según nivel_aparicion</li>
                                            <li>obtener_productos.php → Función helper</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h4 class="mt-4">🛒 Lógica de Carrito</h4>
                        <div class="alert alert-warning">
                            <h6><i class="bi bi-exclamation-triangle"></i> Regla Importante</h6>
                            <p class="mb-0"><strong>Si no se muestran precios, tampoco se muestra el carrito.</strong> Esto evita confusión y mejora la experiencia del usuario.</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="bi bi-check-circle"></i> Carrito Visible</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-0">Cuando se muestran precios, el carrito aparece normalmente con todas sus funcionalidades.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-secondary">
                                    <div class="card-header bg-secondary text-white">
                                        <h6 class="mb-0"><i class="bi bi-eye-slash"></i> Carrito Oculto</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-0">Cuando no se muestran precios, solo aparece el botón "Ver Detalles" sin opción de carrito.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h4 class="mt-4">🚀 Ventajas del Sistema</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert alert-success">
                                    <h6><i class="bi bi-check-circle"></i> Control Granular</h6>
                                    <p class="mb-0">Cada nivel puede mostrar/ocultar precios independientemente</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-gear"></i> Flexibilidad</h6>
                                    <p class="mb-0">Configuración centralizada desde el panel de administración</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-warning">
                                    <h6><i class="bi bi-code"></i> Implementación Automática</h6>
                                    <p class="mb-0">Función helper que determina automáticamente la opción correcta</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-primary">
                                    <h6><i class="bi bi-shield-check"></i> Compatibilidad</h6>
                                    <p class="mb-0">Mantiene compatibilidad con el sistema existente</p>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="configuracion.php" class="btn btn-primary">
                                <i class="bi bi-gear"></i> Ir a Configuración
                            </a>
                            <a href="verificar_opciones.php" class="btn btn-outline-info">
                                <i class="bi bi-bug"></i> Verificar Opciones
                            </a>
                            <a href="index.php" class="btn btn-outline-success">
                                <i class="bi bi-house"></i> Ver Sitio Web
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
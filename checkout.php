<?php
session_start();
require_once 'funciones_clientes.php';

// Verificar si hay productos en el carrito
if (empty($_SESSION['carrito'])) {
    header('Location: ' . construirUrlAbsoluta('carrito.php'));
    exit;
}

// Verificar si el cliente está logueado
if (!ClienteManager::clienteLogueado()) {
    header('Location: ' . construirUrlAbsoluta('login.php?redirect=checkout.php'));
    exit;
}

// Obtener datos del cliente
$cliente = ClienteManager::obtenerClienteLogueado();
if (!$cliente) {
    header('Location: ' . construirUrlAbsoluta('login.php?redirect=checkout.php'));
    exit;
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

    // Obtener teléfono de contacto desde la base de datos
    $telefono_contacto = '+54 11 1234-5678'; // Valor por defecto
    try {
        require_once 'conexion.php';
        $conexion = new Conexion();
        $mysqli = $conexion->getConexion();
        
        $sql = "SELECT valor FROM configuracion WHERE clave = 'telefono_contacto'";
        $resultado = $mysqli->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $telefono_contacto = $row['valor'];
        }
        $conexion->cerrarConexion();
    } catch (Exception $e) {
        // Si hay error, usar valor por defecto
        $telefono_contacto = '+54 11 1234-5678';
    }

// Limpiar el número de teléfono para WhatsApp (solo números)
$telefono_whatsapp = preg_replace('/[^0-9]/', '', $telefono_contacto);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - América Computación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .payment-method {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            user-select: none;
        }
        .payment-method:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .payment-method.selected {
            border-color: #0d6efd;
            background-color: #f8f9fa;
            box-shadow: 0 0 0 2px rgba(13,110,253,0.25);
        }
        .payment-method.selected::after {
            content: '✓';
            position: absolute;
            top: 10px;
            right: 10px;
            color: #0d6efd;
            font-weight: bold;
            font-size: 1.2em;
        }
        .payment-icon {
            font-size: 24px;
            margin-right: 10px;
        }
        .order-summary {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        /* Nuevos estilos para los detalles de pago */
        [id$="-details"] {
            display: none;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }
        .payment-method.selected [id$="-details"] {
            display: block;
        }
        /* Estilos para métodos de pago deshabilitados */
        .payment-method.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background-color: #f8f9fa;
        }
        .payment-method.disabled:hover {
            border-color: #dee2e6;
            background-color: #f8f9fa;
        }
        .payment-method.disabled .payment-icon {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">Finalizar Compra</h1>
        
        <div class="row">
            <div class="col-md-8">
                <form id="checkout-form" method="POST" action="procesar_pago.php">
                    <!-- Campo oculto para el método de pago -->
                    <input type="hidden" name="metodo_pago" id="metodo_pago" value="efectivo">
                    
                    <!-- Campos ocultos para productos y cantidades -->
                    <?php foreach ($_SESSION['carrito'] as $item): ?>
                        <input type="hidden" name="productos[]" value="<?php echo htmlspecialchars($item['codigo']); ?>">
                        <input type="hidden" name="cantidades[]" value="<?php echo $item['cantidad']; ?>">
                    <?php endforeach; ?>
                    
                    <!-- Información de Contacto -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Información de Contacto</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>¡Bienvenido <?php echo htmlspecialchars($cliente['nombre']); ?>!</strong> 
                                Hemos completado automáticamente tus datos de contacto. Puedes modificarlos si es necesario.
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre completo</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Correo electrónico</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dirección de Envío -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Dirección de Envío</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="direccion" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ciudad" class="form-label">Ciudad</label>
                                    <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($cliente['ciudad'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="provincia" class="form-label">Provincia</label>
                                    <input type="text" class="form-control" id="provincia" name="provincia" value="<?php echo htmlspecialchars($cliente['provincia'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="codigo_postal" class="form-label">Código Postal</label>
                                    <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" value="<?php echo htmlspecialchars($cliente['codigo_postal'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Método de Pago -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Método de Pago</h5>
                        </div>
                        <div class="card-body">
                            <!-- Pago en Efectivo con Retiro en Local -->
                            <div class="payment-method" data-method="efectivo">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-cash payment-icon"></i>
                                    <div>
                                        <h6 class="mb-0">Pago en Efectivo</h6>
                                        <small class="text-muted">Retiro en el local</small>
                                    </div>
                                </div>
                                <div class="mt-3" id="efectivo-details">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Podrás retirar tu pedido en nuestro local (Al finalizar, comunicate por whatsapp).
                                    </div>
                                    <div class="alert alert-warning">
                                        <i class="bi bi-geo-alt"></i> <strong>Dirección del local:</strong><br>
                                        Av. Juan Domingo Perón 2854, Valentìn Alsina<br>
                                        Horario de atención: Lunes a Viernes de 9:00 a 13:00 y de 16:00 a 20:00
                                    </div>
                                </div>
                            </div>

                            <!-- Tarjeta de Crédito/Débito -->
                            <div class="payment-method disabled" data-method="card">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-credit-card payment-icon"></i>
                                    <div>
                                        <h6 class="mb-0">Tarjeta de Crédito/Débito</h6>
                                        <small class="text-muted">Visa, Mastercard, American Express</small>
                                        <div class="mt-2">
                                            <span class="badge bg-secondary">No disponible</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3" id="card-details">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label for="card_number" class="form-label">Número de Tarjeta</label>
                                            <input type="text" class="form-control" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" disabled>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="card_expiry" class="form-label">Fecha de Expiración</label>
                                            <input type="text" class="form-control" id="card_expiry" name="card_expiry" placeholder="MM/AA" disabled>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="card_cvv" class="form-label">CVV</label>
                                            <input type="text" class="form-control" id="card_cvv" name="card_cvv" placeholder="123" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mercado Pago -->
                            <div class="payment-method disabled" data-method="mercadopago">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-wallet2 payment-icon"></i>
                                    <div>
                                        <h6 class="mb-0">Mercado Pago</h6>
                                        <small class="text-muted">Pago con cuenta de Mercado Pago</small>
                                        <div class="mt-2">
                                            <span class="badge bg-secondary">No disponible</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3" id="mercadopago-details">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Serás redirigido a Mercado Pago para completar tu pago de forma segura.
                                    </div>
                                    <div id="wallet_container"></div>
                                </div>
                            </div>

                            <!-- PayPal -->
                            <div class="payment-method disabled" data-method="paypal">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-paypal payment-icon"></i>
                                    <div>
                                        <h6 class="mb-0">PayPal</h6>
                                        <small class="text-muted">Pago seguro con PayPal</small>
                                        <div class="mt-2">
                                            <span class="badge bg-secondary">No disponible</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3" id="paypal-details">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Serás redirigido a PayPal para completar tu pago de forma segura.
                                    </div>
                                </div>
                            </div>

                            <!-- Transferencia Bancaria -->
                            <div class="payment-method disabled" data-method="transfer">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-bank payment-icon"></i>
                                    <div>
                                        <h6 class="mb-0">Transferencia Bancaria</h6>
                                        <small class="text-muted">Pago por transferencia bancaria</small>
                                        <div class="mt-2">
                                            <span class="badge bg-secondary">No disponible</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3" id="transfer-details">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Recibirás los datos bancarios por correo electrónico.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Resumen del Pedido -->
            <div class="col-md-4">
                <div class="order-summary">
                    <h4 class="mb-4">Resumen del Pedido</h4>
                    
                    <?php foreach ($_SESSION['carrito'] as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo htmlspecialchars($item['descripcion']); ?> x <?php echo $item['cantidad']; ?></span>
                            <span>$<?php echo number_format($item['precio'] * $item['cantidad'], 2, ',', '.'); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Subtotal:</strong>
                        <span>$<?php echo number_format($total, 2, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Envío:</strong>
                        <span>Consultar con el vendedor</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total:</strong>
                        <strong>$<?php echo number_format($total, 2, ',', '.'); ?></strong>
                    </div>

                    <button type="submit" form="checkout-form" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-lock"></i> Confirmar
                    </button>
                    <div class="text-center text-muted">
                        <small>Método de pago seleccionado: <span id="metodo-pago-seleccionado">Efectivo</span></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación -->
    <div class="modal fade" id="confirmacionModal" tabindex="-1" aria-labelledby="confirmacionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmacionModalLabel">Confirmar Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Por favor, confirma los detalles de tu pedido antes de continuar.
                    </div>
                    
                    <h6>Resumen del Pedido:</h6>
                    <div class="mb-3">
                        <?php foreach ($_SESSION['carrito'] as $item): ?>
                            <div class="d-flex justify-content-between mb-1">
                                <small><?php echo htmlspecialchars($item['descripcion']); ?> x <?php echo $item['cantidad']; ?></small>
                                <small>$<?php echo number_format($item['precio'] * $item['cantidad'], 2, ',', '.'); ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Total:</strong>
                        <strong>$<?php echo number_format($total, 2, ',', '.'); ?></strong>
                    </div>
                    
                    <div class="mt-3">
                        <strong>Método de Pago:</strong>
                        <p id="modal-metodo-pago" class="mb-0"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="confirmarPago">
                        <i class="bi bi-check-circle"></i> Confirmar y Seguir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SDK MercadoPago.js -->
    <script src="https://sdk.mercadopago.com/js/v2"></script>
    <script>
        // Función para mostrar notificaciones de email
        function mostrarNotificacionEmail(mensaje, tipo) {
            // Crear el elemento de notificación
            const notificacion = document.createElement('div');
            notificacion.className = `notificacion-email notificacion-${tipo}`;
            
            // Agregar barra de progreso para errores
            const barraProgreso = tipo === 'error' ? '<div class="barra-progreso"></div>' : '';
            
            notificacion.innerHTML = `
                <div class="notificacion-contenido">
                    <i class="bi ${tipo === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'}"></i>
                    <span>${mensaje}</span>
                    <button class="btn-cerrar-notificacion" onclick="cerrarNotificacion(this)">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                ${barraProgreso}
            `;
            
            // Agregar al body
            document.body.appendChild(notificacion);
            
            // Mostrar con animación
            setTimeout(() => {
                notificacion.classList.add('mostrar');
            }, 100);
            
            // Ocultar automáticamente después de más tiempo según el tipo
            const tiempoAutoOcultar = tipo === 'success' ? 6000 : 10000; // 6s para éxito, 10s para error
            
            // Animar barra de progreso para errores
            if (tipo === 'error') {
                const barra = notificacion.querySelector('.barra-progreso');
                if (barra) {
                    barra.style.transition = `width ${tiempoAutoOcultar}ms linear`;
                    setTimeout(() => {
                        barra.style.width = '0%';
                    }, 100);
                }
            }
            
            setTimeout(() => {
                if (notificacion.parentNode) {
                    notificacion.classList.remove('mostrar');
                    setTimeout(() => {
                        if (notificacion.parentNode) {
                            notificacion.parentNode.removeChild(notificacion);
                        }
                    }, 300);
                }
            }, tiempoAutoOcultar);
        }

        // Función para cerrar notificación manualmente
        function cerrarNotificacion(boton) {
            const notificacion = boton.closest('.notificacion-email');
            if (notificacion) {
                notificacion.classList.remove('mostrar');
                setTimeout(() => {
                    if (notificacion.parentNode) {
                        notificacion.parentNode.removeChild(notificacion);
                    }
                }, 300);
            }
        }

        // Función simple para manejar la selección de método de pago
        function seleccionarMetodoPago(elemento) {
            // Verificar si el método está deshabilitado
            if (elemento.classList.contains('disabled')) {
                return; // No permitir selección de métodos deshabilitados
            }

            // Remover selección de todos los métodos
            document.querySelectorAll('.payment-method').forEach(m => {
                m.classList.remove('selected');
                const details = m.querySelector('[id$="-details"]');
                if (details) details.style.display = 'none';
            });

            // Seleccionar el método clickeado
            elemento.classList.add('selected');
            const details = elemento.querySelector('[id$="-details"]');
            if (details) details.style.display = 'block';

            // Actualizar el campo oculto y el texto
            const metodo = elemento.getAttribute('data-method');
            document.getElementById('metodo_pago').value = metodo;
            
            // Actualizar el texto del método seleccionado
            const titulo = elemento.querySelector('h6').textContent;
            document.getElementById('metodo-pago-seleccionado').textContent = titulo;
        }

        // Agregar event listeners cuando el documento esté listo
        document.addEventListener('DOMContentLoaded', function() {
            // Agregar click solo a los métodos de pago habilitados
            document.querySelectorAll('.payment-method:not(.disabled)').forEach(method => {
                method.addEventListener('click', function() {
                    seleccionarMetodoPago(this);
                });
            });

            // Seleccionar el método de efectivo por defecto
            const efectivoMethod = document.querySelector('[data-method="efectivo"]');
            if (efectivoMethod) {
                seleccionarMetodoPago(efectivoMethod);
            }

            // Manejar el envío del formulario
            const form = document.getElementById('checkout-form');
            const confirmacionModal = new bootstrap.Modal(document.getElementById('confirmacionModal'));

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Actualizar el método de pago en el modal
                document.getElementById('modal-metodo-pago').textContent = 
                    document.getElementById('metodo-pago-seleccionado').textContent;
                
                // Mostrar el modal
                confirmacionModal.show();
            });

            // Manejar la confirmación del pago
            document.getElementById('confirmarPago').addEventListener('click', function() {
                // Obtener los datos del formulario
                const formData = new FormData(form);
                const nombre = formData.get('nombre');
                const email = formData.get('email');
                const telefono = formData.get('telefono');
                const direccion = formData.get('direccion');
                const ciudad = formData.get('ciudad');
                const provincia = formData.get('provincia');
                const codigoPostal = formData.get('codigo_postal');
                const metodoPago = formData.get('metodo_pago');
                
                // Obtener los productos del carrito
                const productos = [];
                <?php foreach ($_SESSION['carrito'] as $item): ?>
                productos.push({
                    codigo: '<?php echo addslashes($item['codigo']); ?>',
                    descripcion: '<?php echo addslashes($item['descripcion']); ?>',
                    precio: <?php echo $item['precio']; ?>,
                    cantidad: <?php echo $item['cantidad']; ?>
                });
                <?php endforeach; ?>
                
                // Enviar email de confirmación
                fetch('enviar_email_confirmacion_simple.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        nombre: nombre,
                        email: email,
                        telefono: telefono,
                        direccion: direccion,
                        ciudad: ciudad,
                        provincia: provincia,
                        codigoPostal: codigoPostal,
                        metodoPago: metodoPago,
                        productos: productos,
                        total: <?php echo $total; ?>
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Email enviado exitosamente');
                        // Mostrar cartelito de confirmación
                        mostrarNotificacionEmail('¡Email enviado exitosamente! Continuando en 2 segundos...', 'success');
                        // Continuar con el submit del formulario después de 5 segundos
                        setTimeout(() => {
                            form.submit();
                        }, 5000); // Esperar 5 segundos para que se vea la notificación
                    } else {
                        console.error('Error al enviar email:', data.message);
                        mostrarNotificacionEmail('Error al enviar email: ' + data.message + ' (Continuando en 8 segundos...)', 'error');
                        // Para errores, esperar más tiempo y permitir al usuario leer el mensaje
                        setTimeout(() => {
                            form.submit();
                        }, 8000); // Esperar 8 segundos para errores
                    }
                })
                .catch(error => {
                    console.error('Error al enviar email:', error);
                    mostrarNotificacionEmail('Error al enviar email: ' + error.message + ' (Continuando en 8 segundos...)', 'error');
                    // Para errores de conexión, esperar más tiempo
                    setTimeout(() => {
                        form.submit();
                    }, 8000); // Esperar 8 segundos para errores
                });
            });
        });
    </script>

    <!-- Botón flotante de WhatsApp -->
    <div class="whatsapp-float">
        <a href="https://wa.me/<?php echo $telefono_whatsapp; ?>?text=Hola! Quisiera consultar sobre mi pedido." 
           target="_blank" 
           class="whatsapp-button"
           title="Contactar por WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>

    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .whatsapp-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background-color: #25d366;
            color: white;
            border-radius: 50%;
            text-decoration: none;
            font-size: 30px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }
        
        .whatsapp-button:hover {
            background-color: #128c7e;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }
        
        /* Responsive para móviles */
        @media (max-width: 768px) {
            .whatsapp-float {
                bottom: 20px;
                right: 20px;
            }
            
            .whatsapp-button {
                width: 50px;
                height: 50px;
                font-size: 25px;
            }
        }

        /* Estilos para las notificaciones de email */
        .notificacion-email {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 16px 20px;
            min-width: 300px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            border-left: 4px solid;
        }

        .notificacion-email.mostrar {
            transform: translateX(0);
        }

        .notificacion-email.notificacion-success {
            border-left-color: #28a745;
        }

        .notificacion-email.notificacion-error {
            border-left-color: #dc3545;
        }

        .notificacion-contenido {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .notificacion-contenido i {
            font-size: 20px;
        }

        .notificacion-contenido i.bi-check-circle {
            color: #28a745;
        }

        .notificacion-contenido i.bi-exclamation-triangle {
            color: #dc3545;
        }

        .notificacion-contenido span {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            flex: 1;
        }

        .btn-cerrar-notificacion {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: all 0.2s ease;
            font-size: 16px;
        }

        .btn-cerrar-notificacion:hover {
            background-color: #f0f0f0;
            color: #333;
        }

        .barra-progreso {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background-color: #dc3545;
            width: 100%;
            border-radius: 0 0 8px 8px;
        }

        .notificacion-email {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 16px 20px;
            min-width: 350px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            border-left: 4px solid;
            max-width: 500px;
        }

        /* Responsive para notificaciones */
        @media (max-width: 768px) {
            .notificacion-email {
                top: 10px;
                right: 10px;
                left: 10px;
                min-width: auto;
                transform: translateY(-100px);
            }

            .notificacion-email.mostrar {
                transform: translateY(0);
            }
        }
    </style>
</body>
</html> 
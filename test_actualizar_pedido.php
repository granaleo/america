<?php
// Script de prueba para diagnosticar actualizar_pedido.php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Actualizar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <h2 class="mb-4">Test de Actualizar Pedido</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Simular Actualización</h5>
                    </div>
                    <div class="card-body">
                        <form id="testForm">
                            <div class="mb-3">
                                <label for="pedidoId" class="form-label">ID del Pedido</label>
                                <input type="number" class="form-control" id="pedidoId" value="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" required>
                                    <option value="pendiente">Pendiente</option>
                                    <option value="en_proceso">En Proceso</option>
                                    <option value="completado">Completado</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="entregado" class="form-label">Entregado</label>
                                <select class="form-select" id="entregado" required>
                                    <option value="0">No</option>
                                    <option value="1">Sí</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Probar Actualización</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Resultado de la Prueba</h5>
                    </div>
                    <div class="card-body">
                        <div id="resultado" class="alert alert-info">
                            Haz clic en "Probar Actualización" para ver el resultado
                        </div>
                        
                        <h6>Headers de Respuesta:</h6>
                        <pre id="headers" class="bg-light p-2 small"></pre>
                        
                        <h6>Respuesta del Servidor:</h6>
                        <pre id="response" class="bg-light p-2 small"></pre>
                        
                        <h6>Error (si existe):</h6>
                        <pre id="error" class="bg-light p-2 small"></pre>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Información de Debug</h5>
                    </div>
                    <div class="card-body">
                        <h6>Estado del Pedido en BD (antes y después):</h6>
                        <div id="estadoBD" class="bg-light p-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('testForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const pedidoId = document.getElementById('pedidoId').value;
            const estado = document.getElementById('estado').value;
            const entregado = document.getElementById('entregado').value;
            
            // Mostrar estado actual en BD
            await mostrarEstadoActual(pedidoId);
            
            // Realizar la actualización
            try {
                const response = await fetch('actualizar_pedido.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id: parseInt(pedidoId),
                        estado: estado,
                        entregado: parseInt(entregado)
                    })
                });
                
                // Mostrar headers de respuesta
                const headers = {};
                response.headers.forEach((value, key) => {
                    headers[key] = value;
                });
                document.getElementById('headers').textContent = JSON.stringify(headers, null, 2);
                
                // Mostrar status de respuesta
                document.getElementById('resultado').className = 'alert alert-info';
                document.getElementById('resultado').innerHTML = `
                    <strong>Status:</strong> ${response.status} ${response.statusText}<br>
                    <strong>OK:</strong> ${response.ok}<br>
                    <strong>Content-Type:</strong> ${response.headers.get('content-type')}
                `;
                
                // Intentar parsear la respuesta
                let data;
                try {
                    const responseText = await response.text();
                    document.getElementById('response').textContent = responseText;
                    
                    if (responseText.trim()) {
                        data = JSON.parse(responseText);
                    } else {
                        throw new Error('Respuesta vacía del servidor');
                    }
                } catch (parseError) {
                    document.getElementById('error').textContent = `Error parseando JSON: ${parseError.message}\n\nRespuesta cruda: ${responseText}`;
                    return;
                }
                
                // Procesar resultado
                if (data.success) {
                    document.getElementById('resultado').className = 'alert alert-success';
                    document.getElementById('resultado').innerHTML = `
                        <strong>✅ Éxito!</strong><br>
                        Mensaje: ${data.message}<br>
                        ID: ${data.data?.id}<br>
                        Estado: ${data.data?.estado}<br>
                        Entregado: ${data.data?.entregado ? 'Sí' : 'No'}<br>
                        Timestamp: ${data.data?.timestamp}
                    `;
                    
                    // Mostrar estado actualizado en BD
                    setTimeout(() => mostrarEstadoActual(pedidoId), 500);
                } else {
                    document.getElementById('resultado').className = 'alert alert-danger';
                    document.getElementById('resultado').innerHTML = `
                        <strong>❌ Error!</strong><br>
                        ${data.error || 'Error desconocido'}
                    `;
                }
                
            } catch (error) {
                document.getElementById('resultado').className = 'alert alert-danger';
                document.getElementById('resultado').innerHTML = `
                    <strong>❌ Error de Red!</strong><br>
                    ${error.message}
                `;
                document.getElementById('error').textContent = error.stack;
            }
        });
        
        async function mostrarEstadoActual(pedidoId) {
            try {
                const response = await fetch(`obtener_pedido.php?id=${pedidoId}`);
                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.pedido) {
                        const pedido = data.pedido;
                        document.getElementById('estadoBD').innerHTML = `
                            <strong>Estado Actual:</strong><br>
                            ID: ${pedido.id}<br>
                            Estado: ${pedido.estado}<br>
                            Entregado: ${pedido.entregado ? 'Sí' : 'No'}<br>
                            Fecha: ${pedido.fecha_pedido}
                        `;
                    }
                }
            } catch (error) {
                document.getElementById('estadoBD').innerHTML = `<span class="text-danger">Error obteniendo estado: ${error.message}</span>`;
            }
        }
    </script>
</body>
</html>

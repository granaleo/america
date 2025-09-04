<?php
require_once 'conexion.php';

$conexion = new Conexion();
$db = $conexion->getConexion();

$sql = "SELECT * FROM articulos WHERE nivel_aparicion = 1 ORDER BY id LIMIT 3";
$resultado = $db->query($sql);

if ($resultado->num_rows > 0) {
    while($producto = $resultado->fetch_assoc()) {
        echo '<div class="col-md-4">
                <div class="card product-card">
                    <img src="images/productos/' . $producto['foto'] . '" class="card-img-top product-image" alt="' . $producto['descripcion'] . '">
                    <div class="card-body">
                        <h5 class="card-title">' . $producto['descripcion'] . '</h5>
                        <p class="card-text">Código: ' . $producto['codigo'] . '</p>
                        <p class="precio-normal">Precio normal: $' . number_format($producto['precio2'], 2, ',', '.') . ' ' . $producto['tipo_moneda'] . '</p>
                        <p class="precio-oferta">¡OFERTA! $' . number_format($producto['precio1'], 2, ',', '.') . ' ' . $producto['tipo_moneda'] . '</p>
                        <a href="#" class="btn btn-danger">Ver Detalles</a>
                    </div>
                </div>
            </div>';
    }
} else {
    echo '<div class="col-12"><p class="text-center">No hay productos destacados disponibles</p></div>';
}

$conexion->cerrarConexion();
?> 
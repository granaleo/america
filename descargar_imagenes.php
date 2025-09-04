<?php
// URLs de las imágenes de ejemplo
$imagenes = [
    'pc_gamer.jpg' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=500&h=300&fit=crop',
    'notebook_hp.jpg' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=500&h=300&fit=crop',
    'router_wifi6.jpg' => 'https://images.unsplash.com/photo-1592286927505-1def25115558?w=500&h=300&fit=crop'
];

// Asegurarse de que el directorio existe
if (!file_exists('images/productos')) {
    mkdir('images/productos', 0777, true);
}

// Descargar cada imagen
foreach ($imagenes as $nombre => $url) {
    $ruta_completa = 'images/productos/' . $nombre;
    if (!file_exists($ruta_completa)) {
        $imagen = file_get_contents($url);
        if ($imagen !== false) {
            file_put_contents($ruta_completa, $imagen);
            echo "Imagen descargada: $nombre\n";
        } else {
            echo "Error al descargar: $nombre\n";
        }
    } else {
        echo "La imagen ya existe: $nombre\n";
    }
}

echo "Proceso completado.\n";
?> 
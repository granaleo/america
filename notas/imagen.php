<?php 

$fuente = @imagecreatefromjpeg($ruta); 
$imgAncho = imagesx ($fuente); 
$imgAlto =imagesy($fuente); 
$imagen = imagecreatetruecolor($ancho,$alto); 
$negro = imagecolorallocate($imagen, 254, 144, 5);

ImageCopyResized($imagen,$fuente,0,0,0,0,$ancho,$alto,$imgAncho,$imgAlto); 

Header("Content-type: image/jpeg"); 
imagejpeg($imagen); 
?> 


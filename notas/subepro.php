<?
include('sqlconect.php');
$nombre_archivo = $HTTP_POST_FILES['userfile']['name'];
$tipo_archivo = $HTTP_POST_FILES['userfile']['type'];
$tamano_archivo = $HTTP_POST_FILES['userfile']['size'];
if (!(strpos($tipo_archivo, "jpeg")) && ($tamano_archivo < 10000)) {
	echo "La extensión o el tamaño de los archivos no es correcta. <br><br><table><tr><td><li>Se permiten archivos  .jpg<br><li>se permiten archivos de 10 Kb máximo.</td></tr></table>";
}else{
	if (move_uploaded_file($HTTP_POST_FILES['userfile']['tmp_name'],  'images/'.$nombre_archivo)){
		$sql = "UPDATE profesor SET imagen='$nombre_archivo'      WHERE cod_pr='$codigo'";
		$result = mysql_query($sql);
 	    echo '<script type="text/javascript" language="javascript1.2">';
	    echo 'location.href="buscapro.php?cod_pr='.$codigo.'"';
	    echo '</script>';
	}else{
		echo "Ocurrió algún error al subir el fichero. No pudo guardarse.";
	}
}

?>

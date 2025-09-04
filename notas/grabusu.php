<?php
include('sqlconect.php');

	if (isset($eli)){ 
 		$sql = "DELETE FROM usuarios WHERE iden='$iden'";
		$result = mysql_query($sql);
	}
	else {
	      if ($reg=="s") {
	       	 $sql = "INSERT INTO usuarios (iden, nomb, pasw, tipo, codpro, rutusu, caraca, mailaca) ";
			 $sql .= "VALUES ('$iden', '$nomb', '$pasw', '$tipo', '$codpro', '$rutusu', '$caraca', '$mailaca')";
			 $result = mysql_query($sql);
		  } else {
			 $sql = "UPDATE usuarios SET nomb='$nomb', pasw='$pasw', tipo='$tipo', codpro='$codpro',
			 							 rutusu='$rutusu', caraca='$caraca', mailaca='$mailaca'
		    	      WHERE iden='$iden'";
			 $result = mysql_query($sql);
		 }
	 }
 header ("Location: usuario.php");

?>

<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
include('sqlconect.php');include('fecha.php');

		 $sql = "UPDATE usuarios SET nomb='$nm', rutusu='$ru', mailaca='$em'	WHERE iden='$usu'";
		 $result = mysql_query($sql);
		 header ("Location: centro.php");

?>

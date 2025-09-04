<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
include('sqlconect.php');include('fecha.php');

  $sSQL="Select * From usuarios Where iden='$usu' AND pasw='$actual'";
  $result=mysql_db_query($base,$sSQL);
  $rcur=mysql_fetch_array($result);
  if ($rcur) {
		 $sql = "UPDATE usuarios SET pasw='$nueva'	WHERE iden='$usu'";
		 $result = mysql_query($sql);
		 header ("Location: centro.php");
  
  } else {
	 header ("Location: chgpass.php?err=1");
  }

?>

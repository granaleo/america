<?php
session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 

include('sqlconect.php');include('fecha.php');
$semestre=$semestre-1; 
$sql = "UPDATE intitu SET seme1='$semestre' WHERE unico1='1'";
$result = mysql_query($sql);
header ("Location: salir.php");
?>

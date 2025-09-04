<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
include('sqlconect.php');include('fecha.php');
$cur=$cte.'-'.$cnc.$cle;
$fec=$aa.'-'.$mm.'-'.$dd;	
$cie=cambia_mysql($cierre);
	if (isset($eli)){ 
 	$sql = "DELETE FROM calendario WHERE corr='$corr'";
	$result = mysql_query($sql);
	}
	else {
	if ($reg=="s" && gra)	{
	 $sql = "INSERT INTO calendario (curso, asigna, fecha, fecentre, profe, usuario, tipo, contenido, estado) ";
	 $sql .= "VALUES ('$cur', '$subs', '$fec', '$cie', 'prof', '$usu', '$tipo', '$conte', '$estado')";
	 //echo $sql;
	 $result = mysql_query($sql);
 	}
	elseif (isset($gra)) {
		 $sql = "UPDATE calendario SET contenido='$conte', tipo='$tipo', estado='$estado', fecentre='$cie'
			 		WHERE corr='$corr'";
		 $result = mysql_query($sql);
	 }
	}
 header ("Location: calendario.php?cte=".$cte."&cnc=".$cnc."&cle=".$cle."&coo=".$coo."&mm=".$mm."&aa=".$aa);
?>

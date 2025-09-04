<?php
include('sqlconect.php');include('fecha.php');
$reano=strtoupper($reano);
$detano=strtoupper($detano);
/*echo $profe.'<br>';
echo $crist.'<br>';
$cros=cambia_mysql($cros);
echo $tipano.'<br>';
echo $reano.'<br>';
echo $detano.'<br>';
echo $func.'<br>';*/
$cros=cambia_mysql($cros);

	if ($func==2){ 
 	$sql = "DELETE FROM anotacion WHERE profano='$profe' and aluano='$crist' AND fecano='$cros'";
	$result = mysql_query($sql);
	}
	else {
	if ($reg=="s")
	{
	 $sql = "INSERT INTO anotacion (profano, aluano, fecano, tipano, reano, detano) ";
	 $sql .= "VALUES ('$profe', '$crist', '$cros', '$tipano', '$reano', '$detano')";
	 $result = mysql_query($sql);
 	} else {
	 $sql = "UPDATE anotacion SET tipano='$tipano', reano='$reano', detano='$detano'
								WHERE  profano='$profe' AND aluano='$crist' AND fecano='$cros'";

	 $result = mysql_query($sql);
	 }
	}
 
?>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page

  window.close();

//-->
</script>
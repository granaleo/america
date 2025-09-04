<?php
include('sqlconect.php'); include('fecha.php');$fecnot=cambia_mysql($fecn);
$fecr=date("Y").'-'.date("m").'-'.date("d").' '.date("H").':'.date("i").':'.date("s");
if (!$fechaini) $fechaini=date("d").'/'.date("m").'/'.date("Y");
$fechaini=cambia_mysql($fechaini);
$fechater=cambia_mysql($fechater);

	if (isset($eli)){ 
 		$sql = "DELETE FROM noticias WHERE corr='$corr'";
		$result = mysql_query($sql);
	}
	else {
	      if ($reg=="s") {
	       	 $sql = "INSERT INTO noticias (tit, deta, fecha, fechaini, fechater, pagi, ema, apod, profe) ";
			 $sql .= "VALUES ('$tit', '$deta', '$fecr', '$fechaini', '$fechater', '$apod', '$pagi', '$ema', '$profe')";
			 $result = mysql_query($sql);
			$ssql = "SELECT * FROM noticias WHERE fecha='$fecr' AND tit='$tit'"; 
			$result=mysql_db_query($base,$ssql);
			$row=mysql_fetch_array($result);
			$corr=$row["corr"]; 
		  } else {
			 $sql = "UPDATE noticias SET tit='$tit', deta='$deta', fechaini='$fechaini', fechater='$fechater', 
			 		apod='$apod', profe='$profe', pagi='$pagi', ema='$ema' WHERE corr='$corr'";
			 $result = mysql_query($sql);
		 }
	 }
  if ($vol || $eli) header ("Location: notiedit.php");
  else  header ("Location: busnoti.php?corr=$corr");
?>

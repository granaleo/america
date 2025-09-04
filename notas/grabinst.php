<?php
include('sqlconect.php');include('fecha.php');
$fecrnom1=cambia_mysql($fecrnom1);
$fecdoc1=cambia_mysql($fecdoc1);
$fecsem1=cambia_mysql($fecsem1);
$fecsem2=cambia_mysql($fecsem2);
$fecsem3=cambia_mysql($fecsem3);
 $fecacta=cambia_mysql($fecacta);
 $fecin1=cambia_mysql($fecin1);
 $fecin2=cambia_mysql($fecin2);
 $fecin3=cambia_mysql($fecin3);

 $fecfin1=cambia_mysql($fecfin1);
 $fecfin2=cambia_mysql($fecfin2);
 $fecfin3=cambia_mysql($fecfin3);

	if (isset($gra)){ 
       $ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
	   $rs = mysql_query($ssql,$conn); 
	   $sql = "UPDATE intitu SET fono1='$fono1', celul1='$celul1', mailes1='$mailes1', depen1='$depen1', resnom1='$resnom1',
	                             fecrnom1='$fecrnom1', letcur1='$letcur1', numcur1='$numcur1', nrodoc1='$nrodoc1', fecdoc1='$fecdoc1',
						 fecsem1='$fecsem1', fecsem2='$fecsem2', fecsem3='$fecsem3', appatd1='$appatd1', apmatd1='$apmatd1', nomd1='$nomd1', rutdir1='$rutdir1', encac='$encac', fecacta='$fecacta', fecin1='$fecin1', fecin2='$fecin2', fecin3='$fecin3', fecfin1='$fecfin1', fecfin2='$fecfin2', fecfin3='$fecfin3'
								WHERE unico1='1'";
	   $result = mysql_query($sql);
	    header ("Location: instituc.php"); exit;
	}
	else {
		    header ("Location: base.htm"); exit;
	}
?>

<?php
include('sqlconect.php');include('fecha.php');
$fecini=cambia_mysql($fecini);
$fecfin=cambia_mysql($fecfin);

	if (isset($gra)){ 
       $ssql = "SELECT * FROM prusintesis WHERE unico1='1'"; 
	   $rs = mysql_query($ssql,$conn); 
	   $sql = "UPDATE prusintesis SET feciniprsi='$fecini', fecfinprsi='$fecfin'
								WHERE codprsi='1'";
	   $result = mysql_query($sql);
	    header ("Location: prusintesis.php"); exit;
	}
	else {
		    header ("Location: base.htm"); exit;
	}
?>

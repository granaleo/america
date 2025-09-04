<?php
include('sqlconect.php');
$deta=strtoupper($deta);

	if (isset($eli)){ 
 	$sql = "DELETE FROM estadolibro WHERE corr='$corr'";
	$result = mysql_query($sql);
	}
	else {
	   if ($reg=="s")
    	{
	     $sql = "INSERT INTO estadolibro (deta) VALUES ('$deta')";
    	 $result = mysql_query($sql);
    	}
	   else
    	 {
    	 $sql = "UPDATE estadolibro SET deta='$deta' WHERE corr='$corr'";
    	 $result = mysql_query($sql);
	    }
	}
 header ("Location: estado.php");
?>

<?php
include('sqlconect.php');
$deta=strtoupper($deta);

	if (isset($eli)){ 
 	$sql = "DELETE FROM ubicalibro WHERE corr='$corr'";
	$result = mysql_query($sql);
	}
	else {
	   if ($reg=="s")
    	{
	     $sql = "INSERT INTO ubicalibro (deta) VALUES ('$deta')";
    	 $result = mysql_query($sql);
    	}
	   else
    	 {
    	 $sql = "UPDATE ubicalibro SET deta='$deta' WHERE corr='$corr'";
    	 $result = mysql_query($sql);
	    }
	}
 header ("Location: ubicalibro.php");
?>

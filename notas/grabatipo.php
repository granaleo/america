<?php
include('sqlconect.php');
$deta=strtoupper($deta);

	if (isset($eli)){ 
 	$sql = "DELETE FROM tipolibro WHERE corr='$corr'";
	$result = mysql_query($sql);
	}
	else {
	   if ($reg=="s")
    	{
	     $sql = "INSERT INTO tipolibro (deta) VALUES ('$deta')";
    	 $result = mysql_query($sql);
    	}
	   else
    	 {
    	 $sql = "UPDATE tipolibro SET deta='$deta' WHERE corr='$corr'";
    	 $result = mysql_query($sql);
	    }
	}
 header ("Location: tipomat.php");
?>

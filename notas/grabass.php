<?php
include('sqlconect.php');
$nomsubs=strtoupper($nomsubs);
	if (isset($eli)){ 
 	$sql = "DELETE FROM subsectores WHERE codsubs='$codsubs'";
	$result = mysql_query($sql);
	} else {
   	  if (isset($gra)){ 
  			if ($reg=="s")
			{
			 $sql = "INSERT INTO subsectores (codsubs, nomsubs) ";
			 $sql .= "VALUES ('$codsubs', '$nomsubs')";
			 $result = mysql_query($sql);
			} else	 {
				 $sql = "UPDATE subsectores SET nomsubs='$nomsubs' WHERE codsubs='$codsubs'";
				 $result = mysql_query($sql);
	    	}
		}
	}
	if ($ctt==0){ 
			 $sql = "INSERT INTO subsesta (codsubs, nomsubs) ";
			 $sql .= "VALUES ('$codsubs', '$nomsubs')";
			 $result = mysql_query($sql);
	}else {
				 $sql = "UPDATE subsesta SET nomsubs='$nomsubs' WHERE codsubs='$codsubs'";
				 $result = mysql_query($sql);
	}
 header ("Location: subsestab.php");
?>

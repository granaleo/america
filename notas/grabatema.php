<?php
include('sqlconect.php');

	if (isset($eli)){ 
 	$sql = "DELETE FROM temalibro WHERE codtem='$codtem'";
	$result = mysql_query($sql);
	}
	else {
	   if ($reg=="s")
    	{
	     $sql = "INSERT INTO temalibro (codtem, destem) ";
    	 $sql .= "VALUES ('$codtem', '$destem')";
    	 $result = mysql_query($sql);
    	}
	   else
    	 {
    	 $sql = "UPDATE temalibro SET destem='$destem' WHERE codtem='$codtem'";
    	 $result = mysql_query($sql);
	    }
	}
 header ("Location: tema.php");
?> 

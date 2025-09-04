<?php
include('sqlconect.php');include('fecha.php');
$titlib=strtoupper($titlib); 
$autlib=strtoupper($autlib); 
$editlib=strtoupper($editlib); 

$fecing=cambia_mysql($fecing); 

	if ($eli){ 
 	$sql = "DELETE FROM libros WHERE corr='$corr'";
	$result = mysql_query($sql);
	}
	else {
	   if ($reg=="s" && $codlib)
    	{
	     $sql = "INSERT INTO libros (codlib, titlib, autlib,  editlib, tipolibro, ubilibro, curso, deslib,
				 					 temlib, diapre, estado, fecing) ";
    	 $sql .= "VALUES ('$codlib', '$titlib', '$autlib', '$editlib', '$tipolibro', '$ubilibro', '$curso', '$deslib',
		 				  '$temlib', '$diapre', '$estado', '$fecing')";
    	 $result = mysql_query($sql);
    	}
	   elseif ($codlib) 
    	 {
    	 $sql = "UPDATE libros SET titlib='$titlib', autlib='$autlib', editlib='$editlib', tipolibro='$tipolibro',
		          ubilibro='$ubilibro', curso='$curso', deslib='$deslib', temlib='$temlib', 
				  diapre='$diapre', estado='$estado', fecing='$fecing'
		         WHERE corr='$corr'";
    	 $result = mysql_query($sql);
	    }
	}
 header ("Location: busmaeli.php?corr=$corr"); 
?>

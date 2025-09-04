<?php
include('sqlconect.php');
$cod_pr=strtoupper($cod_pr);
$nom_pr=strtoupper($nom_pr);
$appat_pr=strtoupper($appat_pr);
$apmat_pr=strtoupper($apmat_pr);
$tit_pr=strtoupper($tit_pr);

$rut_pr=strtoupper($rut_pr);

	if (isset($eli)){ 
 	$sql = "DELETE FROM profesor WHERE cod_pr='$cod_pr'";
	$result = mysql_query($sql);
	}
	else {
	   if ($reg=="s")
    	{
	     $sql = "INSERT INTO profesor (cod_pr, nom_pr, appat_pr, apmat_pr, tit_pr, rut_pr, tipo) ";
    	 $sql .= "VALUES ('$cod_pr', '$nom_pr', '$appat_pr', '$apmat_pr', '$tit_pr', '$rut_pr', '$tipo')";
    	 $result = mysql_query($sql);
    	}
	   else
    	 {
    	 $sql = "UPDATE profesor SET nom_pr='$nom_pr', appat_pr='$appat_pr', apmat_pr='$apmat_pr', rut_pr='$rut_pr', tit_pr='$tit_pr', tipo='$tipo'
	             WHERE cod_pr='$cod_pr'";
    	 $result = mysql_query($sql);
	    }
	}
 header ("Location: profesor.php");
?>

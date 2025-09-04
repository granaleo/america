<?php
include('sqlconect.php');include('fecha.php'); 

$sqlalu="Select * From alumnos where iden_al='$alu'";
$resalu=mysql_db_query($base,$sqlalu);
$ralu=mysql_fetch_array($resalu);

$sqlib="Select * From libros where codlib='$codlib'";
$reslib=mysql_db_query($base,$sqlib);
$rlib=mysql_fetch_array($reslib); 

$loc=time();
$loc+=((($dias*24)*60)*60);
if (date("w",$loc)==6) $loc+=(86400*2); elseif (date("w",$loc)==0) $loc+=86400;
$fd=date("d",$loc).'/'.date("m",$loc).'/'.date("Y",$loc); 
$fhoy=date("d").'/'.date("m").'/'.date("Y"); 
$hhoy=date("H").':'.date("i").':'.date("s"); 


 $fecdev=cambia_mysql($fecdev); 
 $fd=cambia_mysql($fd); 
 $fhoy=cambia_mysql($fhoy); 
 if ($devol) {
	$sql = "UPDATE movilibro SET fechadev='$fhoy', horadev='$hhoy' WHERE codlib='$codlib' AND codusu='$alu' AND fechadev='0000-00-00'";
	$result = mysql_query($sql);
	$sql = "UPDATE libros SET codusu='0', dias='0' WHERE codlib='$codlib'";
	$result = mysql_query($sql);
} else { 
     $sql = "INSERT INTO movilibro (codlib, codusu, fecpre, horapre, fecdev, diapre) ";
   	 $sql .= "VALUES ('$codlib', '$alu', '$fhoy', '$hhoy', '$fd', '$dias')";
   	 $result = mysql_query($sql);

	$sql = "UPDATE libros SET codusu='$alu', dias='$dias',  fecmov='$fhoy', horamov='$hhoy', fecdev='$fd' WHERE codlib='$codlib'";
	$result = mysql_query($sql);
}

 header ("Location: movilibro.php");
?>

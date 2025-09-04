<?php
include('sqlconect.php');include('fecha.php');
set_time_limit(0); 
//*****************************************************
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='6'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='6'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('6', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; $fecsem=$row["fecsem2"];

$t=chr(9); 
$cr=chr(12); 

$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$file='a'.$rbd.'_6.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

$ssql = "SELECT * FROM cursos where emite_c='0' order by coden_c, nrocur_c, letcur_c "; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	    //echo $row["nom_c"]."\r\n";
		$decpla=$row["decpla_c"]; 
		$cte=$row["coden_c"]; $cnc=$row["nrocur_c"]; $cle=$row["letcur_c"];
		$codcur=$row["coden_c"].'-'.$row["nrocur_c"].$row["letcur_c"];
		
		$sqlalu = "SELECT * FROM prueba WHERE codcurp='$codcur' ORDER BY nrosubs"; 
		$resalu=mysql_db_query($base,$sqlalu); 
		while ($ralu=mysql_fetch_array($resalu)) {
			if ($ralu["porsubs"]==100 || $ralu["porsubs"]==70 ||$ralu["porsubs"]==60) {
				if ($ralu["codsubsp"] < 900000) {
			
					$cadena='6'.$t.$rbd.$t.$drbd.$t.$cte.$t.$cnc.$t.$cle.$t.$ano.$t.$decpla.$t.$decpla.$t.$ralu["codsubsp"].$t;
					$prof=$ralu["codprop"];
					$sqlpro = "SELECT * FROM profesor WHERE cod_pr='$prof'"; 
					$respro=mysql_db_query($base,$sqlpro); 
					$rpro=mysql_fetch_array($respro);
					$rut=$rpro["rut_pr"];
					$rut1=substr($rut,0,strpos($rut, "-")); 
					$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
					echo $cadena.$rut1.$t.$rut2.$t.$rpro["appat_pr"].$t.$rpro["apmat_pr"].$t.$rpro["nom_pr"]."\r\n";
				}
			}				
		}  //2
}

?>

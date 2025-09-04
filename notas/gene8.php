<?php
include('sqlconect.php');include('fecha.php');
//set_time_limit(0); 
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='8'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='8'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('8', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; $fecsem=$row["fecsem2"];
$enca=$row["encac"];$apadir=$row["appatd1"];$amadir=$row["apmatd1"];$nomdir=$row["nomd1"];$fecacta=cambia_normal($row["fecacta"]);
$dire=$row["nomd1"].' '.$appat=$row["appatd1"].' '.$apmat=$row["apmatd1"];

$t=chr(9); 
$cr=chr(12); 

$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$file='a'.$rbd.'_8.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 
$cadena='8'.$t.$rbd.$t.$drbd.$t.$ano.$t; $subs=array();
//****************************************************************************		
		$ssql = "SELECT * FROM prueba ORDER BY codsubsp, nrosubs";		
		$result=mysql_db_query($base,$ssql);
		while ($row=mysql_fetch_array($result)) {
			$ss=intval($row["codsubsp"]); 
			for ($pos=1;;$pos++) {
				if  ($subs[$pos]==$ss || $subs[$pos]=='') { $subs[$pos]=$ss; break;  }
			}
			
		}
//****************************************************************************		
for ($pos=1;;$pos++) { 
	if ($subs[$pos]=='') break;
	$ss=strval($subs[$pos]);
	$ssql = "SELECT * FROM subsectores WHERE codsubs='$ss'"; 
	$result=mysql_db_query($base,$ssql);
	$row=mysql_fetch_array($result);
	$nn=$row["nomsubs"]; 
	if ($ss < 900000) {

		echo $cadena.$ss.$t.$nn."\r\n";
	}
}

/*		$sqlpro = "SELECT * FROM profesor WHERE cod_pr='$codp'"; 
		$spro=mysql_db_query($base,$sqlpro);
		$rpro=mysql_fetch_array($spro);
		$profe=$rpro["nom_pr"].' '.$rpro["appat_pr"].' '.$rpro["apmat_pr"];
*/
?>

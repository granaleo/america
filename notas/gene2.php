<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='2'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='2'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('2', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 

$t=chr(9); 
$cr=chr(12); 

$file='a'.$rbd.'_2.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

$ssql = "SELECT * FROM cursos order by coden_c, nrocur_c, letcur_c"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
if ($row["emite_c"]==0) {
	$te=$row["coden_c"];
	$nc=$row["nrocur_c"]; 
	$le=$row["letcur_c"]; 
	$deceva=$row["deceva_c"]; 
	$decpla=$row["decpla_c"]; 
	$prj=$row["prjecu_c"];
	$sqlpr = "SELECT * FROM profesor WHERE cod_pr='$prj'"; 
	$respr=mysql_db_query($base,$sqlpr);
	$rpr=mysql_fetch_array($respr);
	$rut=$rpr["rut_pr"];

	$rut1=substr($rut,0,strpos($rut, "-")); 
	$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
	$cadena='2'.$t.$rbd.$t.$drbd.$t.$te.$t.$nc.$t.$le.$t.$ano.$t.$deceva.$t.$decpla.$t.$decpla.$t.$rut1.$t.$rut2."\r\n";
	echo $cadena; 
 }
}

?>

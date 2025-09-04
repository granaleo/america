<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='21'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='21'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('21', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 
$nomb1=$row["nomb1"]; 
$dire1=$row["dire1"]; 
$fono1=$row["fono1"]; 
$celul1=$row["celul1"]; 
$cdad1=$row["cdad1"]; 
$resnom1=$row["nrodoc1"]; 
$fecrnom1=cambia_normal($row["fecdoc1"]); 
$rut=$row["rutdir1"];
$rutd1=substr($rut,0,strpos($rut, "-")); 
$rutd2=substr($rut,strpos($rut, "-")+1,strlen($rut));
$ap=$row["appatd1"];
$am=$row["apmatd1"];
$nm=$row["nomd1"];

$t=chr(9); 
$hos=$row["mailes1"]; 
$file='m'.$rbd.'_21.txt';
$cadena='21'.$t.$rbd.$t.$drbd.$t.$nomb1.$t.$dire1.$t.$fono1.$t.$celul1.$t.$hos.$t.$cdad1.$t.$resnom1.$t.$fecrnom1.$t.$rutd1.$t.$rutd2.$t.$ap.$t.$am.$t.$nm;
/*
$id=fopen($file,$modo);
fwrite($id,$cadena);
fclose($id);
*/
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 
print($cadena); 


?>

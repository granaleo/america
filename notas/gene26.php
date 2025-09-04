<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='26'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='26'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('26', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 

$t=chr(9); 
$cr=chr(12); 

$file='m'.$rbd.'_26.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

/*$ssql = "SELECT * FROM alumnos order by rut_al"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	$rut=$row["rut_al"];
	$rut1=substr($rut,0,strpos($rut, "-")); 
	$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
	$ap=$row["apell_al"]; 
	$am=$row["apmat_al"]; 
	$nm=$row["nomb_al"]; 
	$am=$row["apmat_al"]; 
	if ($row["sexo_al"]=='M') $sex='1'; else $sex='2';
	$fn=cambia_normal($row["fecnac_al"]); 
	$co=$row["com_al"]; if (substr($co,0,1)==0) $co=substr($co,1);
	if ($row["extran_al"]=='1') $ext='1'; else $ext='2';
	if ($row["becajuna_al"]=='1') $bec='1'; else $bec='2';
	if ($row["chisoli_al"]=='1') $chs='1'; else $chs='2';
*/
	$cadena='';
	echo $cadena; 
/*}*/

?>

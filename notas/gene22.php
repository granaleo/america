<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='22'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='22'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('22', '$fecm')";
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

$file='m'.$rbd.'_22.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

$ssql = "SELECT * FROM tipoense order by cotien"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	$te=$row["cotien"]; 
	if ($row["centpadr"]==1) $cepa='SI'; else $cepa='NO';
	if ($row["persjur"]==1) $peju='SI'; else $peju='NO';
	$nr=$row["restien"]; 
	$fecres=cambia_normal($row["fecreste"]); 
	$nc=$row["resciete"]; 
	$fecie=cambia_normal($row["fecresci"]); 
	$ngd=$row["nrogrdif"]; 
	$him=substr($row["hinima"],0,5); 
	$hfm=substr($row["hfinma"],0,5); 
	$hit=substr($row["hinita"],0,5); 
	$hft=substr($row["hfinta"],0,5); 
	$himt=substr($row["hinimt"],0,5); 
	$hfmt=substr($row["hfinmt"],0,5); 
	$hiv=substr($row["hinive"],0,5); 
	$hfv=substr($row["hfinve"],0,5); 
	$es=$row["estien"]; 
	$cadena='22'.$t.$rbd.$t.$drbd.$t.$te.$t.$cepa.$t.$peju.$t.$nr.$t.$fecres.$t.$nc.$t.$fecie.$t.$ngd.$t.$him.$t.$hfm.$t.$hit.$t.$hft.$t.$himt.$t.$hfmt.$t.$hiv.$t.$hfv.$t.$es.$t.'0'.$t.'0'.$t.'0'.$t.'0'.$t.'0'.$t.'0'.$t.'0'.$t.'0'.$t.'0'.$t.'0'."\r\n";
	echo $cadena; 
}

?>

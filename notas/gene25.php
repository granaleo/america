<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='25'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='25'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('25', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 

$t=chr(9); 
$cr=chr(12); 

$file='m'.$rbd.'_25.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 
$kk=1;
$ssql = "SELECT * FROM alumnos order by codcur_al, rut_al"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	$cc=$row["codcur_al"];
	if ($cc>5) {
		$te=substr($cc,0,strpos($cc, "-")); 
		$gr=substr($cc,strpos($cc, "-")+1,1);
		$le=substr($cc,strpos($cc, "-")+2,1);
	
		$rut=$row["rut_al"];
		$rut1=substr($rut,0,strpos($rut, "-")); 
		$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
	
		if ($row["alurepite_al"]=='1') $rep='1'; else $rep='2';
		$int=2;$gdi=2;
		$sqlte = "SELECT * FROM cursos WHERE coden_c='$te' AND nrocur_c='$gr' AND letcur_c='$le'"; 
		$reste=mysql_db_query($base,$sqlte);
		$rte=mysql_fetch_array($reste);
		$se=$rte["sececo_c"]; 
		$emite=$rte["emite_c"]; 

		$sqlte = "SELECT * FROM sectoreco WHERE codes='$se'"; 
		$reste=mysql_db_query($base,$sqlte);
		$rte=mysql_fetch_array($reste);
		if ($rte) {	$cse=$rte["codse"]; $ces=$rte["codee"]; 
		} else { $cse=$ces=0;
		}
 
		$cadena='25'.$t.$rbd.$t.$drbd.$t.$te.$t.$gr.$t.$le.$t.$ano.$t.$rut1.$t.$rut2.$t.$rep.$t.$int.$t.$gdi.$t.$cse.$t.$ces.$t.'2'.$t.'2'.$t.'2'.$t.'2'."\r\n";
		$mes=substr($row["fecret_al"],5,2); 
		$mmp=substr($row["fecing_al"],5,2); 
		$aap=substr($row["fecing_al"],0,4); 
		
		if ($emite==0) {
		 	if ($mes==0 || $mes>4) { 
				if ($mmp<5 ) {
					echo $cadena; 
				}
			}
		}
	}
}

?>

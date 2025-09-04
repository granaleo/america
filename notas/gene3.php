<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='3'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='3'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('3', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 

$t=chr(9); 
$cr=chr(12); 

$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$file='a'.$rbd.'_3.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

$ssql = "SELECT * FROM alumnos order by rut_al"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	$codcur=$row["codcur_al"];
	$fecret_al=$row["fecret_al"];

	if ($fecret_al>'2006-04-30' || $fecret_al=='0000-00-00' || $fecret_al=='2000-00-00') {
	if ($codcur>5) {
		 $a1=0;
		 $q1=$w1=" ";
    	 do {
	         $q1=substr($codcur,$a1,1);
    	     if ($q1!="-"){ $w1.=$q1;   ++$a1;   }
      	 } while ($q1!="-");
         $cte=$w1;
         $q1=$w1=" ";
         ++$a1;
         $cgr=substr($codcur,$a1,1);++$a1;
         $cle=substr($codcur,$a1,1);
	     $cgr=trim($cgr); 
	     $cle=trim($cle); 
	     $sqlcur = "SELECT * FROM cursos WHERE coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'"; 
		 $rescur=mysql_db_query($base,$sqlcur);
		 $rcur=mysql_fetch_array($rescur);
	     $emite=$rcur["emite_c"];	 

		$rut=$row["rut_al"];
		$rut1=substr($rut,0,strpos($rut, "-")); 
		$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
		$comu=$row["com_al"]; 
		$cadena='3'.$t.$rbd.$t.$drbd.$t.$cte.$t.$cgr.$t.$cle.$t.$ano.$t.$rut1.$t.$rut2.$t.$comu."\r\n";
		if ($emite==0 && strpos($rut, "-"))  echo $cadena; 
	}
	}
}

?>

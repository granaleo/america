<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='23'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='23'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('23', '$fecm')";
    	 $result = mysql_query($sql);
}
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 

$t=chr(9); 
$cr=chr(12); 

$file='m'.$rbd.'_23.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 
$kk=1;
$ssql = "SELECT * FROM alumnos order by rut_al"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
	$codcur=$row["codcur_al"];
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
		$ap=$row["apell_al"]; 
		$am=$row["apmat_al"]; 
		$nm=$row["nomb_al"]; 
		$am=$row["apmat_al"]; 
		if ($row["sexo_al"]=='M') $sex='1'; else $sex='2';
		$fn=cambia_normal($row["fecnac_al"]); 
		$co=$row["comaca_al"]; if (substr($co,0,1)==0) $co=substr($co,1);
		if ($row["extran_al"]=='1') $ext='1'; else $ext='2';
		if ($row["becajuna_al"]=='1') $bec='1'; else $bec='2';
		if ($row["chisoli_al"]=='1') $chs='1'; else $chs='2';
		$cadena='23'.$t.$rbd.$t.$drbd.$t.$rut1.$t.$rut2.$t.$ap.$t.$am.$t.$nm.$t.$sex.$t.$fn.$t.$co.$t.$ext.$t.$bec.$t.$chs."\r\n";
		$mes=substr($row["fecret_al"],5,2); 
		$mmp=substr($row["fecing_al"],5,2); 
		$aap=substr($row["fecing_al"],0,4); 
		if ($emite==0) {  
		 	if ($mes==0 || $mes>4) { 
				if ($mmp<5 ) {
				  echo $cadena; ++$kk;
				}
			}
		}
	}
}
?>

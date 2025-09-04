<?php
include('sqlconect.php');include('fecha.php');
$fecm=time();
$sqlct = "SELECT * FROM creatxt WHERE codtxt='24'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
    	 $sql = "UPDATE creatxt SET fectxt='$fecm' WHERE codtxt='24'";
    	 $result = mysql_query($sql);
} else {
	     $sql = "INSERT INTO creatxt (codtxt, fectxt) ";
    	 $sql .= "VALUES ('24', '$fecm')";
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

$file='m'.$rbd.'_24.txt';
header("Content-Type: application/octet-stream"); 
header("Content-Disposition: attachment; filename=".$file.""); 

$ssql = "SELECT * FROM cursos order by coden_c, nrocur_c, letcur_c"; 
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)){
if ($row["emite_c"]==0) {
	$nma=$nma1=$nfe=$nfe1=0;
	$te=$row["coden_c"];
	$nc=$row["nrocur_c"]; 
	$le=$row["letcur_c"]; 
	$sqlte = "SELECT * FROM tipoense WHERE cotien='$te'"; 
	$reste=mysql_db_query($base,$sqlte);
	$rte=mysql_fetch_array($reste);
	$him=$rte["hinima"]; 
	$hit=$rte["hinita"]; 
	$hmt=$rte["hinimt"]; 
	$hiv=$rte["hinive"]; 
    if ($hmt!='00:00:00') $cj=1;
	elseif ($him!='00:00:00') $cj=2;
		elseif ($hit!='00:00:00') $cj=3;
			elseif ($hiv!='00:00:00') $cj=4;
	$cur=$te.'-'.$nc.$le;
	$sqlcu = "SELECT * FROM alumnos WHERE sexo_al='M' AND codcur_al='$cur' ORDER BY apell_al"; 
	$reste=mysql_db_query($base,$sqlcu);
	while ($rte=mysql_fetch_array($reste)) {
		$mes=substr($rte["fecret_al"],5,2); 
	 	if ($mes>0 && $mes<5) { 
			$nma+=1;
		}
	}
	$nma1=mysql_num_rows($reste);
	$sqlcu = "SELECT * FROM alumnos WHERE sexo_al='F' AND codcur_al='$cur' ORDER BY apell_al"; 
	$reste=mysql_db_query($base,$sqlcu);
	$rte=mysql_fetch_array($reste);
	while ($rte=mysql_fetch_array($reste)) {
		$mes=substr($rte["fecret_al"],5,2); 
	 	if ($mes>0 && $mes<5){ 
			 $nfe+=1;
		}
	}
	$nfe1=mysql_num_rows($reste);
	

	$sqlcu = "SELECT * FROM alumnos WHERE sexo_al='M' AND origindi_al='1' AND codcur_al='$cur' ORDER BY apell_al"; 
	$reste=mysql_db_query($base,$sqlcu);
	$rte=mysql_fetch_array($reste);
	$min=mysql_num_rows($reste);
	$sqlcu = "SELECT * FROM alumnos WHERE sexo_al='F' AND origindi_al='1' AND codcur_al='$cur' ORDER BY apell_al"; 
	$reste=mysql_db_query($base,$sqlcu);
	$rte=mysql_fetch_array($reste);
	$fin=mysql_num_rows($reste);
	$sqlcu = "SELECT * FROM alumnos WHERE aluemba_al='1' AND codcur_al='$cur' ORDER BY apell_al"; 
	$reste=mysql_db_query($base,$sqlcu);
	$rte=mysql_fetch_array($reste);
	$aem=mysql_num_rows($reste);
	
	$prj=$row["prjecu_c"];
	$sqlpr = "SELECT * FROM profesor WHERE cod_pr='$prj'"; 
	$respr=mysql_db_query($base,$sqlpr);
	$rpr=mysql_fetch_array($respr);
	$rut=$rpr["rut_pr"];
	$ap=$rpr["appat_pr"];
	$am=$rpr["apmat_pr"];
	$nm=$rpr["nom_pr"];

	$rut1=substr($rut,0,strpos($rut, "-")); 
	$rut2=substr($rut,strpos($rut, "-")+1,strlen($rut));
	$nma1-=$nma; $nfe1-=$nfe;
	$cadena='24'.$t.$rbd.$t.$drbd.$t.$te.$t.$nc.$t.$le.$t.$ano.$t.$cj.$t.'0'.$t.$nma1.$t.$nfe1.$t.$min.$t.$fin.$t.$aem.$t.$rut1.$t.$rut2.$t.$ap.$t.$am.$t.$nm."\r\n";
	echo $cadena; 
 }
}

?>

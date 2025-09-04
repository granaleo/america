<?php
include('sqlconect.php');include('fecha.php');
set_time_limit(0); 

//****************************
//*****************************************************
$fecm=time();

$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$ano=$row["ano_par"]; 

$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; $fecsem=$row["fecsem2"];


$m5m=$m5f=$m3m=$m3f=$m7m=$m7f=$m8m=$m8f=0;		
$sqlalu = "SELECT * FROM alumnos ORDER BY codcur_al, nrolis_al"; 
$resalu=mysql_db_query($base,$sqlalu); 
while ($ralu=mysql_fetch_array($resalu)) {
	$sex=$ralu["sexo_al"];
	$promo=$ralu["promo_al"];
	$rut=$ralu["rut_al"];
	$codalu=$ralu["iden_al"]; 
	$codcur=$ralu["codcur_al"];
	$nomalu=$ralu["apell_al"].' '.$ralu["apmat_al"].', '.$ralu["nomb_al"];


	switch ($codcur) {
	 	case '10-1A':   $ncur='10-2A';  break;
	 	case '10-2A':   $ncur='110-1A'; break;
	 	case '10-2B':   $ncur='110-1B'; break;
	 	case '10-2C':   $ncur='110-1C'; break;
		 	
		case '110-1A':  $ncur='110-2A'; break;
	 	case '110-1B':  $ncur='110-2B'; break;
	 	case '110-1C':  $ncur='110-2C'; break;
		 	
		case '110-2A':  $ncur='110-3A'; break;
	 	case '110-2B':  $ncur='110-3B'; break;
	 	case '110-2C':  $ncur='110-3C'; break;
		 	
		case '110-3A':  $ncur='110-4A'; break;
	 	case '110-3B':  $ncur='110-4B'; break;
	 	case '110-3C':  $ncur='110-4C'; break;
		 	
		case '110-4A':  $ncur='110-5A'; break;
	 	case '110-4B':  $ncur='110-5B'; break;
	 	case '110-4C':  $ncur='110-5C'; break;
		 	
		case '110-5A':  $ncur='110-6A'; break;
	 	case '110-5B':  $ncur='110-6B'; break;
	 	case '110-5C':  $ncur='110-6C'; break;
		 	
		case '110-6A':  $ncur='110-7A'; break;
	 	case '110-6B':  $ncur='110-7B'; break;
	 	case '110-6C':  $ncur='110-7C'; break;
			
	 	case '110-7A':  $ncur='110-8A'; break;
	 	case '110-7B':  $ncur='110-8B'; break;
	 	case '110-7C':  $ncur='110-8C'; break;
			
	 	case '110-8A':  $ncur='310-1A'; break;
	 	case '110-8B':  $ncur='310-1B'; break;
	 	case '110-8C':  $ncur='310-1C'; break;
			
	 	case '310-1A':  $ncur='310-2A'; break;
	 	case '310-1B':  $ncur='310-2B'; break;
	 	case '310-2A':  $ncur='310-3A'; break;
	 	case '310-2B':  $ncur='310-3B'; break;
	 	case '310-3A':  $ncur='310-4A'; break;
	 	case '310-3B':  $ncur='310-4B'; break;
	 	case '310-4A': 	$sql = "DELETE FROM alumnos WHERE iden_al='$codalu'"; $result = mysql_query($sql);	break;
	 	case '310-4B': 	$sql = "DELETE FROM alumnos WHERE iden_al='$codalu'"; $result = mysql_query($sql);	break;
	 }
		 
	 if ($promo=='P') { 
	 	$curso=$ncur; 	
		$sql = "UPDATE alumnos SET codcur_al='$curso', nrolis_al='0', fecing_al='0' WHERE iden_al='$codalu'";
		$result = mysql_query($sql); 
	 } elseif ($promo=='R') { 
				$curso=$codcur;
				$sql = "UPDATE alumnos SET codcur_al='$curso', nrolis_al='0', fecing_al='0' WHERE iden_al='$codalu'";
				$result = mysql_query($sql);
			} elseif ($promo=='Y') {
					$sql = "DELETE FROM alumnos WHERE iden_al='$codalu'"; 
					$result = mysql_query($sql);
				}
	 echo $codcur.' '.$codalu.'->'.$nomalu.'('.$promo.') =>'.$curso.'<br>';

//****************************************************************************************************************	
}
$sql = "TRUNCATE TABLE `anotacion` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `atrasos` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `cambiosem` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `creatxt` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `desalum` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `exime` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `inasistencia` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `libro` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `pagalum` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `pagoalu` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `pagosdia` ";
$resfi = mysql_query($sql);
$sql = "TRUNCATE TABLE `prueba` ";
$resfi = mysql_query($sql);



$ano=$ano+1;
$sqlfi = "UPDATE parametro SET  ano_par='$ano' WHERE ano_cod='1'";
$resfi = mysql_query($sqlfi);

$sqlfi = "UPDATE intitu SET  seme1='1' WHERE unico1='1'";
$resfi = mysql_query($sqlfi);
session_destroy();

$host = $_SERVER["SERVER_NAME"]; 
    echo '<script type="text/javascript" language="javascript1.2">';
	echo 'top.location.href = "http://'.$host.'";';
	echo '</script>';

?>

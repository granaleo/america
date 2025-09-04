<html>
<head>
<title>Acta de Calificaciones Finales</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
</STYLE>
</head>



<?php

include('sqlconect.php'); include('fecha.php');

function concepto($not) {
 	$sal=$not;
	if ($not==0) $sal="";
	elseif ($not>0 && $not<4) $sal="I";
	      elseif ($not>3.9 && $not<5) $sal="S";
		      elseif ($not>4.9 && $not<6) $sal="B";
			      elseif ($not>5.9 ) $sal="MB";			
	return $sal;
}


function vernota($vec,$nro,$sem,$nco) {
$nota=0;
switch ($sem) {
  case 1: switch ($nro) {
           case 1: $nota=$vec["nota1"]; break 2;
           case 2: $nota=$vec["nota2"]; break 2;
           case 3: $nota=$vec["nota3"]; break 2;
           case 4: $nota=$vec["nota4"]; break 2;
           case 5: $nota=$vec["nota5"]; break 2;
           case 6: $nota=$vec["nota6"]; break 2;
           case 7: $nota=$vec["nota7"]; break 2;
           case 8: $nota=$vec["nota8"]; break 2;
           case 9: $nota=$vec["nota9"]; break 2;
           case 10: $nota=$vec["nota0"]; break 2;
  		  }		 
  case 2: switch ($nro) {
           case 1: $nota=$vec["nota21"]; break 2;
           case 2: $nota=$vec["nota22"]; break 2;
           case 3: $nota=$vec["nota23"]; break 2;
           case 4: $nota=$vec["nota24"]; break 2;
           case 5: $nota=$vec["nota25"]; break 2;
           case 6: $nota=$vec["nota26"]; break 2;
           case 7: $nota=$vec["nota27"]; break 2;
           case 8: $nota=$vec["nota28"]; break 2;
           case 9: $nota=$vec["nota29"]; break 2;
           case 10: $nota=$vec["nota20"]; break 2;
  		  }
  case 3: switch ($nro) {
           case 1: $nota=$vec["nota31"]; break 2;
           case 2: $nota=$vec["nota32"]; break 2;
           case 3: $nota=$vec["nota33"]; break 2;
           case 4: $nota=$vec["nota34"]; break 2;
           case 5: $nota=$vec["nota35"]; break 2;
           case 6: $nota=$vec["nota36"]; break 2;
           case 7: $nota=$vec["nota37"]; break 2;
           case 8: $nota=$vec["nota38"]; break 2;
           case 9: $nota=$vec["nota39"]; break 2;
           case 10: $nota=$vec["nota30"]; break 2;
           case 11: $nota=$vec["nota3s"];  break 2;
  		  }

}
return $nota;
}
$mmi = array("Primero", "Segundo","Tercero","Cuarto","Quinto","Sexto","Septimo","Octavo"); 
$region = array(" de Tarapacá", " de Antofagasta"," de Atacama"," de Coquimbo"," de Valparaíso"," del General Bernardo O'Higgins"," del Maule"," del BioBío"," de la Araucanía"," de los Lagos"," de Aysén"," de Magallanes y Antártica Chilena"," Metropolitana"); 

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$rbds=$rowin["rbd"].'-'.$rowin["drbd"];
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$fecsem=$rowin["fecsem2"];$encac=$rowin["encac"];
$rege=$rowin["region1"]-1;
$nmdir=$rowin["nomd1"].' '.$rowin["appatd1"].' '.$rowin["apmatd1"];
$fini1=$rowin["fecsem1"]; $finf1=$rowin["fecfin1"]; $ffor1=$rowin["fecin1"];
$fini2=$rowin["fecsem2"]; $finf2=$rowin["fecfin2"]; $ffor2=$rowin["fecin2"];
$fini3=$rowin["fecsem3"]; $finf3=$rowin["fecfin3"]; $ffor3=$rowin["fecin3"];




$sqlpar = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$respar=mysql_db_query($base,$sqlpar);
$rpar=mysql_fetch_array($respar);
$ano=$rpar["ano_par"];

$ensql="Select * From ense WHERE cod_e='$cte'";
$resen=mysql_db_query($base,$ensql);
$ren=mysql_fetch_array($resen);

$paso=1;
$prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
$respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
$nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"];
$decpla=$rpr["decpla_c"]; 
$deceva=$rpr["deceva_c"]; 
$sececo=$rpr["sececo_c"]; 

	$nom1=substr($nmc,0,strpos($nmc, '"')-1); 
	$nom2=substr($nmc,strpos($nmc, '"')+1,1);
	
		 $trb1=$rpr["trab1_c"];
		 $trb2=$rpr["trab2_c"];
		 $trb3=$rpr["trab3_c"];

$SQLse="Select * From sectoreco WHERE codes='$sececo'";
$resse=mysql_db_query($base,$SQLse);
$rowse=mysql_fetch_array($resse);
$detse=$rowse["detse"];		  
$detes=$rowse["detes"];		  
		 
$ppsql="SELECT * FROM planprog where codplapro='$decpla'";
$respp=mysql_db_query($base,$ppsql);$rpp=mysql_fetch_array($respp);
$nrodecpp=$rpp["decplapro"]; 
$anodecpp=substr($rpp["fecplapro"],0,4); 
$desql="SELECT * FROM decretoeva where coddeceva='$deceva'";
$resde=mysql_db_query($base,$desql);$rde=mysql_fetch_array($resde);
$nrodecev=$rde["nrodeceva"]; 
$anodecev=substr($rde["fecdeceva"],0,4); 
		 
$prsql="SELECT * FROM profesor where cod_pr='$codp'";
$respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
$nmpr=$rpr["nom_pr"].' '.$rpr["appat_pr"].' '.$rpr["apmat_pr"];

$cur=$cte.'-'.$cnc.$cle;

 $sqlpru="SELECT   * FROM prueba where codcurp='$cur' ORDER BY nrosubs ";
 $respru=mysql_db_query($base,$sqlpru); $cpt='';
 $pot=0;$co=1; $subsec=array();
while ($rpru=mysql_fetch_array($respru)) {

	if ($cpt != $rpru["subseme"]) {
		$cpt = $rpru["subseme"];
		$cdss=$rpru["codsubsp"];
		$ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cnc' AND letcu_sc='$cle' AND   codss_sc='$cdss'"; 
		$sres=mysql_db_query($base,$ssql);
		$rows=mysql_fetch_array($sres);
		$gendif=$rows["gendif_sc"];
	    if ($gendif==0 && $pot==0) { $pot=1;				     
			 for ($co;$co<13;++$co) { $subsec[$co]='';	 }
		}
	
		//echo '('.$co.')='.$rpru["subseme"].' = '.$cpt.' - '.$rpru["subseme"].'<br>';
	    $subsec[$co]=$rpru["subseme"]; $co++;
	}
 
}
//for ($co=1;$co<25;++$co) { echo '('.$co.')'.$subsec[$co].'-';	 }




echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';
echo '<tr><td>&nbsp;<td>&nbsp;<td>&nbsp;'; 
echo '<tr><td>&nbsp;<td>&nbsp;<td>&nbsp;'; 
echo '<tr><td class="acta12"><div align="center"><strong>REPUBLICA DE CHILE</strong><br>MINISTERIO DE EDUCACION<br>DIVISION EDUCACIONAL GENERAL<br>SECRETARIA REGIONAL MINISTERIAL<br>DE EDUCACION'; 
echo '<td class="acta16"><div align="center"><strong>ACTA DE CALIFICACIONES FINALES Y PROMOCION ESCOLAR</strong><br><span class="acta16">'.$ren["det_e"].'</span>'; //.$dirin;
echo '<td rowspan="2">'; 
if ($cnc==3 && $cte>309 || $cnc==4 && $cte>309) {
echo '<table width="100%" border="0" cellpadding="0" cellspacing="0" class="bordene">';
echo '<tr><td valign="bottom" colspan="2" class="acta80"><div align="center">'.$nomin;
echo '<tr><td colspan="2" class="acta6b"><div align="center">NOMBRE COMPLETO DEL ESTABLECIMIENTO EDUCACIONAL';
echo '<tr><td valign="bottom" class="acta80"><div align="center">'.$detse.'<td valign="bottom" class="acta80"><div align="center">Región'.$region[$rege];
echo '<tr><td class="acta6b"><div align="center">SECTOR ECONOMICO<td class="acta6b"><div align="center">REGION';
echo '<tr><td valign="bottom" class="acta80"><div align="center">'.$detes.'<td valign="bottom" class="acta80"><div align="center">Valparaiso';
echo '<tr><td class="acta6b"><div align="center">ESPECIALIDAD<td class="acta6b"><div align="center">PROVINCIA';
echo '<tr><td valign="bottom" class="acta80"><div align="center">'.$nom1.''.$nom2.'<td valign="bottom" class="acta80"><div align="center">'.$comin;
echo '<tr><td class="acta6b"><div align="center">CURSO<td class="acta6b"><div align="center">COMUNA';

echo '<tr><td valign="bottom" class="acta80"><div align="center">'.$rbds.'<td valign="bottom" class="acta80"><div align="center">'.$ano;
echo '<tr><td class="acta6b"><div align="center">ROL BASE DE DATOS<td class="acta6b"><div align="center">AÑO ESCOLAR';
echo '</table>';
} else {
echo '<table width="100%" border="0" cellpadding="0" cellspacing="0" class="bordene">';
echo '<tr><td valign="bottom" colspan="3" class="acta80"><div align="center">'.$nomin;
echo '<tr><td colspan="3" class="acta6b"><div align="center">NOMBRE COMPLETO DEL ESTABLECIMIENTO EDUCACIONAL';
echo '<tr><td valign="bottom" class="acta80"><div align="center">Región'.$region[$rege].'<td valign="bottom" class="acta80"><div align="center">Valparaiso<td valign="bottom" class="acta80"><div align="center">'.$comin;
echo '<tr><td class="acta6b"><div align="center">REGION<td class="acta6b"><div align="center">PROVINCIA<td class="acta6b"><div align="center">COMUNA';
echo '<tr><td valign="bottom" class="acta80"><div align="center">'.$rbds.'<td valign="bottom"  class="acta80"><div align="center">'.$nom1.''.$nom2.'<td valign="bottom" class="acta80"><div align="center">'.$ano;
echo '<tr><td class="acta6b"><div align="center">ROL BASE DE DATOS<td class="acta6b"><div align="center">CURSO<td class="acta6b"><div align="center">AÑO ESCOLAR';
echo '</table>';

}
echo '<tr><td colspan="2" ><br>';
echo '<table width="88%" border="0" cellpadding="0" cellspacing="0" align="center" >';
echo '<tr><td class="acta9">DECRETO EXENTO DE EDUCACION QUE APRUEBA EL REGLAMENTO DE EVALUACION Y PROMOCION ESCOLAR<td class="acta9"> Nº '.$nrodecev.' de '.$anodecev;
echo '<tr><td class="acta9">DECRETO EXENTO O RESOLUCION EXENTA DE EDUCACION QUE APRUEBA PLAN Y PROGRAMA DE ESTUDIO <td class="acta9"> Nº '.$nrodecpp.' de '.$anodecpp;
echo '<tr><td class="acta9">DOCUMENTO QUE LO DECLARA RECONOCIDO OFICIALMENTE POR EL MINISTERIO DE EDUCACION DE LA REPUBLICA DE CHILE,<br>
										SEGUN (LEY, DECRETO SUPREMO, DECRETO, RESOLUCION EXENTA DE EDUCACION)<td class="acta9"> Nº '.$rowin["nrodoc1"].' de '.substr($rowin["fecdoc1"],0,4); 
echo '</table></table><br>';
if ($cnc==3 && $cte>309 || $cnc==4 && $cte>309) {
echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td rowspan="2" class="acta8"><div align="center">Nº'; 
echo '<td rowspan="2" class="acta8"><div align="center">NOMINA DE ALUMNOS'; 
echo '<td rowspan="2" class="acta8"><div align="center">R.U.N.'; 
echo '<td rowspan="2" class="acta6"><div align="center"><br>S<br>E<br>X<br>O<br>'; 
echo '<td rowspan="2" class="acta6"><div align="center">FECHA DE<br>NACIMIENTO'; 
echo '<td rowspan="2" class="acta81"><div align="center">COMUNA DE<br>RESIDENCIA'; 
echo '<td colspan="12" class="acta8na"><div align="center">FORMACION GENERAL'; 
echo '<td colspan="12" class="acta8"><div align="center">FORMACION DIFERENCIADA'; 
echo '<td rowspan="2" class="acta6"><div align="center">Promedio<br>General'; 
echo '<td rowspan="2" class="acta6a"><div align="center">Religión'; 
echo '<td rowspan="2" class="acta6a"><div align="center">Porcentaje<br>de<br>Asistencia'; 
echo '<td rowspan="2" class="acta6a"><div align="center">Situación <br>Final'; 
echo '<td rowspan="2" class="acta81"><div align="center">OBSERVACIONES'; 

echo '<tr>'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;1&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;2&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;3&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;4&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;5&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;6&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;7&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;8&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;9&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;10&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;11&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;12&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;13&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;14&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;15&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;16&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;17&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;18&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;19&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;20&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;21&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;22&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;23&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;24&nbsp;'; 

} else {
echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta8"><div align="center">Nº'; 
echo '<td class="acta8"><div align="center">NOMINA DE ALUMNOS'; 
echo '<td class="acta8"><div align="center">R.U.N.'; 
echo '<td class="acta6"><div align="center"><br>S<br>E<br>X<br>O<br>'; 
echo '<td class="acta6"><div align="center">FECHA DE<br>NACIMIENTO'; 
echo '<td class="acta81"><div align="center">COMUNA DE<br>RESIDENCIA'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;1&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;2&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;3&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;4&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;5&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;6&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;7&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;8&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;9&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;10&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;11&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;12&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;13&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;14&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;15&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;16&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;17&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;18&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;19&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;20&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;21&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;22&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;23&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;24&nbsp;'; 
echo '<td class="acta6"><div align="center">Promedio<br>General'; 
echo '<td class="acta6a"><div align="center">Religión'; 
echo '<td class="acta6a"><div align="center">Porcentaje<br>de<br>Asistencia'; 
echo '<td class="acta6a"><div align="center">Situación <br>Final'; 
echo '<td class="acta81"><div align="center">OBSERVACIONES'; 

}
$ssql = "SELECT * FROM alumnos WHERE codcur_al='$cur' AND fecret_al>'2006-04-30' OR 
									codcur_al='$cur' AND fecret_al='0000-00-00' 
					ORDER BY apell_al, apmat_al, nomb_al";  $usua=0; 
$m1f=$m1m=$m2f=$m2m=$m3m=$m3f=$m4m=$m4f=$m5m=$m5f=$m6m=$m6f=$m7m=$m7f=$m8m=$m8f=0;
$result=mysql_db_query($base,$ssql);
while ($row=mysql_fetch_array($result)) {
		++$usua;$sex=$row["sexo_al"]; $cermed=$row["cermed_al"];
		 if ($sex=="M") ++$m4m; else ++$m4f; 
		 if (substr($row["fecing_al"],0,4)<$ano) { 
		     if ($sex=="M") ++$m1m; else ++$m1f;
		 } elseif (substr($row["fecing_al"],5,2)<5) { if ($sex=="M") ++$m1m; else ++$m1f; }
		           else if ($sex=="M") ++$m2m; else ++$m2f;
		 if ($usua==42) $kk='ray'; else $kk='';
		 echo '<tr><td class="acta7'.$kk.'"><div align="center">'.$usua; 
		 echo '<td class="acta7'.$kk.'">&nbsp;&nbsp;'; 
	
  	 	 echo $ape=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
		 echo '<td class="acta7'.$kk.'"> <div align="center">'.$row["rut_al"]; 
		 if ($sex=="M") $sexi=1; else $sexi=2;
 		 $comu=$row["com_al"]; 
 		 $sqlcom = "SELECT * FROM comunas WHERE recod='$comu'"; 
		 $scom=mysql_db_query($base,$sqlcom);
		 $rcom=mysql_fetch_array($scom);
		 
		 echo '<td class="acta7'.$kk.'"><div align="center">'.$sexi; 
		 echo '<td class="acta7'.$kk.'"><div align="center">'.cambia_normal($row["fecnac_al"]); 
		 echo '<td class="acta7a'.$kk.'"><div align="center">&nbsp;'.$rcom["regcomc"]; 
		 $nrl=$row["nrolis_al"]; 
		 $codalu=$row["iden_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"]; $retiro=substr($row["fecret_al"],8,2);

		 $ina=$row["inasis_al"];$atr=$row["atraso_al"]; $salfo=1;

         $lsql="SELECT * FROM libro where codcurl='$cur' AND codalul='$codalu' ORDER BY  nrosubl";
       	 $resl=mysql_db_query($base,$lsql); $gcor=$gprm=$sprm=$porsub=$prha=$rpm=$nt=$prf=$cor=0.0; $capo=$paco=0;$capto=$rojo=$critica=$pot=0;
		 								    $gcor2=$gprm2=$sprm2=$porsub2=$prha2=$rpm2=$n2t=$prf2=$cor2=0.0; $acug=$ccg=$capo2=$paco2=0;$capto2=0;
											$aprom1=$acorr1=$aprom2=$acorr2=$aprom3=$acorr3=$porsub=$prha=0;

		 while ($rpr=mysql_fetch_array($resl)) {
		 if ($retiro==0) {
		    //echo $rpr["codsubsl"];
			 $nots=$corr1=$ntprom1=$corr2=$ntprom2=$corr3=$ntprom3=$aprm=$acor0;
			 $prf1=$prf2=$prf3=$nt1=$nt2=$nt3=$fin=0;

			if ($rpr["codsubsl"]==13 && substr($rpr["codcurl"],0,3)==110) {
			}else {
			 ++$capto;
		     ++$paco;$nots=$corr=0; $ntprom=0;
			 $prss=$rpr["porsubl"];
			 $sint=$rpr["prusintl"];
			 $pran=$rpr["pran"];
			 $subsemel=$rpr["subsemel"];
			 $cdtt=$rpr["subsemel"];

			 $cor=$nt=$prf=0;
   			 $cdss=$rpr["codsubsl"];
	 		 $ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cnc' AND letcu_sc='$cle' AND
                                          codss_sc='$cdss'"; 
			 $sres=mysql_db_query($base,$ssql);
			 $rows=mysql_fetch_array($sres);
			 $numcon=$rows["numcon_sc"];
			 $infpro=$rows["infpro_sc"];
			 $gendif=$rows["gendif_sc"];
			 
		 	 $sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$cdss'";
  			 $resexi=mysql_db_query($base,$sqexi);
			 $rexi=mysql_fetch_array($resexi);
			 if ($rexi){ $habil=1;
			 } else { $habil=0; }

			 if ($sint>0) {
				 $examsql="SELECT * FROM examen where cur='$cur' AND alu='$codalu' AND asi='$cdtt' ";
				 $resexam=mysql_db_query($base,$examsql); 
				 $rexam=mysql_fetch_array($resexam);
				 $porexa=$sint; //echo $codcur.'-'.$codalu.'-'.$cdtt;
			 }	

			 if ($habil==1) {
				 echo '<td  class="acta7b'.$kk.'"><div align="center" >EXI';++$salfo;			
				 $nt=$prf=0;
			 } else {
				for ($ica=1;$ica<11;$ica++) {
				
					 $nota1=vernota($rpr,$ica,1,$numcon);
					 if ($nota1>0) { $ntprom1+=$nota1; ++$corr1;}

					 $nota2=vernota($rpr,$ica,2,$numcon);
					 if ($nota2>0) { $ntprom2+=$nota2; ++$corr2;}
	
					 $nota3=vernota($rpr,$ica,3,$numcon);
					 if ($nota3>0) { $ntprom3+=$nota3; ++$corr3;}
	
					 
				}
				if ($sint>0) {
					 $notexa=vernota($rpr,11,3,$numcon); $notexa=sprintf("%1.1f", $notexa);
				}
 
				if ($corr1>0) { 
					$nt1=sprintf("%1.1f", round($ntprom1/$corr1,1));
				} else $nt1=0;
				if ($corr2>0) { 
					$nt2=sprintf("%1.1f", round($ntprom2/$corr2,1));
				} else $nt2=0;
				if ($corr3>0) { 
					$nt3=sprintf("%1.1f", round($ntprom3/$corr3,1));
				} else $nt3=0;
				if ($prss==100) { 
					if ($nt1>0)  $prf1=$nt1;
					if ($nt2>0)  $prf2=$nt2; 
					if ($nt3>0)  $prf3=$nt3; 
						
					if ($prf1>0) {
					    if ($infpro==1) { $gprm1+=$prf1; ++$gcor1;	  }
							$aprm+=$prf1; ++$acor;	
					} 
					if ($prf2>0) {
					    if ($infpro==1) { $gprm2+=$prf2; ++$gcor2;	  }
						$aprm+=$prf2; ++$acor;	
					} 
					if ($prf3>0) {
					    if ($infpro==1) { $gprm3+=$prf3; ++$gcor3;	  }
						$aprm+=$prf3; ++$acor;	
					} 
					if ($acor>0) {
					    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
						$pran=$anu;
						if ($anu>0) {
							$ganu+=$anu; ++$gcan;
						}
					} 
					$aprm=$acor=0;					    						
						//echo '<td align="center" class="Es2">';
					if ($sint>0) {
							/*if ($rexam) echo 'Exim.';
							else echo $notexa;*/
						$porexa=0;
					} 
		//			echo '<td width="12%" align="center" class="Es2">';
					if ($sint>0 && !$rexam) {
						$pro1=round(((($anu*(100-$sint))/100)),2);						
						$pro2=round((($notexa*$sint)/100),2);						
						$fin=sprintf("%1.1f",round(($pro1+$pro2),1));
					} else  $fin=$anu;
		//			echo '<td width="23%" class="Es2">';
						
					if ($cdss==13 || $cdss==2673) {
						$re1=$prf1;
						$re2=$prf2;
						$re3=$prf3;
						$rea=$anu;
					}
					
				} else {
							$aprom1+=$ntprom1; $acorr1+=$corr1;
							$aprom2+=$ntprom2; $acorr2+=$corr2;
							$aprom3+=$ntprom3; $acorr3+=$corr3;
							$porsub +=$prss; 
							$prha+=$pps;
		   					if ($porsub> 95) {
								$porsub=0;							
							//	$sbs_a=$rpr["subsemel"];
		  	     			//	$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs_a'";
          	 				//	$ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
							//	echo '<tr><td class="Es2">';echo '&nbsp;&nbsp;&nbsp;&nbsp;SECTOR - ';
							//	echo $rsbs["nomsubs"];
								 ++$capto;

								//echo '<td align="center" class="Es2" >';		
								if ($acorr1>0) {
									$prf1=round($aprom1/$acorr1,1);
								    $prf1=sprintf("%1.1f",$prf1); //echo $aprom1.' - '.$acorr1; 
								} 
								//echo '<td align="center" class="Es2" >';		
								if ($acorr2>0) {
									$prf2=round($aprom2/$acorr2,1);
								    $prf2=sprintf("%1.1f",$prf2); //echo $aprom2.' - '.$acorr2; 
								} 
								//echo '<td align="center" class="Es2" >';		
								if ($acorr3>0) {
									$prf3=round($aprom3/$acorr3,1);
								    $prf3=sprintf("%1.1f",$prf3); //echo $aprom3.' - '.$acorr3; 
								}
								$aprom1=$acorr1=$aprom2=$acorr2=$aprom3=$acorr3=$porsub=$prha=0;
								if ($prf1>0) {
								    if ($infpro==1) { $gprm1+=$prf1; ++$gcor1;	  }
									$aprm+=$prf1; ++$acor;	
								} 
								if ($prf2>0) {
								    if ($infpro==1) { $gprm2+=$prf2; ++$gcor2;	  }
									$aprm+=$prf2; ++$acor;	
								} 
								if ($prf3>0) {
								    if ($infpro==1) { $gprm3+=$prf3; ++$gcor3;	  }
									$aprm+=$prf3; ++$acor;	
								} 
								$nt1=$nt2=$nt3=$prf1=$prf2=$prf3=0;
								//echo '<td align="center" class="Es2">';
								if ($acor>0) {
									//echo '---'.$aprm.'-'.$acor.'---';

								    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
									//echo '***'.$anu.'***';
									if ($anu>0) {
										$ganu+=$anu; ++$gcan;
									}
								} 
								$aprm=$acor=0;					    						
								//echo '<td align="center" class="Es2">';
					//			echo '<td align="center" class="Es2">';
								if ($porexa>0 && !$rexam) {
									$pro1=round(((($anu*(100-$porexa))/100)),2);						
									$pro2=round((($notexa*$porexa)/100),2);	
									//echo $pro1.'-'.$pro2.'-';					
									$fin=sprintf("%1.1f",round(($pro1+$pro2),1)); $porexa=0;
									//echo '---'.$pro1.'-'.$pro2.'---';

								} else  $fin=sprintf("%1.1f", $anu);
					//			echo '<td width="40%" class="Es2">';
								
								if ($fin) {
									$gfin+=$fin; ++$cfin;
									
								}
								$porexa=0;
								
							} 
				}
			  }	
//******************************************************
 			// echo '<td class="acta7b"><div align="center" >';
				 		if ($fin) { //echo $prf.'-'.$prf2;
							$pgen=$fin;
							//elseif (substr($pgen,2,1)==9) { $pgen+=0.1; } 
							
						    if ($gendif==0 && $pot==0) { $pot=1;				     
								 for ($salfo;$salfo<13;++$salfo) { 
									 echo '<td class="acta7b'.$kk.'">&nbsp;';		 
								 }
							}
							//echo $subsemel.'/'.$subsec[$salfo];
							//echo '<td class="acta7b"><div align="center" >'.$subsemel.'-'.$subsec[$salfo];
							if ($subsemel!=$subsec[$salfo]) {
								for ($salfo; $subsemel!=$subsec[$salfo]; ++$salfo) echo '<td class="acta7b'.$kk.'">&nbsp;';
							}
							echo '<td class="acta7b'.$kk.'"><div align="center" >';++$salfo;
							echo $pgen=sprintf("%1.1f",$pgen); 
							if ($pgen<4) { ++$rojo; 
									   if ($cdss==14 || $cdss==15 || $cdss==27) ++$critica;
									}			
							$acug+=$pgen; $ccg+=1;
				       } 
			
					   
					   
		 }} else $ccg=0;
		 }
		 if ($salfo==0) $salfo=1;
		 for ($salfo;$salfo<25;++$salfo) {
			 echo '<td  class="acta7b'.$kk.'">.&nbsp;';		 
		 }
		 echo '<td class="acta7'.$kk.'"><div align="center" >';
		 if ($ccg>0) {
		 	echo $ppgg=sprintf("%1.1f", round($acug/$ccg,1));
		 }else{ echo '&nbsp;';}
		 
         $lsql="SELECT * FROM libro where codcurl='$cur' AND codalul='$codalu' AND codsubsl='13'";
       	 $resl=mysql_db_query($base,$lsql); 
		 $rpr=mysql_fetch_array($resl);
		 echo '<td class="acta7'.$kk.'"><div align="center" >';
		 if (substr($rpr["codcurl"],0,3)==110) {
		 	  $relg=$arel=$ran=$rea=$pro1=$pro2=$ntprom1=$ntprom2=$ntprom3=$corr1=$corr2=$corr3=0;

			 for ($ica=1;$ica<11;$ica++) {
	
				 $nota1=vernota($rpr,$ica,1,$numcon);
				 if ($nota1>0) { $ntprom1+=$nota1; ++$corr1;}
	
				 $nota2=vernota($rpr,$ica,2,$numcon);
				 if ($nota2>0) { $ntprom2+=$nota2; ++$corr2;}
	
				 $nota3=vernota($rpr,$ica,3,$numcon);
				 if ($nota3>0) { $ntprom3+=$nota3; ++$corr3;}
	
			}
			 if ($corr1>0) { 
				$nt1=round ($ntprom1/$corr1,1);	$re1=sprintf("%1.1f", $nt1); 
				$relg+=$nt1; ++$arel;
			 } 
			 if ($corr2>0) { 
				$nt2=round ($ntprom2/$corr2,1);	$re2=sprintf("%1.1f", $nt2);
				$relg+=$nt2; ++$arel;
			 } 
			 if ($corr3>0) { 
				$nt3=round ($ntprom3/$corr3,1);	$re3=sprintf("%1.1f", $nt3);
				$relg+=$nt3; ++$arel;
			 } 
			 if ($rpr["prusintl"]) {
			 	$prsi=$rpr["prusintl"];
				 $examsql="SELECT * FROM examen where cur='$codcur' AND alu='$codalu' AND asi='13' ";
				 $resexam=mysql_db_query($base,$examsql); 
				 $rexam=mysql_fetch_array($resexam);
			 	if ($rexam) {
				    $rea=$ran=round ($relg/$arel,1);	$rea=sprintf("%1.1f", $rea);
				} else {
					$exare=$rpr["nota3s"];
				    $ran=round ($relg/$arel,1);	  $ran=sprintf("%1.1f", $ran);
	
					$pro1=round(((($ran*(100-$prsi))/100)),2);						
					$pro2=round((($exare*$prsi)/100),2);	
					$rea=sprintf("%1.1f",round(($pro1+$pro2),1));
				}
			 } else {
			    $rea=$ran=round ($relg/$arel,1);	$rea=sprintf("%1.1f", $rea);
			 }
		 
		 
		 
		 } 
			 if ($rea > 0)	 echo $prel=concepto($rea); 
			 else echo '&nbsp;';
		  
		 $rep=0;
		 if ($cte==110) {
		    if ($rojo==1 && $ppgg<4.5) $rep=1;
			elseif ($rojo==2 && $ppgg<5) $rep=1;
				elseif ($rojo>2) $rep=1;
		 } elseif ($cte==310) {
		 		   if ($cnc<3) {
					    if ($rojo==1 && $ppgg<4.5) $rep=1;
						elseif ($rojo==2 && $ppgg<5) $rep=1;
							elseif ($rojo>2) $rep=1;				   
				   } else {
				   		    if ($rojo==1 && $ppgg<4.5) $rep=1;
							elseif ($rojo==2 && $critica==0 && $ppgg<5) $rep=1;
								 elseif ($rojo==2 && $critica==1 && $ppgg<5.5) $rep=1;
									 elseif ($rojo==2 && $critica==2 && $ppgg<5.5) $rep=1;								 	
										elseif ($rojo>2) $rep=1;
				   }				 
		 		}
		 //echo '('.$rojo.'-'.$ppgg.')';
         $asisql="SELECT * FROM inasistencia where aluina='$codalu'
     		       ORDER BY  fecina";
       	 $resasi=mysql_db_query($base,$asisql);  $ina1=$ina2=$ina3=0;		 
		 while ($rasi=mysql_fetch_array($resasi)) {
			 if ($rasi["fecina"]>=$fini1 && $rasi["fecina"]<=$finf1) ++$ina1;
			 if ($rasi["fecina"]>=$fini2 && $rasi["fecina"]<=$finf2) ++$ina2;
			 if ($rasi["fecina"]>=$fini3 && $rasi["fecina"]<=$finf3) ++$ina3;
		 }		
		 $rep2=0;
		 		 	 $uni=$trb1+$trb2+$trb3;
			 if ($uni)
		 		 $porasg=sprintf("%3.0f",((($trb1+$trb2+$trb3)-($ina1+$ina2+$ina3))*100)/($trb1+$trb2+$trb3));
			 else echo 'ERR';
/*
	     if ($cte==510 && $porasg<85 && $cermed==0 && $rep==0) { 
			 $rep2=1;
		 } elseif ($porasg<80 && $cermed==0 && $rep==0) { 
			 $rep2=1;
		 }
*/		 
		 $comi='&nbsp;';
		 if ($cte==510 && $cnc<3) {
		    if ($rojo==1 && $ppgg>=4.5) $comi.='Art.23,Nº1 L.B ';
			elseif ($rojo==2 && $ppgg>=5 && $cermed==1) $comi.='Art.23,Nº1 L.C ';
			if ($cermed==1) $comi.='Art.23, Nº2';
		 } elseif ($cte==510 && $cnc>2) {
		 		if ($rojo==1 && $ppgg>=4.5) $comi='Art.Nº5, L.B ';
					elseif ($rojo==2 && $critica==0 && $ppgg>=5) $comi='Art.Nº5, L.C ';
						 elseif ($critica==1 && $rojo==0 && $ppgg>=5.5) $comi='Art.Nº5, L.C ';
							 elseif ($critica==1 && $rojo==2 && $ppgg>=5.5) $comi='Art.Nº5, L.C ';								 								
							 	elseif ($critica==2 && $rojo==2 && $ppgg>=5.5) $comi='Art.Nº5, L.C ';
									if ($cermed==1) $comi.='Art.Nº12, L.J ';
			} elseif ($cte==361) {
				if ($porasg<80 && $rep==0) $comi='Art.9, Parr.3';}
									
		 echo '<td class="acta7'.$kk.'"><div align="center" >';
		 if ($retiro==0) {
		 	 $uni=$trb1+$trb2+$trb3;
			 if ($uni)
		 		echo $porasg=sprintf("%3.0f",((($trb1+$trb2+$trb3)-($ina1+$ina2+$ina3))*100)/($trb1+$trb2+$trb3)).'%';
			 else echo 'ERR';

		 } else echo '&nbsp;';
		 echo '<td class="acta7'.$kk.'"><div align="center" >';
		 if ($retiro!=0) {echo 'Y';
		 	if ($sex=="M") --$m4m; else --$m4f;
			if (substr($row["fecret_al"],5,2)>4) { if ($sex=="M") ++$m3m; else ++$m3f; }		           
		 } elseif ($rep==1 || $rep2==1) { echo "R";
		 					if ($sex=="M" && $rep==1 || $rep2==1) ++$m8m; else ++$m8f;
		  	  		 		if ($rep2==0 && $rep==1) { if ($sex=="M") ++$m7m; else ++$m7f;	} 
							else{ if ($sex=="M") ++$m6m; else ++$m6f;	}
			   		      } else { echo 'P'; if ($sex=="M") ++$m5m; else ++$m5f;   }
					  
         $sqlo="SELECT * FROM observa where codalu='$codalu'";
       	 $reslo=mysql_db_query($base,$sqlo); 
		 $rob=mysql_fetch_array($reslo);
		 if ($rob) $comi=$rob["observa"];
		 
		/* echo '<td class="acta7'.$kk.'"><div align="center" >';
		 if ($rpr["pran"] > 0)	 echo $prel=concepto($rpr["pran"]); */
		 echo '<td class="acta7a'.$kk.'"><div align="center" >';
		 
		 if ($retiro!=0) echo cambia_normal($row["fecret_al"]);
		 else echo $comi;
		 	  //else echo '&nbsp;';
			  
		 if ($usua==42) {
		 		echo '<tr><td class="acta9"colspan="35"> Situación Final: &nbsp;&nbsp;P=Promovido  &nbsp;&nbsp;R=Reprobado  &nbsp;&nbsp;Y=Retirado &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sexo: 1=Hombre  &nbsp;&nbsp;2=Mujer'; 
				echo '</table>';			 
		        echo '<H1 class=SaltoDePagina> </H1>'; 
				echo '<br><br><br>';
				if ($cnc==3 && $cte>309 || $cnc==4 && $cte>309) {
					echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
					echo '<tr><td rowspan="2" class="acta8"><div align="center">Nº'; 
					echo '<td rowspan="2" class="acta8"><div align="center">NOMINA DE ALUMNOS'; 
					echo '<td rowspan="2" class="acta8"><div align="center">R.U.N.'; 
					echo '<td rowspan="2" class="acta6"><div align="center"><br>S<br>E<br>X<br>O<br>'; 
					echo '<td rowspan="2" class="acta6"><div align="center">FECHA DE<br>NACIMIENTO'; 
					echo '<td rowspan="2" class="acta81"><div align="center">COMUNA DE<br>RESIDENCIA'; 
					echo '<td colspan="12" class="acta8na"><div align="center">FORMACION GENERAL'; 
					echo '<td colspan="12" class="acta8"><div align="center">FORMACION DIFERENCIADA'; 
					echo '<td rowspan="2" class="acta6"><div align="center">Promedio<br>General'; 
					echo '<td rowspan="2" class="acta6a"><div align="center">Religión'; 
					echo '<td rowspan="2" class="acta6a"><div align="center">Porcentaje<br>de<br>Asistencia'; 
					echo '<td rowspan="2" class="acta6a"><div align="center">Situación <br>Final'; 
					echo '<td rowspan="2" class="acta81"><div align="center">OBSERVACIONES'; 

					echo '<tr>'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;1&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;2&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;3&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;4&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;5&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;6&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;7&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;8&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;9&nbsp;&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;10&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;11&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;12&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;13&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;14&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;15&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;16&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;17&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;18&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;19&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;20&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;21&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;22&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;23&nbsp;'; 
					echo '<td class="acta8na"><div align="center">&nbsp;24&nbsp;'; 
			} else {
						echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
						echo '<tr><td class="acta8"><div align="center">Nº'; 
						echo '<td class="acta8"><div align="center">NOMINA DE ALUMNOS'; 
						echo '<td class="acta8"><div align="center">R.U.N.'; 
						echo '<td class="acta6"><div align="center"><br>S<br>E<br>X<br>O<br>'; 
						echo '<td class="acta6"><div align="center">FECHA DE<br>NACIMIENTO'; 
						echo '<td class="acta81"><div align="center">COMUNA DE<br>RESIDENCIA'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;1&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;2&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;3&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;4&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;5&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;6&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;7&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;8&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;9&nbsp;&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;10&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;11&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;12&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;13&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;14&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;15&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;16&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;17&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;18&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;19&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;20&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;21&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;22&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;23&nbsp;'; 
						echo '<td class="acta8na"><div align="center">&nbsp;24&nbsp;'; 
						echo '<td class="acta6"><div align="center">Promedio<br>General'; 
						echo '<td class="acta6a"><div align="center">Religión'; 
						echo '<td class="acta6a"><div align="center">Porcentaje<br>de<br>Asistencia'; 
						echo '<td class="acta6a"><div align="center">Situación <br>Final'; 
						echo '<td class="acta81"><div align="center">OBSERVACIONES'; 
					}
		 }

}
		 $sal=$usua;

if ($sal<42) {
	 for ($sal++;$sal<42;++$sal) {
		 echo '<tr><td class="acta7"><div align="center" >'.$sal; 
		 echo '<td class="acta7">&nbsp;&nbsp;&nbsp;***********************************************************'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7a">&nbsp;'; 
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7a">&nbsp;'; 
	 }
		 echo '<tr><td class="acta7ray"><div align="center" >'.$sal; 
		 echo '<td class="acta7ray">&nbsp;&nbsp;&nbsp;***********************************************************'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7aray">&nbsp;'; 
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7aray">&nbsp;'; 
		 echo '<tr><td class="acta9"colspan="35"> Situación Final: &nbsp;&nbsp;P=Promovido  &nbsp;&nbsp;R=Reprobado  &nbsp;&nbsp;Y=Retirado &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sexo: 1=Hombre  &nbsp;&nbsp;2=Mujer'; 
				echo '</table>';			 
		        echo '<H1 class=SaltoDePagina> </H1>'; 
				echo '</table><br>';
				/*
if ($cnc==3 && $cte>309 || $cnc==4 && $cte>309) {
echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td rowspan="2" class="acta8"><div align="center">Nº'; 
echo '<td rowspan="2" class="acta8"><div align="center">NOMINA DE ALUMNOS'; 
echo '<td rowspan="2" class="acta8"><div align="center">R.U.N.'; 
echo '<td rowspan="2" class="acta6"><div align="center"><br>S<br>E<br>X<br>O<br>'; 
echo '<td rowspan="2" class="acta6"><div align="center">FECHA DE<br>NACIMIENTO'; 
echo '<td rowspan="2" class="acta81"><div align="center">COMUNA DE<br>RESIDENCIA'; 
echo '<td colspan="12" class="acta8na"><div align="center">FORMACION GENERAL'; 
echo '<td colspan="12" class="acta8"><div align="center">FORMACION DIFERENCIADA'; 
echo '<td rowspan="2" class="acta6"><div align="center">Promedio<br>General'; 
echo '<td rowspan="2" class="acta6a"><div align="center">Religión'; 
echo '<td rowspan="2" class="acta6a"><div align="center">Porcentaje<br>de<br>Asistencia'; 
echo '<td rowspan="2" class="acta6a"><div align="center">Situación <br>Final'; 
echo '<td rowspan="2" class="acta81"><div align="center">OBSERVACIONES'; 

echo '<tr>'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;1&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;2&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;3&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;4&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;5&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;6&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;7&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;8&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;9&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;10&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;11&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;12&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;13&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;14&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;15&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;16&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;17&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;18&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;19&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;20&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;21&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;22&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;23&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;24&nbsp;'; 

} else {
echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta8"><div align="center">Nº'; 
echo '<td class="acta8"><div align="center">NOMINA DE ALUMNOS'; 
echo '<td class="acta8"><div align="center">R.U.N.'; 
echo '<td class="acta6"><div align="center"><br>S<br>E<br>X<br>O<br>'; 
echo '<td class="acta6"><div align="center">FECHA DE<br>NACIMIENTO'; 
echo '<td class="acta81"><div align="center">COMUNA DE<br>RESIDENCIA'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;1&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;2&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;3&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;4&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;5&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;6&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;7&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;8&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;&nbsp;9&nbsp;&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;10&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;11&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;12&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;13&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;14&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;15&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;16&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;17&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;18&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;19&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;20&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;21&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;22&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;23&nbsp;'; 
echo '<td class="acta8na"><div align="center">&nbsp;24&nbsp;'; 
echo '<td class="acta6"><div align="center">Promedio<br>General'; 
echo '<td class="acta6a"><div align="center">Religión'; 
echo '<td class="acta6a"><div align="center">Porcentaje<br>de<br>Asistencia'; 
echo '<td class="acta6a"><div align="center">Situación <br>Final'; 
echo '<td class="acta81"><div align="center">OBSERVACIONES'; 

}*/
}
/*
	 for ($sal++;$sal<45;++$sal) {
		 echo '<tr><td class="acta7"><div align="center" >'.$sal; 
		 echo '<td class="acta7">&nbsp;&nbsp;&nbsp;***********************************************************'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7a">&nbsp;'; 
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7b">&nbsp;';
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7">&nbsp;'; 
		 echo '<td class="acta7a">&nbsp;'; 
	 }
		 echo '<tr><td class="acta7ray"><div align="center" >'.$sal; 
		 echo '<td class="acta7ray">&nbsp;&nbsp;&nbsp;***********************************************************'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7aray">&nbsp;'; 
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7bray">&nbsp;';
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7ray">&nbsp;'; 
		 echo '<td class="acta7aray">&nbsp;'; 
		 echo '<tr><td class="acta9"colspan="35"> Situación Final: &nbsp;&nbsp;P=Promovido  &nbsp;&nbsp;R=Reprobado  &nbsp;&nbsp;Y=Retirado &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sexo: 1=Hombre  &nbsp;&nbsp;2=Mujer'; 
echo '</table><br>';
*/
echo '<table width="98%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr valign="top"><td>'; 
echo '<table width="100%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta8"><div align="center">Nº<br>SUBSECTOR'; 
echo '<td class="acta8"><div align="center">SUBSECTORES DE APRENDIZAJE'; 
echo '<td class="acta8"><div align="center">NOMBRE DEL PROFESOR'; 
echo '<td class="acta8"><div align="center">R.U.N.'; 
echo '<td class="acta8"><div align="center">TITULADO /<br>HABILITADO'; 
echo '<td class="acta81"><div align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;FIRMA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; '; 
for ($sal=1;$sal<25;++$sal) {
	$sbs=$subsec[$sal]; 
    if ($sbs==13 && $cte==110) { }
	else {
	$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs'";
    $ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
	
	if ($sbs==613) { $sbs=513;}
	if ($sbs==13 && $cte==310) { $rnom='CIENCIA TEOLOGICA Y ETICA';} else { $rnom=$rsbs["nomsubs"];}
	
	$sqlpru="SELECT * FROM prueba where codcurp='$cur' AND subseme='$sbs' ORDER BY nrosubs";
	$respru=mysql_db_query($base,$sqlpru); $rpru=mysql_fetch_array($respru); $prof=$rpru["codprop"];
	$sqlpro="SELECT * FROM profesor where cod_pr='$prof'";
	$respro=mysql_db_query($base,$sqlpro); $rpro=mysql_fetch_array($respro);

	echo '<tr><td class="acta7"><div align="center">'.$sal; 
	echo '<td class="acta7">&nbsp;&nbsp;'.$rnom;
	echo '<td class="acta7">&nbsp;&nbsp;'.$rpro["nom_pr"].' '.$rpro["appat_pr"].' '.$rpro["apmat_pr"]; 
	echo '<td class="acta7"><div align="center">&nbsp;'.$rpro["rut_pr"]; 
	echo '<td class="acta7"><div align="center">&nbsp;'.$rpro["tit_pr"]; 
	echo '<td class="acta7a">&nbsp;'; 
	}
}
	$sbs='13';
	$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs'";
    $ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
	
	$sqlpru="SELECT * FROM prueba where codcurp='$cur' AND codsubsp='$sbs'";
	$respru=mysql_db_query($base,$sqlpru); $rpru=mysql_fetch_array($respru); $prof=$rpru["codprop"];
	$sqlpro="SELECT * FROM profesor where cod_pr='$prof'";
	$respro=mysql_db_query($base,$sqlpro); $rpro=mysql_fetch_array($respro);

	echo '<tr><td class="acta7ray"><div align="center">'.$sal; 
	echo '<td class="acta7ray">&nbsp;&nbsp;'.$rsbs["nomsubs"];
	echo '<td class="acta7ray">&nbsp;'.$rpro["nom_pr"].' '.$rpro["appat_pr"].' '.$rpro["apmat_pr"]; 
	echo '<td class="acta7ray"><div align="center">&nbsp;'.$rpro["rut_pr"]; 
	echo '<td class="acta7ray"><div align="center">&nbsp;'.$rpro["tit_pr"]; 
	echo '<td class="acta7aray">&nbsp;'; 
echo '</table><br>';
echo '<table width="100%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta7bray">&nbsp;OBSERVACIONES :'; 
echo '<tr><td class="acta7b"> &nbsp;'; 
echo '<tr><td class="acta7bray">&nbsp;'; 
echo '</table>';
echo '<td>&nbsp;<td>'; 
echo '<table width="100%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta8"><div align="center">RESULTADO GENERAL'; 
echo '<td colspan="3"class="acta81"><div align="center">NUMERO DE ALUMNOS(AS)'; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;&nbsp;1. Matrícula 30 Abril (Inicial)'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m1m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m1f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m1t=$m1m+$m1f; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;&nbsp;2. Ingresos entre el 1º Mayo y 29 Noviembre'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m2m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m2f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m2t=$m2m+$m2f; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;&nbsp;3. Retirados entre el 1º Mayo y 29 Noviembre'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m3m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m3f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m3t=$m3m+$m3f; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;&nbsp;4. Matrícula 30 Noviembre (Final)'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m4m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m4f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m4t=($m4m+$m4f); 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;&nbsp;5. Promovidos'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m5m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m5f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m5t=$m5m+$m5f; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;&nbsp;6. Reprobados por'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 6.1 Inasistencia'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m6m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m6f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m6t=$m6m+$m6f; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 6.2 Rendimiento'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m7m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m7f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m7t=$m7m+$m7f; 
echo '<tr><td class="acta7ray"> &nbsp;'; 
echo '<td class="acta7ray"><div align="center">&nbsp;'; 
echo '<td class="acta7ray"><div align="center">&nbsp;'; 
echo '<td class="acta7aray"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> &nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7"><div align="center">&nbsp;'; 
echo '<td class="acta7a"><div align="center">&nbsp;'; 
echo '<tr><td class="acta7"> <div align="center">TOTAL DE REPROBADOS'; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m8m; 
echo '<td class="acta7"><div align="center">&nbsp;'.$m8f; 
echo '<td class="acta7a"><div align="center">&nbsp;'.$m8t=$m8m+$m8f; 
echo '<tr><td class="acta7ray">&nbsp;'; 
echo '<td class="acta7ray"><div align="center">&nbsp;'; 
echo '<td class="acta7ray"><div align="center">&nbsp;'; 
echo '<td class="acta7aray"><div align="center">&nbsp;'; 
echo '</table><br>';
echo '<table width="100%" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta7b">Notas :'; 
echo '<tr><td class="acta7b">&nbsp;&nbsp;1. Matrícula oficial al 30 de Abril.'; 
echo '<tr><td class="acta7b">&nbsp;&nbsp;2. Alumnos(as) matriculados entre el 1 de Mayo y el 29 de Noviembre.'; 
echo '<tr><td class="acta7b">&nbsp;&nbsp;3. Retirados entre dichas fechas, no tienen calificaciones finales ni situación final.'; 
echo '<tr><td class="acta7b">&nbsp;&nbsp;4. Matrícula Final.'; 
echo '<tr><td class="acta7b">&nbsp;&nbsp;5. Promovidos o Aprobados, según exigencias de promoción vigente.'; 
echo '<tr><td class="acta7b">&nbsp;&nbsp;6. Número de Alumnos(as) que no cumplen con las exigencias de promoción.'; 
echo '</table><br><br><br>';
echo '<tr valign="top"><td colspan="3">&nbsp;<br>'; 
echo '<table width="98%" align="center" border="0" cellpadding="0" cellspacing="0">';											
echo '<tr><td class="acta9"><div align="center">'.$encac; 
echo '<td class="acta9"><div align="center">'.$nmpr; 
echo '<tr><td class="acta9a"><div align="center">&nbsp;&nbsp;&nbsp;NOMBRE Y FIRMA DEL ENCARGADO(A) DE LA CONFECCION DEL ACTA&nbsp;&nbsp;&nbsp;'; 
echo '<td class="acta9a"><div align="center">&nbsp;&nbsp;&nbsp;NOMBRE Y FIRMA PROFESOR(A) JEFE&nbsp;&nbsp;&nbsp;'; 
echo '<tr><td>&nbsp;<td>&nbsp;<tr><td>&nbsp;<td>&nbsp;<tr><td>&nbsp;<td>&nbsp;'; 
echo '<tr><td colspan="2" class="acta9"><div align="center">'.$nmdir; 
echo '<tr><td colspan="2" class="acta9a"><div align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;NOMBRE&nbsp; Y&nbsp; FIRMA&nbsp; DEL&nbsp; DIRECTOR(A)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; 

echo '</table>';
echo '</table><br><br>';

?>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
}
//-->
</script>
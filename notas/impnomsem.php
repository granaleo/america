<html>
<head>
<title>Informe Detallado de Notas del Curso</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<? //<LINK href="estilo.css" rel=stylesheet > ?>
 <style type="text/css">
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
<!--
.Estilo1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 25px;
	color: #615C96;
}
.Estilo11 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #615C96;
}
.Estilo12 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #615C96;
}
.Estilo2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #494673;
	border: 1px solid #494673;
	border-top-width: 1px;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-left-width: 1px;
	border-top-style: solid;
	border-right-style: solid;
	border-bottom-style: solid;
	border-left-style: solid;
	border-top-color: #494673;
	border-right-color: #494673;
	border-bottom-color: #494673;
	border-left-color: #494673;
	
}
.Es2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #494673;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-right-style: solid;
	border-bottom-style: solid;
	border-right-color: #494673;
	border-bottom-color: #494673;
	
}
.Est3 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #494673;
}
.Est4 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
	color: #494673;
}
.Est5 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 8px;
	color: #494673;
}
-->

</STYLE>
</head>


<?php

include('sqlconect.php'); include('fecha.php');

function concepto($not) {
 	$sal=$not;
	if ($not==0) $sal="";
	elseif ($not>0 && $not<3.8) $sal="I";
	      elseif ($not>3.8 && $not<4.6) $sal="S";
		      elseif ($not>4.6 && $not<5.8) $sal="B";
			      elseif ($not>5.8 ) $sal="MB";			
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
           case 11: $nota=$vec["prm1"];  break 2;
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
           case 11: $nota=$vec["prm2"];  break 2;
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
           case 11: $nota=$vec["prm3"];  break 2;
  		  }

}
return $nota;
}
$sqlin = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$anno=$rowin["ano_par"];
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$cdad=$rowin["cdad1"];
if ($seme==1)     { $fini=$rowin["fecsem1"]; $finf=$rowin["fecfin1"]; $ffor=$rowin["fecin1"]; }
elseif ($seme==2) { $fini=$rowin["fecsem2"]; $finf=$rowin["fecfin2"]; $ffor=$rowin["fecin2"]; }
elseif ($seme==3) { $fini=$rowin["fecsem3"]; $finf=$rowin["fecfin3"]; $ffor=$rowin["fecin3"]; }

//echo $fini.' - ' .$finf.' - ' .$ffor.' - ';
$nmdir=$rowin["nomd1"].', '.$rowin["appatd1"].' '.$rowin["apmatd1"];
$mes = array("01"  =>"Enero"      ,"Enero"      => "01", 
			 "02"  =>"Febrero"    ,"Febrero"    => "02", 
			 "03"  =>"Marzo"      ,"Marzo"      => "03", 
			 "04"  =>"Abril"      ,"Abril"      => "04", 
			 "05"  =>"Mayo"       ,"Mayo"       => "05", 
			 "06"  =>"Junio"      ,"Junio"      => "06", 
			 "07"  =>"Julio"      ,"Julio"      => "07", 
			 "08"  =>"Agosto"     ,"Agosto"     => "08", 
			 "09"  =>"Septiembre" ,"Septiembre" => "09", 
			 "10"  =>"Octubre"    ,"Octubre"    => "10", 
			 "11"  =>"Noviembre"  ,"Noviembre"  => "11", 
			 "12"  =>"Diciembre"  ,"Diciembre"  => "12"); 
$paso=1;
  for ($a=1;$a<$co;$a++){
     switch ($a) {
        case 1:   $codalu=$codalu1;  if (isset($che1))$nro=$che1; else $nro=0;  break;
        case 2:   $codalu=$codalu2;  if (isset($che2))$nro=$che2; else $nro=0; break;
        case 3:   $codalu=$codalu3;  if (isset($che3))$nro=$che3; else $nro=0; break;
        case 4:   $codalu=$codalu4;  if (isset($che4))$nro=$che4; else $nro=0; break;
        case 5:   $codalu=$codalu5;  if (isset($che5))$nro=$che5; else $nro=0; break;
        case 6:   $codalu=$codalu6;  if (isset($che6))$nro=$che6; else $nro=0; break;
        case 7:   $codalu=$codalu7;  if (isset($che7))$nro=$che7; else $nro=0; break;
        case 8:   $codalu=$codalu8;  if (isset($che8))$nro=$che8; else $nro=0; break;
        case 9:   $codalu=$codalu9;  if (isset($che9))$nro=$che9; else $nro=0; break;
        case 10:  $codalu=$codalu10; if (isset($che10))$nro=$che10; else $nro=0; break;
        case 11:  $codalu=$codalu11; if (isset($che11))$nro=$che11; else $nro=0; break;
        case 12:  $codalu=$codalu12; if (isset($che12))$nro=$che12; else $nro=0; break;
        case 13:  $codalu=$codalu13; if (isset($che13))$nro=$che13; else $nro=0; break;
        case 14:  $codalu=$codalu14; if (isset($che14))$nro=$che14; else $nro=0; break;
        case 15:  $codalu=$codalu15; if (isset($che15))$nro=$che15; else $nro=0; break;
	    case 16:  $codalu=$codalu16; if (isset($che16))$nro=$che16; else $nro=0; break;
  	    case 17:  $codalu=$codalu17; if (isset($che17))$nro=$che17; else $nro=0; break;
	    case 18:  $codalu=$codalu18; if (isset($che18))$nro=$che18; else $nro=0; break;
	    case 19:  $codalu=$codalu19; if (isset($che19))$nro=$che19; else $nro=0; break;
	    case 20:  $codalu=$codalu20; if (isset($che20))$nro=$che20; else $nro=0; break;
	    case 21:  $codalu=$codalu21; if (isset($che21))$nro=$che21; else $nro=0; break;
	    case 22:  $codalu=$codalu22; if (isset($che22))$nro=$che22; else $nro=0; break;
	    case 23:  $codalu=$codalu23; if (isset($che23))$nro=$che23; else $nro=0; break;
	    case 24:  $codalu=$codalu24; if (isset($che24))$nro=$che24; else $nro=0; break;
	    case 25:  $codalu=$codalu25; if (isset($che25))$nro=$che25; else $nro=0; break;
	    case 26:  $codalu=$codalu26; if (isset($che26))$nro=$che26; else $nro=0; break;
	    case 27:  $codalu=$codalu27; if (isset($che27))$nro=$che27; else $nro=0; break;
	    case 28:  $codalu=$codalu28; if (isset($che28))$nro=$che28; else $nro=0; break;
	    case 29:  $codalu=$codalu29; if (isset($che29))$nro=$che29; else $nro=0; break;
	    case 30:  $codalu=$codalu30; if (isset($che30))$nro=$che30; else $nro=0; break;
	    case 31:  $codalu=$codalu31; if (isset($che31))$nro=$che31; else $nro=0; break;
	    case 32:  $codalu=$codalu32; if (isset($che32))$nro=$che32; else $nro=0; break;
	    case 33:  $codalu=$codalu33; if (isset($che33))$nro=$che33; else $nro=0; break;
	    case 34:  $codalu=$codalu34; if (isset($che34))$nro=$che34; else $nro=0; break;
	    case 35:  $codalu=$codalu35; if (isset($che35))$nro=$che35; else $nro=0; break;
	    case 36:  $codalu=$codalu36; if (isset($che36))$nro=$che36; else $nro=0; break;
	    case 37:  $codalu=$codalu37; if (isset($che37))$nro=$che37; else $nro=0; break;
	    case 38:  $codalu=$codalu38; if (isset($che38))$nro=$che38; else $nro=0; break;
	    case 39:  $codalu=$codalu39; if (isset($che39))$nro=$che39; else $nro=0; break;
	    case 40:  $codalu=$codalu40; if (isset($che40))$nro=$che40; else $nro=0; break;				  
	    case 41:  $codalu=$codalu41; if (isset($che41))$nro=$che41; else $nro=0; break;				  
	    case 42:  $codalu=$codalu42; if (isset($che42))$nro=$che42; else $nro=0; break;				  
	    case 43:  $codalu=$codalu43; if (isset($che43))$nro=$che43; else $nro=0; break;				  
	    case 44:  $codalu=$codalu44; if (isset($che44))$nro=$che44; else $nro=0; break;				  
	    case 45:  $codalu=$codalu45; if (isset($che45))$nro=$che45; else $nro=0; break;				  
	    case 46:  $codalu=$codalu46; if (isset($che46))$nro=$che46; else $nro=0; break;				  
	    case 47:  $codalu=$codalu47; if (isset($che47))$nro=$che47; else $nro=0; break;				  
	    case 48:  $codalu=$codalu48; if (isset($che48))$nro=$che48; else $nro=0; break;				  
	    case 49:  $codalu=$codalu49; if (isset($che49))$nro=$che49; else $nro=0; break;				  
	    case 50:  $codalu=$codalu50; if (isset($che50))$nro=$che50; else $nro=0; break;				  
	    case 51:  $codalu=$codalu51; if (isset($che51))$nro=$che51; else $nro=0; break;				  
	    case 52:  $codalu=$codalu52; if (isset($che52))$nro=$che52; else $nro=0; break;				  
	    case 53:  $codalu=$codalu53; if (isset($che53))$nro=$che53; else $nro=0; break;				  
	    case 54:  $codalu=$codalu54; if (isset($che54))$nro=$che54; else $nro=0; break;				  
	    case 55:  $codalu=$codalu55; if (isset($che55))$nro=$che55; else $nro=0; break;				  
     }
	 if ($nro==1) {
	 	 //echo $a.' '.$codalu.' '.'<br>';
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;

		 $ssql = "SELECT * FROM alumnos WHERE iden_al='$codalu'"; 
		 $result=mysql_db_query($base,$ssql);
		 $row=mysql_fetch_array($result);
  	 	 $ape=$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"]; 
		 $nrl=$row["nrolis_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"];
		 $rutt=$row["rut_al"];
		 //number_format($a ,2 , "," ,".")
		 $rut1=number_format(substr($rutt,0,strpos($rutt,'-')),0 , "," ,".").substr($rutt,strpos($rutt,'-'));
		 //$ina=$row["inasis_al"];$atr=$row["atraso_al"];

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
 	     $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cgr' AND letcur_c='$cle'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	 	 $nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"];
		 if ($row["sexo_al"]=="M") $sex='Alumno : ';
		 else  $sex='Alumna : '; 

 	     $prsql="SELECT * FROM profesor where cod_pr='$codp'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		 $nmpr=$rpr["nom_pr"].', '.$rpr["appat_pr"].' '.$rpr["apmat_pr"];
         echo '<table width="96%" border="0" cellspacing="1">';
		 echo '<tr><td width="20%" rowspan="6"><div align="center" ><img src="images/insignia.gif">'; //<img src="images/logo.gif" width="80" height="110"> ';
		 echo '<td align="right" valign="top" class="Estilo1"><strong>'.$nomin;
		 echo '<tr><td align="right" valign="top" class="Estilo11">INTER MEDIUM MONTIUM PERTRANSIBUNT AQUAE';
		 echo '<tr><td align="right" valign="top" class="Estilo11">';
		 echo '<tr><td>&nbsp;'; //.$comin;

		 echo '<tr><td  align="center" class="Estilo1" height="66" valign="bottom">INFORME TRIMESTRAL<br><span  class="Estilo11">';
 		switch($seme) { 
       	 case 1: echo '1er Trimestre'; break;
       	 case 2: echo '2do Trimestre'; break;
       	 case 3: echo '3er Trimestre'; break;
	    }
		 echo '</table><br>';

         echo '<table width="90%" align="center" border="0" cellspacing="1">';
		 echo '<tr><td  class="Estilo12">'.$sex.$ape;
		 echo '<td class="Estilo12">Rut : '.$rut1;
		 echo '<tr><td  class="Estilo12">Curso : '.$nmc;
		 echo '<td class="Estilo12">Año Escolar : '.$anno;
		 echo '</table><br>';
         echo '<table width="94%" class="Estilo2" align="center" border="0" cellpadding="0" cellspacing="0">';
		 echo '<tr><td  class="Es2" valign="middle">';
         echo '&nbsp;DESCRIPCION DEL SUBSECTOR<td  class="Es2" >&nbsp;&nbsp; 1&nbsp;&nbsp;<td  class="Es2">&nbsp;&nbsp; 2&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 3&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 4&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 5&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 6&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 7&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 8&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp; 9&nbsp;&nbsp;<td class="Es2">&nbsp;&nbsp;10&nbsp;&nbsp;<td align="center" class="Es2">Promedio<br>Subsector<td  class="Es2" align="center">Promedio<br>General';
         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu'
     		       ORDER BY  nrosubl";
       	 $resl=mysql_db_query($base,$lsql); $gcor=$gprm=$sprm=$porsub=$prha=$rpm=$nt=$prf=$cor=0.0; $capo=$paco=0;$capto=0;
		 $aprom=$acorr=$porsub=$prha=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			if ($rpr["codsubsl"]==170 && substr($rpr["codcurl"],0,3)==110) {
			}else {
			 ++$capto;
		     ++$paco;$nots=$corr=0; $ntprom=0;
			 echo '<tr><td class="Es2">';
			 $prss=$rpr["porsubl"];
			 $sint=$rpr["prusintl"];

			 $cor=$nt=$prf=0;
   			 $cdss=$rpr["codsubsl"];
	 		 $ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cgr' AND letcu_sc='$cle' AND
                                          codss_sc='$cdss'"; 
			 $sres=mysql_db_query($base,$ssql);
			 $rows=mysql_fetch_array($sres);
			 $numcon=$rows["numcon_sc"];
			 $infpro=$rows["infpro_sc"];
			 
		 	 $sqexi="SELECT * FROM exime WHERE aluexi='$codalu' AND asiexi='$cdss'";
  			 $resexi=mysql_db_query($base,$sqexi);
			 $rexi=mysql_fetch_array($resexi);
			 if ($rexi){ $habil=1;
			 } else { $habil=0; }
	   	     $ssql="SELECT * FROM subsectores where codsubs='$cdss'";
          	 $ress=mysql_db_query($base,$ssql);$rss=mysql_fetch_array($ress);
			 if ($prss<100) echo '&nbsp;&nbsp;&nbsp;&nbsp;*&nbsp;';
			 echo  '&nbsp;&nbsp;'.$rss["nomsubs"];
			 if ($habil==1) {
				 echo '<td class="Es2" colspan="11">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E&nbsp;&nbsp;&nbsp;x&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;m&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;d&nbsp;&nbsp;&nbsp;o&nbsp;&nbsp;&nbsp;(&nbsp;&nbsp;&nbsp;a&nbsp;&nbsp;&nbsp;)';			
				 $nt=$prf=0;
			 } else {
				for ($ica=1;$ica<11;$ica++) {
					 echo '<td class="Es2" '; 
	 				 $PRsql = "SELECT * FROM prueba WHERE codcurp='$codcur' AND codsubsp='$cdss'"; 
					 $srPR=mysql_db_query($base,$PRsql);
					 $rPR=mysql_fetch_array($srPR);
 			  		 switch($seme) { 
       	 			   case 1: switch ($ica) {
							 	case 1:  $fpru=$rPR["fecp1"]; break 2;
							 	case 2:  $fpru=$rPR["fecp2"]; break 2;
							 	case 3:  $fpru=$rPR["fecp3"]; break 2;
							 	case 4:  $fpru=$rPR["fecp4"]; break 2;
							 	case 5:  $fpru=$rPR["fecp5"]; break 2;
							 	case 6:  $fpru=$rPR["fecp6"]; break 2;
							 	case 7:  $fpru=$rPR["fecp7"]; break 2;
							 	case 8:  $fpru=$rPR["fecp8"]; break 2;
							 	case 9:  $fpru=$rPR["fecp9"]; break 2;
							 	case 10: $fpru=$rPR["fecp0"]; break 2;
							 }
       	 			   case 2: switch ($ica) {
							 	case 1:  $fpru=$rPR["fecp21"]; break 2;
							 	case 2:  $fpru=$rPR["fecp22"]; break 2;
							 	case 3:  $fpru=$rPR["fecp23"]; break 2;
							 	case 4:  $fpru=$rPR["fecp24"]; break 2;
							 	case 5:  $fpru=$rPR["fecp25"]; break 2;
							 	case 6:  $fpru=$rPR["fecp26"]; break 2;
							 	case 7:  $fpru=$rPR["fecp27"]; break 2;
							 	case 8:  $fpru=$rPR["fecp28"]; break 2;
							 	case 9:  $fpru=$rPR["fecp29"]; break 2;
							 	case 10: $fpru=$rPR["fecp20"]; break 2;
							 }
       	 			   case 3: switch ($ica) {
							 	case 1:  $fpru=$rPR["fecp31"]; break 2;
							 	case 2:  $fpru=$rPR["fecp32"]; break 2;
							 	case 3:  $fpru=$rPR["fecp33"]; break 2;
							 	case 4:  $fpru=$rPR["fecp34"]; break 2;
							 	case 5:  $fpru=$rPR["fecp35"]; break 2;
							 	case 6:  $fpru=$rPR["fecp36"]; break 2;
							 	case 7:  $fpru=$rPR["fecp37"]; break 2;
							 	case 8:  $fpru=$rPR["fecp38"]; break 2;
							 	case 9:  $fpru=$rPR["fecp39"]; break 2;
							 	case 10: $fpru=$rPR["fecp30"]; break 2;
							 }
	    			 }
					 if ($fpru<=$finf && substr($fpru,0,4)!=0) echo ' bgcolor="#CCCCCC"  ';
					 echo 'align="center">';		//echo $fpru.'-'.$finf;
					 $nota1=vernota($rpr,$ica,$seme,$numcon);
					 if ($nota1>0) { $ntprom+=$nota1; ++$corr;}
					 if ($numcon==1) { if ($nota1>0) echo $nota1; else echo '&nbsp;';}			                   
		  		     else {  if ($nota1>0) echo concepto($nota1);else echo '&nbsp;'; } 
				}
			     
				echo '<td class="Es2" align="center">';
					 if ($corr>0) { 
						$nt=round ($ntprom/$corr,1);
						$nt=sprintf("%1.1f", $nt);
					    if ($numcon==1) { 
					 	 		 echo $nt;
						} else {
						     echo concepto($nt);
						}
					 } else { echo '&nbsp;';}
				echo '<td class="Es2" align="center">';
				//echo $nt.'/'.$numcon.'/'.$prss;
			    if ($numcon==1) { 
						if ($prss==100) { if ($nt>0) echo $prf=$nt; else echo '&nbsp;';
						} else {
							$aprom+=$ntprom;
							$acorr+=$corr;
							$porsub +=$prss; 
							$prha+=$pps;
			   				if ($porsub> 95) {
								$porsub=0;
							    echo '&nbsp;';
								echo '<tr><td class="Es2" colspan="12"> &nbsp;&nbsp;SECTOR - ';
								$sbs_a=$rpr["subsemel"];
	   	     					$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs_a'";
          	 					$ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
								echo $rsbs["nomsubs"];
								echo '<td><div align="center" class="Es2" >';		
								if ($acorr>0) {
									$prf=round($aprom/$acorr,1);
									//echo '('.$aprom.'-'.$acorr.')';
								    echo $prf=sprintf("%1.1f",$prf); $aprom=$acorr=$porsub=$prha=0;
								} else echo '&nbsp;';
							} else { echo '&nbsp;';}
							
						}	
						if ($prf>0) {
						    if ($infpro==1) {								  	
						 	  $gprm+=$prf; ++$gcor;	
						    }
						} 
				 } elseif ($nt>0 && $numcon==0){ echo concepto($nt);
				   		  } else { echo '&nbsp;';}



			}
		 }}
		 echo '<tr><td colspan="12" class="Es2" ><div align="right" >Promedio General del Trimestre&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		 echo '<td class="Es2" ><div align="center" >';

		 if ($gcor>0) {
		 	echo sprintf("%1.1f", round($gprm/$gcor,1)); /*echo '-'.$gprm.'-'.$gcor;*/ }else{ echo '&nbsp;';
		 }
		 echo '</table>';
		 echo '<table width="90%" align="center" border="0" cellspacing="4" cellpadding="0">';
		 echo '<tr><td width="10%" class="Est3">&nbsp;<td class="Est3"><img src="1.gif" width="15" height="15" /><td class="Est3" width="35%"> 1ª Informativa '.cambia_normal($ffor).'
					 <td class="Est3"><img src="2.gif" width="15" height="15" />
		 		   <td  class="Est3" width="70%"> 2ª Informativa Trimestral';
		 echo '<tr><td class="Est3">&nbsp; ';
		 echo '</table>';
		 
		 
		 echo '<table width="97%"border="0" align="center" cellpadding="0" cellspacing="0">';
		 echo '<tr><td width="50%" valign="top"><div align="center"> ';
		 
	$sda="Select * From desacur WHERE codens_dc='$cte' AND nrocur_dc='$cgr' AND letcur_dc='$cle'";
	$resda=mysql_db_query($base,$sda);
    $rda=mysql_fetch_array($resda);
    $cd=$rda["coddes_dc"];
  	$sda="Select * From desasoci WHERE cod_ds='$cd'";
	$resda=mysql_db_query($base,$sda);
    $rda=mysql_fetch_array($resda);

  	$sdalu="Select * From desalum WHERE codalu_da='$codalu' AND semes_da='$seme'";
	$resdalu=mysql_db_query($base,$sdalu);
    $ralu=mysql_fetch_array($resdalu);
    $c111=$ralu["campo11_da"];  
	$c112=$ralu["campo12_da"]; 
	$c113=$ralu["campo13_da"];
	$c114=$ralu["campo14_da"]; 
	$c115=$ralu["campo15_da"];
	$c116=$ralu["campo16_da"];
	
    $c211=$ralu["campo21_da"];  
	$c212=$ralu["campo22_da"]; 
	$c213=$ralu["campo23_da"]; 
	$c214=$ralu["campo24_da"];
    $c215=$ralu["campo25_da"];  
	$c216=$ralu["campo26_da"];
		 echo '<table width="90%" class="Estilo2" border="0" align="center" cellspacing="0">';
		 echo '<tr><td align="center" colspan="3"><strong>ASPECTOS FORMATIVOS</strong>';
		 echo '<tr><td  class="Est4"><strong>Aspectos Evaluados<td class="Est4"><strong>1ºInformativa<td class="Est4" ><strong>2ºInformativa';
		 echo '<tr><td >'.$rda["campo11_ds"].'<td align="center">'.$c111.'<td align="center">'.$c211;
		 echo '<tr><td >'.$rda["campo12_ds"].'<td align="center">'.$c112.'<td align="center">'.$c212;
		 echo '<tr><td >'.$rda["campo13_ds"].'<td align="center">'.$c113.'<td align="center">'.$c213;
		 echo '<tr><td >'.$rda["campo14_ds"].'<td align="center">'.$c114.'<td align="center">'.$c214;
		 echo '<tr><td >'.$rda["campo15_ds"].'<td align="center">'.$c115.'<td align="center">'.$c215;
		 echo '<tr><td >'.$rda["campo16_ds"].'<td align="center">'.$c116.'<td align="center">'.$c216;
		 echo '</table><br>';
		 echo '<table width="90%" border="0" align="center" cellspacing="0">';
		 echo '<tr><td  class="Est4">(A)Muy Bien   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(B)Bien       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(C)Suficiente     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(D)Insuficiente';
		 echo '</table>';

		 echo '<td valign="top" width="50%"><div align="center">
		 	  <table width="90%" class="Estilo2" border="0" align="center" cellspacing="0">';
		 echo '<tr><td align="center" colspan="2"><strong>INASISTENCIAS / ATRASOS</strong>';
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '<tr><td  width="50%"align="right" class="Est3"> Inasistencias : <td class="Est3">';
          $lsql="SELECT * FROM inasistencia where aluina='$codalu' ORDER BY  fecina";
       	  $resl=mysql_db_query($base,$lsql);  $ina=0;
		  while ($rpr=mysql_fetch_array($resl)) {
			 if ($rpr["fecina"]>=$fini && $rpr["fecina"]<=$finf) ++$ina;
		 
		 }
		 echo $ina;
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '<tr><td width="50%"align="right"class="Est3"> Atrasos : <td class="Est3">';
 		 $lsql="SELECT * FROM atrasos where aluatr='$codalu'
     		       ORDER BY  fecatr";
       	 $resl=mysql_db_query($base,$lsql); $atr=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			 if ($rpr["fecatr"]>=$fini && $rpr["fecatr"]<=$finf) ++$atr;
		 }

		 echo $atr;
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '<tr><td width="50%"align="right"class="Est3"> Atrasos Interclases : <td class="Est3">';
 		 $lsql="SELECT * FROM atrainter where aluatr='$codalu'
     		       ORDER BY  fecatr";
       	 $resl=mysql_db_query($base,$lsql); $ain=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			 if ($rpr["fecatr"]>=$fini && $rpr["fecatr"]<=$finf) ++$ain;
		 }

		 echo $ain;
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '</table>';
		 echo '</table><br>';


		 

		 echo '<table width="90%"border="0" align="center" cellspacing="0">';
		// echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td  class="Estilo12" width="50%"><div align="center">&nbsp;'; 
		 echo '<td  class="Estilo12" width="50%"><div align="center"><strong>'.$nmpr.'</strong>';
		 echo '<tr><td class="Estilo12" ><div align="center">NOMBRE Y FIRMA DEL APODERADO'; 
		 echo '<td class="Estilo12"><div align="center">PROFESOR JEFE';
		 echo '<tr><td class="Est4"><br>Viña del Mar, '.substr($fec2,0,2).' de '.$mes[substr($fec2,3,2)].' '.substr($fec2,6,4); 
		 echo '<td>';

		 echo '</table>';
		 
	 }
     /*$sql = "UPDATE alumnos SET nrolis_al='$nro' WHERE iden_al='$codalu'";  
     $result = mysql_query($sql);
	 $sql = "UPDATE libro SET nrolis='$nro' WHERE codalul='$codalu'";  
     $result = mysql_query($sql); 	 */
  }

?>
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
}
//-->
</script>
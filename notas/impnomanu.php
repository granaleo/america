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
	color: #000000;
}
.Estilo11 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #000000;
}
.bor {
	border: 1px solid #333333;
}
.Estilo12 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #000000;
}
.Estilo2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000000;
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
	color: #000000;
	border-right-width: 1px;
	border-bottom-width: 1px;
	border-right-style: solid;
	border-bottom-style: solid;
	border-right-color: #494673;
	border-bottom-color: #494673;
	height: 18px;	
}
.Est3 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 9px;
	color: #000000;
}
.Est4 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
	color: #000000;
}
.Est5 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 8px;
	color: #000000;
}
.Est6 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000000;
}
-->

 </STYLE>
</head>


<?php

include('sqlconect.php'); include('fecha.php');

function concepto($not) {
 	$sal=$not;
	if ($not==0) $sal="";
	elseif ($not>0 && $not<4.0) $sal="I";
	      elseif ($not>3.9 && $not<5.0) $sal="S";
		      elseif ($not>4.9 && $not<6.0) $sal="B";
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
$drt=$rowin["nomd1"].'&nbsp; '.$rowin["appatd1"].'&nbsp; '.$rowin["apmatd1"];
$fini1=$rowin["fecsem1"]; $finf1=$rowin["fecfin1"]; $ffor1=$rowin["fecin1"];
$fini2=$rowin["fecsem2"]; $finf2=$rowin["fecfin2"]; $ffor2=$rowin["fecin2"];
$fini3=$rowin["fecsem3"]; $finf3=$rowin["fecfin3"]; $ffor3=$rowin["fecin3"];

//echo $fini.' - ' .$finf.' - ' .$ffor.' - ';
$nmdir=$rowin["nomd1"].', '.$rowin["appatd1"].' '.$rowin["apmatd1"];
$mmi = array("Primero", "Segundo","Tercero","Cuarto","Quinto","Sexto","Septimo","Octavo"); 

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
	 	 $nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"]; $trb1=$rpr["trab1_c"];$trb2=$rpr["trab2_c"];$trb3=$rpr["trab3_c"];
		 if ($row["sexo_al"]=="M") $sex='Alumno : ';
		 else  $sex='Alumna : '; 

	 	 $nmc=$rpr["nom_c"]; $codp=$rpr["prjecu_c"];$trb1=$rpr["trab1_c"];$trb2=$rpr["trab2_c"];
		 $decpla=$rpr["decpla_c"]; 
		 $deceva=$rpr["deceva_c"]; 
		 if ($cte>300 && $cte<400) {
			 $pos = strpos ($nmc, "("); $nmc=substr($nmc,0,$pos); $nmc.= " Humanista Científico";
		 } elseif ($cte>400) {
			 $pos = strpos ($nmc, "("); $nmc=substr($nmc,0,$pos); $nmc.= " Técnico Profesional";
		 	}
		 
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
		 $nmpr=$rpr["nom_pr"].'&nbsp; '.$rpr["appat_pr"].'&nbsp; '.$rpr["apmat_pr"];
         echo '<table  align="center" width="96%" border="0" cellspacing="1">';
		 echo '<tr><td width="20%" >&nbsp;'; //<img src="images/logo.gif" width="80" height="110"> ';
		 echo '<tr><td align="right" valign="top" class="Estilo11">&nbsp;';
		 echo '<tr><td align="right" valign="top" class="Estilo11">&nbsp;';
		 echo '<tr><td align="right" valign="top" class="Estilo11">&nbsp;';
		 echo '<tr><td align="right" valign="top" class="Estilo11">&nbsp;';
		 echo '<tr><td align="right" valign="top" class="Estilo11">&nbsp;';
		 echo '<tr><td>'; //.$comin;
		 	 echo '<table width="200" class="bor"  align="right" border="0" cellspacing="1">';
			 echo '<tr><td  class="Est4" colspan="2"><div align="center">DECRETOS'; 
			 echo '<tr><td class="Est4" ><div align="center" >Nº '.$nrodecpp.'/'.$anodecpp.'<td class="Est4" ><div align="center" >Evaluación'; //.$dirin;
			 echo '<tr><td class="Est4" ><div align="center" >Nº '.$nrodecev.'/'.$anodecev.'<td class="Est4" ><div align="center" >Planes y Programas'; //.$dirin;
		 	echo '</table>';

		 echo '<tr><td  align="center" class="Estilo1" height="66" valign="bottom"><BR>INFORME ANUAL';
		 echo '</table><br><br>';

         echo '<table width="94%"  class="bor" align="center" border="0" cellspacing="0">';
		 echo '<tr><td  align="right" width="10%" class="Estilo12">'.$sex.'<td  width="56%"class="Estilo12"><strong>'.$ape;
		 echo '<td width="14%" align="right" class="Estilo12">Rut : <td  width="20%"class="Estilo12"><strong>'.$rut1;
		 echo '<tr><td align="right" class="Estilo12">Curso : <td  class="Estilo12"><strong>'.$nmc;
		 echo '<td align="right" class="Estilo12">Año Escolar : <td  class="Estilo12"><strong>'.$anno;
		 echo '</table><br>';
         echo '<table width="94%" class="Estilo2" align="center" border="0" cellpadding="0" cellspacing="0">';
		 echo '<tr><td  class="Es2" valign="middle">';
         echo '&nbsp;DESCRIPCION DEL SUBSECTOR
		 <td  align="center" class="Es2">1º <BR>Trimestre
		 <td  align="center" class="Es2">2º <BR>Trimestre
		 <td  align="center" class="Es2">3º <BR>Trimestre
		 <td  align="center" class="Es2">Promedio<BR>Anual
		 <td  align="center" class="Es2">Examen
		 <td  align="center" class="Es2">Promedio Final';
         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu'
     		       ORDER BY  nrosubl";
       	 $resl=mysql_db_query($base,$lsql); 
		 $gcor1=$gprm1=$gcor2=$gprm2=$gcor3=$gprm3=$sprm=$porsub=$prha=$rpm=$nt=$prf=$cor=0; 
		 $capo=$paco=0;$capto=0;
		 $gfin=$cfin=$ganu=$gcan=$aprm=$acor=$aprom=$acorr=$porsub=$prha=0;
		 $ntprom1=$corr1=$ntprom2=$corr2=$ntprom3=$corr3=$critica=$rojo=0; 
		 while ($rpr=mysql_fetch_array($resl)) {
			if ($rpr["codsubsl"]==13 && substr($rpr["codcurl"],0,3)==110) {
			}else {
			 ++$capto;
		     ++$paco;
			 $nots=$corr1=$ntprom1=$corr2=$ntprom2=$corr3=$ntprom3=0;
			 $prf1=$prf2=$prf3=$nt1=$nt2=$nt3=0;
			 
			 $prss=$rpr["porsubl"];
			 $sint=$rpr["prusintl"];

			 $cor=$nt=$prf=0;
   			 $cdss=$rpr["codsubsl"];
   			 $cdtt=$rpr["subsemel"];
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
			 if ($cdss==13 && $cte==310) $nomas='CIENCIA TEOLOGICA Y ETICA';
	 		 else $nomas=$rss["nomsubs"];
			 
			 if ($sint>0) {
				 $examsql="SELECT * FROM examen where cur='$codcur' AND alu='$codalu' AND asi='$cdtt' ";
				 $resexam=mysql_db_query($base,$examsql); 
				 $rexam=mysql_fetch_array($resexam);
				 $porexa=$sint; //echo $codcur.'-'.$codalu.'-'.$cdtt;
			 }	
			 if ($prss==100) {
			 	echo '<tr><td class="Es2">';
				 echo  '&nbsp;&nbsp;'.$nomas;
			 }
			 if ($habil==1) {
				 echo '<td class="Es2" colspan="11">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E&nbsp;&nbsp;&nbsp;x&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;m&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;d&nbsp;&nbsp;&nbsp;o&nbsp;&nbsp;&nbsp;(&nbsp;&nbsp;&nbsp;a&nbsp;&nbsp;&nbsp;)';			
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
						$nt1=round ($ntprom1/$corr1,1);	$nt1=sprintf("%1.1f", $nt1);
					 } 
					 if ($corr2>0) { 
						$nt2=round ($ntprom2/$corr2,1);	$nt2=sprintf("%1.1f", $nt2);
					 } 
					 if ($corr3>0) { 
						$nt3=round ($ntprom3/$corr3,1);	$nt3=sprintf("%1.1f", $nt3);
					 } 
					if ($prss==100) { 
						echo '<td align="center" class="Es2">';
						if ($nt1>0) echo $prf1=$nt1; else echo '-&nbsp;';
						echo '<td align="center" class="Es2">';
						if ($nt2>0) echo $prf2=$nt2; else echo '-&nbsp;';
						echo '<td align="center" class="Es2">';
						if ($nt3>0) echo $prf3=$nt3; else echo '-&nbsp;';
						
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
						echo '<td align="center" class="Es2">';
						if ($acor>0) {
						    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
							echo $anu;
							if ($anu>0) {
								$ganu+=$anu; ++$gcan;
							}

						} else echo '&nbsp;';
						$aprm=$acor=0;					    						
						echo '<td align="center" class="Es2">';
						if ($sint>0) {
							if ($rexam) echo 'Exim.';
							else echo $notexa;
							$porexa=0;
						} else echo '--';
						echo '<td align="center" class="Es2">';
						if ($sint>0 && !$rexam) {
							$pro1=round(((($anu*(100-$sint))/100)),2);						
							$pro2=round((($notexa*$sint)/100),2);						
							echo $fin=sprintf("%1.1f",round(($pro1+$pro2),1));
						} else echo $fin=$anu;
						if ($fin) {
							$gfin+=$fin; ++$cfin;
							if ($fin<4) { ++$rojo; 
							   if ($cdss==14 || $cdss==15 || $cdss==27) ++$critica;
							}			

						}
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
								$sbs_a=$rpr["subsemel"];
		  	     					$sbs_sql="SELECT * FROM subsectores where codsubs='$sbs_a'";
          	 					$ressbs=mysql_db_query($base,$sbs_sql);$rsbs=mysql_fetch_array($ressbs);
								echo '<tr><td class="Es2">';echo '&nbsp;&nbsp;SECTOR - ';
								echo $rsbs["nomsubs"];
								echo '<td align="center" class="Es2" >';		
								if ($acorr1>0) {
									$prf1=round($aprom1/$acorr1,1);
								    echo $prf1=sprintf("%1.1f",$prf1); //echo $aprom1.' - '.$acorr1; 
								} else echo '&nbsp;';
								echo '<td align="center" class="Es2" >';		
								if ($acorr2>0) {
									$prf2=round($aprom2/$acorr2,1);
								    echo $prf2=sprintf("%1.1f",$prf2); //echo $aprom2.' - '.$acorr2; 
								} else echo '&nbsp;';
								echo '<td align="center" class="Es2" >';		
								if ($acorr3>0) {
									$prf3=round($aprom3/$acorr3,1);
								    echo $prf3=sprintf("%1.1f",$prf3); //echo $aprom3.' - '.$acorr3; 
								} else echo '&nbsp;';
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
								echo '<td align="center" class="Es2">';
								if ($acor>0) {
								    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
									echo $anu;
									if ($anu>0) {
										$ganu+=$anu; ++$gcan;
									}
								} else echo '&nbsp;';
								$aprm=$acor=0;					    						
								echo '<td align="center" class="Es2">';
								if ($porexa){ //echo $porexa;
									if ($rexam) echo 'Exim.';
									else echo $notexa;
								} else echo '--';
								echo '<td align="center" class="Es2">';
								if ($porexa>0 && !$rexam) {
									$pro1=round(((($anu*(100-$porexa))/100)),2);						
									$pro2=round((($notexa*$porexa)/100),2);	
									//echo $pro1.'-'.$pro2.'-';					
									echo $fin=sprintf("%1.1f",round(($pro1+$pro2),1));
																		$porexa=0;

								} else echo $fin=sprintf("%1.1f", $anu);
								if ($fin) {
									$gfin+=$fin; ++$cfin;
									if ($fin<4) { ++$rojo; 
									   if ($cdss==14 || $cdss==15 || $cdss==27) ++$critica;
									}			
									
								}
								$porexa=0;
								
							} 
							
					}		
					//echo '-'.$gcor1.'-'.$gcor2.'-'.$gcor3.'-';
				}
		 	}
		 }
	//	
		 if ($cte==110)	 {
		 	  $regl=$arel=0;
	         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu' AND  codsubsl='13' ORDER BY  nrosubl";
    	   	 $resl=mysql_db_query($base,$lsql); 
			 $rpr=mysql_fetch_array($resl);$ntprom1=$ntprom2=$ntprom3=$corr1=$corr2=$corr3=$ran=$relg=$arel=0;
			 for ($ica=1;$ica<11;$ica++) {
				 $nota1=vernota($rpr,$ica,1,$numcon);
				 if ($nota1>0) { $ntprom1+=$nota1; ++$corr1; }
				 
				 $nota2=vernota($rpr,$ica,2,$numcon);
				 if ($nota2>0) { $ntprom2+=$nota2; ++$corr2; }
	
				 $nota3=vernota($rpr,$ica,3,$numcon);
				 if ($nota3>0) { $ntprom3+=$nota3; ++$corr3; }
	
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
	 	 echo '<tr><td class="Es2">';
		 echo '&nbsp;&nbsp;RELIGION '; 
		 echo '<td align="center" class="Es2">'; if ($re1>0) echo concepto($re1); else echo '-&nbsp;';
		 echo '<td align="center" class="Es2">'; if ($re2>0) echo concepto($re2); else echo '-&nbsp;';
		 echo '<td align="center" class="Es2">'; if ($re3>0) echo concepto($re3); else echo '-&nbsp;';
		 echo '<td align="center" class="Es2">'; if ($ran>0) echo concepto($ran); else echo '-&nbsp;';
		 echo '<td align="center" class="Es2">'; 
		 if ($prsi) {
 			if ($rexam) echo 'Exim.';
			elseif ($exare>0) echo concepto($exare); else echo '--&nbsp;&nbsp;';
	 	 } else echo '--';
		 echo '<td align="center" class="Es2">'; if ($rea>0) echo concepto($rea); else echo '-&nbsp;';
		 echo '</tr>';
			 
	//		 
		 echo '<tr><td class="Es2" ><div align="right" >Promedios Trimestrales&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		 echo '<td class="Es2" align="center" >';
		 if ($gcor1>0) {
		 	echo sprintf("%1.1f", round($gprm1/$gcor1,1));  } else { echo '&nbsp;'; }
		 echo '<td class="Es2" align="center" >';
		 if ($gcor2>0) {
		 	echo sprintf("%1.1f", round($gprm2/$gcor2,1));  } else { echo '&nbsp;'; }
		 echo '<td class="Es2" align="center" >';
		 if ($gcor3>0) {
		 	echo sprintf("%1.1f", round($gprm3/$gcor3,1));  } else { echo '&nbsp;'; }
		 echo '<td class="Es2" align="center" >';
		 if ($gcan>0) {
		 	echo sprintf("%1.1f", round($ganu/$gcan,1));   } else { echo '&nbsp;'; }
		 echo '<td class="Es2" align="center" > --';
		 echo '<td class="Es2" align="center" > <strong>';
		 if ($cfin>0) {
		 	echo $ppgg=sprintf("%1.1f", round($gfin/$cfin,1));   } else { echo '&nbsp;'; }
		 echo '</table>';
		 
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


		//echo $ppgg.'->'.$rojo.' = '.$rep;
		
		 echo '<br><table width="96%"border="0" align="center" cellpadding="0" cellspacing="3">';
		 echo '<tr><td width="45%" valign="top"><div align="right"> ';
		 
	$sda="Select * From desacur WHERE codens_dc='$cte' AND nrocur_dc='$cgr' AND letcur_dc='$cle'";
	$resda=mysql_db_query($base,$sda);
    $rda=mysql_fetch_array($resda);
    $cd=$rda["coddes_dc"];
  	$sda="Select * From desasoci WHERE cod_ds='$cd'";
	$resda=mysql_db_query($base,$sda);
    $rda=mysql_fetch_array($resda);

  	$sdalu="Select * From desalum WHERE codalu_da='$codalu' AND semes_da='3'";
	$resdalu=mysql_db_query($base,$sdalu);
    $ralu=mysql_fetch_array($resdalu);
	
    $c211=$ralu["campo21_da"];  
	$c212=$ralu["campo22_da"]; 
	$c213=$ralu["campo23_da"]; 
	$c214=$ralu["campo24_da"];
    $c215=$ralu["campo25_da"];  
	$c216=$ralu["campo26_da"];
		 echo '<table width="97%" class="Estilo2" border="0"  cellspacing="0">';
		 echo '<tr><td align="center" colspan="3"><strong>ASPECTOS FORMATIVOS</strong>';
		 echo '<tr><td  class="Est4">ASPECTOS EVALUADOS<td align="center" class="Est4">EVALUACION';
		 echo '<tr><td >&nbsp;'.$rda["campo11_ds"].'<td align="center">'.$c211;
		 echo '<tr><td >&nbsp;'.$rda["campo12_ds"].'<td align="center">'.$c212;
		 echo '<tr><td >&nbsp;'.$rda["campo13_ds"].'<td align="center">'.$c213;
		 echo '<tr><td >&nbsp;'.$rda["campo14_ds"].'<td align="center">'.$c214;
		 echo '<tr><td >&nbsp;'.$rda["campo15_ds"].'<td align="center">'.$c215;
		 echo '<tr><td >&nbsp;'.$rda["campo16_ds"].'<td align="center">'.$c216;
		 echo '</table>';
		 echo '<table width="96%" border="0" align="center" cellspacing="0">';
		 echo '<tr><td  class="Est4">&nbsp;&nbsp;&nbsp;(A)Muy Bien&nbsp;&nbsp;&nbsp;&nbsp;(B)Bien&nbsp;&nbsp;&nbsp;&nbsp;
		 							 (C)Suficiente&nbsp;&nbsp;&nbsp;&nbsp;(D)Insuficiente';
		 echo '</table>';
          $lsql="SELECT * FROM inasistencia where aluina='$codalu' ORDER BY  fecina";
       	  $resl=mysql_db_query($base,$lsql);  $ina1=$ina2=$ina3=0;
		  while ($rpr=mysql_fetch_array($resl)) {
			 if ($rpr["fecina"]>=$fini1 && $rpr["fecina"]<=$finf1) ++$ina1;
			 if ($rpr["fecina"]>=$fini2 && $rpr["fecina"]<=$finf2) ++$ina2;
			 if ($rpr["fecina"]>=$fini3 && $rpr["fecina"]<=$finf3) ++$ina3;
		 
		 }
 		 $lsql="SELECT * FROM atrasos where aluatr='$codalu'
     		       ORDER BY  fecatr";
       	 $resl=mysql_db_query($base,$lsql); $atr1=$atr2=$atr3=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			 if ($rpr["fecatr"]>=$fini1 && $rpr["fecatr"]<=$finf1) ++$atr1;
			 if ($rpr["fecatr"]>=$fini2 && $rpr["fecatr"]<=$finf2) ++$atr2;
			 if ($rpr["fecatr"]>=$fini3 && $rpr["fecatr"]<=$finf3) ++$atr3;
		 }
		 
		 echo '<td valign="top" width="55%">
		 	  <table width="99%" class="Estilo2" border="0" cellspacing="0">';
		 /*echo '<tr><td  class="Est3">REGISTRO <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ESCOLAR
		 		   <td class="Est3" align="center">Nº DIAS <BR>TRABAJADOS
		 		   <td class="Est3" align="center">Nº DIAS <BR>ASISTENCIA
		 		   <td class="Est3" align="center">Nº DIAS <BR>INASISTENCIA
		 		   <td class="Est3" align="center">Nº  <BR>ATRASOS</strong>
		 		   <td class="Est3" align="center">ASISTENCIA <BR>( % )</strong>';*/
		 echo '<tr><td  height="55" class="Est3">&nbsp;&nbsp;REGISTRO <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ESCOLAR
		 		   <td class="Est3" align="center">Nº DIAS <BR>TRABAJADOS
		 		   <td class="Est3" align="center">Nº DIAS <BR>INASISTENCIA
		 		   <td class="Est3" align="center">Nº  <BR>ATRASOS</strong>
		 		   <td class="Est3" align="center">ASISTENCIA <BR>( % )</strong>';
				   
		 echo '<tr><td  class="Est3" >&nbsp;&nbsp;PRIMER TRIMESTRE
		 		   <td  align="center" class="Est3">'.$trb1;
		 //echo '<td  align="center" class="Est3"> '.$asi1=(trb1-$ina1).' <td  align="center" class="Est3">'.$ina1.
		 echo '<td  align="center" class="Est3">'.$ina1.
		  	  '<td align="center" class="Est3">'.$atr1;
		 echo '<td align="center" class="Est3">';
		 if ($trb1) echo $poras1=sprintf("%1.1f",(($trb1-$ina1)*100)/$trb1);
		 else echo 'ERR';
		 echo '<tr><td  class="Est3" >&nbsp;&nbsp;SEGUNDO TRIMESTRE
		 		   <td  align="center" class="Est3">'.$trb2;
		 //echo '<td  align="center" class="Est3"> '.$asi2=(trb2-$ina2).' <td  align="center" class="Est3">'.$ina2.
		 echo '<td  align="center" class="Est3">'.$ina2.
		  	  '<td align="center" class="Est3">'.$atr2;
		 echo '<td align="center" class="Est3">';
		 if ($trb2) echo $poras2=sprintf("%1.1f",(($trb2-$ina2)*100)/$trb2);
		 else echo 'ERR';
		 echo '<tr><td  class="Est3" >&nbsp;&nbsp;TERCER TRIMESTRE
		 		   <td  align="center" class="Est3">'.$trb3;
		 //echo '<td  align="center" class="Est3"> '.$asi3=(trb3-$ina3).' <td  align="center" class="Est3">'.$ina3.
		 echo '<td  align="center" class="Est3">'.$ina3.
		  	  '<td align="center" class="Est3">'.$atr3;
		 echo '<td align="center" class="Est3">';
		 if ($trb3) echo $poras3=sprintf("%1.1f",(($trb3-$ina3)*100)/$trb3);
		 else echo 'ERR';
		 echo '<tr><td  class="Est3" align="center"  ><strong>TOTAL</strong>
		 		   <td  align="center" class="Est3"><strong>'.$trbg=$trb1+$trb2+$trb3;
		// echo '<td  align="center" class="Est3"> <strong>'.$asig=((trb1-$ina1)+(trb2-$ina2)+(trb3-$ina3)).' <td  align="center" class="Est3"><strong>'.$inag=$ina1+$ina2+$ina3.
		 echo '<td  align="center" class="Est3"><strong>'.$inag=$ina1+$ina2+$ina3.
		  	  '<td align="center" class="Est3"><strong>'.$atrg=$atr1+$atr2+$atr3;
		 echo '<td align="center" class="Est3"><strong>';
		 $uni=$trb1+$trb2+$trb3;
		 if ($uni)
		 	echo $porasg=sprintf("%1.1f",((($trb1+$trb2+$trb3)-($ina1+$ina2+$ina3))*100)/($trb1+$trb2+$trb3));
		 else echo 'ERR';
		 
		 if ($cte<110) {
		 } else {
		 }
		
		 echo '</table>';
		 echo '</table><br>';
		 $sqlobs="SELECT * FROM observa where codalu='$codalu'";
         $resobs=mysql_db_query($base,$sqlobs);$robs=mysql_fetch_array($resobs);
		 $observa= $robs["observa"];
		 if (!$row){ $observa='<br>&nbsp;<br>';}
		 
		 echo '<table width="93%" align="center" class="Estilo2" border="0" cellspacing="0">';
		 echo '<tr><td valign="top" class="Est4">OBSERVACIONES : '.$observa;
		 echo '</td></tr>';
		 echo '</table><br>';
		 
		 echo '<table width="93%" align="center" class="Estilo2" border="0" cellspacing="0">';
		 echo '<tr><td valign="top" class="Est4">SITUACION FINAL : ';
		 if ($cte==110) {
 		     if ($cnc==8) {
			 		 if ($rep==0){
					     echo 'El alumno aprueba el Octavo año de Enseñanza General Básica';
					 } else {
					 		echo 'El Alumno reprueba el '; 
							$pos = strpos ($nmc, '"');  echo substr($nmc,0,$pos).'  de Enseñanza General Básica';
					 		}
		     } else {
			 		 if ($rep==0){
						 echo 'En consecuencia, es promovido a '.$mmi[$cnc].' año de Enseñanza General Básica';
					 } else {
					 		if ($sex=="M") 		echo 'El Alumno reprueba el '; 
							$pos = strpos ($nmc, '"');  echo substr($nmc,0,$pos).'  de Enseñanza General Básica';
					 		}
				    }						
		 } 
		 elseif ($cte==310) {
		     if ($cnc==4) {
				 if ($rep==0) echo 'El alumno aprueba el Cuarto año de Enseñanza Media Humanista Científico, por lo tanto obtiene la Licencia de Enseñanza Media.';
				 else  echo 'El alumno reprueba el Cuarto año de Enseñanza Media Humanista Científico';
		 				
			 } else {
			 		 if ($rep==0) echo 'En consecuencia, es promovido a '.$mmi[$cnc].' de Enseñanza Media Humanista Científico';
					 else { 
					 			echo 'El alumno reprueba el '; $pos = strpos ($nmc, '"');  
								echo substr($nmc,0,$pos).'  de Enseñanza Media Humanista Científico.';
					 		}
			 		}
		  }
		 
		 echo '</td></tr>';
		 echo '</table><br>';

		 

		 echo '<table width="90%"border="0" align="center" cellspacing="0">';
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td  class="Estilo12" width="50%"><div align="center"><strong>'.$drt.'</strong>'; 
		 echo '<td  class="Estilo12" width="50%"><div align="center"><strong>'.$nmpr.'</strong>';
		 echo '<tr><td class="Estilo12" ><div align="center">DIRECTOR'; 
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
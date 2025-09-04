<html>
<head>
<title>Certificado Anual</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
 .Es2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #000000;
	height: 18px;	
}
.Est4 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #000000;
}

</STYLE>
</head>


<?php

include('sqlconect.php'); include('fecha.php');
function detasiste($not) {
 	switch ($not) {
	  case 100: $sal='cien';   break;
	  case  99: $sal='noventa y nueve';   break;
	  case  98: $sal='noventa y ocho';   break;
	  case  97: $sal='noventa y siete';   break;
	  case  96: $sal='noventa y seis';   break;
	  case  95: $sal='noventa y cinco';   break;
	  case  94: $sal='noventa y cuatro';   break;
	  case  93: $sal='noventa y tres';   break;
	  case  92: $sal='noventa y dos';   break;
	  case  91: $sal='noventa y uno';   break;
	  case  90: $sal='noventa';   break;
	  case  89: $sal='ochenta y nueve';   break;
	  case  88: $sal='ochenta y ocho';   break;
	  case  87: $sal='ochenta y siete';   break;
	  case  86: $sal='ochenta y seis';   break;
	  case  85: $sal='ochenta y cinco';   break;
	  case  84: $sal='ochenta y cuatro';   break;
	  case  83: $sal='ochenta y tres';   break;
	  case  82: $sal='ochenta y dos';   break;
	  case  81: $sal='ochenta y uno';   break;
	  case  80: $sal='ochenta';   break;
	  case  79: $sal='setenta y nueve';   break;
	  case  78: $sal='setenta y ocho';   break;
	  case  77: $sal='setenta y siete';   break;
	  case  76: $sal='setenta y seis';   break;
	  case  75: $sal='setenta y cinco';   break;
	  case  74: $sal='setenta y cuatro';   break;
	  case  73: $sal='setenta y tres';   break;
	  case  72: $sal='setenta y dos';   break;
	  case  71: $sal='setenta y uno';   break;
	  case  70: $sal='setenta';   break;
	  case  69: $sal='sesenta y nueve';   break;
	  case  68: $sal='sesenta y ocho';   break;
	  case  67: $sal='sesenta y siete';   break;
	  case  66: $sal='sesenta y seis';   break;
	  case  65: $sal='sesenta y cinco';   break;
	  case  64: $sal='sesenta y cuatro';   break;
	  case  63: $sal='sesenta y tres';   break;
	  case  62: $sal='sesenta y dos';   break;
	  case  61: $sal='sesenta y uno';   break;
	}
	return $sal;
}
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
           case 11: $nota=$vec["nota3s"];  break 2;
  		  }

}
return $nota;
}
$mmi = array("Primero", "Segundo","Tercero","Cuarto","Quinto","Sexto","Septimo","Octavo"); 
$nume = array("cero", "uno","dos","tres","cuatro","cinco","seis","siete","ocho","nueve"); 
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$fecsem=$rowin["fecsem2"];
$nmdir=$rowin["nomd1"].' '.$rowin["appatd1"].' '.$rowin["apmatd1"];
$fini1=$rowin["fecsem1"]; $finf1=$rowin["fecfin1"]; $ffor1=$rowin["fecin1"];
$fini2=$rowin["fecsem2"]; $finf2=$rowin["fecfin2"]; $ffor2=$rowin["fecin2"];
$fini3=$rowin["fecsem3"]; $finf3=$rowin["fecfin3"]; $ffor3=$rowin["fecin3"];

$sqlpar = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$respar=mysql_db_query($base,$sqlpar);
$rpar=mysql_fetch_array($respar);
$codano_es=$rpar["ano_par"];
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
 		 if (substr($row["fecret_al"],8,2)==0) {

  	 	 $ape=$row["nomb_al"].' '.$row["apell_al"].' '.$row["apmat_al"];
		 $run=$row["rut_al"];
		 $nrl=$row["nrolis_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"];
		 $ina=$row["inasis_al"];$atr=$row["atraso_al"];$sex=$row["sexo_al"];
		 if ($sex=="M") $kar='o';
		 else  $kar='a';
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
		 $trb1=$rpr["trab1_c"];
		 $trb2=$rpr["trab2_c"];
		 $trb3=$rpr["trab3_c"];
		 $desc=$rpr["nom_c"];
		 $decpla=$rpr["decpla_c"]; 
		 $deceva=$rpr["deceva_c"]; 
		 if ($cte<300) {
		     $en="ENSEÑANZA GENERAL BASICA";$en1="Enseñanza General Básica";
		 }elseif ($cte>300 && $cte<400) {
		     $en="ENSEÑANZA MEDIA HUMANISTA CIENTIFICO";$en1="Enseñanza Media Humanista Científico";
			 $pos = strpos ($nmc, "("); $nmc=substr($nmc,0,$pos); $nmc.= " Humanista Científico";
		 } 
		 
 	     $ppsql="SELECT * FROM planprog where codplapro='$decpla'";
         $respp=mysql_db_query($base,$ppsql);$rpp=mysql_fetch_array($respp);
		 $nrodecpp=$rpp["decplapro"]; 
		 $anodecpp=substr($rpp["fecplapro"],0,4); 
 	     $desql="SELECT * FROM decretoeva where coddeceva='$deceva'";
         $resde=mysql_db_query($base,$desql);$rde=mysql_fetch_array($resde);
		 $nrodecev=$rde["nrodeceva"]; 
		 $anodecev=substr($rde["fecdeceva"],0,4); 
		 
		/* debo contrar el fin de la variable */
		 if ($sex=="M") { $sex='Don '; $kk='Alumno';
		 } else {  $sex='Doña ';  $kk='Alumna';
		 		}

 	     $prsql="SELECT * FROM profesor where cod_pr='$codp'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		 $nmpr=$rpr["nom_pr"].' '.$rpr["appat_pr"].' '.$rpr["apmat_pr"];
		 
         echo '<table width="95%" align="center" border="0" cellspacing="1">';
		 echo '<tr><td>&nbsp;<td rowspan="4">'; 
         	 echo '<table width="100"  align="right" border="0" cellspacing="1">';
			 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'/*.$rowin["rbd"].'-'.$rowin["drbd"]*/; 
			 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'/*.$rpar["ano_par"]; //.$dirin*/;
		 	echo '</table>';
		 echo '<tr><td>&nbsp;'; //.$comin;
		 echo '<tr><td>&nbsp;'; //.$dirin;
		 echo '<tr><td>&nbsp;'; //.$comin;
		 echo '<tr><td>&nbsp;'; //.$comin;		 
		 echo '<tr><td>&nbsp;'; //.$comin;
		 echo '<tr><td>&nbsp;'; //.$comin;		 
		 echo '<tr><td>&nbsp;'; //.$comin;
		 echo '<tr><td colspan="2" valign="bottom"><div align="center" ><font size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong>';
       	 //echo $en; 
		 echo '</table>';
         echo '<table width="82%"  align="center" border="0" cellspacing="0">';
		 echo '<tr><td width="20">&nbsp;<td><div align="center">&nbsp;';
		 echo '<tr><td width="20">&nbsp;<td><div align="center">&nbsp;';
		 echo '<tr><td width="20">&nbsp;<td class="Est4" >RECONOCIDO &nbsp;OFICIALMENTE POR&nbsp; EL MINISTERIO DE &nbsp;EDUCACIÓN DE LA REPÚBLICA DE CHILE<br>SEGUN &nbsp;Res. Oficial / Doc. Traspaso Nº '.$rowin["nrodoc1"].'&nbsp;&nbsp;&nbsp;&nbsp;DEL AÑO&nbsp;'.substr($rowin["fecdoc1"],0,4).', Rol Base de Datos 14498-3.';
		 echo '<tr><td width="20">&nbsp;<td class="Est4" ><br>OTORGA&nbsp; EL &nbsp;PRESENTE &nbsp;CERTIFICADO &nbsp;DE &nbsp;CALIFICACIONES &nbsp;ANUALES Y &nbsp;SITUACIÓN &nbsp;FINAL A<br>'.$sex.' <strong>'.$ape. '</strong>&nbsp;&nbsp; R.U.N. <strong>'.$run.'.</strong>';
		 echo '<tr><td width="20">&nbsp;<td class="Est4" ><br>DEL&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; '.$desc.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; DE  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' .$en1;
		 echo '<tr><td width="20">&nbsp;<td class="Est4" >DE ACUERDO&nbsp; AL PLAN &nbsp;Y &nbsp;PROGRAMA DE &nbsp;ESTUDIOS &nbsp;APROBADOS POR RESOL. DE EDUCACIÓN<br>Nº '.$nrodecpp.' de '.$anodecpp. ' Y REGLAMENTO DE EVALUACIÓN Y PROMOCIÓN ESCOLAR DTO. EX. Nº'.$nrodecev.' de '.$anodecev.'.';
		 echo '<td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">';
		 echo '</table>';
		 echo '<br><br><br><br>';

         echo '<table width="88%"  class="bor" align="center" border="0" cellspacing="0">';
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
			 	echo '<tr><td width="65%" class="Es2">';
				 echo  '&nbsp;&nbsp;&nbsp;&nbsp;'.$nomas;
	 			 ++$capto;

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
						//echo '<td align="center" class="Es2">';
						if ($nt1>0)  $prf1=$nt1;
						//echo '<td align="center" class="Es2">';
						if ($nt2>0)  $prf2=$nt2; 
						//echo '<td align="center" class="Es2">';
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
						//echo '<td align="center" class="Es2">';
						if ($acor>0) {
						    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
							//echo $anu;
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
						echo '<td width="12%" align="center" class="Es2">';
						if ($sint>0 && !$rexam) {
							$pro1=round(((($anu*(100-$sint))/100)),2);						
							$pro2=round((($notexa*$sint)/100),2);						
							 echo $fin=sprintf("%1.1f",round(($pro1+$pro2),1));
						} else echo $fin=$anu;
						echo '<td width="23%" class="Es2">';
						if ($habil==1) {
						   echo 'Eximido';			
			  		  	} else {
						    if ($fin>0) {	echo $nume[substr($fin,0,1)].' coma '.$nume[substr($fin,2,1)]; }
				 		}
						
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
								echo '<tr><td class="Es2">';echo '&nbsp;&nbsp;&nbsp;&nbsp;SECTOR - ';
								echo $rsbs["nomsubs"];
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
								    $anu=round ($aprm/$acor,1);	$anu=sprintf("%1.1f", $anu);
									//echo $anu;
									if ($anu>0) {
										$ganu+=$anu; ++$gcan;
									}
								} 
								$aprm=$acor=0;					    						
								//echo '<td align="center" class="Es2">';
								if ($porexa){ //echo $porexa;
									//if ($rexam) echo 'Exim.';
									//else echo $notexa;
								}
								echo '<td align="center" class="Es2">';
								if ($porexa>0 && !$rexam) {
									$pro1=round(((($anu*(100-$porexa))/100)),2);						
									$pro2=round((($notexa*$porexa)/100),2);	
									//echo $pro1.'-'.$pro2.'-';					
									echo $fin=sprintf("%1.1f",round(($pro1+$pro2),1));
																		$porexa=0;

								} else echo $fin=sprintf("%1.1f", $anu);
								echo '<td width="40%" class="Es2">';
								if ($habil==1) {
								   echo 'Eximido';			
			  		  			} else {
								    if ($fin>0) {	echo $nume[substr($fin,0,1)].' coma '.$nume[substr($fin,2,1)]; }
						 		}
								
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
		 	  $relg=$arel=$ran=$rea=$pro1=$pro2=$ntprom1=$ntprom2=$ntprom3=$corr1=$corr2=$corr3=0;
	         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu' AND  codsubsl='13' ORDER BY  nrosubl";
    	   	 $resl=mysql_db_query($base,$lsql); 
			 $rpr=mysql_fetch_array($resl);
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
		 	echo '<tr><td class="Es2">';
			 echo  '&nbsp;&nbsp;&nbsp;&nbsp;RELIGION ';
			echo '<td align="center" class="Es2">'; if ($rea>0) echo $prak=concepto($rea); else echo '-&nbsp;';
			echo '<td class="Es2">';
			switch ($prak) {
			 	case 'MB': echo 'Muy Bueno'; break;
			 	case 'B': echo 'Bueno'; break;
			 	case 'S': echo 'Suficiente'; break;
			 	case 'I': echo 'Insuficiente'; break;
			 }			
			echo '</tr>';
			 
		 for ($capto;$capto<20;++$capto) {
			 echo '<tr><td class="Es2" >&nbsp;<td class="Es2" >&nbsp;<td class="Es2" >&nbsp;';
		 
		 }
		 echo '<tr><td class="Es2" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PROMEDIO GENERAL';
		 echo '<td class="Es2" align="center" >';
		 if ($cfin>0) {
		 	echo $ppgg=sprintf("%1.1f", round($gfin/$cfin,1));   } else { echo '&nbsp;'; }

		echo '<td width="40%" class="Es2">';
		if ($habil==1) {
		   echo 'Eximido';			
		} else {
			    if ($ppgg>0) {	echo $nume[substr($ppgg,0,1)].' coma '.$nume[substr($ppgg,2,1)]; }
		 		}
		 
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


		 $sqlobs="SELECT * FROM observa where codalu='$codalu'";
         $resobs=mysql_db_query($base,$sqlobs);$robs=mysql_fetch_array($resobs);
		 $observa= $robs["observa"];

		 	
		 $ditr1=$trb1-$inasis1;
		 $poras1=sprintf("%1.1f",(($trb1-$inasis1)*100)/$trb1);
		 $ditr2=$trb2-$inasis2;
		 $poras2=sprintf("%1.1f",(($trb2-$inasis2)*100)/$trb2);
		 $trg=$trb2+$trb1;
		 $ditr=$ditr1+$ditr2;
		 $inag=$inasis1+$inasis2;
		 $atrg=$atr+$atras2;
		 echo '<tr><td  class="Es2" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PORCENTAJE DE ASISTENCIA';
		 echo '<td class="Es2" align="center" >'; 	 
		 $uni=$trb1+$trb2+$trb3;
		 if ($uni)
		 	echo $porasg=sprintf("%3.0f",((($trb1+$trb2+$trb3)-($ina1+$ina2+$ina3))*100)/($trb1+$trb2+$trb3)).'%';
		 else echo 'ERR';
		 echo '<td  class="Es2">'; 	 
		 echo $detin=detasiste($porasg).' por ciento';
		 echo '</table>
		 <br>&nbsp;<br><br>';

		 echo '<table width="85%" align="center" class="Estilo2" border="0" cellspacing="0">';
		 echo '<tr><td valign="top" class="Est4">OBSERVACIONES : '.$observa;
		 echo '</td></tr>';
		 echo '</table><br>';

		 echo '<table width="85%"border="0" align="center" cellspacing="0">';
		 echo '<tr><td valign="top" class="Est4">SITUACION FINAL : ';
		 $sex=$row["sexo_al"];
		 if ($cte<300) {
 		     if ($cnc==8) {
			 		 if ($rep==0){
					 echo 'En consecuencia, el alumno es promovido a Primer Año de Enseñanza Media';
					 } else {
					 		echo 'El Alumno reprueba el '; 
							$pos = strpos ($nmc, '"');  echo substr($nmc,0,$pos).'  de Enseñanza General Básica';
					 		}
		     } else {
			 		 if ($rep==0){
						 echo 'En consecuencia, el alumno es promovid'.$kar.' a '.$mmi[$cnc].' año de Enseñanza General Básica';
					 } else {
					 		echo 'El Alumno reprueba el '; 
							$pos = strpos ($nmc, '"');  echo substr($nmc,0,$pos).'  de Enseñanza General Básica.';
					 		}
				    }						
		 } 
		 elseif ($cte>300 && $cte<400) {
		     if ($cnc==4) {
				 if ($rep==0){
					 echo 'El alumno aprueba el Cuarto año de Enseñanza Media Humanista Científico, por lo tanto obtiene la Licencia de Enseñanza Media';
				 } else {
						 echo 'El alumno reprueba el Cuarto año de Enseñanza Media Humanista Científico';
		 				}
			 } else {
			 		 if ($rep==0){
						 echo 'En consecuencia, el alumno es promovido a '.$mmi[$cnc].' de Enseñanza Media Humanista Científico';
					 } else {
					 		echo 'El Alumno reprueba el '; 
					 		$pos = strpos ($nmc, '"');  echo substr($nmc,0,$pos).'  de Enseñanza Media Humanista Científico.';
					 		}
			 		}
		 } elseif ($cte>400) {
			     if ($cnc==4) {
					 if ($rep==0){
						 echo 'El alumno aprueba el Cuarto año de Enseñanza Media área Técnico Profesional';
					 } else {
							 echo 'El alumno reprueba el Cuarto año de Enseñanza Media área Técnico Profesional';
		 					}
				 } else {
			 		 if ($rep==0){
						 echo 'En consecuencia, el alumno es promovid'.$kar.' a '.$mmi[$cnc].' de Enseñanza Media área Técnico Profesional';
					 } else {
					 		echo 'El Alumno reprueba el '; 
					 		$pos = strpos ($nmc, '"');  echo substr($nmc,0,$pos).'  de Enseñanza Media área Técnico Profesional.';
					 		}
			 		}
		 	}
		 
		 echo '<br></table><br>';

		 echo '<table width="85%" border="0" align="center" cellspacing="0">';
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td>&nbsp;<td>&nbsp;'; 
		 echo '<tr><td  width="50%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center"><strong>'.$nmpr.'</strong>'; 
		 echo '<td  width="50%"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center"><strong>'.$nmdir.'</strong>';
		 echo '<tr><td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center">PROFESOR JEFE'; 
		 echo '<td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center">DIRECTOR';
		 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Viña del Mar 21 de diciembre de 2010,impreso el '.substr($fec2,0,2).' de '.$mes[substr($fec2,3,2)].' '.substr($fec2,6,4); 
		 echo '<td>&nbsp;';
		 
		 echo '</table>';
		 
	 }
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
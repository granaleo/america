<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
?>

<html>
<head>
<title>Informe Detallado de Notas del Curso</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<STYLE>
 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
  .Es3 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 4px;
}

</STYLE>
</head>


<?php

include('sqlconect.php');include('fecha.php');
function concepto($not) {
 	$sal=$not;
	switch ($not) {
	  case 0: $sal=""; break;
	  case 3.5: $sal="I"; break;
	  case 4.5: $sal="S"; break;
	  case 5.5: $sal="B"; break;
	  case 6.5: $sal="MB"; break;
	}
	return $sal;
}

function vernota($vec,$nro,$sem,$nco) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1: if ($nco==1) $nota=$vec["nota1"]; else $nota=concepto($vec["nota1"]); break 2;
           case 2: if ($nco==1) $nota=$vec["nota2"]; else $nota=concepto($vec["nota2"]); break 2;
           case 3: if ($nco==1) $nota=$vec["nota3"]; else $nota=concepto($vec["nota3"]); break 2;
           case 4: if ($nco==1) $nota=$vec["nota4"]; else $nota=concepto($vec["nota4"]); break 2;
           case 5: if ($nco==1) $nota=$vec["nota5"]; else $nota=concepto($vec["nota5"]); break 2;
           case 6: if ($nco==1) $nota=$vec["nota6"]; else $nota=concepto($vec["nota6"]); break 2;
           case 7: if ($nco==1) $nota=$vec["nota7"]; else $nota=concepto($vec["nota7"]); break 2;
           case 8: if ($nco==1) $nota=$vec["nota8"]; else $nota=concepto($vec["nota8"]); break 2;
           case 9: if ($nco==1) $nota=$vec["nota9"]; else $nota=concepto($vec["nota9"]); break 2;
           case 10: if ($nco==1) $nota=$vec["nota0"]; else $nota=concepto($vec["nota0"]); break 2;
  		  }
  case 2: switch ($nro) {
           case 1: if ($nco==1) $nota=$vec["nota21"]; else $nota=concepto($vec["nota21"]); break 2;
           case 2: if ($nco==1) $nota=$vec["nota22"]; else $nota=concepto($vec["nota22"]); break 2;
           case 3: if ($nco==1) $nota=$vec["nota23"]; else $nota=concepto($vec["nota23"]); break 2;
           case 4: if ($nco==1) $nota=$vec["nota24"]; else $nota=concepto($vec["nota24"]); break 2;
           case 5: if ($nco==1) $nota=$vec["nota25"]; else $nota=concepto($vec["nota25"]); break 2;
           case 6: if ($nco==1) $nota=$vec["nota26"]; else $nota=concepto($vec["nota26"]); break 2;
           case 7: if ($nco==1) $nota=$vec["nota27"]; else $nota=concepto($vec["nota27"]); break 2;
           case 8: if ($nco==1) $nota=$vec["nota28"]; else $nota=concepto($vec["nota28"]); break 2;
           case 9: if ($nco==1) $nota=$vec["nota29"]; else $nota=concepto($vec["nota29"]); break 2;
           case 10: if ($nco==1) $nota=$vec["nota20"]; else $nota=concepto($vec["nota20"]); break 2;
  		  }
  case 3: switch ($nro) {
           case 1: if ($nco==1) $nota=$vec["nota31"]; else $nota=concepto($vec["nota31"]); break 2;
           case 2: if ($nco==1) $nota=$vec["nota32"]; else $nota=concepto($vec["nota32"]); break 2;
           case 3: if ($nco==1) $nota=$vec["nota33"]; else $nota=concepto($vec["nota33"]); break 2;
           case 4: if ($nco==1) $nota=$vec["nota34"]; else $nota=concepto($vec["nota34"]); break 2;
           case 5: if ($nco==1) $nota=$vec["nota35"]; else $nota=concepto($vec["nota35"]); break 2;
           case 6: if ($nco==1) $nota=$vec["nota36"]; else $nota=concepto($vec["nota36"]); break 2;
           case 7: if ($nco==1) $nota=$vec["nota37"]; else $nota=concepto($vec["nota37"]); break 2;
           case 8: if ($nco==1) $nota=$vec["nota38"]; else $nota=concepto($vec["nota38"]); break 2;
           case 9: if ($nco==1) $nota=$vec["nota39"]; else $nota=concepto($vec["nota39"]); break 2;
           case 10: if ($nco==1) $nota=$vec["nota30"]; else $nota=concepto($vec["nota30"]); break 2;
  		  }

}
return $nota;
}
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$fecsem=$rowin["fecsem2"];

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
  	 	 $apell=$row["apell_al"]; 
		 $apmat=$row["apmat_al"]; 
  		 $nomb=$row["nomb_al"]; 
		 $nrl=$row["nrolis_al"]; 
		 $codcur=$row["codcur_al"];
		 $nomapo=$row["nomapo_al"];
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
		 

 	     $prsql="SELECT * FROM profesor where cod_pr='$codp'";
         $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
         echo '<table width="99%" border="0" cellspacing="1">';
		 echo '<tr><td><font size="3" face="Geneva, Arial, Helvetica, sans-serif"><strong> &nbsp;<br>'.$nomin.'&nbsp;<br>&nbsp;<br>&nbsp;';

		 echo '<tr><td colspan="2"><div align="center" ><font size="3" face="Geneva, Arial, Helvetica, sans-serif"><strong>'.$nmc;
		 echo '<tr><td colspan="2"><div align="center" ><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Profesor Jefe : '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"];
 		switch($seme) { 
       	 case 1: echo '<br>1er Trimestre<br>&nbsp;'; break;
       	 case 2: echo '<br>2do Trimestre<br>&nbsp;';break;
       	 case 3: echo '<br>3er Trimestre<br>&nbsp;';break;
	    }
		 echo '<tr><td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ALUMNO :'.$apell.' '.$apmat.', '.$nomb;
		 echo '<td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">RUT :'.$row["rut_al"];
		 echo '</table>';
		 echo '<tr><td><div align="left" >&nbsp;';
         echo '<table width="99%" border="2" cellpadding="0" cellspacing="0"> <tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
         echo ' DESCRIPCION DEL SUBSECTORr<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 1&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 2&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 3&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 4&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">
		       &nbsp;&nbsp;&nbsp; 5&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 6&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 7&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 8&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp; 9&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;10&nbsp;&nbsp;&nbsp;<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Promedio<br>Subsector';

         $lsql="SELECT * FROM libro where codcurl='$codcur' AND codalul='$codalu'
     		       ORDER BY  nrosubl, codsubsl";
       	 $resl=mysql_db_query($base,$lsql); $gcor=$gprm=$sprm=$porsub=$prha=$rpm=$nt=$cor=0.0; $paco=0;
		 while ($rpr=mysql_fetch_array($resl)) {

		     ++$paco;
			 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
			 
			 $prss=$rpr["porsubl"];
			 $cor=0;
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
			 echo  substr($rss["nomsubs"],0,35);
			 if ($habil==1) {
				 echo '<td colspan="11"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E&nbsp;&nbsp;&nbsp;x&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;m&nbsp;&nbsp;&nbsp;i&nbsp;&nbsp;&nbsp;d&nbsp;&nbsp;&nbsp;o&nbsp;&nbsp;&nbsp;(&nbsp;&nbsp;&nbsp;a&nbsp;&nbsp;&nbsp;)';			
			 } else {
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">'; $nt=0;			
				 $nota1=vernota($rpr,1,$seme,$numcon); if ($numcon==1) { if ($nota1>0) {echo $nota1; if ($infpro==1) { $nt+=$nota1; ++$cor; }} 
																             else{ echo '&nbsp;';}
														   } else {echo $nota1; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota2=vernota($rpr,2,$seme,$numcon); if ($numcon==1) { if ($nota2>0) {echo $nota2; if ($infpro==1) { $nt+=$nota2; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota2; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota3=vernota($rpr,3,$seme,$numcon); if ($numcon==1) { if ($nota3>0) {echo $nota3; if ($infpro==1) { $nt+=$nota3; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota3; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota4=vernota($rpr,4,$seme,$numcon); if ($numcon==1) { if ($nota4>0) {echo $nota4; if ($infpro==1) { $nt+=$nota4; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota4; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota5=vernota($rpr,5,$seme,$numcon); if ($numcon==1) { if ($nota5>0) {echo $nota5; if ($infpro==1) { $nt+=$nota5; ++$cor; }}
															             else{ echo '&nbsp;';}
														   } else {echo $nota5; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota6=vernota($rpr,6,$seme,$numcon); if ($numcon==1) { if ($nota6>0) {echo $nota6; if ($infpro==1) { $nt+=$nota6; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota6; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota7=vernota($rpr,7,$seme,$numcon); if ($numcon==1) { if ($nota7>0) {echo $nota7; if ($infpro==1) { $nt+=$nota7; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota7; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota8=vernota($rpr,8,$seme,$numcon); if ($numcon==1) { if ($nota8>0) {echo $nota8; if ($infpro==1) { $nt+=$nota8; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota8; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota9=vernota($rpr,9,$seme,$numcon); if ($numcon==1) { if ($nota9>0) {echo $nota9; if ($infpro==1) { $nt+=$nota9; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota9; } 
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 $nota0=vernota($rpr,10,$seme,$numcon); if ($numcon==1) { if ($nota0>0) {echo $nota0; if ($infpro==1) { $nt+=$nota0; ++$cor; }}
																             else{ echo '&nbsp;';}
														   } else {echo $nota0; }  
				 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
				 if ($cor>0) { 
				 	$rpm=sprintf("%1.1f", round($nt/$cor,1));
					echo $rpm;
				 }else{ $rpm=0;echo '&nbsp;';}
				 /*echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
	             if ($numcon==1) {
				 	if ($prss==100) { 
				 	 	if($rpm>0 && is_numeric($rpm)) { echo $sprm=$rpm; $gprm+=$sprm; ++$gcor; 
						} else{
						   echo '&nbsp;';}						   					
					} else {
						$porsub +=$prss; $prha+=(($rpm*$prss)/100);
			   			if ($porsub>= 99) { echo sprintf("%1.1f", $prha); $gprm+=$prha; ++$gcor;$porsub=$prha=0;} else echo '&nbsp;';
				 	}
				 }*/
			}
		 }
		 for ($paco;$paco<17;$paco++) {echo '<tr><td colspan="11">&nbsp;'; }
		 echo '<tr><td class="Es3" colspan="12">&nbsp;</td>';
		 echo '</table>';
		 echo '</tr></table><br>';
		 
		 echo '<table width="90%" class="Estilo2" border="0" align="center" cellspacing="0">';
		 echo '<tr><td align="center" colspan="2"><strong>INASISTENCIAS / ATRASOS</strong>';
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '<tr><td  width="50%"align="right" class="Est3"> Inasistencias : <td class="Est3">';
          $lsql="SELECT * FROM inasistencia where aluina='$codalu' ORDER BY  fecina";
       	  $resl=mysql_db_query($base,$lsql);  $ina=0;
		  while ($rpr=mysql_fetch_array($resl)) {
			 if ($seme==1) { if ($rpr["fecina"]<$fecsem) ++$ina;
			 } elseif ($rpr["fecina"]>$fecsem) ++$ina;
		 
		 }
		 echo $ina;
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '<tr><td width="50%"align="right"class="Est3"> Atrasos : <td class="Est3">';
 		 $lsql="SELECT * FROM atrasos where aluatr='$codalu'
     		       ORDER BY  fecatr";
       	 $resl=mysql_db_query($base,$lsql); $atr=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			 if ($seme==1) { if ($rpr["fecatr"]<$fecsem) ++$atr;
			 } elseif ($rpr["fecatr"]>$fecsem) ++$atr;
		 }

		 echo $atr;
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '<tr><td width="50%"align="right"class="Est3"> Atrasos Interclases : <td class="Est3">';
 		 $lsql="SELECT * FROM atrainter where aluatr='$codalu'
     		       ORDER BY  fecatr";
       	 $resl=mysql_db_query($base,$lsql); $ain=0;
		 while ($rpr=mysql_fetch_array($resl)) {
			 if ($seme==1) { if ($rpr["fecatr"]<$fecsem) ++$ain;
			 } elseif ($rpr["fecatr"]>$fecsem) ++$ain;
		 }

		 echo $ain;
		 echo '<tr><td colspan="2">&nbsp;';
		 echo '</table>';
		 
/////////////////////////////////////////		 
         $lsql="SELECT * FROM inasistencia where aluina='$codalu'
     		       ORDER BY  fecina";
       	 $resl=mysql_db_query($base,$lsql); 	$nina=mysql_num_rows($resl);

		 echo '<br>&nbsp;<br>';
		 echo '<table width="90%"border="0" align="center" cellspacing="1"> <tr><td colspan="2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
 		 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
		 echo '&nbsp;'; $paco=0;

		 //echo 'INASISTENCIAS ('; $paco=0;
		 //echo $nina.')';
		 /*
		 while ($rpr=mysql_fetch_array($resl)) {
		 	++$paco;
			 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 echo cambia_normal($rpr["fecina"]);
			 echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 if ($rpr["jusina"]==1) { echo 'Justificada';
			 } else {echo 'NO Justificada'; }			
		 }
		 */
		 for ($paco;$paco<2;$paco++) {echo '<tr><td>&nbsp;'; }

		 $lsql="SELECT * FROM atrasos where aluatr='$codalu'
     		       ORDER BY  fecatr";
       	 $resl=mysql_db_query($base,$lsql); 	$natr=mysql_num_rows($resl);

		 echo '</table><td>';
		 echo '<table width="90%"border="0" align="center" cellspacing="1"> <tr><td colspan="2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
		 echo '<tr><td height="28"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
		 echo '&nbsp;'; $paco=0;

		 //echo 'ATRASOS ('; $paco=0;
 		 //echo $natr.')';

		 /*while ($rpr=mysql_fetch_array($resl)) {
		 	++$paco;
			 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 echo cambia_normal($rpr["fecatr"]);
			 echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 if ($rpr["jusatr"]==1) { echo 'Justificada';
			 } else {echo 'NO Justificada'; }
		 }*/
		 for ($paco;$paco<1;$paco++) {echo '<tr><td>&nbsp;'; }
		 
		 echo '</table><br><br>';
		 echo '<table width="89%" border="0" align="center" cellspacing="1"> <tr><td colspan="4" height="24"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
		 echo 'OBSERVACIONES';$paco=0;
 		 /*$lsql="SELECT * FROM anotacion where aluano='$codalu'
     		       ORDER BY  fecano";
       	 $resl=mysql_db_query($base,$lsql); 
		 while ($rpr=mysql_fetch_array($resl)) {
		 	++$paco;
			 echo '<tr><td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 $prf=$rpr["profano"]; $ssql="SELECT * FROM profesor where cod_pr='$prf'";
          	 $ress=mysql_db_query($base,$ssql);$rss=mysql_fetch_array($ress);
			 echo  substr($nomp=$rss["appat_pr"].' '.$rss["apmat_pr"].', '.$rss["nom_pr"],0,30); 
			 echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 echo cambia_normal($rpr["fecano"]);
			 echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 if ($rpr["tipano"]==1) { echo 'Positiva';
			 } else {echo 'Negativa'; }
 			 echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><div align="center" >';
			 echo $rpr["reano"];

		 }
		 */
		 for ($paco;$paco<7;$paco++) {echo '<tr><td>&nbsp;<br>'; }
		 //echo '<div align="right"><br> PROFESOR JEFE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; 
		 
		 echo '<br></table><br>';
		 		$dias = array("Monday"    => "Lunes"     ,"Lunes"     => "Monday", 
				  "Tuesday"   => "Martes"    ,"Martes"    => "Tuesday", 
				  "Wednesday" => "Miercoles" ,"Miercoles" => "Wednesday", 
				  "Thursday"  => "Jueves"    ,"Jueves"    => "Thursday", 
				  "Friday"    => "Viernes"   ,"Viernes"   => "Friday", 
				  "Saturday"  => "Sabado"    ,"Sabado"    => "Saturday", 
				  "Sunday"    => "Domingo"   ,"Domingo"   => "Sunday" ); 

		$mes = array("January"   =>"Enero"      ,"Enero"      => "January", 
				 "February"  =>"Febrero"    ,"Febrero"    => "February", 
				 "March"     =>"Marzo"      ,"Marzo"      => "March", 
				 "April"     =>"Abril"      ,"Abril"      => "April", 
				 "May"       =>"Mayo"       ,"Mayo"       => "May", 
				 "June"      =>"Junio"      ,"Junio"      => "June", 
				 "July"      =>"Julio"      ,"Julio"      => "July", 
				 "August"    =>"Agosto"     ,"Agosto"     => "August", 
				 "September" =>"Septiembre" ,"Septiembre" => "September", 
				 "October"   =>"Octubre"    ,"Octubre"    => "October", 
				 "November"  =>"Noviembre"  ,"Noviembre"  => "November", 
				 "December"  =>"Diciembre"  ,"Diciembre"  => "December"); 
		$fecha = $dias[date("l")] . ", " .date("d"). " de ". $mes[date("F")]. " ".date("Y"); echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">Impreso el '.$fecha;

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
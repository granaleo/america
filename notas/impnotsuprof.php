<?php session_start();   ?>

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
</STYLE>
</head>


<?php

include('sqlconect.php');include('fecha.php');
function concepto($not) {
 	$sal=$not;
	if ($not==0) $sal="&nbsp;";
	elseif ($not>0 && $not<3.8) $sal="I";
	      elseif ($not>3.8 && $not<4.6) $sal="S";
		      elseif ($not>4.6 && $not<5.8) $sal="B";
			      elseif ($not>5.8 ) $sal="MB";			
	/*switch ($not) {
	  case 0: $sal="&nbsp;"; break;
	  case 3.5: $sal="I"; break;
	  case 4.5: $sal="S"; break;
	  case 5.5: $sal="B"; break;
	  case 6.5: $sal="MB"; break;
	}*/
	return $sal;
}

function vernota($vec,$nro,$sem,$nco) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1:  $nota=$vec["nota1"];  break 2;
           case 2:  $nota=$vec["nota2"];  break 2;
           case 3:  $nota=$vec["nota3"];  break 2;
           case 4:  $nota=$vec["nota4"];  break 2;
           case 5:  $nota=$vec["nota5"];  break 2;
           case 6:  $nota=$vec["nota6"];  break 2;
           case 7:  $nota=$vec["nota7"];  break 2;
           case 8:  $nota=$vec["nota8"];  break 2;
           case 9:  $nota=$vec["nota9"];  break 2;
           case 10:  $nota=$vec["nota0"]; break 2;
           case 11:  $nota=$vec["prm1"]; break 2;

  		  }
  case 2: switch ($nro) {
           case 1: $nota=$vec["nota21"];  break 2;
           case 2:  $nota=$vec["nota22"];  break 2;
           case 3:  $nota=$vec["nota23"];  break 2;
           case 4:  $nota=$vec["nota24"];  break 2;
           case 5: $nota=$vec["nota25"];  break 2;
           case 6:  $nota=$vec["nota26"];  break 2;
           case 7:  $nota=$vec["nota27"];  break 2;
           case 8:  $nota=$vec["nota28"];  break 2;
           case 9:  $nota=$vec["nota29"];  break 2;
           case 10:  $nota=$vec["nota20"];  break 2;
           case 11:  $nota=$vec["prm2"]; break 2;

  		  }
  case 3: switch ($nro) {
           case 1: $nota=$vec["nota31"];  break 2;
           case 2:  $nota=$vec["nota32"];  break 2;
           case 3: $nota=$vec["nota33"];  break 2;
           case 4: $nota=$vec["nota34"];  break 2;
           case 5:  $nota=$vec["nota35"];  break 2;
           case 6:  $nota=$vec["nota36"];  break 2;
           case 7:  $nota=$vec["nota37"];  break 2;
           case 8:  $nota=$vec["nota38"];  break 2;
           case 9:  $nota=$vec["nota39"];  break 2;
           case 10:  $nota=$vec["nota30"];  break 2;
           case 11:  $nota=$vec["prm3"]; break 2;
		   
  		  }

}
return $nota;
}

function vfecha($vec,$nro,$sem) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1:  $fecha=cambia_normal($vec["fecp1"]);  break 2;
           case 2:  $fecha=cambia_normal($vec["fecp2"]);  break 2;
           case 3:  $fecha=cambia_normal($vec["fecp3"]);  break 2;
           case 4:  $fecha=cambia_normal($vec["fecp4"]);  break 2;
           case 5:  $fecha=cambia_normal($vec["fecp5"]);  break 2;
           case 6:  $fecha=cambia_normal($vec["fecp6"]);  break 2;
           case 7:  $fecha=cambia_normal($vec["fecp7"]);  break 2;
           case 8:  $fecha=cambia_normal($vec["fecp8"]);  break 2;
           case 9:  $fecha=cambia_normal($vec["fecp9"]);  break 2;
           case 10: $fecha=cambia_normal($vec["fecp0"]);  break 2;
           case 11: $fecha=cambia_normal($vec["fecp1s"]); break 2;

  		  }
  case 2: switch ($nro) {
           case 1:  $fecha=cambia_normal($vec["fecp21"]);  break 2;
           case 2:  $fecha=cambia_normal($vec["fecp22"]);  break 2;
           case 3:  $fecha=cambia_normal($vec["fecp23"]);  break 2;
           case 4:  $fecha=cambia_normal($vec["fecp24"]);  break 2;
           case 5:  $fecha=cambia_normal($vec["fecp25"]);  break 2;
           case 6:  $fecha=cambia_normal($vec["fecp26"]);  break 2;
           case 7:  $fecha=cambia_normal($vec["fecp27"]);  break 2;
           case 8:  $fecha=cambia_normal($vec["fecp28"]);  break 2;
           case 9:  $fecha=cambia_normal($vec["fecp29"]);  break 2;
           case 10: $fecha=cambia_normal($vec["fecp20"]);  break 2;
           case 11: $fecha=cambia_normal($vec["fecp2s"]);  break 2;

  		  }
  case 3: switch ($nro) {
           case 1:  $fecha=cambia_normal($vec["fecp31"]);  break 2;
           case 2:  $fecha=cambia_normal($vec["fecp32"]);  break 2;
           case 3:  $fecha=cambia_normal($vec["fecp33"]);  break 2;
           case 4:  $fecha=cambia_normal($vec["fecp34"]);  break 2;
           case 5:  $fecha=cambia_normal($vec["fecp35"]);  break 2;
           case 6:  $fecha=cambia_normal($vec["fecp36"]);  break 2;
           case 7:  $fecha=cambia_normal($vec["fecp37"]);  break 2;
           case 8:  $fecha=cambia_normal($vec["fecp38"]);  break 2;
           case 9:  $fecha=cambia_normal($vec["fecp39"]);  break 2;
           case 10: $fecha=cambia_normal($vec["fecp30"]);  break 2;
           case 11: $fecha=cambia_normal($vec["fecp3s"]);  break 2;
		   
  		  }

}
return $fecha;
}




$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$comin=$rowin["cmna1"];
$paso=1;
for ($a=1;$a<$co;$a++){
     switch ($a) {
        case 1:   $codss=$codalu1;  if (isset($che1))$nro=$che1; else $nro=0;  break;
        case 2:   $codss=$codalu2;  if (isset($che2))$nro=$che2; else $nro=0; break;
        case 3:   $codss=$codalu3;  if (isset($che3))$nro=$che3; else $nro=0; break;
        case 4:   $codss=$codalu4;  if (isset($che4))$nro=$che4; else $nro=0; break;
        case 5:   $codss=$codalu5;  if (isset($che5))$nro=$che5; else $nro=0; break;
        case 6:   $codss=$codalu6;  if (isset($che6))$nro=$che6; else $nro=0; break;
        case 7:   $codss=$codalu7;  if (isset($che7))$nro=$che7; else $nro=0; break;
        case 8:   $codss=$codalu8;  if (isset($che8))$nro=$che8; else $nro=0; break;
        case 9:   $codss=$codalu9;  if (isset($che9))$nro=$che9; else $nro=0; break;
        case 10:  $codss=$codalu10; if (isset($che10))$nro=$che10; else $nro=0; break;
        case 11:  $codss=$codalu11; if (isset($che11))$nro=$che11; else $nro=0; break;
        case 12:  $codss=$codalu12; if (isset($che12))$nro=$che12; else $nro=0; break;
        case 13:  $codss=$codalu13; if (isset($che13))$nro=$che13; else $nro=0; break;
        case 14:  $codss=$codalu14; if (isset($che14))$nro=$che14; else $nro=0; break;
        case 15:  $codss=$codalu15; if (isset($che15))$nro=$che15; else $nro=0; break;
	    case 16:  $codss=$codalu16; if (isset($che16))$nro=$che16; else $nro=0; break;
  	    case 17:  $codss=$codalu17; if (isset($che17))$nro=$che17; else $nro=0; break;
	    case 18:  $codss=$codalu18; if (isset($che18))$nro=$che18; else $nro=0; break;
	    case 19:  $codss=$codalu19; if (isset($che19))$nro=$che19; else $nro=0; break;
	    case 20:  $codss=$codalu20; if (isset($che20))$nro=$che20; else $nro=0; break;
     }
	 if ($nro==1) {
	     $uno=$cte.'-'.$cnc.$cle;
	 	 //echo $a.' '.$codalu.' '.'<br>';
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;
	    echo '<div align="left"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;'.$nomin.'<br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;'.$dirin.'<br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;'.$comin.'<br>';

 	    $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	    echo '<div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong> ';
		echo $rpr["nom_c"].'<br>'; $codp=$rpr["prjecu_c"];
 	    $prsql="SELECT * FROM profesor where cod_pr='$codp'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		echo 'Profesor Jefe : '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"].'</strong<br>';
		
 	    $prsql="SELECT * FROM subsectores where codsubs='$codss'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	    echo '<div align="left"><font size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';		
		echo 'Subsector : '.$rpr["nomsubs"].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		
 	    $pruesql="SELECT * FROM prueba where codcurp='$uno' AND codsubsp='$codss'";
        $resprue=mysql_db_query($base,$pruesql);$rprue=mysql_fetch_array($resprue);
		$cpss=$rprue["codprop"];
			
 	    $prsql="SELECT * FROM profesor where cod_pr='$cpss'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);		
		echo 'Profesor : '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';	
		$ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cnc' AND letcu_sc='$cle' AND  codss_sc='$codss'"; 
		$sres=mysql_db_query($base,$ssql);
		$rows=mysql_fetch_array($sres);
		$numcon=$rows["numcon_sc"];
		echo '&nbsp;&nbsp;&nbsp;&nbsp;';
		switch($seme) { 
       	 case 1: echo '1er Semestre<br>'; break;
       	 case 2: echo '2do Semestre<br>';break;
       	 case 3: echo '3er Semestre<br>';break;
	    }
		echo '<table width="98%" border="1" align="center" cellpadding="0" cellspacing="0">';
		echo '<tr>';
	    echo '<td rowspan="2"><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
		echo 'Nr';
		echo '</td>';		  
	    echo '<td rowspan="2"><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
		echo 'Nombre del Alumno';
		echo '</td>'; $ip=1;		  
		do  {
	    	echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
			echo $ip;
	    	echo '</td>';		
			++$ip;  
		} while ($ip!=11);
	
	    echo '<td rowspan="2"><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
		echo 'Prm';
		echo '</strong></td>';		  
	    echo '<td rowspan="2"><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
		echo 'Prueba<br>Sintesis';
		echo '</strong></td>';		  
		
		echo '</tr>';$ip=1;		  
		do  {
	    	echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"><strong>';
			$fech=vfecha($rprue,$ip,$seme); if (substr($fech,0,2)!=0) echo substr($fech,0,5); else echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
	    	echo '</td>';		
			++$ip;  
		} while ($ip!=11);		
		echo '</tr>';
 	 	$prsql="SELECT * FROM libro where codcurl='$uno' AND codsubsl='$codss'
		        ORDER BY  nrolis, nomalul";
       	$respr=mysql_db_query($base,$prsql); 
		while ($rpr=mysql_fetch_array($respr)) {
   			$cdalu=$rpr["codalul"];$corr=0; $ntprom=0;
			echo '<tr valign="middle">';
	   		echo '<td><div align="center"><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> ';
			echo $rpr["nrolis"];

	   		echo '<td><font size="1" face="Geneva, Arial, Helvetica, sans-serif"> &nbsp;&nbsp;&nbsp;';
			echo substr($rpr["nomalul"],0,35);
			for ($ica=1;$ica<11;$ica++) {
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,$ica,$seme,$numcon); if ($nota1>0) { $ntprom+=$nota1; ++$corr;}
			 if ($numcon==1) { if ($nota1>0) echo $nota1; else echo '&nbsp;';}			                   
  		     else {  echo concepto($nota1); } 
			}
			 /*echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,2,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,3,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,4,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,5,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,6,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,7,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,8,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,9,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';			
			 $nota1=vernota($rpr,10,$seme,$numcon); 
			 if ($numcon==1) { if ($nota1>0) {echo $nota1; $ntprom+=$nota1; ++$corr; }else{ echo '&nbsp;';}
  		     } else {echo $nota1; } 
			 */
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';

			 $nota1=vernota($rpr,11,$seme,$numcon); 
			 if ($nota1>0) {
			     if ($numcon==1) { if ($nota1>0) echo $nota1; else echo '&nbsp;';}			                   
		  		     else {  echo concepto($nota1); } 
			 } else {
				 if ($corr>0) { 
				    $nt=sprintf("%1.1f", $ntprom/$corr);  $nt=substr($nt,0,3);
					if ($numcon==1) { echo $nt; 
  		    	 	} else {echo concepto($nt); } 
				
				 } else { echo '&nbsp;';}
			 }
			 echo '<td><div align="center" ><font size="1" face="Geneva, Arial, Helvetica, sans-serif">';
			 switch ($seme) {
			  case 1: if ($rpr["nota1s"]>0) echo $rpr["nota1s"]; else echo '&nbsp;';break;
			  case 2: if ($rpr["nota2s"]>0) echo $rpr["nota2s"]; else echo '&nbsp;';break;
			  case 3: if ($rpr["nota3s"]>0) echo $rpr["nota3ss"]; else echo '&nbsp;';break;
			 }
			 
		}
		echo '</table>';
		echo '<div align="left">';
		echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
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
		$fecha = $dias[date("l")] . ", " .date("d"). " de ". $mes[date("F")]. " ".date("Y"); echo '<font size="1" face="Geneva, Arial, Helvetica, sans-serif">Impreso el '.$fecha.' a las '.date("h:i:s A");
		echo '<br><br><div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">';
		echo '<u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Profesor Jefe o Encargado de Revisión&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		echo '<br>';

	}
}
?>
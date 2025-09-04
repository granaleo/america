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
<script>
function setLyr(obj,lyr)
{
	var newX = findPosX(obj);
	var newY = findPosY(obj);
	newY -= 50;
	newX -= 350;
	var x = new getObj(lyr);
	x.style.top = newY + 'px';
	x.style.left = newX + 'px';
    var thisLevel = document.getElementById( lyr );
	thisLevel.style.display = "block";
	
}
function outer(obj,lyr)
{
	var thisLevel = document.getElementById( lyr );
	thisLevel.style.display = "none";
}

function findPosX(obj)
{
	var curleft = 0;
	if (obj.offsetParent)
	{
		while (obj.offsetParent)
		{
			curleft += obj.offsetLeft
			obj = obj.offsetParent;
		}
	}
	else if (obj.x)
		curleft += obj.x;
	return curleft;
}

function findPosY(obj)
{
	var curtop = 0;
	var printstring = '';
	if (obj.offsetParent)
	{
		while (obj.offsetParent)
		{
			printstring += ' element ' + obj.tagName + ' has ' + obj.offsetTop;
			curtop += obj.offsetTop
			obj = obj.offsetParent;
		}
	}
	else if (obj.y)
		curtop += obj.y;
	window.status = printstring;
	return curtop;
}


function getObj(name)
{
 if (document.getElementById)
 {
	   this.obj = document.getElementById(name);
	   this.style = document.getElementById(name).style;
 }
 else if (document.all)
 {
	   this.obj = document.all[name];
	   this.style = document.all[name].style;
 }
 else if (document.layers)
 {
	   if (document.layers[name])
	   {
	   	this.obj = document.layers[name];
	   	this.style = document.layers[name];
	   }
	   else
	   {
	    this.obj = document.layers.testP.layers[name];
	    this.style = document.layers.testP.layers[name];
	   }
 }
}


</script>

<STYLE>
.testlayer {
	position: absolute;
	color: #FFFFFF;
	top: 20px;
	z-index: 3;
	background-color: #9792BC;
	height: 70px;
	width: 350px;
	border-top-width: 2px;
	border-right-width: 2px;
	border-bottom-width: 2px;
	border-left-width: 2px;
	border-top-style: solid;
	border-top-color: #413F61;
	border-right-color: #413F61;
	border-bottom-color: #413F61;
	border-left-color: #413F61;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 9px;
	text-decoration: none;
}

.testP {
	position: absolute;
	top: 200px;
	z-index: 10;
	background-color: #ffffff;
	visibility: hidden;
	z-index: 2;
}

 H1.SaltoDePagina
 {
     PAGE-BREAK-AFTER: always
 }
 .Estilo1 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 11px;
}
 .Estilo11 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 11px;
	color: #FF0000;
}
 .Estilo2 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 10px;
}
 .Estilo3 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 4px;
}
 .Estilo4 {
	font-family: Verdana, Arial, sans-serif;
	font-size: 10px;
	cursor: crosshair;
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
function vdes($vec,$nro,$sem) {
switch ($sem) {
  case 1: switch ($nro) {
           case 1:  $des=$vec["des11"];  break 2;
           case 2:  $des=$vec["des12"];  break 2;
           case 3:  $des=$vec["des13"];  break 2;
           case 4:  $des=$vec["des14"];  break 2;
           case 5:  $des=$vec["des15"];  break 2;
           case 6:  $des=$vec["des16"];  break 2;
           case 7:  $des=$vec["des17"];  break 2;
           case 8:  $des=$vec["des11"];  break 2;
           case 9:  $des=$vec["des19"];  break 2;
           case 10: $des=$vec["des10"];  break 2;
  		  }
  case 2: switch ($nro) {
           case 1:  $des=$vec["des21"];  break 2;
           case 2:  $des=$vec["des22"];  break 2;
           case 3:  $des=$vec["des23"];  break 2;
           case 4:  $des=$vec["des24"];  break 2;
           case 5:  $des=$vec["des25"];  break 2;
           case 6:  $des=$vec["des26"];  break 2;
           case 7:  $des=$vec["des27"];  break 2;
           case 8:  $des=$vec["des28"];  break 2;
           case 9:  $des=$vec["des29"];  break 2;
           case 10: $des=$vec["des20"];  break 2;
  		  }
  case 3: switch ($nro) {
           case 1:  $des=$vec["des31"];  break 2;
           case 2:  $des=$vec["des32"];  break 2;
           case 3:  $des=$vec["des33"];  break 2;
           case 4:  $des=$vec["des34"];  break 2;
           case 5:  $des=$vec["des35"];  break 2;
           case 6:  $des=$vec["des36"];  break 2;
           case 7:  $des=$vec["des37"];  break 2;
           case 8:  $des=$vec["des38"];  break 2;
           case 9:  $des=$vec["des39"];  break 2;
           case 10: $des=$vec["des30"];  break 2;
  		  }

}
return $des;
}




$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nomin=$rowin["nomb1"];
$dirin=$rowin["dire1"];
$cdad=$rowin["cdad1"];
$comin=$rowin["cmna1"];
$paso=1;
$vari=$suna=0;
$vari=array();
$suna=array();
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
	    case 21:  $codss=$codalu21; if (isset($che21))$nro=$che21; else $nro=0; break;
	    case 22:  $codss=$codalu22; if (isset($che22))$nro=$che22; else $nro=0; break;
	    case 23:  $codss=$codalu23; if (isset($che23))$nro=$che23; else $nro=0; break;
	    case 24:  $codss=$codalu24; if (isset($che24))$nro=$che24; else $nro=0; break;
	    case 25:  $codss=$codalu25; if (isset($che25))$nro=$che25; else $nro=0; break;
	    case 26:  $codss=$codalu26; if (isset($che26))$nro=$che26; else $nro=0; break;
	    case 27:  $codss=$codalu27; if (isset($che27))$nro=$che27; else $nro=0; break;
	    case 28:  $codss=$codalu28; if (isset($che28))$nro=$che28; else $nro=0; break;
	    case 29:  $codss=$codalu29; if (isset($che29))$nro=$che29; else $nro=0; break;
	    case 30:  $codss=$codalu30; if (isset($che30))$nro=$che30; else $nro=0; break;
     }
	 if ($nro==1) {
		$vari=$suna=0;
		$vari=array();
		$suna=array();
	 	
	     $uno=$cte.'-'.$cnc.$cle;
	 	 //echo $a.' '.$codalu.' '.'<br>';
	     if ($paso>1) {echo '<H1 class=SaltoDePagina> </H1>'; }
		 ++$paso;
	    echo '<div align="left"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;'.$nomin.'<br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;'.$dirin.'<br>';
	    echo '<font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;'.$cdad.' - '.$comin.'<br>';

 	    $prsql="SELECT * FROM cursos where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	    echo '<div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong> ';
		echo $rpr["nom_c"].'<br>'; $codp=$rpr["prjecu_c"];
 	    $prsql="SELECT * FROM profesor where cod_pr='$codp'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
		echo 'Profesor Jefe : '.$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"]; echo '<br>';
		switch($seme) { 
       	 case 1: echo '1er Trimestre<br></strong>'; break;
       	 case 2: echo '2do Trimestre<br></strong>'; break;
       	 case 3: echo '3er Trimestre<br></strong>'; break;
	    }

		
 	    $prsql="SELECT * FROM subsectores where codsubs='$codss'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);
	    echo '<div class="Estilo2" align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';		
		echo 'SUBSECTOR : '.$rpr["nomsubs"].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		
 	    $pruesql="SELECT * FROM prueba where codcurp='$uno' AND codsubsp='$codss'";
        $resprue=mysql_db_query($base,$pruesql);$rprue=mysql_fetch_array($resprue);
		$cpss=$rprue["codprop"];
			
 	    $prsql="SELECT * FROM profesor where cod_pr='$cpss'";
        $respr=mysql_db_query($base,$prsql);$rpr=mysql_fetch_array($respr);		
		echo 'PROFESOR : '.$np=$rpr["appat_pr"].' '.$rpr["apmat_pr"].', '.$rpr["nom_pr"];
		$ssql = "SELECT * FROM subscur WHERE codte_sc='$cte' AND nrocu_sc='$cnc' AND letcu_sc='$cle' AND  codss_sc='$codss'"; 
		$sres=mysql_db_query($base,$ssql);
		$rows=mysql_fetch_array($sres);
		$numcon=$rows["numcon_sc"];
		echo '&nbsp;&nbsp;&nbsp;&nbsp;';
		echo '<table width="98%" border="1" align="center" cellpadding="0" cellspacing="0">';
		echo '<tr>';
	    echo '<td class="Estilo1"rowspan="2"><div align="center"><strong>';
		echo 'Nr';
		echo '</td>';		  
	    echo '<td class="Estilo1"rowspan="2"><div align="center"><strong>';
		echo 'Nombre del Alumno';
		echo '</td>'; $ip=1;		  
		do  {
	    	echo '<td class="Estilo1"><div align="center"><strong>';
			echo $ip;
	    	echo '</td>';		
			++$ip;  
		} while ($ip!=11);
	
	    echo '<td class="Estilo1" rowspan="2"><div align="center"><strong>';
		echo 'Prm';
		echo '</strong></td>';		  
	    echo '</td>';		  
		
		echo '</tr>';$ip=1;		  
		do  {
			 $sqlcierre = "SELECT * FROM pruecierre WHERE curso='$uno' AND subs='$codss' AND nmro='$ip'"; 
			 $rescie=mysql_db_query($base,$sqlcierre);
			 $rcie=mysql_fetch_array($rescie);
 		 	 $fep=cambia_normal(substr($rcie["fecha"],0,10));  		 
		
	    	echo '<td align="center" class="Estilo2" ';
			$fech=vfecha($rprue,$ip,$seme); 
			$des=vdes($rprue,$ip,$seme); 
			$car=0;
			if (substr($fech,0,2)!=0) {
				$car=1;
			    echo 'onMouseOver="setLyr(this,'.$ip.$codss.')" OnMouseOut="outer(this,'.$ip.$codss.')"';				
			 	echo '><strong>'.substr($fech,0,5); 				
			} else echo '>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
if($car==1) 
echo '<div id="'.$ip.$codss.'" class="testlayer" style="DISPLAY: none; ">
		  <table width="100%" class="Estilo4" border="0" cellspacing="0" cellpadding="5">
  <tr>
    <td  align="left">&nbsp;&nbsp;<strong>'.substr($rpr["nomsubs"],0,35).'</strong><br>
       &nbsp;&nbsp;'.$np.'<br>
       &nbsp;&nbsp;Realizada : '.($fech).' &nbsp;&nbsp;&nbsp; Entregada : '.$fep.'<br>
       &nbsp;&nbsp;Det. : '.$des.'
	   </td>
  </tr>
</table>
 </div>';			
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
	   		echo '<td  class="Estilo1"><div align="center">';
			echo $rpr["nrolis"];

	   		echo '<td  class="Estilo1">&nbsp;';
			echo substr($rpr["nomalul"],0,40);
			for ($ica=1;$ica<11;$ica++) {
			 echo '<td align="center" ';		
			 $nota1=vernota($rpr,$ica,$seme,$numcon); 
			 if($nota1>0 && $nota1<4.0) echo 'class="Estilo11">'; else echo 'class="Estilo1">';
			 if ($nota1>0) { $ntprom+=$nota1; ++$corr;}			 
			 if ($numcon==1) { if ($nota1>0) echo $nota1; else echo '&nbsp;';}			                   
  		     else {  echo concepto($nota1); } 
			 
			 $suna[1][$ica]+=$nota1; if ($nota1) ++$suna[2][$ica];
			 if ($nota1>0 && $nota1<4.0) ++$vari[1][$ica];
			 elseif ($nota1>0 && $nota1<5.0) ++$vari[2][$ica];
			 elseif ($nota1>0 && $nota1<6.0) ++$vari[3][$ica];
			 elseif ($nota1>5.9 && $nota1< 7.1)				 ++$vari[4][$ica];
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
			 echo '<td align="center" class="Estilo1">';

				 if ($corr>0) { 
				    $nt=sprintf("%1.1f", round($ntprom/$corr,1));
					if ($numcon==1) { 
						echo $nt; 
					    $suna[1][12]+=$nt; if ($nt) ++$suna[2][12];

						if ($nt>0 && $nt<4.0) ++$vari[1][12];
						elseif ($nt>0 && $nt<5.0) ++$vari[2][12];
						elseif ($nt>0 && $nt<6.0) ++$vari[3][12];
						elseif ($nt>5.9 && $nt< 7.1) ++$vari[4][12];					
  		    	 	} else {echo concepto($nt); } 
				
				 } else { echo '&nbsp;';}
			 
			 
		}
		echo '<tr><td  class="Estilo3" colspan="13"><div align="right" >&nbsp;';
		
		echo '<tr><td  class="Estilo1" colspan="2"><div align="right" >
			  Promedio de la Prueba&nbsp;&nbsp;&nbsp;
			  <td class="Estilo1"align="center ">&nbsp;'; 
			  	if ($suna[1][1]>0) echo sprintf("%1.1f", round($suna[1][1]/$suna[2][1],1)); 
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][2]>0) echo sprintf("%1.1f", round($suna[1][2]/$suna[2][2],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][3]>0) echo sprintf("%1.1f", round($suna[1][3]/$suna[2][3],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][4]>0) echo sprintf("%1.1f", round($suna[1][4]/$suna[2][4],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][5]>0) echo sprintf("%1.1f", round($suna[1][5]/$suna[2][5],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][6]>0) echo sprintf("%1.1f", round($suna[1][6]/$suna[2][6],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][7]>0) echo sprintf("%1.1f", round($suna[1][7]/$suna[2][7],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][8]>0) echo sprintf("%1.1f", round($suna[1][8]/$suna[2][8],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][9]>0) echo sprintf("%1.1f", round($suna[1][9]/$suna[2][9],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][10]>0) echo sprintf("%1.1f", round($suna[1][10]/$suna[2][10],1));
			  echo '<td class="Estilo1"align="center ">&nbsp;';
			    if ($suna[1][12]>0) echo sprintf("%1.1f", round($suna[1][12]/$suna[2][12],1));
			  
		echo '<tr><td  class="Estilo1" colspan="2"><div align="right" >
			  Notas entre  1.0  a  3.9&nbsp;&nbsp;&nbsp;
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][1].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][2].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][3].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][4].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][5].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][6].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][7].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][8].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][9].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][10].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[1][12];
		echo '<tr><td class="Estilo1"colspan="2"><div align="right" >
			   4.0  a  4.9&nbsp;&nbsp;&nbsp;
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][1].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][2].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][3].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][4].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][5].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][6].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][7].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][8].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][9].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][10].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[2][12];
		echo '<tr><td class="Estilo1"colspan="2"><div align="right" >
			   5.0  a  5.9&nbsp;&nbsp;&nbsp;
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][1].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][2].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][3].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][4].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][5].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][6].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][7].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][8].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][9].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][10].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[3][12];
		echo '<tr><td class="Estilo1"colspan="2"><div align="right" >
			   6.0  a  7.0&nbsp;&nbsp;&nbsp;
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][1].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][2].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][3].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][4].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][5].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][6].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][7].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][8].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][9].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][10].'
			  <td class="Estilo1"align="right">&nbsp;'.$vari[4][12];
		
		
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
<script type="text/javascript" language="javascript1.2">
<!--
// Do print the page
if (typeof(window.print) != 'undefined') {
    window.print();
}
//-->
</script>
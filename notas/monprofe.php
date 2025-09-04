<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
$hoy=time();
$dh=date("d",$hoy);
$mh=date("m",$hoy);
$ah=date("Y",$hoy);
if(!$mm) {
	$mm=date("m",$hoy);
	$aa=date("Y",$hoy);
}
include('sqlconect.php');

$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];

?>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
<!--
//-->
</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp;Monitoreo de Profesores  </h2>
<table width="100%"  border="0">
  <tr> 
    <td>        <div align="center"></font> </div>    </td>
  </tr>
  <tr> 
    <td>&nbsp;
<?php  
	$mes = array("01"   =>"Enero"      , 
				 "02"  =>"Febrero"    ,
				 "03"     =>"Marzo"      ,
				 "04"     =>"Abril"      ,
				 "05"       =>"Mayo"       ,
				 "06"      =>"Junio"      ,
				 "07"      =>"Julio"      ,
				 "08"    =>"Agosto"     ,
				 "09" =>"Septiembre" ,
				 "10"   =>"Octubre"    ,
				 "11"  =>"Noviembre"  ,
				 "12"  =>"Diciembre",
				 "1"   =>"Enero"      , 
				 "2"  =>"Febrero"    ,
				 "3"     =>"Marzo"      ,
				 "4"     =>"Abril"      ,
				 "5"       =>"Mayo"       ,
				 "6"      =>"Junio"      ,
				 "7"      =>"Julio"      ,
				 "8"    =>"Agosto"     ,
				 "9" =>"Septiembre" ); 

	$dd=01;
	$val=mktime(09,09,09,$mm,$dd,$aa);
	$mma=$mm-1;$aaa=$aa;
	if ($mma<1) {--$aaa; $mma=12; }
	
	$mmd=$mm+1;$aad=$aa;
	if ($mmd>12) {++$aad; $mmd=1; }
	echo '<table width="96%" border="0" align="center" class="borde" cellspacing="1" cellpadding="0">
		  <tr >
		    <td bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="monprofe.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dd=01&mm='.$mma.'&aa='.$aaa.'"><font size="2" color="#0033FF"face=Webdings>3</font>'.$mes[$mma].' / '.$aaa.'</a></td>
	    	<td align="center" bgcolor="#999999" class="acta17" colspan="3"><strong>'.$mes[$mm].' / '.$aa.'</strong></td>
		    <td align="right" bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="monprofe.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dd=01&mm='.$mmd.'&aa='.$aad.'">'.$mes[$mmd].' / '.$aad.'<font size="4" color="#0033FF"face=Webdings>4</font></a></td>
		  </tr>
		  <tr align="center">
	    	<td bgcolor="#999999" class="letra2" width="14%"><strong>Domingo</strong></td>
		    <td bgcolor="#999999" class="letra2" width="14%"><strong>Lunes</strong></td>
		    <td bgcolor="#999999" class="letra2" width="14%"><strong>Martes</strong></td>
	    	<td bgcolor="#999999" class="letra2" width="14%"><strong>Miercoles</strong></td>
	    	<td bgcolor="#999999" class="letra2" width="14%"><strong>Jueves</strong></td>
		    <td bgcolor="#999999" class="letra2" width="14%"><strong>Viernes</strong></td>
		    <td bgcolor="#999999" class="letra2" width="14%"><strong>Sabado</strong></td>
		  </tr>';
	$base=0;$crr=0;$kap=0;
	include('sqlconect.php');

	while ($base==0) {
		for ($i=0;$i<7;++$i) {
			$val=mktime(09,09,09,$mm,$dd,$aa);
			$crr=date("w",$val);	
			if ($crr==0) {
				echo '<tr>';
			}
			if ($kap==0) { 
				echo '<tr>';
				$kap=1;
				for ($a=0; $a<$crr; ++$a) { echo '<td bgcolor="#C0C0C0" >&nbsp;</td>'; ++$i; }
			}
			if (checkdate($mm,$dd,$aa)) {
				echo '<td class="letra2"valign="top" bgcolor="#C0C0C0">&nbsp;	<a class="vinculo" href="monprofe.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dia='.$dd.'&mm='.$mm.'&aa='.$aa.'">'; 
				if ($dd==$dh && $mm==$mh && $aa=$ah) echo '<strong>';
				echo $dd.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a><br>';
			    $feca=$aa.'-'.$mm.'-'.$dd;
				$cur=$cte.'-'.$cnc.$cle;	
				$inas=$atra=$inte=0;
			    $scal="Select * From usutrafo WHERE fecact='$feca' AND tipo='3' AND crac='1'"; 
		        $rescal=mysql_db_query($base,$scal);
                $rcal=mysql_num_rows($rescal);
				if ($rcal)	echo '&nbsp;&#8226; Visitas '.$rcal.'<br>';
				echo '</td>';
			} else { echo '<td bgcolor="#C0C0C0" >&nbsp;</td>'; $base=1; }
			++$dd;
		}
	}		  
	echo '</table>';   
	
?>    </td>
  </tr>
  <tr> 
    <td align="center"  class="letra2">
<?
if ($dia) {
include('sqlconect.php');

	echo '<br><strong>
	Listo de Apoderados el '.$dia.'/'.$mm.'/'.$aa.'</strong><br>&nbsp;
	<table width="90%" class="borde" border="0" align="center" cellpadding="2" cellspacing="0">
	<tr>
    <td class="letra7">Nombre del Apoderado</td><td class="letra7">Hora</td><td class="letra7">IP</td></tr>';
	$cur=$cte.'-'.$cnc.$cle;		
	$feca=$aa.'-'.$mm.'-'.$dia;
$sqlpru="Select * From usutrafo Where fecact='$feca' AND tipo='3' AND crac='1' Order By corr";
$respru=mysql_db_query($base,$sqlpru);
$largo=1;
while ($row=mysql_fetch_array($respru)) {
	$alu=$row['iden_al'];
	
	echo '<tr'; if ($largo%2) echo ' bgcolor="#CCCCCC" ';
	echo '>
    <td class="letra6">'.$row['nom'].'<td class="letra6"align="center">'.substr($row['fecreal'],11,8).'
	<td class="letra6"align="center">'.$row['ip'];
	++$largo;
}

echo '</table>';
}		
?>	</td>
  </tr>
  <tr>
    <td align="center"  class="letra2">&nbsp;</td>
  </tr>
</table>


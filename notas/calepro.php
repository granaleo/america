<?php session_start(); 
if (!session_is_registered('usu')) { 
   $host = $_SERVER["SERVER_NAME"]; 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="http://'.$host.'"';
   echo '</script>';
} 
$hoy=time();
if(!$mm) {
	$mm=date("m",$hoy);
	$aa=date("Y",$hoy);
}
include('sqlconect.php');include('fecha.php');

$ssql = "SELECT * FROM usuarios WHERE iden='$usu'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);

?>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}


</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Calendario de Pruebas del Profesor </h2>
<table width="100%"  border="0">
  <tr> 
    <td>        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?

	          $co=1;		
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];
			  
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			  
			  	$cu=$rcur["coden_c"].'-'.$rcur["nrocur_c"].$rcur["letcur_c"];
				$sqlin = "SELECT * FROM prueba WHERE codcurp='$cu' AND codprop='$profe'"; 
				$resin=mysql_db_query($base,$sqlin);
				$rowin=mysql_fetch_array($resin); 
			    if ($profe && $rowin) {
		             echo '<option value=calepro.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"];
		             if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) echo " SELECTED  "; 
					 echo '> '.$rcur["nom_c"].'</option>';
				 }
		      }


?>
          </select></font>
          </div>
      </td>
  </tr>
  <tr> 
    <td>&nbsp;
<?php  
if ($cte>0) {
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
		    <td bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="calepro.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dd=01&mm='.$mma.'&aa='.$aaa.'"><font size="2" color="#0033FF"face=Webdings>3</font>'.$mes[$mma].'-'.$aaa.'</a></td>
	    	<td align="center" bgcolor="#999999" class="acta17" colspan="3"><strong>'.$mes[$mm].'-'.$aa.'</strong></td>
		    <td align="right" bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="calepro.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dd=01&mm='.$mmd.'&aa='.$aad.'">'.$mes[$mmd].'-'.$aad.'<font size="4" color="#0033FF"face=Webdings>4</font></a></td>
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
				echo '<td valign="top" class="vinculochi" bgcolor="#C0C0C0">&nbsp;
					'.$dd.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>';
			    $feca=$aa.'-'.$mm.'-'.$dd;
				$cur=$cte.'-'.$cnc.$cle;	
			    $scal="Select * From calendario WHERE curso='$cur' AND fecha='$feca'";
		        $rescal=mysql_db_query($base,$scal);
                while ($rcal=mysql_fetch_array($rescal)) {
					$coda=$rcal['asigna'];$corr=$rcal['corr'];
					$sqlasi="Select * From subsectores WHERE codsubs='$coda'";
					$resasi=mysql_db_query($base,$sqlasi);
					$rowasi=mysql_fetch_array($resasi);
					echo '<a class="letra1"  onMouseOver="this.className='."'letra1hoja'".';" 
						  onMouseOut="this.className='."'letra1'".';" href="calepro.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dia='.$dd.'&mm='.$mm.'&aa='.$aa.'&corre='.$corr.'"';
					if ($rcal['estado']==1) echo ' disabled ';
					echo '>&#8226; '.substr($rowasi["nomsubs"],0,38).'</a><br>';
			    }
				echo '</td>';
			} else { echo '<td bgcolor="#C0C0C0" >&nbsp;</td>'; $base=1; }
			++$dd;
		}
	}		  
	echo '</table>';   
	
} 
?>
        </td>
  </tr>
  <tr> 
    <td  class="letra2">
<?
if ($dia) {
include('sqlconect.php');

	$reg="s";
	if ($corre) {
			    $scal="Select * From calendario WHERE corr='$corre'";
		        $rescal=mysql_db_query($base,$scal);
                $rcal=mysql_fetch_array($rescal);
				$reg="n";
				$asi=$rcal["asigna"];$conte=$rcal["contenido"];$tipo=$rcal["tipo"];$estado=$rcal["estado"];
				$cie=cambia_normal($rcal["fecentre"]);
				
	}
	echo '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong><font size="+1">Planificacion de Pruebas:</font></strong><br>
	<table width="80%" class="borde" border="0" align="center" cellpadding="4" cellspacing="0">
	      <tr>
    	    <td class="letra2">Fecha : <strong>'.$dia.'/'.$mm.'/'.$aa.'</strong></td>
	        <td class="letra2">Subsector : <strong>';
	$cur=$cte.'-'.$cnc.$cle;			
		$sqlasi="Select * From subsectores WHERE codsubs='$asi'";
		$resasi=mysql_db_query($base,$sqlasi);
		$rowasi=mysql_fetch_array($resasi);
	echo $rowasi["nomsubs"];
	echo'</tr>
	      <tr>
    	    <td class="letra2">Tipo : <strong>';
	switch($tipon) { 
		case 1: echo '> Objetiva '; break;
        case 2: echo '> Desarrollo'; break;
        case 3: echo '> Disertaciones   ';break;
        case 4: echo '> Trabajo de Investigación';break;
        case 5: echo '> Exposición Oral';break;
        case 6: echo '> Laboratorio';break;
        case 7: echo '> Demostración';break;
	   } 
			echo '</strong></td>
	        <td class="letra2">Contenido : <strong>'.$conte.'</strong></td>
	      </tr>
	      <tr>
    	    <td class="letra2">Cerrada : <input disabled name="estado" class="checkbox"'; if ($estado==1) echo ' checked '; echo 'type="checkbox" value="1"></td>
	        <td class="letra2">Fecha de Cierre Programado : <strong>'.$cie.'</strong></td>
	      </tr>
	      <tr>
	        <td colspan="2"  height="45" align="center" class="letra2">
	      </tr>
	    </table>
		</form>';
}		
?>	</td>
  </tr>
  <tr> 
    <td height="32" class="titulofond">&nbsp;aa;</td>
  </tr>
</table>

 
<p>&nbsp; </p>

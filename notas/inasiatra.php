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

?>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
<!--
function MM_jumpMenu(selObj,restore){ //v3.0
  eval("location='"+selObj.options[selObj.selectedIndex].value+"'");
  //eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}


</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp;Ingreso de Inasistencias y Atrasos </h2>
<table width="100%"  border="0">
  <tr> 
    <td>        <div align="center"> 
          <select onChange="MM_jumpMenu(this,0)" name=sel1>
            <?

	          $co=1;		
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];
			  if ($cte && $prf)  $sSQL="Select * From cursos Where coden_c='$cte' AND nrocur_c='$cnc' AND letcur_c='$cle' ";
			  else { $sSQL="Select * From cursos Order by coden_c, nrocur_c, letcur_c ";
              echo '<option value=inasiatra.php?cte=0&cnc=0&cle=0&alu=0>  Seleccione el curso</option>';
			  }
		      $result=mysql_db_query($base,$sSQL);
              while ($rcur=mysql_fetch_array($result)) {			  
	             echo '<option value=inasiatra.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"];
				 if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) {echo " SELECTED ";}
				 echo '> '.$rcur["nom_c"].'</option>';
		      }


?>
          </select></font>
          </div>    </td>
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
		    <td bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="inasiatra.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dd=01&mm='.$mma.'&aa='.$aaa.'"><font size="2" color="#0033FF"face=Webdings>3</font>'.$mes[$mma].' / '.$aaa.'</a></td>
	    	<td align="center" bgcolor="#999999" class="acta17" colspan="3"><strong>'.$mes[$mm].' / '.$aa.'</strong></td>
		    <td align="right" bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="inasiatra.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dd=01&mm='.$mmd.'&aa='.$aad.'">'.$mes[$mmd].' / '.$aad.'<font size="4" color="#0033FF"face=Webdings>4</font></a></td>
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
				echo '<td class="letra2"valign="top" bgcolor="#C0C0C0">&nbsp;	<a class="vinculo" href="inasiatra.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&dia='.$dd.'&mm='.$mm.'&aa='.$aa.'">'; 
				if ($dd==$dh && $mm==$mh && $aa=$ah) echo '<strong>';
				echo $dd.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a><br>';
			    $feca=$aa.'-'.$mm.'-'.$dd;
				$cur=$cte.'-'.$cnc.$cle;	
				$inas=$atra=$inte=0;
			    $scal="Select * From inasistencia WHERE fecina='$feca'";
		        $rescal=mysql_db_query($base,$scal);
                $rcal=mysql_num_rows($rescal);
				if ($cte) {
					while ($rina=mysql_fetch_array($rescal)) {
						$alu=$rina['aluina'];					
					    $sqla="Select * From alumnos WHERE iden_al='$alu'";
				        $sqlb=mysql_db_query($base,$sqla);
						$ralf=mysql_fetch_array($sqlb);
						if ($cur==$ralf['codcur_al']) ++$inas;
					}
				}

			    $acal="Select * From atrasos WHERE fecatr='$feca'";
		        $resa=mysql_db_query($base,$acal);
                $ratr=mysql_num_rows($resa);
				if ($cte) {
					while ($rat=mysql_fetch_array($resa)) {
						$alu=$rat['aluatr'];					
					    $sqla="Select * From alumnos WHERE iden_al='$alu'";
				        $sqlb=mysql_db_query($base,$sqla);
						$ralf=mysql_fetch_array($sqlb);
						if ($cur==$ralf['codcur_al']) ++$atra;
					}
				}

			    $ical="Select * From atrainter WHERE fecatr='$feca'";
		        $resi=mysql_db_query($base,$ical);
                $rint=mysql_num_rows($resi);
				if ($cte) {
					while ($rin=mysql_fetch_array($resi)) {
						$alu=$rin['aluatr'];					
					    $sqla="Select * From alumnos WHERE iden_al='$alu'";
				        $sqlb=mysql_db_query($base,$sqla);
						$ralf=mysql_fetch_array($sqlb);
						if ($cur==$ralf['codcur_al']) ++$inte;
					}
				}
				if ($cte) {
					if ($inas)	echo '&nbsp;&#8226; Inas : '.$inas.'<br>';
					if ($atra)  echo '&nbsp;&#8226; Atra : '.$atra.'<br>';
					if ($inte)  echo '&nbsp;&#8226; Inte : '.$inte.'<br>';
				
				} else {
					if ($rcal)	echo '&nbsp;&#8226; Ina. : '.$rcal.'<br>';
					if ($ratr)  echo '&nbsp;&#8226; Atr. : '.$ratr.'<br>';
					if ($rint)  echo '&nbsp;&#8226; Int. : '.$rint.'<br>';
				}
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

	echo '<br><form action="grabainiatr.php" method="post" name="prueba"><strong>
	Ingreso de Inasistencias y Atrasos del '.$dia.'/'.$mm.'/'.$aa.'</strong><br>&nbsp;
	<table width="90%" class="borde" border="0" align="center" cellpadding="2" cellspacing="0">
	<tr>
    <td class="letra7">Nombre del Alumno</td><td class="letra7">Inasistencia</td><td class="letra7">Atrasos</td><td class="letra7"align="center">Atrasos<br>Interclases</td>';
	$cur=$cte.'-'.$cnc.$cle;		
	$feca=$aa.'-'.$mm.'-'.$dia;
$sqlpru="Select * From alumnos Where codcur_al='$cur' Order By nrolis_al";
$respru=mysql_db_query($base,$sqlpru);
$largo=1;
while ($row=mysql_fetch_array($respru)) {
	$alu=$row['iden_al'];
	
    $scal="Select * From inasistencia WHERE aluina='$alu' AND fecina='$feca'";
    $rescal=mysql_db_query($base,$scal);
    $rina=mysql_fetch_array($rescal);
	
    $acal="Select * From atrasos WHERE aluatr='$alu' AND fecatr='$feca'";
    $resatr=mysql_db_query($base,$acal);
    $ratr=mysql_fetch_array($resatr);
	
    $ical="Select * From atrainter WHERE aluatr='$alu' AND fecatr='$feca'";
    $resint=mysql_db_query($base,$ical);
    $rint=mysql_fetch_array($resint);
	
	echo '<tr'; if ($largo%2) echo ' bgcolor="#CCCCCC" ';
	echo '>
    <td class="letra6">'.strtolower($row['apell_al']).' '.strtolower($row['apmat_al']).', '.strtolower($row['nomb_al']).'<td class="letra6"align="center">
	<input name="ina'.$largo.'" type="checkbox" '; if ($rina) echo ' checked ';
	echo 'class="checkbox" value="1" />'.'<td class="letra6"align="center">
	<input name="atr'.$largo.'" type="checkbox" class="checkbox" ';  if ($ratr) echo ' checked ';
	echo'value="1" />'.'<td class="letra6"align="center">
	<input name="int'.$largo.'" type="checkbox" class="checkbox" '; if ($rint) echo ' checked ';
	echo ' value="1" />
	<input name="alu'.$largo.'" type="hidden" value="'.$alu.'" />';
	++$largo;
}

	echo'<tr><td colspan="4"  height="65" align="center">
			<input name="dd" type="hidden" value="'.$dia.'">
			<input name="mm" type="hidden" value="'.$mm.'">
			<input name="aa" type="hidden" value="'.$aa.'">
			<input name="cte" type="hidden" value="'.$cte.'">
			<input name="cnc" type="hidden" value="'.$cnc.'">
			<input name="cle" type="hidden" value="'.$cle.'">
			<input name="reg" type="hidden" value="'.$reg.'">
			<input name="co" type="hidden" value="'.$largo.'">
			<input name="gra" class="boton" type="submit" value="Grabar"></td>
	      </tr>
	    </table>
		</form>';
}		
?>	</td>
  </tr>
  <tr>
    <td align="center"  class="letra2">&nbsp;</td>
  </tr>
</table>


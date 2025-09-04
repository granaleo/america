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
include('fecha.php');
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
  var aFinMes = new Array(31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31); 

  function finMes(nMes, nAno){ 
   return aFinMes[nMes - 1] + (((nMes == 2) && (nAno % 4) == 0)? 1: 0); 
  } 

   function padNmb(nStr, nLen, sChr){ 
    var sRes = String(nStr); 
    for (var i = 0; i < nLen - String(nStr).length; i++) 
     sRes = sChr + sRes; 
    return sRes; 
   } 

   function makeDateFormat(nDay, nMonth, nYear){ 
    var sRes; 
    sRes = padNmb(nDay, 2, "0") + "/" + padNmb(nMonth, 2, "0") + "/" + padNmb(nYear, 4, "0"); 
    return sRes; 
   } 
    
  function incDate(sFec0){ 
   var nDia = parseInt(sFec0.substr(0, 2), 10); 
   var nMes = parseInt(sFec0.substr(3, 2), 10); 
   var nAno = parseInt(sFec0.substr(6, 4), 10); 
   nDia += 1; 
   if (nDia > finMes(nMes, nAno)){ 
    nDia = 1; 
    nMes += 1; 
    if (nMes == 13){ 
     nMes = 1; 
     nAno += 1; 
    } 
   } 
   return makeDateFormat(nDia, nMes, nAno); 
  } 

  function decDate(sFec0){ 
   var nDia = Number(sFec0.substr(0, 2)); 
   var nMes = Number(sFec0.substr(3, 2)); 
   var nAno = Number(sFec0.substr(6, 4)); 
   nDia -= 1; 
   if (nDia == 0){ 
    nMes -= 1; 
    if (nMes == 0){ 
     nMes = 12; 
     nAno -= 1; 
    } 
    nDia = finMes(nMes, nAno); 
   } 
   return makeDateFormat(nDia, nMes, nAno); 
  } 

  function addToDate(sFec0, sInc){ 
   var nInc = Math.abs(parseInt(sInc)); 
   var sRes = sFec0; 
   if (parseInt(sInc) >= 0) 
    for (var i = 0; i < nInc; i++) sRes = incDate(sRes); 
   else 
    for (var i = 0; i < nInc; i++) sRes = decDate(sRes); 
   return sRes; 
  } 

  function recalcF1(fec,val){ 
    var dayarray = new Array("Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado") 
    
  	switch (val) {
		case '0': dal=0; break;
		case '1': dal=7; break;
		case '2': dal=14; break;
		case '3': dal=7; break;
		case '4': dal=14; break;
		case '5': dal=7; break;
		case '6': dal=7; break;
		case '7': dal=7; break;
	}
	    carso = addToDate(fec, dal); 
		dia=eval(carso.substr(0,2))
		mes=eval(carso.substr(3,2))
		ano=eval(carso.substr(6,4))
		
		var fect = new Date(ano,mes-1,dia,09,00,00) 
		var days = fect.getDay() 
		if (days==0) 	    carso = addToDate(carso, 1); 
		if (days==6) 	    carso = addToDate(carso, 2); 
	    document.prueba.cierre.value = carso; 
  } 


</SCRIPT>

</head>

<body>

<h2>&nbsp;&nbsp; Calendario de Pruebas -</h2>
<table width="100%"  border="0">
  <tr> 
    <td>        <div align="center"> 
          <select onChange="MM_jumpMenu('parent',this,0)" name=sel1>
            <?
			include('sqlconect.php');

	          $co=1;		
$sqlin = "SELECT * FROM intitu WHERE unico1='1'"; 
$resin=mysql_db_query($base,$sqlin);
$rowin=mysql_fetch_array($resin); 
$nrs=$rowin["nrosem1"];
			  
			  $sSQL="Select * From cursos Order By coden_c, nrocur_c, letcur_c ";
		      $result=mysql_db_query($base,$sSQL);
              echo '<option value=0>  Seleccione el curso</option>';
              while ($rcur=mysql_fetch_array($result)) {
			     if ($coo==1 && $rcur["coden_c"]==110 && $rcur["nrocur_c"]<7 ||
			         $coo==2 && $rcur["coden_c"]==110 && $rcur["nrocur_c"]>6 ||
			         $coo==2 && $rcur["coden_c"]==310 ||
			         !$coo)
				 
	             echo '<option value=calendario.php?cte='.$rcur["coden_c"].'&cnc='.$rcur["nrocur_c"].'&cle='.$rcur["letcur_c"].'&coo='.$coo;
	             if ($cte==$rcur["coden_c"]&&$cnc==$rcur["nrocur_c"]&&$cle==$rcur["letcur_c"]) echo " SELECTED  "; echo'> '.$rcur["nom_c"].'</option>';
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
		    <td bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="calendario.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&coo='.$coo.'&dd=01&mm='.$mma.'&aa='.$aaa.'"><font size="2" color="#0033FF"face=Webdings>3</font>'.$mes[$mma].'-'.$aaa.'</a></td>
	    	<td align="center" bgcolor="#999999" class="acta17" colspan="3"><strong>'.$mes[$mm].'-'.$aa.'</strong></td>
		    <td align="right" bgcolor="#999999" class="letra2" colspan="2"><a class="vinculochi" href="calendario.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&coo='.$coo.'&dd=01&mm='.$mmd.'&aa='.$aad.'">'.$mes[$mmd].'-'.$aad.'<font size="4" color="#0033FF"face=Webdings>4</font></a></td>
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
			$dd1=date("d",$val);	
			if ($crr==0) {
				echo '<tr>';
			}
			if ($kap==0) { 
				echo '<tr>';
				$kap=1;
				for ($a=0; $a<$crr; ++$a) { echo '<td bgcolor="#C0C0C0" >&nbsp;</td>'; ++$i; }
			}
			if (checkdate($mm,$dd,$aa)) {
				echo '<td valign="top" bgcolor="#C0C0C0">&nbsp;
					<a class="vinculochi" alt="Presione aquí para Ingresar Pruebas" href="calendario.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&coo='.$coo.'&dia='.$dd.'&mm='.$mm.'&aa='.$aa.'">'.$dd.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a><br>';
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
						  onMouseOut="this.className='."'letra1'".';" href="calendario.php?cte='.$cte.'&cnc='.$cnc.'&cle='.$cle.'&coo='.$coo.'&dia='.$dd.'&mm='.$mm.'&aa='.$aa.'&corre='.$corr.'"';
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
			$val=mktime(09,09,09,$mm,$dia,$aa);
			$ded=date("d",$val);	
			$mem=date("m",$val);	

	$reg="s";
	if ($corre) {
			    $scal="Select * From calendario WHERE corr='$corre'";
		        $rescal=mysql_db_query($base,$scal);
                $rcal=mysql_fetch_array($rescal);
				$reg="n";
				$asi=$rcal["asigna"];$conte=$rcal["contenido"];$tipo=$rcal["tipo"];$estado=$rcal["estado"];
				$cie=cambia_normal($rcal["fecentre"]);
				
	}
	echo '<br><form action="gracale.php" method="post" name="prueba">
	&nbsp;&nbsp;&nbsp;&nbsp;<strong><font size="+1">Ingreso de Planificacion de Pruebas:</font></strong><br>
	<table width="98%" class="borde" border="0" align="center" cellpadding="4" cellspacing="0">
	      <tr>
    	    <td class="letra2">Fecha : '.$ded.'/'.$mem.'/'.$aa.'</td>
	        <td class="letra2">Subsector : ';
	$cur=$cte.'-'.$cnc.$cle;			
$sqlpru="Select * From prueba Where codcurp='$cur' Order By codcurp, nrosubs, codsubsp";
$respru=mysql_db_query($base,$sqlpru);

echo '<select name="subs">';$coda='';
echo '<option value=0>Seleccione el Subsector';
while ($row=mysql_fetch_array($respru)) {
	if ($coda!=$row['subseme']) {
		$coda=$row['subseme'];
		$sqlasi="Select * From subsectores WHERE codsubs='$coda'";
		$resasi=mysql_db_query($base,$sqlasi);
		$rowasi=mysql_fetch_array($resasi);
		$nomasi=$rowasi["nomsubs"];
		echo '<option value='.$coda; if ($asi==$coda) echo ' selected '; echo '>'.substr($nomasi,0,40).'</option>';
	}
}

	echo'</select></tr>
	      <tr>
    	    <td class="letra2">Tipo : 
			<select Onchange="recalcF1('."'".$ded.'/'.$mem.'/'.$aa."'".',this.value)" name="tipo">
			<option value=0'; if ($tipo==0) echo ' selected '; echo '> Seleccione ........ </option>
			<option value=1'; if ($tipo==1) echo ' selected '; echo '> Objetiva        </option>
			<option value=2'; if ($tipo==2) echo ' selected '; echo '> Desarrollo   </option>
			<option value=3'; if ($tipo==3) echo ' selected '; echo '> Disertaciones   </option>
			<option value=4'; if ($tipo==4) echo ' selected '; echo '> Trabajo de Investigación   </option>
			<option value=5'; if ($tipo==5) echo ' selected '; echo '> Exposición Oral   </option>
			<option value=6'; if ($tipo==6) echo ' selected '; echo '> Laboratorio   </option>
			<option value=7'; if ($tipo==7) echo ' selected '; echo '> Demostración   </option>
			</select></td>
	        <td class="letra2">Contenido : <input name="conte"  value="'.$conte.'" size="70" maxlength="70" type="text"></td>
	      </tr>
	      <tr>
    	    <td  class="letra2">Prueba ingresada y cerrada : <input name="estado" class="checkbox"'; if ($estado==1) echo ' checked '; echo 'type="checkbox" value="1"></td>
    	    <td  class="letra2">Fecha de Cierre : <input name="cierre" readonly  size="12" value="'.$cie.'" type="text" ></td>
       </tr>
	      <tr>
	        <td colspan="2"  height="45" align="center" class="letra2">
			<input name="coo" type="hidden" value="'.$coo.'">
			<input name="dd" type="hidden" value="'.$dia.'">
			<input name="mm" type="hidden" value="'.$mm.'">
			<input name="aa" type="hidden" value="'.$aa.'">
			<input name="cte" type="hidden" value="'.$cte.'">
			<input name="cnc" type="hidden" value="'.$cnc.'">
			<input name="cle" type="hidden" value="'.$cle.'">
			<input name="reg" type="hidden" value="'.$reg.'">
			<input name="corr" type="hidden" value="'.$corre.'">
			<input name="gra" class="boton" type="submit" value="Grabar">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input name="eli" class="boton" type="submit" value="Eliminar"></td>
	      </tr>
	    </table>
		</form>';
}		
?>	</td>
  </tr>
  <tr> 
    <td height="32" class="subtitulofond">&nbsp;</td>
  </tr>
</table>

 
<p>&nbsp; </p>

<?php session_start(); 
if (!session_is_registered('usu')) { 
   echo '<script type="text/javascript" language="javascript1.2">';
   echo 'top.location.href="index.php"';
   echo '</script>';
   echo '</head>';

} 
include('sqlconect.php');include('fecha.php');

$ssql = "SELECT * FROM cursos WHERE prjecu_c='$profe'"; 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$nmc=$row["nom_c"];
$cu=$row["coden_c"].'-'.$row["nrocur_c"].$row["letcur_c"];

$fd=date("d").'/'.date("m").'/'.date("Y");
  ?>

<html>
<head>
<title>Observaciones a los alumnos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>
function cerrar(){ //v3.0
   window.close();
}
function fechacom(fecha){ 
   nrovalido="1" 
   if (fecha == "" ) 
      nrovalido="" 
   else{ 
        dia =" "
		for (i=0; i<2; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
  		  dia+=uno
		}
		++i	
		if (dia<1 || dia> 31) nrovalido="" 
		mes=" "
		for (i=3; i<5; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
 		  mes+=uno
		}	
		++i	
		if (mes<1 || mes>12) nrovalido="" 
		ano=" "
		for (i=6; i<10; i++) {
          uno = fecha.charAt(i) 
          if (isNaN(uno)){ 
		     nrovalido=""
			 break;
		  }
		  ano+=uno
		}	
		if (ano<2003 || ano> 2006) nrovalido="" 
		
   } 
   return (nrovalido)
} 

function vereg(){ //v3.0
   nrovalido=fechacom(document.anota.cros.value)
   if (!nrovalido){ 
         alert ("La fecha es de formato dd/mm/aaaa") 
         document.anota.cros.select() 
         document.anota.cros.focus()    
   }
}
function editar(){ //v3.0
   alu=document.anota.crist.value
   fec=document.anota.cros.value
   nrovalido=fechacom(document.anota.cros.value)
   if (!nrovalido){ 
         alert ("La fecha es de formato dd/mm/aaaa") 
         document.anota.cros.select() 
         document.anota.cros.focus()    
   } else {
	  eval("location='inganota.php?cris="+alu+"&cros="+fec+"'");
   }
}
function grabar(){ //v3.0
document.anota.func.value=1
document.anota.submit() 
}
function borrar(){ //v3.0
document.anota.func.value=2
document.anota.submit() 
}

</SCRIPT>

</head>
<?php
if ($cris!=0){
	$fecb=cambia_mysql($cros);
	$sqla="Select * From anotacion WHERE profano='$profe' and aluano='$cris' AND fecano='$fecb'";
	$resa=mysql_db_query($base,$sqla);
	$rowa=mysql_fetch_array($resa);
	$tipano=$rowa["tipano"];
	$reano=$rowa["reano"];
	$detano=$rowa["detano"];
	if (!$rowa){ $reg="s"; }
    else { $reg="n"; }

}

?>

<body>
<form name="anota" method="post" action="grabanotac.php"> 
  <table width="100%" border="0" align="center">
    <tr> 
    <td width="22%" height="23" class="titulofond"> <div align="left"><?php echo $nombre ?></div><div align="right"></div>      </td>
    <td width="22%" align="right" class="titulofond"><input name="back" type="text" class="boton"  id="back"  onClick="cerrar()"  value="    Cerrar" size="13"></td>
    </tr>
    <tr>
      <td colspan="2" class="letra2">Profesor Jefe de <? echo $nmc ?><br>
      &nbsp;</td>
    </tr>
    <tr> 
    <td colspan="2"><div align="center"> 
        <?
//Conexion con la base
$sSQL="Select * From alumnos Where codcur_al='$cu' Order By nrolis_al, apell_al, apmat_al, nomb_al ";
$result=mysql_db_query($base,$sSQL);
echo '<select name="crist"'; if ($cris) echo ' disabled '; echo '>';
echo '<option value=0> Seleccione un Alumno</option>';
while ($row=mysql_fetch_array($result)){
	echo '<option value='.$row["iden_al"] ?>
	<?php if ($cris==$row["iden_al"]) {echo "SELECTED";} echo '>'.$row["apell_al"].' '.$row["apmat_al"].', '.$row["nomb_al"].'   ('.$row["iden_al"].')'.'</option>';
}
?>
      </div></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
        Anotaci&oacute;n : 
          <input name="cros" type="text"  <? if ($cris) echo ' readonly '; ?>id="cros" onBlur="vereg()" value="<?php echo $fd  ?>" size="10" maxlength="10">
        &nbsp;&nbsp;&nbsp;(dd/mm/aaaa)</font></div></td>
  </tr>
  <tr> 
      <td height="50" colspan="2" valign="bottom"> 
        <div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
<?php   if ($cris==0) echo '<input type="text" readonly class="boton" onClick="editar()" value="   Editar Registro">'; 
		 else {
			echo '<br>';
		    echo '<input name="tipano" type="radio" class="radio" value="1"'; if (!(strcmp($tipano,"1"))) echo "CHECKED"; echo '> Positiva&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
			echo '<input name="tipano" type="radio" class="radio" value="2"'; if (!(strcmp($tipano,"2"))) echo "CHECKED"; echo '>  Negativa';
			echo '<br>';
			echo 'Descripci&oacute;n :<input name="reano" type="text" id="reano" value="'.$reano.'" size="45" maxlength="45">';
			echo '<br><br>';
			echo '<textarea name="detano" cols="50" rows="4" id="detano">'.$detano.'</textarea>';
			echo '<br><br><br><br>';
			echo '<input name="reg" type="hidden" value="'.$reg.'">';
			if ($cris) echo '<input name="crist" type="hidden" value="'.$cris.'">';
			echo '<input name="profe" type="hidden" value="'.$profe.'">';
			echo '<input name="func" type="hidden">';

			echo '<input type="text" readonly class="boton" onClick="grabar()" value="    Grabar" size="13">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'; 
			echo '<input type="text" readonly class="boton" onClick="borrar()" value="    Borrar" size="13">'; 
			
		 } 
?>		 
          </font> </div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"> </div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          </font></div></td>
  </tr>
  <tr> 
    <td colspan="2"><div align="center">
        </div></td>
  </tr>
  <tr> 
    <td colspan="2">&nbsp;</td>
  </tr>
</table>

</form>
</body>
</html>

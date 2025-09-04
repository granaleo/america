<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

function compruebarut(nrorut){ 
 /*  nrut = document.profe.rut_pr.value*/
   nrut=nrorut
   RUTValido="1" 
   if (nrut == "") 
      RUTValido="1" 
   else{ 
      i=11
      do {
	      --i
         actual = nrut.charAt(i) 
	  } while (actual=="")
	  veri=actual
	  --i
	  guion = nrut.charAt(i) 
      if (guion != "-") {
	      RUTValido="" 
	  } else {
	   a=2
	   car=mar=0
	   dig=""
	   while (i!=0){
	        --i
            val = (nrut.charAt(i))
    		if (isNaN(val)) {
			   RUTValido="" 
			   break;
			}
			car+=(val*a)
			++a
			if (a>7) {
			   a=2
			}
       }
       mar=parseInt(car/11)
	   mar*=11
	   mar=car-mar
	   mar=11-mar
	   dig=mar
   	   if (veri=="k") veri="K"
	   if (mar==10) dig="K"
	   if (mar==11) dig="0"
       if (dig!=veri)  RUTValido="" 
	  }
   } 
   return (RUTValido)
} 
function rutalumno(){
   if (!document.alumno.extranjero.checked) {
      RUTValido=compruebarut(document.alumno.rut_al.value)
      if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.alumno.rut_al.select() 
         document.alumno.rut_al.focus()    
	  }
   } 
}
function rutpadre(){
   RUTValido=compruebarut(document.alumno.rutpad_al.value)
   if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.alumno.rutpad_al.select() 
         document.alumno.rutpad_al.focus()    
   } 
}
function rutmadre(){
   RUTValido=compruebarut(document.alumno.rutmad_al.value)
   if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.alumno.rutmad_al.select() 
         document.alumno.rutmad_al.focus()    
   } 
}
function rutapo(){
   RUTValido=compruebarut(document.alumno.rutapo_al.value)
   if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.alumno.rutapo_al.select() 
         document.alumno.rutapo_al.focus()    
   } 
}
function rutdep(){
   RUTValido=compruebarut(document.alumno.rutdep_al.value)
   if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.alumno.rutdep_al.select() 
         document.alumno.rutdep_al.focus()    
   } 
}
function verextranjero(){
   var uno=document.alumno.extranjero.checked
   if (uno)   document.alumno.campo.value = 1
   else       document.alumno.campo.value = 0
   
   var uno=document.alumno.origindi.checked
   if (uno)   document.alumno.origindi_al.value = 1
   else       document.alumno.origindi_al.value = 0
   
   var uno=document.alumno.becajuna.checked
   if (uno)   document.alumno.becajuna_al.value = 1
   else       document.alumno.becajuna_al.value = 0
   
   var uno=document.alumno.alurepite.checked
   if (uno)   document.alumno.alurepite_al.value = 1
   else       document.alumno.alurepite_al.value = 0
   
   var uno=document.alumno.chisoli.checked
   if (uno)   document.alumno.chisoli_al.value = 1
   else       document.alumno.chisoli_al.value = 0
   
   var uno=document.alumno.aluemba.checked
   if (uno)   document.alumno.aluemba_al.value = 1
   else       document.alumno.aluemba_al.value = 0
   
   var uno=document.alumno.cas2.checked
   if (uno)   document.alumno.cas2_al.value = 1
   else       document.alumno.cas2_al.value = 0
   

}

</script> 

</head>

<?php
if (!$iden_al){
    require('alumno.php');
	exit;
}
$ano_cod=1;
include('sqlconect.php');include('fecha.php');
$ssql = "SELECT * FROM parametro WHERE ano_cod='1'"; 
$result=mysql_db_query($base,$ssql);
$rowpar=mysql_fetch_array($result);
$anopar=$rowpar["ano_par"];$ap=$anopar+1;

$ssql = "SELECT * FROM alumnos WHERE iden_al='$iden_al'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$apell_al=$row["apell_al"]; 
$apmat_al=$row["apmat_al"]; 
$nomb_al=$row["nomb_al"]; 
$rut_al=$row["rut_al"];
$extran_al=$row["extran_al"];
$sexo_al=$row["sexo_al"];
$matr_al=$row["matr_al"];
$origen_al=$row["origen_al"];
$fecnac_al=$row["fecnac_al"];
$dire_al=$row["dire_al"];
$codcur_al=$row["codcur_al"];
$com_al=$row["com_al"];
$fono_al=$row["fono_al"];
$sector_al=$row["sector_al"];
$diraca_al=$row["diraca_al"];
$comaca_al=$row["comaca_al"];
$fonaca_al=$row["fonaca_al"];
$secaca_al=$row["secaca_al"];
$rutpad_al=$row["rutpad_al"];
$nompad_al=$row["nompad_al"];
$ocupad_al=$row["ocupad_al"];
$prepad_al=$row["prepad_al"];
$escpad_al=$row["escpad_al"];
$rutmad_al=$row["rutmad_al"];
$nommad_al=$row["nommad_al"];
$ocumad_al=$row["ocumad_al"];
$premad_al=$row["premad_al"];
$escmad_al=$row["escmad_al"];
$rutapo_al=$row["rutapo_al"];
$nomapo_al=$row["nomapo_al"];
$ocuapo_al=$row["ocuapo_al"];
$parapo_al=$row["parapo_al"];
$mailapo_al=$row["mailapo_al"];
$rutdep_al=$row["rutdep_al"];
$nomdep_al=$row["nomdep_al"];
$ocudep_al=$row["ocudep_al"];
$pardep_al=$row["pardep_al"];
$maildep_al=$row["maildep_al"];

$ingdep_al=$row["ingdep_al"];
$cas2_al=$row["cas2_al"];
$beca1_al=$row["beca1_al"];
$beca2_al=$row["beca2_al"];
$origindi_al=$row["origindi_al"];
$becajuna_al=$row["becajuna_al"];
$chisoli_al=$row["chisoli_al"];
$alurepite_al=$row["alurepite_al"];
$aluemba_al=$row["aluemba_al"];
$fecing_al=$row["fecing_al"];
$fecret_al=$row["fecret_al"];
$mailalu=$row["mailalu"];
$imagen=$row["imagen"];

$nrocorr=0;
if (!$row)
{
 $reg="s";
 $sqlna = "SELECT * FROM nroalumno WHERE cod_na=1"; 
 $rna = mysql_query($sqlna,$conn); 
 $resna=mysql_db_query($base,$sqlna);
 $rowna=mysql_fetch_array($resna);
 $nrocorr=$rowna["correl_na"]; $iden_al=++$nrocorr;
 }
 else
 {
 $reg="n";
 }
?>

  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro de Alumnos</h2>
  <table width="100%" border="0">
      <tr>
        <td colspan="2"></td>
        <td colspan="2"></td>
        <td rowspan="10" align="center" valign="top"><table width="98%" border="1" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td align="center" class="boton">
  <?
		  if ($row) {
			 echo '<form name="envio" action="subealu.php" method="post" enctype="multipart/form-data">';
			 if (file_exists('images/'.$imagen)&& $imagen) echo '<img src="images/'.$imagen.'" class="borde">';
	         echo '<br><input name="codigo" type="hidden" id="codigo" value="'.$iden_al.'">   
				  <a href="elimima.php?cod='.$iden_al.'&fil='.$imagen.'"><img src="cruz.gif" alt="Haga click aqui para eliminar esta imagen" width="13" height="13" border="0"></a>   
			       Subir Imagen<br> <input name="userfile" type="file" size="10" maxlength="10">
			       <input type="submit" value="Enviar">
                   </form>';
			}


?>            </td>
          </tr>
          
        </table></td>
      </tr>
<form action="grabalu.php" method="post" name="alumno">
	  
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Codigo 
          unico : </font></div></td>
      <td colspan="2"> <div align="left"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="iden_al" type="text" id="iden_al" value="<?php echo $iden_al ?>" size="9" maxlength="8">
          </font></div>        </td>
    </tr>
    <tr> 
      <td height="21" colspan="2"> <p align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          o ID: </font></p></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rut_al" type="text" onBlur="rutalumno()" value="<?php echo $rut_al?>" size="16" maxlength="15">
        <input name="extranjero" type="checkbox" class="radio" id="extranjero" <?php if (!(strcmp($extran_al,1))) {echo "checked";} ?> />
(extranjero)<strong>
<input type="hidden" name="campo" value="<?php echo $campo ?>" />
</strong></font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombres 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomb_al" type="text" size="32" maxlength="30" value="<?php echo $nomb_al?>">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellidos 
          Paterno: </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="apell_al" type="text" size="32" maxlength="30" value="<?php echo $apell_al ?>">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellidos 
          Materno: </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="apmat_al" type="text" id="apmat_al" value="<?php echo $apmat_al ?>" size="50" maxlength="50">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sexo 
          : </font></div></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="sexo_al">
          <option value="M" <?php if (!(strcmp("M", $sexo_al))) {echo "SELECTED";} ?>> 
          Masculino </option>
          <option value="F" <?php if (!(strcmp("F", $sexo_al))) {echo "SELECTED";} ?>> 
          Femenino </option>
        </select>
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nro.matricula 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="matr_al" type="text" size="8" maxlength="8" value="<?php echo $matr_al ?>">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Origen 
          del Alumno : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="origen_al" type="text" size="35" maxlength="30" value="<?php echo $origen_al ?>">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          Nacimiento : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecnac_al" type="text" size="10" maxlength="10" value="<?php echo cambia_normal($fecnac_al)  ?>">
        (dd/mm/aaaa) </font></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Curso 
          :</font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="nrocur">
          <?
        $SQLcur="Select * From cursos Order By coden_c, nrocur_c, letcur_c";

        $rescur=mysql_db_query($base,$SQLcur);
		 echo '<option value="0"> Seleccione el Curso del Alumno  </option>';
		 echo '<option value="1" '?> <?php if ($codcur_al=='1') {echo "SELECTED";} ?>
          <?php echo'> Alumnos en Práctica  </option>';
		 echo '<option value="2" '?> <?php if ($codcur_al=='2') {echo "SELECTED";} ?>
          <?php echo'> COLEGIATURA  '.$ap.'</option>';

        while ($rowcur=mysql_fetch_array($rescur)) {
          $nom_c=$rowcur["nom_c"];
          $coden_c=$rowcur["coden_c"];
          $nrocur_c=$rowcur["nrocur_c"];		  
          $letcur_c=$rowcur["letcur_c"];		  
		  $codc=$coden_c.'-'.$nrocur_c.$letcur_c;

          echo '<option value='.$codc ?>
          <?php if ($codcur_al==$codc) {echo "SELECTED";} ?>
          <?php echo'>'.$nom_c.'</option>';
          }
        ?> 
        </select>
        </font></td>
    </tr>
    <tr> 
      <td height="21" colspan="2"> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Email 
          Alumno :</font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="mailalu" type="text" id="mailalu" value="<?php echo $mailalu  ?>" size="45" maxlength="45">
        </font> </td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Direcci&oacute;n 
          Familiar</strong></font></div></td>
      <td colspan="2"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Direccion 
          Acad&eacute;mica</strong></font></div></td>
    </tr>
    <tr> 
      <td width="13%"><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Direcci&oacute;n 
      : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="dire_al" type="text" value="<?php echo $dire_al ?>" size="36" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Direcci&oacute;n 
          : </font></div></td>
      <td> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="diraca_al" type="text" id="diraca_al" value="<?php echo $diraca_al ?>" size="37" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Comuna 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="com_al">
          <?
        $SQLcom="Select * From comunas Order By regcomc";

        $rescom=mysql_db_query($base,$SQLcom);
		echo '<option value=0> Busqueda de Comuna </option>';
        while ($rowcom=mysql_fetch_array($rescom)) {
          $recod=$rowcom["recod"];
          $regcomc=$rowcom["regcomc"];
          echo '<option value='.$recod ?>
          <?php if ($com_al==$recod) {echo "SELECTED";} ?>
          <?php echo'>'.$regcomc.'</option>';
          }
        ?> 
        </select>
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Comuna 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="comaca_al">
          <?
        $SQLcom="Select * From comunas Order By regcomc";

        $rescom=mysql_db_query($base,$SQLcom);
		echo '<option value=0> Busqueda de Comuna </option>';
        while ($rowcom=mysql_fetch_array($rescom)) {
          $recod=$rowcom["recod"];
          $regcomc=$rowcom["regcomc"];
          echo '<option value='.$recod ?>
          <?php if ($comaca_al==$recod) {echo "SELECTED";} ?>
          <?php echo'>'.$regcomc.'</option>';
          }
        ?> 
        </select>
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fono 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fono_al" type="text" id="fono_al" value="<?php echo $fono_al ?>" size="13" maxlength="12">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fono 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fonaca_al" type="text" id="fonaca_al" value="<?php echo $fonaca_al ?>" size="13" maxlength="12">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sector 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="sector_al" type="text" id="sector_al" value="<?php echo $sector_al ?>" size="17" maxlength="15">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Sector 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="secaca_al" type="text" id="secaca_al" value="<?php echo $secaca_al ?>" size="17" maxlength="15">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          del Padre</strong></font></div></td>
      <td colspan="2"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          de la Madre</strong></font></div></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutpad_al" type="text" id="rutpad_al" onBlur="rutpadre()" value="<?php echo $rutpad_al ?>" size="12" maxlength="10">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutmad_al" type="text" id="rutmad_al" onBlur="rutmadre()" value="<?php echo $rutmad_al ?>" size="12" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nompad_al" type="text" id="nompad_al" value="<?php echo $nompad_al ?>" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          : </font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nommad_al" type="text" id="nommad_al" value="<?php echo $nommad_al ?>" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocupad_al" type="text" id="ocupad_al" value="<?php echo $ocupad_al ?>" size="30" maxlength="30">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocumad_al" type="text" id="ocumad_al" value="<?php echo $ocumad_al ?>" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Previsi&oacute;n:</font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="prepad_al" type="text" id="prepad_al" value="<?php echo $prepad_al ?>" size="15" maxlength="15">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Previsi&oacute;n:</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="premad_al" type="text" id="premad_al" value="<?php echo $premad_al ?>" size="15" maxlength="15">
        </font></td>
    </tr>
    <tr> 
      <td><p align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Escolaridad 
          : </font></p></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="escpad_al" type="text" id="escpad_al" value="<?php echo $escpad_al ?>" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Escolaridad</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="escmad_al" type="text" id="escmad_al" value="<?php echo $escmad_al ?>" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td colspan="3"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          del Apoderado</strong></font></div></td>
      <td colspan="2"><div align="center"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>Datos 
          del Apoderado Suplente</strong></font></div></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutapo_al" type="text" id="rutapo_al" onBlur="rutapo()" value="<?php echo $rutapo_al ?>" size="12" maxlength="10">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rut 
          :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutdep_al" type="text" id="rutdep_al" onBlur="rutdep()" value="<?php echo $rutdep_al ?>" size="12" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomapo_al" type="text" id="nomapo_al" value="<?php echo $nomapo_al ?>" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomdep_al" type="text" id="nomdep_al" value="<?php echo $nomdep_al ?>" size="35" maxlength="35">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n 
          : </font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocuapo_al" type="text" id="ocuapo_al" value="<?php echo $ocuapo_al ?>" size="30" maxlength="30">
        </font></td>
      <td><div align="right"><font color="#000099" face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Ocupaci&oacute;n 
          :</font></font></font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ocudep_al" type="text" id="ocudep_al" value="<?php echo $ocudep_al ?>" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Parentesco 
          :</font></div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="parapo_al" type="text" id="parapo_al" value="<?php echo $parapo_al ?>" size="35" maxlength="35">
        </font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          Parentesco ::</font></div></td>
      <td> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="pardep_al" type="text" id="pardep_al" value="<?php echo $pardep_al ?>" size="35" maxlength="35">
        <strong> </strong></font></td>
    </tr>
    <tr> 
      <td><p align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Email 
          :</font></p></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="mailapo_al" type="text" id="mailapo_al" value="<?php echo $mailapo_al ?>" size="35" maxlength="40">
        </font></td>
      <td><div align="right"><font color="#000099" face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Email 
          :</font></font></font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="maildep_al" type="text" id="maildep_al" value="<?php echo $maildep_al ?>" size="35" maxlength="40">
        &nbsp; </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000066"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font></font></font></font></font></font> 
        </div></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000066"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font></font></font></font></font></font> 
        </div></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="origindi" type="checkbox" class="radio" id="origindi" value="checkbox" <?php if (!(strcmp($origindi_al,1))) {echo "checked";} ?>>
        Orig&eacute;n Indigena<strong> 
        <input type="hidden" name="origindi_al" value="<?php echo $origindi_al ?>">
        </strong></font></td>
      <td> <div align="left"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font> 
        </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp; 
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="becajuna" type="checkbox" class="radio" id="becajuna" value="checkbox" <?php if (!(strcmp($becajuna_al,1))) {echo "checked";} ?>>
        Beca Alimenticia JUNAEB<strong> 
        <input type="hidden" name="becajuna_al" value="<?php echo $becajuna_al ?>">
        </strong></font></td>
      <td> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ingreso 
          ($) </font> </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="ingdep_al" type="text" id="ingdep_al2" value="<?php echo $ingdep_al ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="chisoli" type="checkbox" class="radio" id="chisoli" value="checkbox" <?php if (!(strcmp($chisoli_al,1))) {echo "checked";} ?>>
        Beneficio Chile Solidario<strong> 
        <input type="hidden" name="chisoli_al" value="<?php echo $chisoli_al ?>">
        </strong></font></td>
      <td> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Becas 
          :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="beca1_al" type="text" id="beca1_al3" value="<?php echo $beca1_al ?>" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="alurepite" type="checkbox" class="radio" id="alurepite" value="checkbox" <?php if (!(strcmp($alurepite_al,1))) {echo "checked";} ?>>
        Alumno(a) Repitente<strong> 
        <input type="hidden" name="alurepite_al" value="<?php echo $alurepite_al ?>">
        </strong></font></td>
      <td> <div align="right"><font face="Verdana, Arial, Helvetica, sans-serif"><font face="Geneva, Arial, Helvetica, sans-serif"><font size="2"><font color="#000099"></font></font></font></font> 
        </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="beca2_al" type="text" id="beca2_al3" value="<?php echo $beca2_al ?>" size="30" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="aluemba" type="checkbox" class="radio" id="aluemba" value="checkbox" <?php if (!(strcmp($aluemba_al,1))) {echo "checked";} ?>>
        Alumna Embarazada<strong> 
        <input type="hidden" name="aluemba_al" value="<?php echo $aluemba_al ?>">
        </strong></font></td>
      <td> <div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          Ingreso :</font> </div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecing_al" type="text" id="fecing_al4" value="<?php echo cambia_normal($fecing_al) ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="cas2" type="checkbox" class="radio" value="checkbox" <?php if (!(strcmp($cas2_al,1))) {echo "checked";} ?>>
        Ficha Cas II <strong> 
        <input type="hidden" name="cas2_al" value="<?php echo $cas2_al ?>">
        </strong></font></td>
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          Retiro :</font></div></td>
      <td><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecret_al" type="text" id="fecret_al3" value="<?php echo cambia_normal($fecret_al) ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000099">&nbsp;</font></td>
      <td colspan="3"><font color="#000099">&nbsp;</font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        <input name="cris" type="hidden" value="<?php echo $cris ?>" />
        </font></td>
    </tr>
    <tr> 
      <td colspan="2"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="19%"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="gra" type="submit" class="marquesina" id="gra" onClick="verextranjero()" value="Grabar">
      </font></td>
      <td width="16%"><div align="center"> <font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="eli" type="submit" class="marquesina" id="eli" value="Eliminar">
      </font></div></td>
      <td width="34%"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="vol" type="submit" class="marquesina" id="vol" value="Volver">
      </font></td>
    </tr></form>
  </table>

<p>&nbsp;</p>
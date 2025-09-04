<head>
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<script> 

function compruebarut(nrorut){ 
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
	   if (mar==10) dig="K"
	   if (mar==11) dig="0"
       if (dig!=veri)  RUTValido="" 
	  }
   } 
   return (RUTValido)
} 
function rutdirector(){
      RUTValido=compruebarut(document.intitu.rutdir1.value)
      if (!RUTValido){ 
         alert ("el rut no es valido") 
         document.intitu.rutdir1.select() 
         document.intitu.rutdir1.focus()    
	  }
 
}
</script> 

</head>

<?php
include('sqlconect.php');include('fecha.php');
$ssql = "SELECT * FROM intitu WHERE unico1='1'"; 
$rs = mysql_query($ssql,$conn); 
$result=mysql_db_query($base,$ssql);
$row=mysql_fetch_array($result);
$rbd=$row["rbd"]; 
$drbd=$row["drbd"]; 
$nomb1=$row["nomb1"]; 
$dire1=$row["dire1"];
$cdad1=$row["cdad1"];
$cmna1=$row["cmna1"];
$region1=$row["region1"];

$areag1=$row["areag1"];
$fono1=$row["fono1"];
$celul1=$row["celul1"];
$mailes1=$row["mailes1"];
$depen1=$row["depen1"];
$fono1=$row["fono1"];
$resnom1=$row["resnom1"];
$fecrnom1=$row["fecrnom1"];
$letcur1=$row["letcur1"];
$numcur1=$row["numcur1"];
$nrodoc1=$row["nrodoc1"];
$fecdoc1=$row["fecdoc1"];
$nrosem1=$row["nrosem1"];
$seme1=$row["seme1"];
$fecsem1=$row["fecsem1"];
$fecsem2=$row["fecsem2"];
$fecsem3=$row["fecsem3"];
$fecin1=cambia_normal($row["fecin1"]);
$fecin2=cambia_normal($row["fecin2"]);
$fecin3=cambia_normal($row["fecin3"]);
$fecfin1=cambia_normal($row["fecfin1"]);
$fecfin2=cambia_normal($row["fecfin2"]);
$fecfin3=cambia_normal($row["fecfin3"]);
$encac=$row["encac"];$fecacta=$row["fecacta"];
$appatd1=$row["appatd1"];
$apmatd1=$row["apmatd1"];
$nomd1=$row["nomd1"];
$rutdir1=$row["rutdir1"];

$tipense1=$row["tipense1"];
$tipense2=$row["tipense2"];
$tipense3=$row["tipense3"];
$tipense4=$row["tipense4"];
$tipense5=$row["tipense5"];
$tipense6=$row["tipense6"];
$tipense7=$row["tipense7"];
$tipense8=$row["tipense8"];

$nomsos=$row["nomsos"];
$rutsos=$row["rutsos"];
$parsos=$row["parsos"];
$marsos=$row["marsos"];
$norsos=$row["norsos"];
$rursos=$row["rursos"];

if (!$row){ require('base.htm'); exit; }

?>
<form action="grabinst.php" method="post" name="intitu">
  <h2>&nbsp;&nbsp; Edici&oacute;n Maestro del Establecimiento</h2>
  <table width="97%" border="0">
    <tr> 
      <td width="196"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Rol 
          BD : </font></div></td>
      <td colspan="2"> <div align="left"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          <input name="rbd" type="text" id="rbd" value="<?php echo $rbd ?>" size="9" maxlength="8">
          <input name="drbd" type="text" id="drbd" value="<?php echo $drbd ?>" size="2" maxlength="1">
          </font></div></td>
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombre 
          Establecimiento :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomb1" type="text" id="nomb1" value="<?php echo $nomb1 ?>" size="52" maxlength="50">
        </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Direcci&oacute;n 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="dire1" type="text" id="dire1" value="<?php echo $dire1  ?>" size="44" maxlength="40">
        </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Comuna 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="cmna1" type="text" id="cmna1" value="<?php echo $cmna1  ?>" size="27" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Ciudad 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">
        <input name="cdad1" type="text" id="apmat_al222" value="<?php echo $cdad1  ?>" size="27" maxlength="25" />
      </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Region 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="region1" id="region1">
          <option value="1" <?php if (!(strcmp(1, "$region1"))) {echo "SELECTED";} ?>>Primera 
          Regi&oacute;n</option>
          <option value="2" <?php if (!(strcmp(2, "$region1"))) {echo "SELECTED";} ?>>Segunda 
          Regi&oacute;n </option>
          <option value="3" <?php if (!(strcmp(3, "$region1"))) {echo "SELECTED";} ?>>Tercera 
          Regi&oacute;n</option>
          <option value="4" <?php if (!(strcmp(4, "$region1"))) {echo "SELECTED";} ?>>Cuarta 
          Regi&oacute;n</option>
          <option value="5" <?php if (!(strcmp(5, "$region1"))) {echo "SELECTED";} ?>>Quinta 
          Regi&oacute;n</option>
          <option value="6" <?php if (!(strcmp(6, "$region1"))) {echo "SELECTED";} ?>>Sexto 
          Regi&oacute;n </option>
          <option value="7" <?php if (!(strcmp(7, "$region1"))) {echo "SELECTED";} ?>>Septima 
          Regi&oacute;n</option>
          <option value="8" <?php if (!(strcmp(8, "$region1"))) {echo "SELECTED";} ?>>Octava 
          Regi&oacute;n</option>
          <option value="9" <?php if (!(strcmp(9, "$region1"))) {echo "SELECTED";} ?>>Novena 
          Regi&oacute;n</option>
          <option value="10" <?php if (!(strcmp(10, "$region1"))) {echo "SELECTED";} ?>>Decima 
          Regi&oacute;n </option>
          <option value="11" <?php if (!(strcmp(11, "$region1"))) {echo "SELECTED";} ?>>Decimaprimera 
          Regi&oacute;n</option>
          <option value="12" <?php if (!(strcmp(12, "$region1"))) {echo "SELECTED";} ?>>Decimasegunda 
          Regi&oacute;n</option>
          <option value="13" <?php if (!(strcmp(13, "$region1"))) {echo "SELECTED";} ?>>Regi&oacute;n 
          Metropolitana</option>
        </select>
        </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Area 
          geografica :</font></div></td>
      <td colspan="3"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="select2">
          <option value="1" <?php if (!(strcmp(1, $areag1))) {echo "SELECTED";} ?>>Urbano</option>
          <option value="2" <?php if (!(strcmp(2, $areag1))) {echo "SELECTED";} ?>>Rural</option>
        </select>
        </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Telefono:</font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fono1" type="text" id="fono1" value="<?php echo $fono1  ?>" size="10" maxlength="10">
        </font></td>
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Celular 
          :</font></div></td>
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="celul1" type="text" id="celul1" value="<?php echo $celul1 ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td height="21"><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Correo 
          Electr&oacute;nico :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="mailes1" type="text" id="mailes1" value="<?php echo $mailes1  ?>" size="40" maxlength="40">
        </font></td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Dependencia 
          :</font></p></td>
      <td colspan="3"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <select name="depen1">
          <option value="1" <?php if (!(strcmp(1, $depen1))) {echo "SELECTED";} ?>>Particular</option>
          <option value="2" <?php if (!(strcmp(2, $depen1))) {echo "SELECTED";} ?>>Particular 
          Subvencionado</option>
          <option value="3" <?php if (!(strcmp(3, $depen1))) {echo "SELECTED";} ?>>Municipalizado</option>
        </select>
        </font></td>
    </tr>
    <tr> 
      <td height="21"> <p align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
          Resol. Nombre Declarado :</font></p></td>
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="resnom1" type="text" id="resnom1" value="<?php echo $resnom1  ?>" size="10" maxlength="10">
        </font></td>
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha : 
        <input name="fecrnom1" type="text" id="fecrnom1" value="<?php echo cambia_normal($fecrnom1) ?>" size="12" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Letra 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="letcur1" type="text" id="letcur1" value="<?php echo $letcur1  ?>" size="2" maxlength="1">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Numero : 
        <input name="numcur1" type="text" id="numcur1" value="<?php echo $numcur1  ?>" size="6" maxlength="5">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">N&ordm; 
          Res.Oficial o doc. Traspaso</font></div></td>
      <td colspan="2"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nrodoc1" type="text" id="nrodoc1" value="<?php echo $nrodoc1  ?>" size="10" maxlength="10">
        </font></td>
      <td><font size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha : 
        <input name="fecdoc1" type="text" id="fecdoc1" value="<?php echo cambia_normal($fecdoc1)  ?>" size="12" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Numero 
          de Semestres :</font></div></td>
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nrosem1" type="text" id="nrosem1" value="<?php echo $nrosem1 ?>" size="2" maxlength="1">
        </font></td>
      <td colspan="2"><div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Trimestre 
        activo
        (
        <?php  echo $seme1 ?>º Trimestre
        )
      </font></td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="letra2">Fechas Trimestres del Año<br />
        <table width="60%" border="0" cellpadding="0" cellspacing="0" class="borde">
        <tr>
          <td width="28%" align="right" class="letra2">1er Trimestre : </td>
          <td width="23%" align="right" class="letra2">Inicio : </td>
          <td width="49%" class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecsem1" type="text" id="fecsem1" value="<?php echo cambia_normal($fecsem1)  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
        <tr>
          <td align="right" class="letra2">&nbsp;</td>
          <td align="right" class="letra2">Informativa : </td>
          <td class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecin1" type="text" id="fecin1" value="<?php echo $fecin1  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
        <tr>
          <td align="right" class="letra2">&nbsp;</td>
          <td align="right" class="letra2">Termino : </td>
          <td class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecfin1" type="text" id="fecfin1" value="<?php echo $fecfin1;  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="letra2"><table width="60%" border="0" cellpadding="0" cellspacing="0" class="borde">
        <tr>
          <td width="28%" align="right" class="letra2">2er Trimestre : </td>
          <td width="23%" align="right" class="letra2">Inicio : </td>
          <td width="49%" class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecsem2" type="text" id="fecsem2" value="<?php echo cambia_normal($fecsem2)  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
        <tr>
          <td align="right" class="letra2">&nbsp;</td>
          <td align="right" class="letra2">Informativa : </td>
          <td class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecin2" type="text" id="fecin2" value="<?php echo $fecin2  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
        <tr>
          <td align="right" class="letra2">&nbsp;</td>
          <td align="right" class="letra2">Termino : </td>
          <td class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecfin2" type="text" id="fecfin2" value="<?php echo  $fecfin2;  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td colspan="4" align="center" class="letra2"><table width="60%" border="0" cellpadding="0" cellspacing="0" class="borde">
        <tr>
          <td width="28%" align="right" class="letra2">3er Trimestre : </td>
          <td width="23%" align="right" class="letra2">Inicio : </td>
          <td width="49%" class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecsem3" type="text" id="fecsem3" value="<?php echo cambia_normal($fecsem3)  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
        <tr>
          <td align="right" class="letra2">&nbsp;</td>
          <td align="right" class="letra2">Informativa : </td>
          <td class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecin3" type="text" id="fecin3" value="<?php echo $fecin3  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
        <tr>
          <td align="right" class="letra2">&nbsp;</td>
          <td align="right" class="letra2">Termino : </td>
          <td class="letra2"><font size="2" face="Geneva, Arial, Helvetica, sans-serif">
            <input name="fecfin3" type="text" id="fecfin3" value="<?php echo $fecfin3;  ?>" size="12" maxlength="10" />
          </font></td>
        </tr>
      </table></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Encargado 
          de Actas : </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="encac" type="text" id="encac" value="<?php echo $encac ?>" size="50" maxlength="55">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif">Fecha 
          de Actas : </font></div></td>
      <td colspan="3"><font color="#000099" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="fecacta" type="text" id="fecacta" value="<?php echo cambia_normal($fecacta)  ?>" size="10" maxlength="11">
        </font></td>
    </tr>
    <tr> 
      <td><div align="left"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;<strong>&nbsp;&nbsp;&nbsp;Datos 
          del Director </strong></font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellidos 
          Paterno:</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="appatd1" type="text" id="appatd1" value="<?php echo $appatd1   ?>" size="27" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellidos 
          Materno: </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="apmatd1" type="text" id="apmatd1" value="<?php echo $apmatd1  ?>" size="27" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombres 
          : </font></div></td>
      <td colspan="3"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomd1" type="text" id="nomd1" value="<?php echo $nomd1  ?>" size="32" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">RUN 
          : </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutdir1" type="text" id="rutdir1" value="<?php echo $rutdir1  ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;<strong>&nbsp;&nbsp;&nbsp;Datos 
        del Sostenedor</strong></font></td>
      <td colspan="3">&nbsp;</td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Raz&oacute;n 
          Social :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="nomsos" type="text" id="nomsos" value="<?php echo $nomsos ?>" size="60" maxlength="60">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">RUT 
          :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rutsos" type="text" id="rutsos" value="<?php echo $rutsos  ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellidos 
          Paterno Repr. :</font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="parsos" type="text" id="parsos" value="<?php echo $parsos   ?>" size="27" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Apellidos 
          Materno Repre. : </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="marsos" type="text" id="marsos" value="<?php echo $marsos  ?>" size="27" maxlength="25">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">Nombres 
          Representante : </font></div></td>
      <td colspan="3"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="norsos" type="text" id="norsos" value="<?php echo $norsos   ?>" size="32" maxlength="30">
        </font></td>
    </tr>
    <tr> 
      <td><div align="right"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">RUN 
          Representante: </font></div></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="rursos" type="text" id="rursos" value="<?php echo $rursos  ?>" size="10" maxlength="10">
        </font></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
      <td colspan="3">&nbsp;</td>
    </tr>
    <tr> 
      <td height="21" colspan="4"><font color="#000066">&nbsp;</font></td>
    </tr>
    <tr> 
      <td height="21" colspan="4"><div align="center"><font color="#000066" size="3" face="Geneva, Arial, Helvetica, sans-serif"><strong>Tipos 
          de Ense&ntilde;anza del Establecimiento</strong></font></div></td>
    </tr>
    <tr> 
      <td height="21" colspan="4"><div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp; 
          <?
		  $activo=1;
		  $llave=0;
          echo '<table border="1">';
		  while ($activo!=0) {
             echo '<tr>';
             echo '<td> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
		  
		     switch ($activo) {
			       case 1: if (!$tipense1) { $activo=0; break 2;}
				           else { $llave=$tipense1;
						   break; }
			       case 2: if (!$tipense2) { $activo=0; break 2;}
				           else { $llave=$tipense2;
						   break; }						  				             
			       case 3: if (!$tipense3) { $activo=0; break 2;}
				           else { $llave=$tipense3;
						   break; }						  				             
			       case 4: if (!$tipense4) { $activo=0; break 2;}
				           else { $llave=$tipense4;
						   break; }						  				             
			       case 5: if (!$tipense5) { $activo=0; break 2;}
				           else{  $llave=$tipense5;
						   break; }						  				             
			       case 6: if (!$tipense6) { $activo=0; break 2;}
				           else { $llave=$tipense6;
						   break; }						  				             
			       case 7: if (!$tipense7) { $activo=0; break 2;}
				           else { $llave=$tipense7;
						   break; }						  				             
			       case 8: if (!$tipense8) { $activo=0; break 2;}
				           else { $llave=$tipense8;
						   break; }						  				             
			 }
             $enseSQL="SELECT * FROM ense WHERE cod_e='$llave'";
             $resense=mysql_db_query($base,$enseSQL);

             $rowense=mysql_fetch_array($resense);

             print $rowense["cod_e"];
             echo '</div></td>';
             echo '<td> <div align="center"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
             print $rowense["det_e"];
             echo '</div></td>';
			 ++$activo;
 		     echo '</tr>';
	    }			  
       echo '</table>';

?>
          </font></div></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td colspan="3"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="reg" type="hidden" value="<?php echo $reg ?>">
        </font></td>
    </tr>
    <tr> 
      <td><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;</font></td>
      <td width="62"> <font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="gra" type="submit" class="marquesina" id="gra" onClick="rutdirector()" value="Grabar">
        </font></td>
      <td width="147"><font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif"> 
        <input name="vol" type="submit" class="marquesina" id="vol2" value="Volver">
        </font></td>
      <td width="309"><div align="center"></div></td>
    </tr>
  </table>

<p>&nbsp;</p></form>
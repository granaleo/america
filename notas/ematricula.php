<?php session_start();   ?>

<html>
<head>
<title>Noticias del Establecimiento</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<LINK href="estilo.css" rel=stylesheet >
<SCRIPT language=JavaScript>

</SCRIPT>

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

?>

<body>
<?php
$mi='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$le1='<font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">';
$le2='<font color="#000066" size="2" face="Geneva, Arial, Helvetica, sans-serif">';
$le3='<font color="#000066" size="3" face="Geneva, Arial, Helvetica, sans-serif">';
echo '<br>&nbsp;<br>';
echo $mi.$le2.'Sr(a) : '.$nombre.'<br>';
echo $mi.$le1.'Siga las siguientes instrucciones para todos los archivos de texto:<br>';

echo $mi.$le1.'&nbsp;&nbsp;&nbsp;Paso 1. En su PC, en el disco duro "C:" crear una carpeta con nombre "m'.$rbd.'txt"<br>';
echo $mi.'&nbsp;&nbsp;&nbsp;Paso 2. Haga click sobre el nombre del archivo de texto a generar<br>';
echo $mi.'&nbsp;&nbsp;&nbsp;Paso 3. Haga click sobre el botón <em><strong>Guardar</strong></em> de la ventana de <em><strong>Descarga de Archivos</strong></em> que se abrio<br>';
echo $mi.'&nbsp;&nbsp;&nbsp;Paso 4. Donde dice <em><strong>Guardar en:</strong></em> ubicar la carpeta que se creo en el Paso 1<br>';
echo $mi.'&nbsp;&nbsp;&nbsp;Paso 5. Una vez ubicada la Carpeta "m'.$rbd.'txt", haga click sobre el botón Guardar<br>&nbsp;<br>';
echo $mi.'Terminado este proceso con los 6 archivos de texto, esta listo para enviar los archivos al MINEDUC<br>';
echo $mi.'para ello, estaran en la carpeta "m'.$rbd.'txt" de su disco duro.<br>&nbsp;<br>';


?>
<table width="90%" border="1" align="center">
  <tr> 
    <td width="20%"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><font color="#000066"> 
        Descargar </font></strong></font></div></td>
    <td width="34%"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><font color="#000066"> 
    Fecha &uacute;ltima descarga</font></strong></font></div></td>
    <td width="46%"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><font color="#000066">Descripci&oacute;n 
    </font></strong></font></div></td>
  </tr>
  <tr> 
    <td height="23"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><a href="gene21.php" class="lnksnoticia">m 
        <?php  echo $rbd; ?>
        _21.txt</a> </strong></font></div></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
$sqlct = "SELECT * FROM creatxt WHERE codtxt='21'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
     $fecha=$rct["fectxt"];
	 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
	
} else {
	     echo 'No hay registro';
}

 ?>
        </font></div></td>
    <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
      Datos del Establecimiento</font></td>
  </tr>
  <tr> 
    <td height="23"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><a href="gene22.php" class="lnksnoticia">m 
        <?php  echo $rbd; ?>
        _22.txt</a> </strong></font></div></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
$sqlct = "SELECT * FROM creatxt WHERE codtxt='22'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
     $fecha=$rct["fectxt"];
	 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
	
} else {
	     echo 'No hay registro';
}

 ?>
        </font></div></td>
    <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
      Datos de las unidades educativas</font></td>
  </tr>
  <tr> 
    <td height="23"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><a href="gene23.php" class="lnksnoticia">m 
        <?php  echo $rbd; ?>
        _23.txt</a> </strong></font></div></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
$sqlct = "SELECT * FROM creatxt WHERE codtxt='23'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
     $fecha=$rct["fectxt"];
	 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
	
} else {
	     echo 'No hay registro';
}

 ?>
        </font></div></td>
    <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
      Nomina de estudiantes en matricula iicial</font></td>
  </tr>
  <tr> 
    <td height="23"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><a href="gene24.php" class="lnksnoticia">m 
        <?php  echo $rbd; ?>
        _24.txt</a> </strong></font></div></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
$sqlct = "SELECT * FROM creatxt WHERE codtxt='24'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
     $fecha=$rct["fectxt"];
	 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
	
} else {
	     echo 'No hay registro';
}

 ?>
        </font></div></td>
    <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
      Datos de los Cursos</font></td>
  </tr>
  <tr> 
    <td height="23"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><a href="gene25.php" class="lnksnoticia">m 
        <?php  echo $rbd; ?>
        _25.txt</a> </strong></font></div></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
$sqlct = "SELECT * FROM creatxt WHERE codtxt='25'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
     $fecha=$rct["fectxt"];
	 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
	
} else {
	     echo 'No hay registro';
}

 ?>
        </font></div></td>
    <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
      Estudiantes de los Cursos</font></td>
  </tr>
  <tr> 
    <td height="23"><div align="center"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong><a href="gene26.php" class="lnksnoticia">m 
        <?php  echo $rbd; ?>
        _26.txt</a></strong></font></div></td>
    <td><div align="center"><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif"> 
        <?php 
$sqlct = "SELECT * FROM creatxt WHERE codtxt='26'"; 
$resct=mysql_db_query($base,$sqlct);
$rct=mysql_fetch_array($resct);
if ($rct) {
     $fecha=$rct["fectxt"];
	 echo $fecm=date("d",$fecha).'/'.date("m",$fecha).'/'.date("Y",$fecha).' a '.date("H",$fecha).':'.date("i",$fecha).':'.date("s",$fecha);
	
} else {
	     echo 'No hay registro';
}

 ?>
        </font></div></td>
    <td><font color="#000066" size="1" face="Geneva, Arial, Helvetica, sans-serif">&nbsp;&nbsp;&nbsp;&nbsp; 
      Estudiantes de EMTP (no regulares)</font></td>
  </tr>
</table>


<?php
echo '<br&nbsp;<br>';
echo $le1;
echo $mi.'Debe deshabilitar los cursos que <font color="#FF0000"><strong>NO</strong></font> desea enviar al MINEDUC (por defecto todos estan habilitados), en la opcion de <em><strong>Cursos</strong></em> de<br>';
echo $mi.' <em><strong>Edicion de Maestros</strong></em> de los procesos de <em><strong>Gestión de Maestros</strong></em>.<br>';
echo '<br>&nbsp;<br>';

?>
<div align="center">
  <p><font size="1" face="Geneva, Arial, Helvetica, sans-serif">Recargar esta 
    p&aacute;gina para actualizar las fechas de &uacute;ltima descarga</font><br>
    <input name="Submit" type="button" class="boton" onClick="javascript:location.href = 'ematricula.php';" value="Actualizar esta p&aacute;gina">
  </p>
  <p>&nbsp;</p>
  <p><font color="#FF0000">a</font></p>
  <p>&nbsp;</p>
</div>
</body>
</html>
